<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\User;
use App\Notifications\NewSellOrderNotification;
use App\Notifications\NewUserNotification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class HomeController extends Controller
{
    public function dashboard()
    {
        $data['pageTitle'] = 'Dashboard';
        $data['navDashboardActiveClass'] = "active";

        // Giữ lại các thống kê cơ bản về người dùng
        $data['totalUser'] = User::count();
        $data['activeUser'] = User::where('status', 1)->count();
        $data['deActiveUser'] = User::where('status', 0)->count();
        $data['users'] = User::latest()->paginate(5);

        // Loại bỏ các thống kê liên quan đến Deposit, Payment, Withdraw không còn sử dụng
        // Các thống kê về SellOrder sẽ được xử lý trong SellOrderController

        return view('backend.dashboard')->with($data);
    }

    public function transaction(Request $request, $user = '')
    {
        $user = User::find($user);

        $data['pageTitle'] = 'Transaction Log';
        $data['navReportActiveClass'] = 'active';
        $data['subNavTransactionActiveClass'] = 'active';

        $dates = array_map(function ($date) {
            return Carbon::parse($date);
        }, explode('-', $request->dates));

        $transactions = Transaction::query();

        if ($user) {
            $transactions->where('user_id', $user->id);
        }

        $data['transactions'] = $transactions->when($request->dates, function ($q) use ($dates) {
            $q->whereBetween('created_at', $dates);
        })->latest()->paginate();

        // Loại bỏ $data['plans'] không còn tồn tại

        return view('backend.transaction')->with($data);
    }

    public function markNotification(Request $request)
    {
        auth()->guard('admin')->user()
            ->unreadNotifications()
            ->whereIn('type', [NewUserNotification::class, NewSellOrderNotification::class])
            ->get()
            ->markAsRead();

        return redirect()->back()->with('success', 'All Notifications are Marked');
    }

    // Đã loại bỏ các phương thức không cần thiết: subscribers, MoneyTransfer, markDepositNotification

    public function updateSystem()
    {
        $updatePath = str_replace('\core', '', base_path());
        $path = str_replace('\core', '', base_path()) . '/update/up1/update.json';
        $json = json_decode(file_get_contents($path), true);

        if (!empty($json['folder'])) {
            foreach ($json['folder'] as $directory) {
                File::copyDirectory($updatePath . '/' . $json['root_directory'], base_path($directory['update_directory']));
            }
        }

        if (!empty($json['directory'])) {
            foreach ($json['directory'][0]['name'] as $directory) {
                makeDirectory(base_path($directory));
            }
        }

        if (!empty($json['files'])) {
            foreach ($json['files'] as $file) {
                copy($updatePath . '/' . $file['root_directory'], base_path($file['update_directory']));
            }
        }

        return redirect()->back()->with('success', 'System Updated Successfully');
    }
}
