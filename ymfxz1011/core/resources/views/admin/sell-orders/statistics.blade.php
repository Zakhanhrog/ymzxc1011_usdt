@extends('admin.layouts.app')
@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Sell Orders Statistics</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-xl-3 col-md-6">
                        <div class="card bg-primary text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h4 class="card-title text-white">{{ $stats['total_orders'] }}</h4>
                                        <p class="card-text">Total Orders</p>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="las la-shopping-cart la-3x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-xl-3 col-md-6">
                        <div class="card bg-warning text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h4 class="card-title text-white">{{ $stats['pending_orders'] }}</h4>
                                        <p class="card-text">Pending Orders</p>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="las la-clock la-3x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-xl-3 col-md-6">
                        <div class="card bg-success text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h4 class="card-title text-white">{{ $stats['approved_orders'] }}</h4>
                                        <p class="card-text">Approved Orders</p>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="las la-check-circle la-3x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-xl-3 col-md-6">
                        <div class="card bg-danger text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h4 class="card-title text-white">{{ $stats['rejected_orders'] }}</h4>
                                        <p class="card-text">Rejected Orders</p>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="las la-times-circle la-3x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row mt-4">
                    <div class="col-xl-6">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title">USDT Volume</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-6">
                                        <div class="text-center">
                                            <h4 class="text-primary">{{ number_format($stats['total_usdt'], 2) }}</h4>
                                            <p class="mb-0">Total USDT</p>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="text-center">
                                            <h4 class="text-success">{{ number_format($stats['approved_usdt'], 2) }}</h4>
                                            <p class="mb-0">Approved USDT</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-xl-6">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title">VND Volume</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-6">
                                        <div class="text-center">
                                            <h4 class="text-primary">{{ number_format($stats['total_vnd'], 0) }}</h4>
                                            <p class="mb-0">Total VND</p>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="text-center">
                                            <h4 class="text-success">{{ number_format($stats['approved_vnd'], 0) }}</h4>
                                            <p class="mb-0">Approved VND</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title">Recent Activity</h5>
                            </div>
                            <div class="card-body">
                                @if($recentOrders->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>Order #</th>
                                                <th>Customer</th>
                                                <th>USDT Amount</th>
                                                <th>VND Amount</th>
                                                <th>Status</th>
                                                <th>Date</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($recentOrders as $order)
                                            <tr>
                                                <td>{{ $order->order_number }}</td>
                                                <td>{{ $order->user->fullname ?? $order->user->username }}</td>
                                                <td>{{ number_format($order->usdt_amount, 2) }} USDT</td>
                                                <td>{{ number_format($order->vnd_amount, 0) }} VND</td>
                                                <td>{!! $order->statusBadge() !!}</td>
                                                <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                                <td>
                                                    <a href="{{ route('admin.sell-orders.show', $order) }}" class="btn btn-sm btn-primary">
                                                        <i class="las la-eye"></i> View
                                                    </a>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                @else
                                <div class="text-center">
                                    <p class="text-muted">No recent orders found.</p>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
