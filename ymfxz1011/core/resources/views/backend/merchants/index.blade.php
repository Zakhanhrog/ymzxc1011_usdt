@extends('backend.layout.master')

@section('element')
<div class="container-fluid">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-sm-6">
                <h3>{{ $pageTitle }}</h3>
            </div>
            <div class="col-12 col-sm-6">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.home') }}"><i data-feather="home"></i></a></li>
                    <li class="breadcrumb-item active">Quản lý Thương nhân</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid">
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <h5>Danh sách Thương nhân</h5>
                    <span>Quản lý thông tin các thương nhân giao dịch</span>
                    <div class="card-header-right">
                        <a href="{{ route('admin.merchants.create') }}" class="btn btn-primary">
                            <i class="fa fa-plus"></i> Thêm Thương nhân
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if($merchants->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Thương nhân</th>
                                    <th>Thống kê</th>
                                    <th>Rate</th>
                                    <th>Giới hạn</th>
                                    <th>Khả dụng</th>
                                    <th>Trạng thái</th>
                                    <th>Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($merchants as $merchant)
                                <tr>
                                    <td>{{ $merchant->id }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar avatar-sm me-2">
                                                @if($merchant->avatar)
                                                    <img src="{{ asset('storage/' . $merchant->avatar) }}" alt="avatar" class="rounded-circle">
                                                @else
                                                    <div class="avatar-title bg-primary rounded-circle">
                                                        {{ strtoupper(substr($merchant->username, 0, 1)) }}
                                                    </div>
                                                @endif
                                            </div>
                                            <div>
                                                <h6 class="mb-0">{{ $merchant->username }}</h6>
                                                <small class="text-muted">{{ $merchant->name }}</small>
                                                <div>
                                                    @if($merchant->is_featured)
                                                        <span class="badge badge-warning">Quảng cáo</span>
                                                    @endif
                                                    @if($merchant->is_verified)
                                                        <span class="badge badge-success">Xác minh</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>Lệnh: {{ number_format($merchant->total_orders) }}</div>
                                        <div>Thành công: {{ $merchant->success_rate }}%</div>
                                        <div>Like: {{ $merchant->like_rate }}%</div>
                                    </td>
                                    <td>
                                        <strong>{{ number_format($merchant->rate, 3) }}</strong> VND/USDT
                                    </td>
                                    <td>
                                        <div>Min: {{ number_format($merchant->min_limit) }} VND</div>
                                        <div>Max: {{ number_format($merchant->max_limit) }} VND</div>
                                    </td>
                                    <td>
                                        {{ number_format($merchant->available_amount, 2) }} USDT
                                    </td>
                                    <td>
                                        @if($merchant->status)
                                            <span class="badge badge-success">Hoạt động</span>
                                        @else
                                            <span class="badge badge-danger">Tạm dừng</span>
                                        @endif
                                        <div><small>{{ $merchant->time_limit }} phút</small></div>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('admin.merchants.edit', $merchant->id) }}" 
                                               class="btn btn-sm btn-primary" title="Chỉnh sửa">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                            
                                            <button type="button" 
                                                    class="btn btn-sm {{ $merchant->status ? 'btn-warning' : 'btn-success' }}" 
                                                    onclick="toggleStatus({{ $merchant->id }})"
                                                    title="{{ $merchant->status ? 'Tạm dừng' : 'Kích hoạt' }}">
                                                <i class="fa {{ $merchant->status ? 'fa-pause' : 'fa-play' }}"></i>
                                            </button>
                                            
                                            <button type="button" 
                                                    class="btn btn-sm {{ $merchant->is_featured ? 'btn-warning' : 'btn-outline-warning' }}" 
                                                    onclick="toggleFeatured({{ $merchant->id }})"
                                                    title="{{ $merchant->is_featured ? 'Hủy quảng cáo' : 'Đặt quảng cáo' }}">
                                                <i class="fa fa-star"></i>
                                            </button>
                                            
                                            <button type="button" 
                                                    class="btn btn-sm {{ $merchant->is_verified ? 'btn-success' : 'btn-outline-success' }}" 
                                                    onclick="toggleVerified({{ $merchant->id }})"
                                                    title="{{ $merchant->is_verified ? 'Hủy xác minh' : 'Xác minh' }}">
                                                <i class="fa fa-check-circle"></i>
                                            </button>
                                            
                                            <button type="button" 
                                                    class="btn btn-sm btn-danger" 
                                                    onclick="deleteMerchant({{ $merchant->id }})"
                                                    title="Xóa">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="row">
                        <div class="col-sm-12 col-md-7">
                            <div class="dataTables_paginate paging_simple_numbers">
                                {{ $merchants->links() }}
                            </div>
                        </div>
                    </div>
                    @else
                    <div class="text-center py-4">
                        <i class="fa fa-store" style="font-size: 3rem; color: #ccc;"></i>
                        <h5 class="mt-3">Chưa có thương nhân nào</h5>
                        <p class="text-muted">Nhấn "Thêm Thương nhân" để tạo thương nhân mới</p>
                        <a href="{{ route('admin.merchants.create') }}" class="btn btn-primary">
                            <i class="fa fa-plus"></i> Thêm Thương nhân
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Forms ẩn cho các action -->
<form id="toggleStatusForm" method="POST" style="display: none;">
    @csrf
    @method('PUT')
</form>

<form id="toggleFeaturedForm" method="POST" style="display: none;">
    @csrf
    @method('PUT')
</form>

<form id="toggleVerifiedForm" method="POST" style="display: none;">
    @csrf
    @method('PUT')
</form>

<form id="deleteForm" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>

@endsection

@push('script')
<script>
function toggleStatus(id) {
    if (confirm('Bạn có chắc muốn thay đổi trạng thái hoạt động của thương nhân này?')) {
        const form = document.getElementById('toggleStatusForm');
        form.action = `{{ route('admin.merchants.index') }}/${id}/toggle-status`;
        form.submit();
    }
}

function toggleFeatured(id) {
    if (confirm('Bạn có chắc muốn thay đổi trạng thái quảng cáo của thương nhân này?')) {
        const form = document.getElementById('toggleFeaturedForm');
        form.action = `{{ route('admin.merchants.index') }}/${id}/toggle-featured`;
        form.submit();
    }
}

function toggleVerified(id) {
    if (confirm('Bạn có chắc muốn thay đổi trạng thái xác minh của thương nhân này?')) {
        const form = document.getElementById('toggleVerifiedForm');
        form.action = `{{ route('admin.merchants.index') }}/${id}/toggle-verified`;
        form.submit();
    }
}

function deleteMerchant(id) {
    if (confirm('Bạn có chắc muốn xóa thương nhân này? Hành động này không thể hoàn tác!')) {
        const form = document.getElementById('deleteForm');
        form.action = `{{ route('admin.merchants.index') }}/${id}`;
        form.submit();
    }
}
</script>
@endpush
