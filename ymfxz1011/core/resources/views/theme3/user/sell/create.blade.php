@extends('theme3.layouts.app')

@section('title')
    {{ $pageTitle }}
@endsection

@section('content')
<div class="main-wrapper">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-xl-8 col-lg-10">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">
                            <i class="fas fa-exchange-alt me-2"></i>{{ $pageTitle }}
                        </h4>
                    </div>
                    <div class="card-body">
                        <!-- Current Rate Display -->
                        <div class="alert alert-info mb-4">
                            <div class="row align-items-center">
                                <div class="col-md-6">
                                    <h5 class="mb-1">Tỷ giá hiện tại</h5>
                                    <span class="h4 text-primary">1 USDT = {{ number_format($currentRate) }} VND</span>
                                </div>
                                <div class="col-md-6 text-md-end">
                                    <small class="text-muted">
                                        <i class="fas fa-sync fa-spin"></i> Cập nhật tự động
                                    </small>
                                </div>
                            </div>
                        </div>

                        <form action="{{ route('user.sell.store') }}" method="POST" id="sellForm">
                            @csrf
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="usdt_amount" class="form-label">
                                            Số lượng USDT muốn bán <span class="text-danger">*</span>
                                        </label>
                                        <div class="input-group">
                                            <input type="number" 
                                                   class="form-control" 
                                                   id="usdt_amount" 
                                                   name="usdt_amount" 
                                                   placeholder="0.00000000" 
                                                   step="0.00000001" 
                                                   min="0.01" 
                                                   required
                                                   value="{{ old('usdt_amount') }}">
                                            <span class="input-group-text">USDT</span>
                                        </div>
                                        @error('usdt_amount')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="vnd_amount" class="form-label">
                                            Số tiền VND nhận được
                                        </label>
                                        <div class="input-group">
                                            <input type="text" 
                                                   class="form-control" 
                                                   id="vnd_amount" 
                                                   placeholder="0" 
                                                   readonly>
                                            <span class="input-group-text">VND</span>
                                        </div>
                                        <small class="text-muted">Tự động tính toán</small>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="network" class="form-label">
                                            Mạng lưới <span class="text-danger">*</span>
                                        </label>
                                        <select class="form-select" id="network" name="network" required>
                                            <option value="">Chọn mạng lưới</option>
                                            <option value="TRC20" {{ old('network') == 'TRC20' ? 'selected' : '' }}>TRC20 (Tron)</option>
                                            <option value="ERC20" {{ old('network') == 'ERC20' ? 'selected' : '' }}>ERC20 (Ethereum)</option>
                                            <option value="BEP20" {{ old('network') == 'BEP20' ? 'selected' : '' }}>BEP20 (BSC)</option>
                                        </select>
                                        @error('network')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="rate" class="form-label">
                                            Tỷ giá <span class="text-danger">*</span>
                                        </label>
                                        <div class="input-group">
                                            <input type="number" 
                                                   class="form-control" 
                                                   id="rate" 
                                                   name="rate" 
                                                   value="{{ old('rate', $currentRate) }}" 
                                                   min="1000" 
                                                   step="0.01" 
                                                   required>
                                            <span class="input-group-text">VND/USDT</span>
                                        </div>
                                        @error('rate')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-group mb-4">
                                <label for="wallet_address" class="form-label">
                                    Địa chỉ ví nhận USDT <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control" 
                                       id="wallet_address" 
                                       name="wallet_address" 
                                       placeholder="Nhập địa chỉ ví để nhận USDT..." 
                                       required
                                       value="{{ old('wallet_address') }}">
                                <small class="text-muted">
                                    <i class="fas fa-info-circle"></i> 
                                    Vui lòng kiểm tra kỹ địa chỉ ví trước khi gửi
                                </small>
                                @error('wallet_address')
                                    <small class="text-danger d-block">{{ $message }}</small>
                                @enderror
                            </div>

                            <!-- Transaction Info -->
                            <div class="alert alert-warning">
                                <h6><i class="fas fa-exclamation-triangle"></i> Lưu ý quan trọng:</h6>
                                <ul class="mb-0 small">
                                    <li>Sau khi tạo đơn, bạn sẽ cần upload hóa đơn chuyển khoản</li>
                                    <li>Vui lòng chuyển USDT đến địa chỉ được cung cấp</li>
                                    <li>Admin sẽ xử lý đơn trong vòng 24h</li>
                                    <li>Số tiền VND sẽ được cộng vào tài khoản sau khi được duyệt</li>
                                </ul>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-paper-plane me-2"></i>
                                    Tạo đơn bán
                                </button>
                                <a href="{{ route('user.dashboard') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-arrow-left me-2"></i>
                                    Quay lại
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Auto calculate VND amount
    function calculateVND() {
        const usdtAmount = parseFloat($('#usdt_amount').val()) || 0;
        const rate = parseFloat($('#rate').val()) || 0;
        const vndAmount = usdtAmount * rate;
        
        if (vndAmount > 0) {
            $('#vnd_amount').val(number_format(vndAmount, 2));
        } else {
            $('#vnd_amount').val('0');
        }
    }

    // Number format function
    function number_format(number, decimals = 0) {
        return new Intl.NumberFormat('vi-VN').format(number.toFixed(decimals));
    }

    // Event listeners
    $('#usdt_amount, #rate').on('input', calculateVND);

    // Form validation
    $('#sellForm').on('submit', function(e) {
        const usdtAmount = parseFloat($('#usdt_amount').val());
        const rate = parseFloat($('#rate').val());
        
        if (usdtAmount < 0.01) {
            e.preventDefault();
            alert('Số lượng USDT tối thiểu là 0.01');
            return false;
        }
        
        if (rate < 1000) {
            e.preventDefault();
            alert('Tỷ giá tối thiểu là 1,000 VND/USDT');
            return false;
        }

        // Confirm before submit
        const vndAmount = usdtAmount * rate;
        const confirmMsg = `Xác nhận bán ${usdtAmount} USDT với tỷ giá ${number_format(rate)} VND/USDT?\n\nBạn sẽ nhận được: ${number_format(vndAmount, 2)} VND`;
        
        if (!confirm(confirmMsg)) {
            e.preventDefault();
            return false;
        }
    });

    // Initial calculation
    calculateVND();
});
</script>
@endpush
