@php
    $role = strtolower(trim(session('user_role', '')));
@endphp

<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <div class="sidebar-brand bg-white">
        <a href="{{ url('/') }}" class="brand-link">
            <img src="{{ asset('images/hotel-california.png') }}"
                 alt="Hotel California"
                 style="height: 36px; width: auto;">
        </a>
    </div>

    <div class="sidebar-wrapper">
        <nav class="mt-2" aria-label="Menu utama">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview">

                {{-- ================= ADMIN ================= --}}
                @if ($role === 'admin')
                    <li class="nav-header">UTAMA</li>
                    <li class="nav-item">
                        <a href="{{ route('dashboard') }}"
                           class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-speedometer"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-header">MASTER DATA</li>
                    <li class="nav-item">
                        <a href="{{ route('tipe-kamar.index') }}"
                           class="nav-link {{ request()->is('tipe-kamar*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-tags"></i>
                            <p>Tipe Kamar</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('kamar.index') }}"
                           class="nav-link {{ request()->is('kamar*') && !request()->is('kamar/*/detail') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-door-open"></i>
                            <p>Kamar</p>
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
                        <a href="{{ route('metode-pembayaran.index') }}"
                           class="nav-link {{ request()->is('metode-pembayaran*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-credit-card"></i>
                            <p>Metode Pembayaran</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('channel-reservasi.index') }}"
                           class="nav-link {{ request()->is('channel-reservasi*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-diagram-3"></i>
                            <p>Channel Reservasi</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('jenis-denda.index') }}"
                           class="nav-link {{ request()->is('jenis-denda*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-exclamation-circle"></i>
                            <p>Jenis Denda</p>
                        </a>
                    </li>
                @endif

                {{-- ================= RESEPSIONIS ================= --}}
                @if ($role === 'resepsionis')
                    <li class="nav-header">FRONT OFFICE</li>
                    <li class="nav-item">
                        <a href="{{ route('reservasi.index') }}"
                           class="nav-link {{ request()->is('reservasi*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-calendar-check"></i>
                            <p>Reservasi & Walk-In</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('check-in.index') }}"
                           class="nav-link {{ request()->is('check-in*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-box-arrow-in-right"></i>
                            <p>Check-In</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('folio.index') }}"
                           class="nav-link {{ request()->is('folios*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-receipt"></i>
                            <p>Folio dan Check-Out</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('tamu.index') }}"
                           class="nav-link {{ request()->is('tamu*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-people"></i>
                            <p>Data Tamu</p>
                        </a>
                    </li>

                    <li class="nav-header">DATA & MONITORING</li>
                    <li class="nav-item">
                        <a href="{{ route('dashboard') }}"
                           class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-speedometer"></i>
                            <p>Dashboard</p>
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
                        <a href="{{ route('tipe-kamar.index') }}"
                           class="nav-link {{ request()->is('tipe-kamar*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-tags"></i>
                            <p>Tipe Kamar</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('metode-pembayaran.index') }}"
                           class="nav-link {{ request()->is('metode-pembayaran*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-credit-card"></i>
                            <p>Metode Pembayaran</p>
                        </a>
                    </li>
                @endif

                {{-- ================= HOUSEKEEPER ================= --}}
                @if ($role === 'housekeeper')
                    <li class="nav-header">HOUSEKEEPING</li>
                    <li class="nav-item">
                        <a href="{{ route('cleaning.index') }}"
                           class="nav-link {{ request()->is('cleaning') || (request()->is('cleaning*') && !request()->is('cleaning/inspection*')) ? 'active' : '' }}">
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

                {{-- ================= TAMU ================= --}}
                @if ($role === 'tamu')
                    <li class="nav-header">LAYANAN TAMU</li>
                    @if (\Illuminate\Support\Facades\Route::has('katalog'))
                        <li class="nav-item">
                            <a href="{{ route('katalog') }}"
                               class="nav-link {{ request()->routeIs('katalog') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-building"></i>
                                <p>Katalog Kamar</p>
                            </a>
                        </li>
                    @endif
                    <li class="nav-item">
                        <a href="{{ route('booking.index') }}"
                           class="nav-link {{ request()->is('booking*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-calendar-plus"></i>
                            <p>Booking Kamar</p>
                        </a>
                    </li>
                    @if (\Illuminate\Support\Facades\Route::has('reservasi.saya'))
                        <li class="nav-item">
                            <a href="{{ route('reservasi.saya') }}"
                               class="nav-link {{ request()->is('reservasi-saya*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-clock-history"></i>
                                <p>Reservasi Saya</p>
                            </a>
                        </li>
                    @endif
                @endif

            </ul>
        </nav>
    </div>
</aside>
