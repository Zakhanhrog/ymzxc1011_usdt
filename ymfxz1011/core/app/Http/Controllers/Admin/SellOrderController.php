<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SellOrder;
use App\Models\User;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SellOrderController extends Controller
{
    public function __construct()
    {
        // Removed middleware for broader access, ensure proper permissions are set via routes if needed
    }

    // Danh sách đơn bán
    public function index(Request $request)
    {
        $pageTitle = 'Quản lý đơn bán USDT';

        $query = SellOrder::with(['user', 'approvedBy', 'merchant']);

        // Lọc theo status
        if ($request->status) {
            $query->where('status', $request->status);
        }

        // Lọc theo user
        if ($request->user_id) {
            $query->where('user_id', $request->user_id);
        }

        // Lọc theo ngày
        if ($request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $sellOrders = $query->orderBy('created_at', 'desc')->paginate(15);

        // Thống kê
        $stats = [
            'total' => SellOrder::count(),
            'pending' => SellOrder::where('status', 'pending')->count(),
            'approved' => SellOrder::where('status', 'approved')->count(),
            'rejected' => SellOrder::where('status', 'rejected')->count(),
            'total_amount' => SellOrder::where('status', 'approved')->sum('vnd_amount')
        ];

        return view('backend.sell-orders.index', compact(
            'pageTitle',
            'sellOrders',
            'stats'
        ));
    }

    // Chi tiết đơn bán
    public function show($id)
    {
        $sellOrder = SellOrder::with(['user', 'approvedBy', 'merchant'])->findOrFail($id);
        $pageTitle = 'Chi tiết đơn bán USDT #' . $sellOrder->order_number;

        return view('backend.sell-orders.show', compact(
            'pageTitle',
            'sellOrder'
        ));
    }

    // Duyệt đơn bán
    public function approve(Request $request, $id)
    {
        $request->validate([
            'admin_note' => 'nullable|string|max:500'
        ]);

        $sellOrder = SellOrder::findOrFail($id);

        if ($sellOrder->status !== 'pending') {
            return back()->with('error', 'Đơn bán này đã được xử lý rồi!');
        }

        try {
            DB::beginTransaction();

            // Cập nhật trạng thái đơn bán
            $sellOrder->update([
                'status' => 'approved',
                'admin_note' => $request->admin_note,
                'approved_at' => now(),
                'approved_by' => Auth::guard('admin')->id()
            ]);

            // Cộng tiền vào tài khoản user
            $user = $sellOrder->user;
            $user->increment('balance', $sellOrder->vnd_amount);

            // Tạo transaction log
            Transaction::create([
                'trx' => 'SELL' . time(),
                'gateway_transaction' => $sellOrder->order_number,
                'user_id' => $user->id,
                'gateway_id' => 0, // 0 for manual/sell transactions
                'amount' => $sellOrder->vnd_amount,
                'currency' => 'VND',
                'charge' => 0,
                'details' => 'Đã nhận ' . number_format($sellOrder->vnd_amount) . ' VND từ việc bán ' . $sellOrder->usdt_amount . ' USDT',
                'type' => '+',
                'payment_status' => 1
            ]);

            DB::commit();

            return back()->with('success', 'Đơn bán đã được duyệt và tiền đã được cộng vào tài khoản user!');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    // Từ chối đơn bán
    public function reject(Request $request, $id)
    {
        $request->validate([
            'admin_note' => 'required|string|max:500'
        ]);

        $sellOrder = SellOrder::findOrFail($id);

        if ($sellOrder->status !== 'pending') {
            return back()->with('error', 'Đơn bán này đã được xử lý rồi!');
        }

        $sellOrder->update([
            'status' => 'rejected',
            'admin_note' => $request->admin_note,
            'approved_by' => Auth::guard('admin')->id()
        ]);

        return back()->with('success', 'Đơn bán đã được từ chối!');
    }

    // Thống kê chi tiết
    public function statistics()
    {
        $pageTitle = 'Thống kê bán USDT';

        // Thống kê tổng quan
        $stats = [
            'total_orders' => SellOrder::count(),
            'pending_orders' => SellOrder::where('status', 'pending')->count(),
            'approved_orders' => SellOrder::where('status', 'approved')->count(),
            'rejected_orders' => SellOrder::where('status', 'rejected')->count(),
            'total_amount' => SellOrder::where('status', 'approved')->sum('vnd_amount'),
            'total_usdt' => SellOrder::sum('usdt_amount'),
            'approved_usdt' => SellOrder::where('status', 'approved')->sum('usdt_amount'),
            'total_vnd' => SellOrder::sum('vnd_amount'),
            'approved_vnd' => SellOrder::where('status', 'approved')->sum('vnd_amount')
        ];

        // Thống kê theo ngày
        $dailyStats = SellOrder::selectRaw('DATE(created_at) as date, COUNT(*) as count, SUM(vnd_amount) as total_amount')
            ->where('status', 'approved')
            ->groupBy('date')
            ->orderBy('date', 'desc')
            ->limit(30)
            ->get();

        // Thống kê theo status
        $statusStats = SellOrder::selectRaw('status, COUNT(*) as count, SUM(vnd_amount) as total_amount')
            ->groupBy('status')
            ->get();

        // Top users
        $topUsers = SellOrder::selectRaw('user_id, COUNT(*) as order_count, SUM(vnd_amount) as total_amount')
            ->where('status', 'approved')
            ->with('user')
            ->groupBy('user_id')
            ->orderBy('total_amount', 'desc')
            ->limit(10)
            ->get();

        // Recent orders
        $recentOrders = SellOrder::with(['user'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('backend.sell-orders.statistics', compact(
            'pageTitle',
            'stats',
            'dailyStats',
            'statusStats',
            'topUsers',
            'recentOrders'
        ));
    }
}
