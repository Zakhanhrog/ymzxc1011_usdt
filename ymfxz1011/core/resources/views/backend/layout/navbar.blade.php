<nav class="navbar navbar-expand-lg main-navbar">

    <form class="form-inline mr-auto">
        <ul class="navbar-nav mr-3">
            <li class="bars-icon-navbar">
                <a href="#" data-toggle="sidebar" class="nav-link nav-link-lg ">
                    <i data-feather="menu"></i>
                </a>
            </li>
        </ul>
        <div class="search-element">
            <a href="{{ route('home') }}" target="_blank" class="gr-bg-1 text-white text-decoration-none p-2 rounded"><i
                    class="fas fa-globe-africa  mr-2"></i><span
                    class="font-weight-bold">{{ __('Visit Site') }}</span></a>
        </div>
    </form>

    <ul class="navbar-nav navbar-right">

        <li class="dropdown dropdown-list-toggle">
            <a href="#" data-toggle="dropdown" class="nav-link notification-toggle nav-link-lg {{isset($notifications) && $notifications->count() > 0 ? 'beep' : ''}}">
                <i data-feather="user-plus"></i>
            </a>
            <div class="dropdown-menu dropdown-list dropdown-menu-right">
                <div class="dropdown-header">{{ __('User Notifications') }}
                    <div class="float-right">
                        <a href="{{ route('admin.markNotification') }}">{{ __('Mark All As Read') }}</a>
                    </div>
                </div>
                <div class="dropdown-list-content dropdown-list-icons">
                    @if(isset($notifications))
                        @forelse($notifications as $notification)
                            <a href="{{ route('admin.user.details', $notification->data['user_id']) }}" class="dropdown-item dropdown-item-unread">
                                <div class="dropdown-item-icon bg-primary text-white">
                                    <i class="fas fa-user"></i>
                                </div>
                                <div class="dropdown-item-desc">
                                    {{ __('New User Registration') }}: {{ $notification->data['username'] }}
                                    <div class="time text-primary">{{ $notification->created_at->diffForHumans() }}</div>
                                </div>
                            </a>
                        @empty
                            <p class="text-center">{{ __('No new user notifications') }}</p>
                        @endforelse
                    @else
                        <p class="text-center">{{ __('No new user notifications') }}</p>
                    @endif
                </div>
            </div>
        </li>

        @if(isset($sellOrderNotifications))
            <li class="dropdown dropdown-list-toggle">
                <a href="#" data-toggle="dropdown" class="nav-link notification-toggle nav-link-lg {{$sellOrderNotifications->count() > 0 ? 'beep' : ''}}">
                    <i data-feather="shopping-cart"></i>
                </a>
                <div class="dropdown-menu dropdown-list dropdown-menu-right">
                    <div class="dropdown-header">{{ __('Sell Order Notifications') }}</div>
                    <div class="dropdown-list-content dropdown-list-icons">
                        @forelse($sellOrderNotifications as $notification)
                            <a href="{{ route('admin.sell-orders.show', $notification->data['sell_order_id']) }}" class="dropdown-item dropdown-item-unread">
                                <div class="dropdown-item-icon bg-success text-white">
                                    <i class="fas fa-coins"></i>
                                </div>
                                <div class="dropdown-item-desc">
                                    {{ __('New Sell Order') }}: {{ $notification->data['usdt_amount'] }} USDT
                                    <div class="time text-primary">{{ $notification->created_at->diffForHumans() }}</div>
                                </div>
                            </a>
                        @empty
                            <p class="text-center">{{ __('No new sell order notifications') }}</p>
                        @endforelse
                    </div>
                </div>
            </li>
        @endif

        <li class="mx-1 my-auto nav-item dropdown no-arrow">
            <select name="" id="" class="form-control selectric changeLang">
                @foreach ($language_top as $top)
                    <option value="{{ $top->short_code }}"
                        {{ session('locale') == $top->short_code ? 'selected' : '' }}>
                        {{ __(ucwords($top->name)) }}
                    </option>
                @endforeach
            </select>
        </li>

        <li class="dropdown"><a href="#" data-toggle="dropdown"
                                class="nav-link dropdown-toggle nav-link-lg nav-link-user">
                <div class="d-lg-inline-block text-capitalize">{{ __('Hi') }},
                    {{ auth()->guard('admin')->user()->username }}</div>
            </a>
            <div class="dropdown-menu dropdown-menu-right">
                <a href="{{ route('admin.profile') }}" class="dropdown-item has-icon">
                    <i class="far fa-user"></i> {{ __('Profile') }}
                </a>
                <a href="{{ route('admin.logout') }}" class="dropdown-item has-icon text-danger">
                    <i class="fas fa-sign-out-alt"></i> {{ __('Logout') }}
                </a>
            </div>
        </li>
    </ul>
</nav>

