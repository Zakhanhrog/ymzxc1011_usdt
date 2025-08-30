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
                    <li class="breadcrumb-item active">{{ isset($merchant) ? 'Chỉnh sửa' : 'Thêm mới' }}</li>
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
                    <h5>{{ $pageTitle }}</h5>
                    <span>Điền thông tin chi tiết cho thương nhân</span>
                </div>
                <div class="card-body">
                    <form action="{{ isset($merchant) ? route('admin.merchants.update', $merchant->id) : route('admin.merchants.store') }}" 
                          method="POST" enctype="multipart/form-data">
                        @csrf
                        @if(isset($merchant))
                            @method('PUT')
                        @endif
                        
                        <div class="row">
                            <!-- Thông tin cơ bản -->
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h6>Thông tin cơ bản</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="form-group">
                                            <label for="name">Tên thương nhân <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                                   id="name" name="name" value="{{ old('name', $merchant->name ?? '') }}" required>
                                            @error('name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="form-group">
                                            <label for="username">Username hiển thị <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control @error('username') is-invalid @enderror" 
                                                   id="username" name="username" value="{{ old('username', $merchant->username ?? '') }}" required>
                                            @error('username')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="form-group">
                                            <label for="avatar">Avatar</label>
                                            <input type="file" class="form-control @error('avatar') is-invalid @enderror" 
                                                   id="avatar" name="avatar" accept="image/*">
                                            @if(isset($merchant) && $merchant->avatar)
                                                <div class="mt-2">
                                                    <img src="{{ asset('storage/' . $merchant->avatar) }}" 
                                                         alt="Current avatar" class="img-thumbnail" style="max-width: 100px;">
                                                </div>
                                            @endif
                                            @error('avatar')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="form-group">
                                            <label for="time_limit">Thời gian giao dịch (phút) <span class="text-danger">*</span></label>
                                            <input type="number" class="form-control @error('time_limit') is-invalid @enderror" 
                                                   id="time_limit" name="time_limit" value="{{ old('time_limit', $merchant->time_limit ?? 15) }}" 
                                                   min="1" max="60" required>
                                            @error('time_limit')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Thống kê và đánh giá -->
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h6>Thống kê và đánh giá</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="form-group">
                                            <label for="total_orders">Tổng số lệnh <span class="text-danger">*</span></label>
                                            <input type="number" class="form-control @error('total_orders') is-invalid @enderror" 
                                                   id="total_orders" name="total_orders" value="{{ old('total_orders', $merchant->total_orders ?? 0) }}" 
                                                   min="0" required>
                                            @error('total_orders')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="form-group">
                                            <label for="success_rate">Tỷ lệ thành công (%) <span class="text-danger">*</span></label>
                                            <input type="number" class="form-control @error('success_rate') is-invalid @enderror" 
                                                   id="success_rate" name="success_rate" value="{{ old('success_rate', $merchant->success_rate ?? 0) }}" 
                                                   min="0" max="100" step="0.01" required>
                                            @error('success_rate')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="form-group">
                                            <label for="like_rate">Tỷ lệ like (%) <span class="text-danger">*</span></label>
                                            <input type="number" class="form-control @error('like_rate') is-invalid @enderror" 
                                                   id="like_rate" name="like_rate" value="{{ old('like_rate', $merchant->like_rate ?? 0) }}" 
                                                   min="0" max="100" step="0.01" required>
                                            @error('like_rate')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <!-- Thông tin giao dịch -->
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h6>Thông tin giao dịch</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="rate">Rate (VND/USDT) <span class="text-danger">*</span></label>
                                                    <input type="number" class="form-control @error('rate') is-invalid @enderror" 
                                                           id="rate" name="rate" value="{{ old('rate', $merchant->rate ?? 26.713) }}" 
                                                           min="0" step="0.00000001" required>
                                                    @error('rate')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="min_limit">Giới hạn tối thiểu (VND) <span class="text-danger">*</span></label>
                                                    <input type="number" class="form-control @error('min_limit') is-invalid @enderror" 
                                                           id="min_limit" name="min_limit" value="{{ old('min_limit', $merchant->min_limit ?? 300000) }}" 
                                                           min="0" step="0.01" required>
                                                    @error('min_limit')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="max_limit">Giới hạn tối đa (VND) <span class="text-danger">*</span></label>
                                                    <input type="number" class="form-control @error('max_limit') is-invalid @enderror" 
                                                           id="max_limit" name="max_limit" value="{{ old('max_limit', $merchant->max_limit ?? 1500000) }}" 
                                                           min="0" step="0.01" required>
                                                    @error('max_limit')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="available_amount">Số dư khả dụng (USDT) <span class="text-danger">*</span></label>
                                                    <input type="number" class="form-control @error('available_amount') is-invalid @enderror" 
                                                           id="available_amount" name="available_amount" value="{{ old('available_amount', $merchant->available_amount ?? 0) }}" 
                                                           min="0" step="0.00000001" required>
                                                    @error('available_amount')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Trạng thái -->
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h6>Trạng thái</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <div class="custom-control custom-switch">
                                                        <input type="checkbox" class="custom-control-input" id="status" name="status" value="1"
                                                               {{ old('status', $merchant->status ?? true) ? 'checked' : '' }}>
                                                        <label class="custom-control-label" for="status">Hoạt động</label>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <div class="custom-control custom-switch">
                                                        <input type="checkbox" class="custom-control-input" id="is_featured" name="is_featured" value="1"
                                                               {{ old('is_featured', $merchant->is_featured ?? false) ? 'checked' : '' }}>
                                                        <label class="custom-control-label" for="is_featured">Được quảng cáo</label>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <div class="custom-control custom-switch">
                                                        <input type="checkbox" class="custom-control-input" id="is_verified" name="is_verified" value="1"
                                                               {{ old('is_verified', $merchant->is_verified ?? false) ? 'checked' : '' }}>
                                                        <label class="custom-control-label" for="is_verified">Đã xác minh</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="card-footer text-end">
                            <a href="{{ route('admin.merchants.index') }}" class="btn btn-secondary me-2">Hủy</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-save"></i> {{ isset($merchant) ? 'Cập nhật' : 'Tạo mới' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('script')
<script>
// Validate min/max limit
$('#min_limit, #max_limit').on('input', function() {
    const minLimit = parseFloat($('#min_limit').val()) || 0;
    const maxLimit = parseFloat($('#max_limit').val()) || 0;
    
    if (minLimit > 0 && maxLimit > 0 && minLimit >= maxLimit) {
        $('#max_limit').addClass('is-invalid');
        $('#max_limit').siblings('.invalid-feedback').remove();
        $('#max_limit').after('<div class="invalid-feedback">Giới hạn tối đa phải lớn hơn giới hạn tối thiểu</div>');
    } else {
        $('#max_limit').removeClass('is-invalid');
        $('#max_limit').siblings('.invalid-feedback').remove();
    }
});
</script>
@endpush
