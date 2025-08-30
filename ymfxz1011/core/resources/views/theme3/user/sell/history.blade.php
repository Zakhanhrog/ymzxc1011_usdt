@extends('theme3.layouts.app')

@section('title')
    {{ $pageTitle }}
@endsection

@section('content')
<div class="main-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">
                            <i class="fas fa-history me-2"></i>{{ $pageTitle }}
                        </h4>
                        <div class="ms-auto">
                            <a href="{{ route('user.sell.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>Tạo đơn mới
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        @if($sellOrders->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Mã đơn</th>
                                        <th>Ngày tạo</th>
                                        <th>USDT</th>
                                        <th>Tỷ giá</th>
                                        <th>VND</th>
                                        <th>Mạng</th>
                                        <th>Trạng thái</th>
                                        <th>Hành động</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($sellOrders as $order)
                                    <tr>
                                        <td>
                                            <strong>{{ $order->order_number }}</strong>
                                        </td>
                                        <td>
                                            <small>{{ $order->created_at->format('d/m/Y') }}</small><br>
                                            <small class="text-muted">{{ $order->created_at->format('H:i:s') }}</small>
                                        </td>
                                        <td>
                                            <span class="text-primary">
                                                {{ number_format($order->usdt_amount, 8) }}
                                            </span>
                                        </td>
                                        <td>
                                            <small>{{ number_format($order->rate) }}</small>
                                        </td>
                                        <td>
                                            <strong class="text-success">
                                                {{ number_format($order->vnd_amount) }}
                                            </strong>
                                        </td>
                                        <td>
                                            <span class="badge bg-info">{{ $order->network }}</span>
                                        </td>
                                        <td>
                                            {!! $order->status_badge !!}
                                        </td>
                                        <td>
                                            <a href="{{ route('user.sell.show', $order->id) }}" 
                                               class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        @if($sellOrders->hasPages())
                        <div class="d-flex justify-content-center">
                            {{ $sellOrders->links() }}
                        </div>
                        @endif

                        @else
                        <div class="text-center py-5">
                            <div class="empty-state">
                                <i class="fas fa-exchange-alt fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">Chưa có đơn bán nào</h5>
                                <p class="text-muted">Bạn chưa tạo đơn bán USDT nào. Hãy tạo đơn đầu tiên!</p>
                                <a href="{{ route('user.sell.create') }}" class="btn btn-primary">
                                    <i class="fas fa-plus me-2"></i>Tạo đơn bán
                                </a>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.empty-state {
    padding: 2rem;
}

.table th {
    border-top: none;
    font-weight: 600;
    color: #6c757d;
    font-size: 0.875rem;
}

.table td {
    vertical-align: middle;
}

.badge {
    font-size: 0.75rem;
}

@media (max-width: 768px) {
    .table-responsive {
        font-size: 0.875rem;
    }
    
    .btn-sm {
        padding: 0.25rem 0.5rem;
        font-size: 0.75rem;
    }
}
</style>
@endpush
