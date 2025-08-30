<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Merchant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MerchantController extends Controller
{
    public function index()
    {
        $pageTitle = 'Quản lý Thương nhân';
        $merchants = Merchant::latest()->paginate(15);
        
        return view('backend.merchants.index', compact('pageTitle', 'merchants'));
    }

    public function create()
    {
        $pageTitle = 'Thêm Thương nhân';
        return view('backend.merchants.create', compact('pageTitle'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:merchants,username',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'total_orders' => 'required|integer|min:0',
            'success_rate' => 'required|numeric|min:0|max:100',
            'like_rate' => 'required|numeric|min:0|max:100',
            'rate' => 'required|numeric|min:0',
            'min_limit' => 'required|numeric|min:0',
            'max_limit' => 'required|numeric|gt:min_limit',
            'available_amount' => 'required|numeric|min:0',
            'time_limit' => 'required|integer|min:1|max:60',
            'is_featured' => 'boolean',
            'is_verified' => 'boolean',
            'status' => 'boolean'
        ]);

        $data = $request->all();
        
        if ($request->hasFile('avatar')) {
            $data['avatar'] = $request->file('avatar')->store('merchants', 'public');
        }

        Merchant::create($data);

        return redirect()->route('admin.merchants.index')
            ->with('success', 'Thương nhân đã được tạo thành công!');
    }

    public function show(Merchant $merchant)
    {
        $pageTitle = 'Chi tiết Thương nhân';
        return view('backend.merchants.show', compact('pageTitle', 'merchant'));
    }

    public function edit(Merchant $merchant)
    {
        $pageTitle = 'Chỉnh sửa Thương nhân';
        return view('backend.merchants.edit', compact('pageTitle', 'merchant'));
    }

    public function update(Request $request, Merchant $merchant)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:merchants,username,' . $merchant->id,
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'total_orders' => 'required|integer|min:0',
            'success_rate' => 'required|numeric|min:0|max:100',
            'like_rate' => 'required|numeric|min:0|max:100',
            'rate' => 'required|numeric|min:0',
            'min_limit' => 'required|numeric|min:0',
            'max_limit' => 'required|numeric|gt:min_limit',
            'available_amount' => 'required|numeric|min:0',
            'time_limit' => 'required|integer|min:1|max:60',
            'is_featured' => 'boolean',
            'is_verified' => 'boolean',
            'status' => 'boolean'
        ]);

        $data = $request->all();
        
        if ($request->hasFile('avatar')) {
            // Xóa avatar cũ nếu có
            if ($merchant->avatar) {
                Storage::disk('public')->delete($merchant->avatar);
            }
            $data['avatar'] = $request->file('avatar')->store('merchants', 'public');
        }

        $merchant->update($data);

        return redirect()->route('admin.merchants.index')
            ->with('success', 'Thương nhân đã được cập nhật thành công!');
    }

    public function destroy(Merchant $merchant)
    {
        if ($merchant->avatar) {
            Storage::disk('public')->delete($merchant->avatar);
        }
        
        $merchant->delete();

        return redirect()->route('admin.merchants.index')
            ->with('success', 'Thương nhân đã được xóa thành công!');
    }

    public function toggleStatus(Merchant $merchant)
    {
        $merchant->update(['status' => !$merchant->status]);
        
        $status = $merchant->status ? 'kích hoạt' : 'vô hiệu hóa';
        return back()->with('success', "Thương nhân đã được {$status}!");
    }

    public function toggleFeatured(Merchant $merchant)
    {
        $merchant->update(['is_featured' => !$merchant->is_featured]);
        
        $status = $merchant->is_featured ? 'được quảng cáo' : 'hủy quảng cáo';
        return back()->with('success', "Thương nhân đã {$status}!");
    }

    public function toggleVerified(Merchant $merchant)
    {
        $merchant->update(['is_verified' => !$merchant->is_verified]);
        
        $status = $merchant->is_verified ? 'được xác minh' : 'hủy xác minh';
        return back()->with('success', "Thương nhân đã {$status}!");
    }
}
