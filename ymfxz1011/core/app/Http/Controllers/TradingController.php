<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Merchant;
use App\Models\SellOrder;
use App\Notifications\NewSellOrderNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TradingController extends Controller
{
    public function index()
    {
        $pageTitle = 'Giao dịch';
        $user = Auth::user();
        
        // Lấy danh sách merchants đang hoạt động, ưu tiên featured trước
        $merchants = Merchant::active()
            ->orderBy('is_featured', 'desc')
            ->orderBy('like_rate', 'desc')
            ->orderBy('success_rate', 'desc')
            ->get();
            
        return view('theme3.user.trading.index', compact('pageTitle', 'user', 'merchants'));
    }

    public function merchant(Request $request, $id)
    {
        $merchant = Merchant::active()->findOrFail($id);
        $pageTitle = 'Giao dịch với ' . $merchant->name;
        $user = Auth::user();
        
        return view('theme3.user.trading.merchant', compact('pageTitle', 'user', 'merchant'));
    }

    public function buy(Request $request)
    {
        $request->validate([
            'merchant_id' => 'required|exists:merchants,id',
            'amount' => 'required|numeric|min:1'
        ]);

        $merchant = Merchant::findOrFail($request->merchant_id);
        $user = Auth::user();
        
        // Kiểm tra giới hạn giao dịch
        $vndAmount = $request->amount * $merchant->rate;
        
        if ($vndAmount < $merchant->min_limit || $vndAmount > $merchant->max_limit) {
            return back()->with('error', 'Số tiền giao dịch không nằm trong giới hạn cho phép!');
        }

        // Kiểm tra số dư khả dụng của merchant
        if ($request->amount > $merchant->available_amount) {
            return back()->with('error', 'Merchant không có đủ số dư để thực hiện giao dịch!');
        }

        try {
            DB::beginTransaction();

            // Tạo đơn bán USDT mới
            $sellOrder = SellOrder::create([
                'order_number'      => SellOrder::generateOrderNumber(),
                'user_id'           => $user->id,
                'merchant_id'       => $merchant->id, // Lưu ID của thương nhân
                'usdt_amount'       => $request->amount,
                'vnd_amount'        => $vndAmount,
                'rate'              => $merchant->rate,
                'network'           => 'TRC20', // Giả định network, bạn có thể cần thêm trường này trong form
                'wallet_address'    => 'user_wallet_address', // Cần thêm logic để lấy địa chỉ ví của user
                'status'            => 'pending'
            ]);

            // Gửi thông báo cho tất cả admin
            $admins = Admin::all();
            foreach ($admins as $admin) {
                $admin->notify(new NewSellOrderNotification($sellOrder));
            }

            DB::commit();

            // Chuyển hướng đến trang chi tiết đơn hàng để user upload hóa đơn
            return redirect()->route('user.sell.show', $sellOrder->id)
                           ->with('success', 'Yêu cầu bán USDT đã được tạo thành công! Vui lòng thực hiện chuyển khoản và upload hóa đơn.');

        } catch (\Exception $e) {
            DB::rollback();
            // Ghi log lỗi để debug
            \Log::error('Lỗi khi tạo đơn bán USDT từ TradingController: ' . $e->getMessage());
            return back()->with('error', 'Có lỗi xảy ra, không thể tạo đơn bán. Vui lòng thử lại.');
        }
    }
}
