<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PaypalPaymentController extends Controller
{
    /**
     * Handle PayPal IPN
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function ipn(Request $request)
    {
        // PayPal IPN handler - basic implementation
        return response('OK', 200);
    }
}
