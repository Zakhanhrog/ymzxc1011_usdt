<?php

namespace App\Http\Controllers;

use App\Models\SellOrder;
use Image;
use Purifier;
use App\Models\User;
use App\Models\Admin;
use App\Models\Withdraw;
use App\Models\Transaction;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\GeneralSetting;
use App\Models\KycVerify;
use App\Models\WithdrawGateway;
use App\Models\RefferedCommission;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function __construct()
    {
        $general = GeneralSetting::first();
        $this->template = $general->theme == 1 ? 'frontend.' : "theme{$general->theme}.";
    }

    public function dashboard()
    {
        $pageTitle = "Tài sản";
        $user = Auth::user();

        // Thống kê theo yêu cầu mới
        $total_sold = SellOrder::where('user_id', $user->id)->where('status', 'approved')->sum('vnd_amount');
        $total_withdrawn = Withdraw::where('user_id', $user->id)->where('status', 1)->sum('withdraw_amount');

        return view($this->template . 'user.dashboard', compact('user', 'pageTitle', 'total_sold', 'total_withdrawn'));
    }

    public function ajaxDashboard()
    {
        $pageTitle = "Tài sản";
        $user = Auth::user();

        // Thống kê theo yêu cầu mới
        $total_sold = SellOrder::where('user_id', $user->id)->where('status', 'approved')->sum('vnd_amount');
        $total_withdrawn = Withdraw::where('user_id', $user->id)->where('status', 1)->sum('withdraw_amount');

        return view($this->template . 'user.ajax.dashboard', compact('user', 'pageTitle', 'total_sold', 'total_withdrawn'))->render();
    }

    public function withdraw()
    {
        $pageTitle = 'Rút tiền';
        $withdraws = WithdrawGateway::where('status', 1)->latest()->get();
        return view($this->template . 'user.withdraw.index', compact('pageTitle', 'withdraws'));
    }

    // ajax profile view
    public function ajaxProfile()
    {
        $pageTitle = 'Profile Edit';
        $json = file_get_contents('asset/theme3/countries.json');
        $country = json_decode($json);
        $user = auth()->user();
        $kyc = KycVerify::where('user_id', $user->id)->orderBy('id', 'desc')->get()->first();
        return view($this->template . 'user.ajax.profile', compact('pageTitle', 'user', 'kyc', 'country'))->render();
    }

    public function profile()
    {
        $pageTitle = 'Profile Edit';
        $json = file_get_contents('asset/theme3/countries.json');
        $country = json_decode($json);
        $user = auth()->user();
        $kyc = KycVerify::where('user_id', $user->id)->orderBy('id', 'desc')->get()->first();
        return view($this->template . 'user.profile', compact('pageTitle', 'user', 'kyc', 'country'));
    }

    public function AjaxProfilePhoto(Request $request)
    {
        $request->validate([
            'image' => 'required|image',
        ], [
            'image.required' => 'Image Field is required',
            'image.image' => 'It must be an Image'
        ]);

        $user = Auth::user();

        if ($request->hasFile('image')) {
            $path = 'asset/theme3/images/user/';
            $filename = uploadImage($request->image, $path, $user->image);
            $location = $path . $filename;
            $link = $path . $user->image;
            if ($link) {
                @unlink($link);
            }
            $user->image = $filename;
        }
        $user->save();

        $cls = 'success';
        $notify = 'Profile Picture Upload Successfully!';
        return response()->json(['msg' => $notify, 'cls' => $cls, 'img' => $location]);
    }

    public function profileUpdate(Request $request)
    {
        $request->validate([
            'fname' => 'required',
            'lname' => 'required',
            'image' => 'sometimes|image|mimes:jpg,png,jpeg',
            'email' => 'required|unique:users,email,' . Auth::id(),
            'phone' => 'required|unique:users,phone,' . Auth::id(),
        ], [
            'fname.required' => 'First Name is required',
            'lname.required' => 'Last Name is required',
        ]);

        $user = auth()->user();

        if ($request->hasFile('image')) {
            $filename = uploadImage($request->image, filePath('user'), $user->image);
            $user->image = $filename;
        }

        $user->fname = $request->fname;
        $user->lname = $request->lname;
        $user->phone = $request->phone;
        $user->email = $request->email;
        $user->save();

        if ($request->file('nid')) {
            $imgLocation = "asset/theme3/images/kyc";
            $imagefile = $request->file('nid');
            $imgname = 'preview_' . date('Y-m-d-H-i-s.') . $imagefile->getClientOriginalExtension();
            if ($imagefile->move($imgLocation, $imgname)) {
                $kyc = new KycVerify();
                $kyc->user_id = $user->id;
                $kyc->nid = $imgname;
                $kyc->status = 0;
                $kyc->type = $request->type;
                $kyc->country = $request->country;
                $kyc->save();
            }
        }

        return response()->json(['msg' => 'Successfully Updated Profile!', 'cls' => 'success']);
    }

    public function ajaxChangePassword()
    {
        $pageTitle = 'Change Password';
        return view($this->template . 'user.auth.ajax.changepassword', compact('pageTitle'))->render();
    }

    public function changePassword()
    {
        $pageTitle = 'Change Password';
        return view($this->template . 'user.auth.changepassword', compact('pageTitle'));
    }


    public function updatePassword(Request $request)
    {
        $request->validate([
            'password' => 'min:6|confirmed',
        ]);

        $user = User::find(Auth::id());
        $user->password = bcrypt($request->password);
        $user->save();

        return response()->json(['cls' => 'success', 'msg' => 'Password Updated Successfully!']);
    }

    // ajax TransactionLog render
    public function ajaxTransactionLog(Request $request)
    {
        $pageTitle = 'Lịch sử';
        $transactions = Transaction::when($request->trx, function ($item) use ($request) {
            $item->where('trx', $request->trx);
        })->when($request->date, function ($item) use ($request) {
            $item->whereDate('created_at', $request->date);
        })->where('user_id', auth()->id())->latest()->get();

        return view('theme3.user.ajax.transaction', compact('pageTitle', 'transactions'))->render();
    }

    public function transactionLog(Request $request)
    {
        $pageTitle = 'Lịch sử';
        $transactions = Transaction::when($request->trx, function ($item) use ($request) {
            $item->where('trx', $request->trx);
        })->when($request->date, function ($item) use ($request) {
            $item->whereDate('created_at', $request->date);
        })->where('user_id', auth()->id())->latest()->get();

        return view($this->template . 'user.transaction', compact('pageTitle', 'transactions'));
    }

    public function kyc()
    {
        if (auth()->user()->kyc == 1) {
            return redirect()->route('user.dashboard')->with('error', 'You already verify KYC');
        }
        $pageTitle = 'Kyc Verification';
        return view($this->template . 'user.kyc', compact('pageTitle'));
    }

    public function kycUpdate(Request $request)
    {
        $general = GeneralSetting::first();
        $user = auth()->user();

        if ($user->kyc == 2) {
            return redirect()->back()->with('error', 'You have already submitted KYC form');
        }

        $validation = [];
        if ($general->kyc != null) {
            foreach ($general->kyc as $params) {
                if ($params['type'] == 'text' || $params['type'] == 'textarea') {
                    $key = strtolower(str_replace(' ', '_', $params['field_name']));
                    $validationRules = $params['validation'] == 'required' ? 'required' : 'sometimes';
                    $validation[$key] = $validationRules;
                } else {
                    $key = strtolower(str_replace(' ', '_', $params['field_name']));
                    $validationRules = ($params['validation'] == 'required' ? 'required' : 'sometimes') . "|image|mimes:jpg,png,jpeg|max:2048";
                    $validation[$key] = $validationRules;
                }
            }
        }

        $data = $request->validate($validation);

        foreach ($data as $key => $upload) {
            if ($request->hasFile($key)) {
                $filename = uploadImage($upload, filePath('user'));
                $data[$key] = ['file' => $filename, 'type' => 'file'];
            }
        }

        $user->kyc_infos = $data;
        $user->kyc = 2;
        $user->save();

        return back()->with('success', 'Successfully send Kyc Information to Admin');
    }

    public function AjaxRefferFriend()
    {
        $pageTitle = 'Mời bạn bè';
        $user = auth()->user();
        $commison = RefferedCommission::where('reffered_by', Auth::id())->sum('amount');
        return view($this->template . 'user.ajax.reffer', compact('pageTitle', 'user', 'commison'))->render();
    }

    public function refferFriend()
    {
        $pageTitle = 'Mời bạn bè';
        $user = auth()->user();
        $commison = RefferedCommission::where('reffered_by', Auth::id())->sum('amount');
        return view($this->template . 'user.reffer', compact('pageTitle', 'user', 'commison'));
    }

    public function Team($lev = 1)
    {
        $pageTitle = 'Mời bạn bè';
        $user = Auth::user();
        $commison = RefferedCommission::where('reffered_by', Auth::id())->sum('amount');
        return view('theme3.user.team.index', compact('pageTitle', 'user', 'lev', 'commison'));
    }
}

