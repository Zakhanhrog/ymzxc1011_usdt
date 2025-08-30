@extends('backend.layout.master')


@section('content')
    <div class="main-content">
        <section class="section">

            <div class="section-header pl-0">
                <h1 class="pl-0">{{ __($pageTitle) }}</h1>
            </div>

            <div class="row">
                <div class="col-12">
                    <h6 class="my-3"><i data-feather="user"></i> Thống kê người dùng</h6>
                    <hr>
                </div>
                <div class="custom-xxxl-4 custom-xxl-4 col-md-4 col-sm-6 col-12 mb-4">
                    <div class="card-stat gr-bg-4">
                        <div class="icon">
                            <i class="far fa-user"></i>
                        </div>
                        <div class="content">
                            <p class="caption">{{ __('Tổng số người dùng') }}</p>
                            <h4 class="card-stat-amount">{{ $totalUser }}</h4>
                        </div>
                    </div>
                </div>

                <div class="custom-xxxl-4 custom-xxl-4 col-md-4 col-sm-6 col-12 mb-4">
                    <div class="card-stat gr-bg-3">
                        <div class="icon">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <div class="content">
                            <p class="caption">{{ __('Người dùng hoạt động') }}</p>
                            <h4 class="card-stat-amount">{{ $activeUser }}</h4>
                        </div>
                    </div>
                </div>
                <div class="custom-xxxl-4 custom-xxl-4 col-md-4 col-sm-6 col-12 mb-4">
                    <div class="card-stat gr-bg-2">
                        <div class="icon">
                            <i class="fas fa-user-times"></i>
                        </div>
                        <div class="content">
                            <p class="caption">{{ __('Người dùng bị khóa') }}</p>
                            <h4 class="card-stat-amount">{{ $deActiveUser }}</h4>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12  col-lg-12 col-12 all-users-table">
                    <div class="card-header">
                        <h5>{{ __('Người dùng mới nhất') }}</h5>
                    </div>
                    <div class="card">
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table id="example" class="table">
                                    <thead>
                                        <tr>
                                            <th>{{ __('Sl') }}</th>
                                            <th>{{ __('User Name') }}</th>
                                            <th>{{ __('Email') }}</th>
                                            <th>{{ __('Status') }}</th>
                                            <th>{{ __('Action') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($users as $key => $user)
                                            <tr>
                                                <td>{{ $key + $users->firstItem() }}</td>
                                                <td>{{ $user->username }}</td>
                                                <td>{{ $user->email }}</td>
                                                <td>
                                                    @if ($user->status)
                                                        <span class='badge badge-success'>{{ __('Active') }}</span>
                                                    @else
                                                        <span class='badge badge-danger'>{{ __('Inactive') }}</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <a href="{{ route('admin.user.details', $user) }}"
                                                        class="btn btn-md btn-primary"><i class="fa fa-pen"></i></a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center">{{ __('No users found') }}</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        @if ($users->hasPages())
                            <div class="card-footer">
                                {{ $users->links('backend.partial.paginate') }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@push('script')
    <script>
        'use strict'
        var copyButton = document.querySelector('.copy');
        if(copyButton) {
            var copyInput = document.querySelector('.copy-text');
            copyButton.addEventListener('click', function(e) {
                e.preventDefault();
                var text = copyInput.select();
                document.execCommand('copy');
                notifyMsg('Copied SuccessFully!', 'success')
            });
            copyInput.addEventListener('click', function() {
                this.select();
            });
        }
    </script>
@endpush
