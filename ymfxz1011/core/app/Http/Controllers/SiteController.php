<?php

namespace App\Http\Controllers;

use App;
use App\Models\Page;
use App\Models\Currency;
use App\Models\GeneralSetting;
use Illuminate\Http\Request;

class SiteController extends Controller
{

    public function __construct()
    {
        $general = GeneralSetting::first();
        $this->template = $general->theme == 1 ? 'frontend.' : "theme{$general->theme}.";
    }


    public function index()
    {
        $pageTitle = 'Home';
        $sections = Page::where('name', 'home')->first();
        if (!$sections) {
            $sections = Page::create([
                'name' => 'home',
                'sections' => ['about'],
                'slug' => 'home',
                'seo_description' => 'home',
                'page_order' => 1
            ]);
        }

        // Loại bỏ $plan không còn sử dụng
        return view($this->template . 'home', compact('pageTitle', 'sections'));
    }
    public function ajaxIndex()
    {
        $pageTitle = 'Home';
        $sections = Page::where('name', 'home')->first();
        if (!$sections) {
            $sections = Page::create([
                'name' => 'home',
                'sections' => ['about'],
                'slug' => 'home',
                'seo_description' => 'home',
                'page_order' => 1
            ]);
        }

        // Loại bỏ $plan không còn sử dụng
        return view($this->template . 'ajax.home', compact('pageTitle', 'sections'))->render();
    }

    public function page(Request $request)
    {
        $page = Page::where('slug', $request->pages)->first();

        if (!$page) {
            abort(404);
        }

        $pageTitle = "{$page->name}";

        return view($this->template . 'pages', compact('pageTitle', 'page'));
    }

    public function contactSend(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'subject' => 'required',
            'message' => 'required'
        ]);

        sendGeneralMail($data);

        $notify[] = ['success', 'Contact With us successfully'];

        return back()->withNotify($notify);
    }

    public function service($slug)
    {
        $pageTitle = "Our Service";
        $data = SectionData::where('key', 'service.element')->whereJsonContains('data->slug', $slug)->first();

        return view($this->template . 'pages.service', compact('pageTitle', 'data'));
    }


    public function privacyPolicy()
    {
        $pageTitle = "Privacy Policy";
        return view($this->template . 'pages.privacypolicy', compact('pageTitle'));
    }

    public function changeLang(Request $request)
    {
        App::setLocale($request->lang);

        session()->put('locale', $request->lang);

        return redirect()->back()->with('success', __('Successfully Changed Language'));
    }

    public function SessionCurrency(Request $request)
    {
        $currency = Currency::where('currency', $request->currency)->first();

        session()->put('currency_name', $request->currency);
        session()->put('currency_rate', @$currency->rate);
        return back();
    }

    // Đã loại bỏ các phương thức không cần thiết: ajaxInvestmentPlan, investmentPlan, investmentUsingBalannce, allInvestmentPlan, ajaxInvestLog, investLog, MoneyTransfer, cronCollectBonus
}
