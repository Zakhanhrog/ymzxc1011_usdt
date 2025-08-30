<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\GeneralSetting;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ReferCondition
{
    public function handle(Request $request, Closure $next)
    {
        // $general = GeneralSetting::first();
        // $user = Auth::user();

        // // Logic for referral condition has been removed as it depended on the old deposit system.
        // // You can re-implement this with new business rules if needed.

        // if ($user->activeRefferals->count() < $general->refer_need) {
        //     $notify[] = ['warning', "You need to reffer total $general->refer_need active user"];
        //     return back()->withNotify($notify);
        // }

        return $next($request);
    }
}
