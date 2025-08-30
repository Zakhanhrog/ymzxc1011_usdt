<?php

namespace App\Http\Controllers;

use App\Models\SellOrder;
use App\Models\User;
use App\Models\Admin;
use App\Notifications\NewSellOrderNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class SellOrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Hiển thị form bán USDT
    public function create()
    {
        $pageTitle = 'Bán USDT';
        $user = Auth::user();
        
        // Lấy tỷ giá hiện tại (có thể lấy từ API hoặc setting)
        $currentRate = 25785; // VND per USDT
        
        return view('theme3.user.sell.create', compact('pageTitle', 'user', 'currentRate'));
    }

    // Xử lý tạo đơn bán
    public function store(Request $request)
    {
        $request->validate([
            'usdt_amount' => 'required|numeric|min:0.01',
            'wallet_address' => 'required|string|max:255',
            'network' => 'required|in:TRC20,ERC20,BEP20',
            'rate' => 'required|numeric|min:1000'
        ]);

        $user = Auth::user();
        $vndAmount = $request->usdt_amount * $request->rate;

        try {
            DB::beginTransaction();

            $sellOrder = SellOrder::create([
                'order_number' => SellOrder::generateOrderNumber(),
                'user_id' => $user->id,
                'usdt_amount' => $request->usdt_amount,
                'vnd_amount' => $vndAmount,
                'rate' => $request->rate,
                'network' => $request->network,
                'wallet_address' => $request->wallet_address,
                'status' => 'pending'
            ]);

            // Gửi thông báo cho tất cả admin
            $admins = Admin::all();
            foreach ($admins as $admin) {
                $admin->notify(new NewSellOrderNotification($sellOrder));
            }

            DB::commit();

            return redirect()->route('user.sell.show', $sellOrder->id)
                           ->with('success', 'Đơn bán USDT đã được tạo thành công!');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Có lỗi xảy ra khi tạo đơn bán: ' . $e->getMessage());
        }
    }

    // Hiển thị chi tiết đơn bán
    public function show($id)
    {
        $sellOrder = SellOrder::with(['user', 'approvedBy'])->findOrFail($id);
        
        // Chỉ cho phép user xem đơn của chính mình
        if ($sellOrder->user_id !== Auth::id()) {
            abort(403, 'Bạn không có quyền xem đơn này');
        }

        $pageTitle = 'Chi tiết đơn bán USDT #' . $sellOrder->order_number;
        
        return view('theme3.user.sell.show', compact('pageTitle', 'sellOrder'));
    }

    // Upload hóa đơn
    public function uploadReceipt(Request $request, $id)
    {
        $request->validate([
            'receipt_image' => 'required|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $sellOrder = SellOrder::findOrFail($id);
        
        // Chỉ cho phép user upload cho đơn của chính mình
        if ($sellOrder->user_id !== Auth::id()) {
            abort(403, 'Bạn không có quyền thực hiện hành động này');
        }

        // Chỉ cho phép upload khi đơn đang pending
        if ($sellOrder->status !== 'pending') {
            return back()->with('error', 'Không thể upload hóa đơn cho đơn đã được xử lý');
        }

        try {
            // Xóa ảnh cũ nếu có
            if ($sellOrder->receipt_image) {
                Storage::disk('public')->delete($sellOrder->receipt_image);
            }

            // Upload ảnh mới
            $imagePath = $request->file('receipt_image')->store('receipts', 'public');
            
            $sellOrder->update([
                'receipt_image' => $imagePath
            ]);

            return back()->with('success', 'Hóa đơn đã được upload thành công!');

        } catch (\Exception $e) {
            return back()->with('error', 'Có lỗi xảy ra khi upload hóa đơn: ' . $e->getMessage());
        }
    }

    // Xác nhận gửi đơn để admin duyệt
    public function confirm($id)
    {
        $sellOrder = SellOrder::findOrFail($id);
        
        // Chỉ cho phép user xác nhận đơn của chính mình
        if ($sellOrder->user_id !== Auth::id()) {
            abort(403, 'Bạn không có quyền thực hiện hành động này');
        }

        // Kiểm tra điều kiện để xác nhận
        if ($sellOrder->status !== 'pending') {
            return back()->with('error', 'Đơn bán này đã được xử lý');
        }

        if (!$sellOrder->receipt_image) {
            return back()->with('error', 'Vui lòng upload hóa đơn trước khi xác nhận');
        }

        // Đánh dấu đơn đã sẵn sàng để admin duyệt (có thể thêm trường is_confirmed)
        return back()->with('success', 'Đơn bán đã được gửi tới admin để duyệt!');
    }

    // Lịch sử đơn bán của user
    public function history()
    {
        $pageTitle = 'Lịch sử bán USDT';
        $user = Auth::user();
        
        $sellOrders = SellOrder::where('user_id', $user->id)
                              ->orderBy('created_at', 'desc')
                              ->paginate(10);
        
        return view('theme3.user.sell.history', compact('pageTitle', 'sellOrders'));
    }
}
