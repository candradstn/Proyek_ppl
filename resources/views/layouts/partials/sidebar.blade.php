@php
    $role = session('user_role');
@endphp

<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <div class="sidebar-brand">
        <a href="{{ url('/') }}" class="brand-link">
            <span class="brand-text fw-light">Reservasi Hotel</span>
        </a>
    </div>

    <div class="sidebar-wrapper">
        <nav class="mt-2" aria-label="Menu utama">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview">
                @if ($role === 'resepsionis')
                    <li class="nav-header">FRONT OFFICE</li>
                    <li class="nav-item">
                        <a href="{{ route('dashboard') }}"
                           class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-speedometer"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('tamu.index') }}"
                        class="nav-link {{ request()->is('tamu*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-people"></i>
                            <p>Tamu</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('tipe-kamar.index') }}"
                        class="nav-link {{ request()->is('tipe-kamar*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-door-open"></i>
                            <p>Tipe Kamar</p>
                        </a>
                    </li>
                                    <li class="nav-item">
                    <a href="{{ route('kamar.index') }}"
                    class="nav-link {{ request()->is('kamar*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-door-open"></i>
                        <p>Kamar</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('metode-pembayaran.index') }}"
                    class="nav-link {{ request()->is('metode-pembayaran*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-credit-card"></i>
                        <p>Metode Pembayaran</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('folio.index') }}"
                    class="nav-link {{ request()->is('folios*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-receipt"></i>
                        <p>Folio dan Check-Out</p>
                    </a>
                </li>
                @endif
                @if ($role === 'housekeeper')
                    <li class="nav-header">HOUSEKEEPING</li>
                    <li class="nav-item">
                        <a href="{{ route('cleaning.index') }}"
                        class="nav-link {{ request()->is('cleaning*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-stars"></i>
                            <p>Kamar Perlu Dibersihkan</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('cleaning.inspection') }}"
                        class="nav-link {{ request()->is('cleaning/inspection*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-clipboard-check"></i>
                            <p>Inspeksi Check-Out</p>
                        </a>
                    </li>
                @endif
                @if ($role === 'tamu')
                    <li class="nav-item">
                        <a href="{{ route('booking.index') }}"
                           class="nav-link {{ request()->is('booking*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-calendar-check"></i>
                            <p>Reservasi Saya</p>
                        </a>
                    </li>
                @endif
            </ul>
        </nav>
    </div>
</aside>
