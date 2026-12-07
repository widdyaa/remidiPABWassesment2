<nav class="navbar navbar-expand-lg bg-body-tertiary border-bottom">
    <div class="container">
        <a class="navbar-brand fw-bold text-success" href="{{ url('/dashboard') }}">AgriSense</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuUtama">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuUtama">
            @auth
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('dashboard') ? 'active fw-semibold' : '' }}"
                            href="{{ route('dashboard') }}">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('sensor*') ? 'active fw-semibold' : '' }}"
                            href="{{ route('sensors.index') }}">
                            @if (auth()->user()->role === 'admin')
                                Kelola Sensor
                            @else
                                Daftar Sensor
                            @endif
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('laporan*') ? 'active fw-semibold' : '' }}"
                            href="{{ route('laporan.index') }}">
                            @if (auth()->user()->role === 'admin')
                                Semua Laporan
                            @else
                                Laporan Saya
                            @endif
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('profile') ? 'active fw-semibold' : '' }}"
                            href="{{ route('profile') }}">Profile</a>
                    </li>
                </ul>
            @else
                <div class="me-auto"></div>
            @endauth

            <div class="d-flex align-items-center gap-2">
                <button type="button" id="btnTema" class="btn btn-sm btn-outline-secondary">🌙 Gelap</button>

                @auth
                    <span class="small text-muted d-none d-lg-inline">
                        {{ auth()->user()->name }} ({{ auth()->user()->role }})
                    </span>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-danger">Logout</button>
                    </form>
                @endauth
            </div>
        </div>
    </div>
</nav>