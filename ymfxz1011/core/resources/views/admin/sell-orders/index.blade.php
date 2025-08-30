@extends('backend.layout.master')

@section('content')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>{{ __($pageTitle) }}</h1>
            </div>

            <!-- Statistics Cards -->
            <div class="row">
                <div class="custom-xxxl-3 custom-xxl-4 col-md-6 col-sm-6 col-12 mb-4">
                    <div class="card-stat gr-bg-1">
                        <div class="icon">
                            <i class="fas fa-list-alt"></i>
                        </div>
                        <div class="content">
                            <p class="caption">{{ __('Tổng đơn') }}</p>
                            <h4 class="card-stat-amount">{{ $stats['total'] }}</h4>
                        </div>
                    </div>
                </div>
                <div class="custom-xxxl-3 custom-xxl-4 col-md-6 col-sm-6 col-12 mb-4">
                    <div class="card-stat gr-bg-4">
                        <div class="icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="content">
                            <p class="caption">{{ __('Chờ duyệt') }}</p>
                            <h4 class="card-stat-amount">{{ $stats['pending'] }}</h4>
                        </div>
                    </div>
                </div>
                <div class="custom-xxxl-3 custom-xxl-4 col-md-6 col-sm-6 col-12 mb-4">
                    <div class="card-stat gr-bg-3">
                        <div class="icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="content">
                            <p class="caption">{{ __('Đã duyệt') }}</p>
                            <h4 class="card-stat-amount">{{ $stats['approved'] }}</h4>
                        </div>
                    </div>
                </div>
                <div class="custom-xxxl-3 custom-xxl-4 col-md-6 col-sm-6 col-12 mb-4">
                    <div class="card-stat gr-bg-2">
                        <div class="icon">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                        <div class="content">
                            <p class="caption">{{ __('Tổng VND') }}</p>
                            <h4 class="card-stat-amount">{{ number_format($stats['total_amount']) }}</h4>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Orders Table -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                    <tr>
                                        <th>{{ __('Mã đơn') }}</th>
                                        <th>{{ __('User') }}</th>
                                        <th>{{ __('Thương nhân') }}</th>
                                        <th>{{ __('USDT') }}</th>
                                        <th>{{ __('VND') }}</th>
                                        <th>{{ __('Ngày tạo') }}</th>
                                        <th>{{ __('Trạng thái') }}</th>
                                        <th>{{ __('Hành động') }}</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @forelse($sellOrders as $order)
                                        <tr>
                                            <td><strong>{{ $order->order_number }}</strong></td>
                                            <td>{{ $order->user->username }}</td>
                                            <td>{{ $order->merchant->username ?? 'N/A' }}</td>
                                            <td class="text-primary">{{ number_format($order->usdt_amount, 4) }}</td>
                                            <td class="text-success fw-bold">{{ number_format($order->vnd_amount, 0) }}</td>
                                            <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                            <td>{!! $order->status_badge !!}</td>
                                            <td>
                                                <a href="{{ route('admin.sell-orders.show', $order->id) }}" class="btn btn-sm btn-outline-primary" title="Xem chi tiết"><i class="fas fa-eye"></i></a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center">{{ __('Không có đơn bán nào') }}</td>
                                        </tr>
                                    @endforelse
                                    </tbody>
                                </table>
                            </div>
                            @if($sellOrders->hasPages())
                                <div class="card-footer">
                                    {{ $sellOrders->links('backend.partial.paginate') }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
