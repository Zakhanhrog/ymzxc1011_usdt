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
                    <li class="breadcrumb-item"><a href="{{ route('admin.merchants.index') }}">Quản lý Thương nhân</a></li>
                    <li class="breadcrumb-item active">Chi tiết</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid">
    <div class="row">
        <!-- Thông tin cơ bản -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5>Thông tin cơ bản</h5>
                </div>
                <div class="card-body text-center">
                    @if($merchant->avatar)
                        <img src="{{ asset('storage/' . $merchant->avatar) }}" 
                             alt="Avatar" class="rounded-circle mb-3" style="width: 100px; height: 100px; object-fit: cover;">
                    @else
                        <div class="avatar-placeholder mb-3" style="width: 100px; height: 100px; background: #007bff; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto; color: white; font-size: 2rem; font-weight: bold;">
                            {{ strtoupper(substr($merchant->username, 0, 1)) }}
                        </div>
                    @endif
                    
                    <h4>{{ $merchant->username }}</h4>
                    <p class="text-muted">{{ $merchant->name }}</p>
                    
                    <div class="d-flex justify-content-center gap-2 mb-3">
                        @if($merchant->is_featured)
                            <span class="badge badge-warning">Quảng cáo</span>
                        @endif
                        @if($merchant->is_verified)
                            <span class="badge badge-success">Xác minh</span>
                        @endif
                        @if($merchant->status)
                            <span class="badge badge-primary">Hoạt động</span>
                        @else
                            <span class="badge badge-secondary">Tạm dừng</span>
                        @endif
                    </div>
                    
                    <div class="btn-group w-100">
                        <a href="{{ route('admin.merchants.edit', $merchant->id) }}" class="btn btn-primary">
                            <i class="fa fa-edit"></i> Chỉnh sửa
                        </a>
                        <button type="button" class="btn {{ $merchant->status ? 'btn-warning' : 'btn-success' }}" 
                                onclick="toggleStatus({{ $merchant->id }})">
                            <i class="fa {{ $merchant->status ? 'fa-pause' : 'fa-play' }}"></i>
                            {{ $merchant->status ? 'Tạm dừng' : 'Kích hoạt' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Thống kê giao dịch -->
        <div class="col-md-8">
            <div class="row">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="media">
                                <div class="media-body">
                                    <h6 class="mb-0">Tổng số lệnh</h6>
                                    <h3 class="text-primary">{{ number_format($merchant->total_orders) }}</h3>
                                </div>
                                <div class="media-right">
                                    <i class="fa fa-list-alt fa-2x text-primary"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="media">
                                <div class="media-body">
                                    <h6 class="mb-0">Tỷ lệ thành công</h6>
                                    <h3 class="text-success">{{ $merchant->success_rate }}%</h3>
                                </div>
                                <div class="media-right">
                                    <i class="fa fa-check-circle fa-2x text-success"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="media">
                                <div class="media-body">
                                    <h6 class="mb-0">Tỷ lệ like</h6>
                                    <h3 class="text-info">{{ $merchant->like_rate }}%</h3>
                                </div>
                                <div class="media-right">
                                    <i class="fa fa-thumbs-up fa-2x text-info"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="media">
                                <div class="media-body">
                                    <h6 class="mb-0">Thời gian giao dịch</h6>
                                    <h3 class="text-warning">{{ $merchant->time_limit }} phút</h3>
                                </div>
                                <div class="media-right">
                                    <i class="fa fa-clock fa-2x text-warning"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <!-- Thông tin tài chính -->
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5>Thông tin tài chính</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="text-center">
                                <h6 class="text-muted">Rate hiện tại</h6>
                                <h4 class="text-danger">{{ number_format($merchant->rate, 3) }} VND/USDT</h4>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center">
                                <h6 class="text-muted">Giới hạn tối thiểu</h6>
                                <h5>{{ number_format($merchant->min_limit) }} VND</h5>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center">
                                <h6 class="text-muted">Giới hạn tối đa</h6>
                                <h5>{{ number_format($merchant->max_limit) }} VND</h5>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center">
                                <h6 class="text-muted">Số dư khả dụng</h6>
                                <h4 class="text-success">{{ number_format($merchant->available_amount, 2) }} USDT</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <!-- Lịch sử giao dịch gần đây -->
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5>Lịch sử giao dịch gần đây</h5>
                    <span>Danh sách các giao dịch liên quan đến thương nhân này</span>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Người dùng</th>
                                    <th>Số lượng</th>
                                    <th>Giá trị</th>
                                    <th>Trạng thái</th>
                                    <th>Thời gian</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td colspan="6" class="text-center text-muted">
                                        Chưa có giao dịch nào được ghi nhận
                                        <br><small>Tính năng này sẽ được phát triển sau</small>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Form ẩn cho toggle status -->
<form id="toggleStatusForm" method="POST" style="display: none;">
    @csrf
    @method('PUT')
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
</script>
@endpush
