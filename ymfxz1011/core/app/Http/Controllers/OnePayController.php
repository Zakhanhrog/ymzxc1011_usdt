<?php

namespace App\Http\Controllers;

use App\Models\Gateway;
use App\Models\Payment;
use App\Models\Transaction;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\GeneralSetting;
use App\Models\SellOrder;
use App\Models\Withdraw;
use Illuminate\Support\Facades\Auth;

class OnePayController extends Controller
{
    public function index(){
        $pageTitle = 'OnePay Gateway';
        $user = Auth::user();
        return view('theme3.user.gateway.onepay.index', compact('pageTitle', 'user'));
    }
    //onepay methods page view
    public function methods()
    {
        $pageTitle = 'OnePay Methods';
        $gatewayCurrency = Gateway::where('status', 1)->get();
        return view('theme3.user.gateway.onepay.methods', compact('gatewayCurrency', 'pageTitle'));
    }

    public function checkout()
    {
        $pageTitle = 'OnePay Checkout';
        $gatewayCurrency = Gateway::where('status', 1)->get();
        return view('theme3.user.gateway.onepay.checkout', compact('gatewayCurrency', 'pageTitle'));
    }
    public function orderCancel()
    {
        $pageTitle = 'Order Cancel';
        return view('theme3.user.gateway.onepay.order_cancel', compact('pageTitle'));
    }

    public function orderSuccess()
    {
        $pageTitle = 'Order Success';
        return view('theme3.user.gateway.onepay.order_success', compact('pageTitle'));
    }
    public function orderError()
    {
        $pageTitle = 'Order Error';
        return view('theme3.user.gateway.onepay.order_error', compact('pageTitle'));
    }

    // Legacy deposit methods removed as deposit system is no longer needed

    //ajax-gateway-confirm
    public function checkoutConfirm(Request $request)
    {
        $gateway = Gateway::where('status', 1)->findOrFail($request->id);

        $payment = Payment::create([
            'gateway_id' => $gateway->id,
            'user_id' => auth()->id(),
            'trx' => $request->trx,
            'amount' => $request->amount,
            'rate' => $request->rate,
            'charge' => $request->charge,
            'final_amo' => $request->final_amo,
            'number'=> $request->transaction_id,
            'status' => 0,
            'type' => 1,
        ]);

        if ($gateway->is_created) {
            $new = __NAMESPACE__ . '\\Gateway\\' . 'manual\ProcessController';
        }

        $data = $new::process($request, $gateway, $payment->final_amo, $payment);

        $notify = 'Your Payment is Successfully Recieved';
        return response()->json(['msg'=>$notify, 'cls'=>'success', 'data'=>$data]);
    }

    public function methodDetails(Request $request){
        $gatewayMethod = Gateway::where('status', 1)->where('id', $request->method_id)->first();
        return response()->json(['cls'=>'success','gatewayMethod'=>$gatewayMethod]);
    }

    ////////////
    // USDT ////
    ////////////

    public function indexUSDT(){
        $pageTitle = 'Tài sản';
        $user = Auth::user();

        // If no user authenticated, use default values
        if (!$user) {
            $totalSold = 0;
            $totalWithdraw = 0;
            $recentTransactions = collect([]);
        } else {
            // Calculate totals based on new logic
            $totalSold = SellOrder::where('user_id', $user->id)
                ->where('status', 'approved')
                ->sum('vnd_amount');

            $totalWithdraw = Withdraw::where('user_id', $user->id)
                ->where('status', 1) // 1 = approved
                ->sum('withdraw_amount');

            // Recent transactions
            $recentTransactions = Transaction::where('user_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();
        }

        // Weekly data for chart - sample data
        $weeklySold = [1200000, 4500000, 3000000, 6000000, 8000000, 4000000, 2000000];
        $weeklyWithdraws = [800000, 2000000, 1500000, 3000000, 2500000, 1800000, 1200000];


        return view('theme3.user.assets.index', compact(
            'pageTitle',
            'user',
            'totalSold',
            'totalWithdraw',
            'recentTransactions',
            'weeklySold',
            'weeklyWithdraws'
        ));
    }


    public function usdtConfirm(Request $request)
    {
        $gateway = Gateway::where('status', 1)->whereJsonContains('gateway_parameters', ['gateway_currency' => 'usdt'])->first();

        if ($gateway->min_limit > $request->amount || $gateway->max_limit < $request->amount) {
            $notify[] = ['error', 'Check Payment Limit!'];
            return back()->withNotify($notify);
        }

        $final_amo = $request->amount + $gateway->charge;

        if ($request->has('screenshot')) {
            $screenshot = time() . '.' . $request->screenshot->getClientOriginalExtension();
            $request->screenshot->move(filePath('payment/screenshots'), $screenshot);
        }

        $payment = Payment::create([
            'gateway_id' => $gateway->id,
            'user_id' => auth()->id(),
            'trx' => strtoupper(Str::random()),
            'amount' => $request->amount,
            'rate' => $gateway->rate,
            'charge' => $gateway->charge,
            'final_amo' => $final_amo,
            'number'=> null,
            'screenshot'=> $screenshot,
            'status' => 0,
            'type' => 1,
        ]);

        if ($gateway->is_created) {
            $new = __NAMESPACE__ . '\\Gateway\\' . 'manual\ProcessController';
        }

        $data = $new::process($request, $gateway, $payment->final_amo, $payment);

        $notify[] = ['success', 'Payment Confirmed!'];
        return redirect(route('user.payment.log'))->withNotify($notify);
    }
}

