<header class="navbar navbar-expand navbar-light ra-topbar mb-4 static-top">
    <button id="sidebarToggleTop" class="btn btn-light border d-md-none mr-2" type="button" style="min-width: 42px; min-height: 42px; padding: 0; display: inline-flex; align-items: center; justify-content: center; border-radius: 8px;" aria-label="Buka atau tutup menu navigasi">
        <i class="fas fa-bars" aria-hidden="true"></i>
    </button>

    <div class="min-w-0 mr-2">
        <div class="ra-topbar-title text-truncate">@yield('title', 'Dashboard Admin')</div>
        <div class="ra-topbar-sub d-none d-sm-block">Sistem Informasi RA Al Futuh</div>
    </div>

    <ul class="navbar-nav ml-auto align-items-center">
        <li class="nav-item dropdown">
            <a class="ra-user-btn dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <span class="ra-avatar-initial" aria-hidden="true">{{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}</span>
                <span class="d-none d-md-inline text-truncate" style="max-width: 150px;">{{ Auth::user()->name ?? 'User' }}</span>
            </a>
            <div class="dropdown-menu dropdown-menu-right border rounded p-2" aria-labelledby="userDropdown" style="border-color: #e2e8f0 !important; box-shadow: 0 8px 24px -6px rgba(15, 23, 42, 0.12); min-width: 210px;">
                <div class="px-3 py-2 border-bottom mb-1">
                    <div class="font-weight-bold text-dark small text-truncate">{{ Auth::user()->name ?? 'User' }}</div>
                    <div class="text-muted" style="font-size: 0.74rem;">{{ Auth::user()->email ?? '' }}</div>
                </div>
                <a class="dropdown-item rounded small py-2" href="{{ route('admin.portal') }}">
                    <i class="fas fa-exchange-alt fa-sm fa-fw mr-2" style="color: #1b6e42;" aria-hidden="true"></i>
                    Pilih Jenjang (TAUD / RA / Academy)
                </a>
                <a class="dropdown-item rounded small py-2" href="{{ route('ra.home') }}" target="_blank" rel="noopener noreferrer">
                    <i class="fas fa-globe fa-sm fa-fw mr-2 text-muted" aria-hidden="true"></i>
                    Lihat Landing RA
                </a>
                <div class="dropdown-divider my-1"></div>
                <button type="button" class="dropdown-item rounded small py-2 text-danger" data-toggle="modal" data-target="#logoutModal">
                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2" aria-hidden="true"></i>
                    Keluar
                </button>
            </div>
        </li>
    </ul>
</header>

<div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="logoutModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0" style="border-radius: 12px;">
            <div class="modal-header border-bottom">
                <h5 class="modal-title font-weight-bold" id="logoutModalTitle">Konfirmasi Keluar</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Tutup">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body small text-muted">
                Pilih <strong>Keluar</strong> jika Anda ingin mengakhiri sesi admin saat ini.
            </div>
            <div class="modal-footer border-top">
                <button class="btn btn-light border btn-sm px-3" type="button" data-dismiss="modal" style="min-height: 38px;">Batal</button>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm px-4 font-weight-bold" style="min-height: 38px;">Keluar</button>
                </form>
            </div>
        </div>
    </div>
</div>
