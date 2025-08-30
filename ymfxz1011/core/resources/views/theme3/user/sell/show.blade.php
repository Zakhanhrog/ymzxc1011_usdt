@extends('theme3.layout.master')

@section('title')
    {{ $pageTitle }}
@endsection

@section('content')
<div class="main-wrapper">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-xl-10">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">
                            <i class="fas fa-receipt me-2"></i>{{ $pageTitle }}
                        </h4>
                        <div class="ms-auto">
                            {!! $sellOrder->status_badge !!}
                        </div>
                    </div>
                    <div class="card-body">
                        <!-- Order Information -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="info-box">
                                    <h6 class="text-muted mb-2">Thông tin đơn hàng</h6>
                                    <table class="table table-borderless table-sm">
                                        <tr>
                                            <td><strong>Mã đơn:</strong></td>
                                            <td>{{ $sellOrder->order_number }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Ngày tạo:</strong></td>
                                            <td>{{ $sellOrder->created_at->format('d/m/Y H:i:s') }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Trạng thái:</strong></td>
                                            <td>{!! $sellOrder->status_badge !!}</td>
                                        </tr>
                                        @if($sellOrder->approved_at)
                                        <tr>
                                            <td><strong>Ngày duyệt:</strong></td>
                                            <td>{{ $sellOrder->approved_at->format('d/m/Y H:i:s') }}</td>
                                        </tr>
                                        @endif
                                    </table>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-box">
                                    <h6 class="text-muted mb-2">Chi tiết giao dịch</h6>
                                    <table class="table table-borderless table-sm">
                                        <tr>
                                            <td><strong>Số USDT:</strong></td>
                                            <td>{{ number_format($sellOrder->usdt_amount, 8) }} USDT</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Tỷ giá:</strong></td>
                                            <td>{{ number_format($sellOrder->rate) }} VND/USDT</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Số tiền VND:</strong></td>
                                            <td class="text-success"><strong>{{ number_format($sellOrder->vnd_amount) }} VND</strong></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Mạng lưới:</strong></td>
                                            <td>
                                                <span class="badge bg-info">{{ $sellOrder->network }}</span>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Network & Address Information -->
                        <div class="card bg-light mb-4">
                            <div class="card-body">
                                <h6 class="card-title">
                                    <i class="fas fa-network-wired me-2"></i>Thông tin chuyển khoản
                                </h6>
                                <div class="row">
                                    <div class="col-md-6">
                                        <p><strong>Mạng lưới:</strong> 
                                            <span class="badge bg-primary">{{ $sellOrder->network }}</span>
                                        </p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong>Địa chỉ ví:</strong></p>
                                        <div class="input-group">
                                            <input type="text" class="form-control" value="{{ $sellOrder->wallet_address }}" readonly>
                                            <button class="btn btn-outline-secondary" type="button" onclick="copyToClipboard('{{ $sellOrder->wallet_address }}')">
                                                <i class="fas fa-copy"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Upload Receipt Section -->
                        @if($sellOrder->status === 'pending')
                        <div class="card border-warning mb-4">
                            <div class="card-header bg-warning text-dark">
                                <h6 class="mb-0">
                                    <i class="fas fa-upload me-2"></i>Upload hóa đơn chuyển khoản
                                </h6>
                            </div>
                            <div class="card-body">
                                @if(!$sellOrder->receipt_image)
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle me-2"></i>
                                    Vui lòng chuyển {{ number_format($sellOrder->usdt_amount, 8) }} USDT đến địa chỉ trên, 
                                    sau đó upload hình ảnh hóa đơn để hoàn tất giao dịch.
                                </div>
                                
                                <form action="{{ route('user.sell.upload.receipt', $sellOrder->id) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="receipt_image" class="form-label">Chọn hình ảnh hóa đơn:</label>
                                        <input type="file" class="form-control" id="receipt_image" name="receipt_image" accept="image/*" required>
                                        <small class="text-muted">Định dạng: JPG, PNG. Kích thước tối đa: 2MB</small>
                                    </div>
                                    <button type="submit" class="btn btn-warning">
                                        <i class="fas fa-upload me-2"></i>Upload hóa đơn
                                    </button>
                                </form>
                                @else
                                <div class="alert alert-success">
                                    <i class="fas fa-check-circle me-2"></i>
                                    Hóa đơn đã được upload thành công! Đang chờ admin xử lý.
                                </div>
                                
                                <div class="text-center">
                                    <img src="{{ Storage::url($sellOrder->receipt_image) }}" 
                                         alt="Receipt" 
                                         class="img-fluid rounded border" 
                                         style="max-height: 400px; cursor: pointer;"
                                         onclick="openImageModal(this.src)">
                                    <p class="mt-2 text-muted">Nhấp vào ảnh để xem kích thước đầy đủ</p>
                                </div>

                                <!-- Confirm Button -->
                                <div class="mt-3 text-center">
                                    <form action="{{ route('user.sell.confirm', $sellOrder->id) }}" method="POST" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-lg" onclick="return confirm('Xác nhận gửi đơn cho admin duyệt?')">
                                            <i class="fas fa-paper-plane me-2"></i>
                                            Xác nhận gửi để duyệt
                                        </button>
                                    </form>
                                </div>
                                @endif
                            </div>
                        </div>
                        @endif

                        <!-- Admin Note -->
                        @if($sellOrder->admin_note)
                        <div class="card border-info mb-4">
                            <div class="card-header bg-info text-white">
                                <h6 class="mb-0">
                                    <i class="fas fa-comment me-2"></i>Ghi chú từ Admin
                                </h6>
                            </div>
                            <div class="card-body">
                                <p class="mb-0">{{ $sellOrder->admin_note }}</p>
                                @if($sellOrder->approvedBy)
                                <small class="text-muted">
                                    - {{ $sellOrder->approvedBy->name ?? 'Admin' }} 
                                    ({{ $sellOrder->approved_at ? $sellOrder->approved_at->format('d/m/Y H:i') : '' }})
                                </small>
                                @endif
                            </div>
                        </div>
                        @endif

                        <!-- Receipt Display -->
                        @if($sellOrder->receipt_image && $sellOrder->status !== 'pending')
                        <div class="card mb-4">
                            <div class="card-header">
                                <h6 class="mb-0">
                                    <i class="fas fa-receipt me-2"></i>Hóa đơn đã upload
                                </h6>
                            </div>
                            <div class="card-body text-center">
                                <img src="{{ Storage::url($sellOrder->receipt_image) }}" 
                                     alt="Receipt" 
                                     class="img-fluid rounded border" 
                                     style="max-height: 400px; cursor: pointer;"
                                     onclick="openImageModal(this.src)">
                            </div>
                        </div>
                        @endif

                        <!-- Actions -->
                        <div class="text-center">
                            <a href="{{ route('user.sell.history') }}" class="btn btn-outline-primary">
                                <i class="fas fa-history me-2"></i>Xem lịch sử
                            </a>
                            <a href="{{ route('user.sell.create') }}" class="btn btn-primary ms-2">
                                <i class="fas fa-plus me-2"></i>Tạo đơn mới
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Image Modal -->
<div class="modal fade" id="imageModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Hóa đơn chuyển khoản</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <img id="modalImage" src="" alt="Receipt" class="img-fluid">
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        // Show success message
        const toast = `
            <div class="toast align-items-center text-white bg-success border-0" role="alert">
                <div class="d-flex">
                    <div class="toast-body">
                        <i class="fas fa-check me-2"></i>Đã sao chép địa chỉ ví!
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            </div>
        `;
        
        // Add toast to page and show
        const toastContainer = document.createElement('div');
        toastContainer.innerHTML = toast;
        toastContainer.className = 'position-fixed top-0 end-0 p-3';
        toastContainer.style.zIndex = 11;
        
        document.body.appendChild(toastContainer);
        
        const toastElement = new bootstrap.Toast(toastContainer.querySelector('.toast'));
        toastElement.show();
        
        // Remove after hide
        toastContainer.addEventListener('hidden.bs.toast', function() {
            document.body.removeChild(toastContainer);
        });
    });
}

function openImageModal(src) {
    document.getElementById('modalImage').src = src;
    new bootstrap.Modal(document.getElementById('imageModal')).show();
}
</script>
@endpush
