@php
    $user = auth()->user();
    $patient = $user?->role === 'patient' ? $user->patient : null;
    $displayName = $patient?->full_name ?? ($user->name ?? 'User');
    $displayEmail = $patient?->email ?? ($user->email ?? '');
    $photo = $patient?->photo_url ?? $user?->photo_url ?? null;
    $photoUrl = $photo
        ? (\Illuminate\Support\Str::startsWith($photo, ['http://', 'https://', '/storage']) ? $photo : asset(ltrim($photo, '/')))
        : asset('rizz-assets/images/users/user-4.jpg');
@endphp
<div class="topbar d-print-none">
    <div class="container-xxl">
        <nav class="topbar-custom d-flex justify-content-between" id="topbar-custom">
            <ul class="topbar-item list-unstyled d-inline-flex align-items-center mb-0">
                <li>
                    <button class="nav-link mobile-menu-btn nav-icon" id="togglemenu">
                        <i class="iconoir-menu-scale"></i>
                    </button>
                </li>
                <li class="mx-3 welcome-text">
                    <h3 class="mb-0 fw-bold text-truncate">Welcome back, {{ $displayName }}!</h3>
                </li>
            </ul>
            <ul class="topbar-item list-unstyled d-inline-flex align-items-center mb-0">
                <li class="hide-phone app-search">
                    <form role="search" action="#" method="get">
                        <input type="search" name="search" class="form-control top-search mb-0" placeholder="Search here...">
                        <button type="button"><i class="iconoir-search"></i></button>
                    </form>
                </li>
                <li class="dropdown">
                    <a class="nav-link dropdown-toggle arrow-none nav-icon" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                        <img src="{{ asset('rizz-assets/images/flags/us_flag.jpg') }}" alt="" class="thumb-sm rounded-circle">
                    </a>
                    <div class="dropdown-menu">
                        <a class="dropdown-item" href="#"><img src="{{ asset('rizz-assets/images/flags/us_flag.jpg') }}" alt="" height="15" class="me-2">English</a>
                        <a class="dropdown-item" href="#"><img src="{{ asset('rizz-assets/images/flags/spain_flag.jpg') }}" alt="" height="15" class="me-2">Spanish</a>
                        <a class="dropdown-item" href="#"><img src="{{ asset('rizz-assets/images/flags/germany_flag.jpg') }}" alt="" height="15" class="me-2">German</a>
                        <a class="dropdown-item" href="#"><img src="{{ asset('rizz-assets/images/flags/french_flag.jpg') }}" alt="" height="15" class="me-2">French</a>
                    </div>
                </li>
                <li class="topbar-item">
                    <a class="nav-link nav-icon" href="javascript:void(0);" id="light-dark-mode">
                        <i class="icofont-sun dark-mode"></i>
                        <i class="icofont-moon light-mode"></i>
                    </a>
                </li>
@php
    $notifications = $user ? $user->notifications()->latest()->take(5)->get() : collect();
    $unreadCount = $user ? $user->notifications()->whereNull('read_at')->count() : 0;
@endphp
                <li class="dropdown topbar-item">
                    <a class="nav-link dropdown-toggle arrow-none nav-icon" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                        <i class="icofont-bell-alt"></i>
                        @if($unreadCount > 0)
                            <span class="alert-badge"></span>
                        @endif
                    </a>
                    <div class="dropdown-menu stop dropdown-menu-end dropdown-lg py-0">
                        <h5 class="dropdown-item-text m-0 py-3 d-flex justify-content-between align-items-center">
                            Notifications 
                            <span class="badge bg-primary-subtle text-primary badge-pill">{{ $unreadCount }} Unread</span>
                        </h5>
                        <ul class="nav nav-tabs nav-tabs-custom nav-success nav-justified mb-1" role="tablist">
                            <li class="nav-item" role="presentation">
                                <a class="nav-link mx-0 active" data-bs-toggle="tab" href="#All" role="tab" aria-selected="true">
                                    All 
                                </a>
                            </li>
                        </ul>
                        <div class="ms-0" style="max-height:230px;" data-simplebar>
                            <div class="tab-content" id="notification-tabContent">
                                <div class="tab-pane fade show active" id="All" role="tabpanel">
                                    @forelse($notifications as $notification)
                                        <a href="{{ $notification->link ?? '#' }}" class="dropdown-item py-3 notification-item">
                                            <div class="d-flex align-items-center">
                                                <div class="notify">
                                                    <div class="{{ $notification->is_urgent ? 'bg-danger' : 'bg-primary' }} me-3 thumb-md rounded-circle d-flex align-items-center justify-content-center">
                                                        <i class="iconoir-bell text-white"></i>
                                                    </div>
                                                </div>
                                                <div>
                                                    <p class="mb-0 fw-semibold text-dark {{ is_null($notification->read_at) ? 'fw-bold' : '' }}">{{ $notification->title }}</p>
                                                    <small class="text-muted">{{ \Illuminate\Support\Str::limit($notification->body, 40) }}</small>
                                                    <div class="small text-muted mt-1">{{ $notification->created_at->diffForHumans() }}</div>
                                                </div>
                                            </div>
                                        </a>
                                    @empty
                                        <div class="text-center py-4 text-muted">
                                            No notifications found.
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                        <form action="{{ route('notifications.mark-read') }}" method="POST" class="p-2 border-top">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-link w-100 text-center text-primary fw-bold text-decoration-none">Mark all as read</button>
                        </form>
                    </div>
                </li>
                <li class="dropdown topbar-item">
                    <a class="nav-link dropdown-toggle nav-user" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <img src="{{ $photoUrl }}" alt="profile-user" class="thumb-lg rounded-circle">
                            </div>
                            <div class="d-sm-flex d-none ms-2">
                                <div class="flex-grow-1">
                                    <h6 class="fw-semibold fs-14 mb-0">{{ $displayName }}</h6>
                                    <small class="text-muted fw-medium">{{ $displayEmail }}</small>
                                </div>
                                <div class="ms-2 align-self-center">
                                    <i class="iconoir-nav-arrow-down text-muted fs-18"></i>
                                </div>
                            </div>
                        </div>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end">                        
                        <div class="dropdown-item text-center">
                            <span class="mb-2 d-inline-block">
                                <img src="{{ $photoUrl }}" alt="profile" class="thumb-lg rounded-circle">
                            </span>
                            <p class="mb-0 fs-14 fw-semibold">{{ $displayName }}</p>
                            <small class="text-muted">{{ $displayEmail }}</small>
                        </div>
                        <a class="dropdown-item" href="javascript:void(0);"><i class="bi bi-person fs-18 align-text-bottom me-2"></i> Profile</a>
                        <a class="dropdown-item" href="javascript:void(0);"><i class="bi bi-chat-left-text fs-18 align-text-bottom me-2"></i> Messages</a>
                        <a class="dropdown-item" href="javascript:void(0);"><i class="bi bi-gear fs-18 align-text-bottom me-2"></i> Settings</a>
                        <a class="dropdown-item" href="javascript:void(0);"><i class="bi bi-lock fs-18 align-text-bottom me-2"></i> Lock screen</a>
                        <div class="dropdown-divider mb-0"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">
                                <i class="bi bi-box-arrow-right fs-18 align-text-bottom me-2"></i> Logout
                            </button>
                        </form>
                    </div>
                </li>
            </ul>
        </nav>
    </div>
</div>
