<div class="topbar">
    <div class="d-flex align-items-center gap-3">
        <h6 class="mb-0 fw-semibold text-dark">@yield('page-title', 'Dashboard')</h6>
    </div>
    <div class="d-flex align-items-center gap-3">
        <span class="badge" style="background:#e8f0fe;color:#1e3a5f;font-size:12px;padding:6px 12px;">
            {{ ucfirst(auth()->user()->role) }}
        </span>
        <div class="dropdown">
            <button class="btn btn-light btn-sm dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-person-circle"></i>
                {{ auth()->user()->name }}
            </button>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('user.dashboard') }}"><i class="bi bi-house me-2"></i>Dashboard</a></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">
                            <i class="bi bi-box-arrow-right me-2"></i>Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</div>
