<nav class="ra-sidebar-nav" aria-label="Menu Admin RA Al Futuh">
<ul class="navbar-nav sidebar ra-sidebar accordion" id="accordionSidebar">
    <div class="sidebar-brand d-flex align-items-center">
        <a class="d-flex align-items-center text-decoration-none min-w-0" href="{{ route('dashboard') }}">
            <img src="{{ asset('img/logo_ra.png') }}" alt="Logo RA Al Futuh" width="40" height="40" class="sidebar-brand-logo">
            <div class="sidebar-brand-text">
                <span class="brand-name">RA Al Futuh</span>
                <span class="brand-role">Panel Admin</span>
            </div>
        </a>
        <button type="button" id="raSidebarCloseMobile" class="btn btn-light border d-md-none ml-auto" style="min-width: 38px; min-height: 38px; padding: 0; display: inline-flex; align-items: center; justify-content: center; border-radius: 8px;" aria-label="Tutup menu navigasi">
            <i class="fas fa-times text-muted" aria-hidden="true"></i>
        </button>
    </div>

    @hasanyrole('Orang Tua')
    <div class="sidebar-heading mt-2">Wali Murid</div>
    <li class="nav-item {{ request()->routeIs('wali.dashboard') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('wali.dashboard') }}">
            <i class="fas fa-fw fa-home" aria-hidden="true"></i>
            <span>Dashboard</span>
        </a>
    </li>
    <li class="nav-item {{ request()->routeIs('ortu.parenting.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('ortu.parenting.index') }}">
            <i class="fas fa-fw fa-book" aria-hidden="true"></i>
            <span>Ruang Edukasi Ortu</span>
        </a>
    </li>
    @endhasanyrole

    @hasanyrole('Komite')
    <div class="sidebar-heading mt-2">Komite</div>
    <li class="nav-item {{ request()->routeIs('keuangan-komite.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('keuangan-komite.index') }}">
            <i class="fas fa-fw fa-hand-holding-usd" aria-hidden="true"></i>
            <span>Keuangan Komite</span>
        </a>
    </li>
    @endhasanyrole

    @hasanyrole('Super Admin|Kepala Sekolah|Guru')
    <div class="sidebar-heading mt-2">Utama</div>
    <li class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('dashboard') }}">
            <i class="fas fa-fw fa-chart-pie" aria-hidden="true"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <hr class="sidebar-divider">
    <div class="sidebar-heading">Data &amp; Akademik</div>

    <li class="nav-item {{ request()->routeIs('tahun-ajaran.*', 'kelas.*', 'guru.*', 'siswa.*', 'master.alumni.*', 'alumni.*') ? 'active' : '' }}">
        <a class="nav-link {{ request()->routeIs('tahun-ajaran.*', 'kelas.*', 'guru.*', 'siswa.*', 'master.alumni.*', 'alumni.*') ? '' : 'collapsed' }}"
           href="#" data-toggle="collapse" data-target="#collapseMaster"
           aria-expanded="{{ request()->routeIs('tahun-ajaran.*', 'kelas.*', 'guru.*', 'siswa.*', 'master.alumni.*', 'alumni.*') ? 'true' : 'false' }}"
           aria-controls="collapseMaster">
            <i class="fas fa-fw fa-folder" aria-hidden="true"></i>
            <span>Data Master</span>
        </a>
        <div id="collapseMaster" class="collapse {{ request()->routeIs('tahun-ajaran.*', 'kelas.*', 'guru.*', 'siswa.*', 'master.alumni.*', 'alumni.*') ? 'show' : '' }}" data-parent="#accordionSidebar">
            <div class="collapse-inner">
                <a class="collapse-item {{ request()->routeIs('tahun-ajaran.*') ? 'active' : '' }}" href="{{ route('tahun-ajaran.index') }}">Tahun Ajaran</a>
                <a class="collapse-item {{ request()->routeIs('kelas.*') ? 'active' : '' }}" href="{{ route('kelas.index') }}">Data Kelas</a>
                <a class="collapse-item {{ request()->routeIs('guru.*') ? 'active' : '' }}" href="{{ route('guru.index') }}">Data Guru (GTK)</a>
                <a class="collapse-item {{ request()->routeIs('siswa.*') ? 'active' : '' }}" href="{{ route('siswa.index') }}">Data Siswa</a>
                <a class="collapse-item {{ request()->routeIs('master.alumni.*', 'alumni.*') ? 'active' : '' }}" href="{{ route('master.alumni.index') }}">Data Alumni</a>
            </div>
        </div>
    </li>

    <li class="nav-item {{ request()->routeIs('master.akademik.*', 'master.absensi.*', 'master.kenaikan-kelas.*', 'akademik.*', 'absensi.*', 'kenaikan-kelas.*') ? 'active' : '' }}">
        <a class="nav-link {{ request()->routeIs('master.akademik.*', 'master.absensi.*', 'master.kenaikan-kelas.*', 'akademik.*', 'absensi.*', 'kenaikan-kelas.*') ? '' : 'collapsed' }}"
           href="#" data-toggle="collapse" data-target="#collapseAkademik"
           aria-expanded="{{ request()->routeIs('master.akademik.*', 'master.absensi.*', 'master.kenaikan-kelas.*', 'akademik.*', 'absensi.*', 'kenaikan-kelas.*') ? 'true' : 'false' }}"
           aria-controls="collapseAkademik">
            <i class="fas fa-fw fa-book-open" aria-hidden="true"></i>
            <span>Akademik</span>
        </a>
        <div id="collapseAkademik" class="collapse {{ request()->routeIs('master.akademik.*', 'master.absensi.*', 'master.kenaikan-kelas.*', 'akademik.*', 'absensi.*', 'kenaikan-kelas.*') ? 'show' : '' }}" data-parent="#accordionSidebar">
            <div class="collapse-inner">
                <a class="collapse-item {{ request()->routeIs('master.akademik.*', 'akademik.*') ? 'active' : '' }}" href="{{ route('master.akademik.index') }}">Data Akademik</a>
                <a class="collapse-item {{ request()->routeIs('master.absensi.*', 'absensi.*') ? 'active' : '' }}" href="{{ route('master.absensi.index') }}">Absensi Siswa</a>
                <a class="collapse-item {{ request()->routeIs('master.kenaikan-kelas.*', 'kenaikan-kelas.*') ? 'active' : '' }}" href="{{ route('master.kenaikan-kelas.index') }}">Kenaikan Kelas</a>
            </div>
        </div>
    </li>

    <li class="nav-item {{ request()->routeIs('erapor.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('erapor.index') }}">
            <i class="fas fa-fw fa-award" aria-hidden="true"></i>
            <span>E-Rapor</span>
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('absensi_guru.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('absensi_guru.index') }}">
            <i class="fas fa-fw fa-user-check" aria-hidden="true"></i>
            <span>Absensi Guru</span>
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('ppdb.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('ppdb.index') }}">
            <i class="fas fa-fw fa-user-plus" aria-hidden="true"></i>
            <span>PPDB</span>
        </a>
    </li>

    <hr class="sidebar-divider">
    <div class="sidebar-heading">Operasional</div>

    <li class="nav-item {{ request()->routeIs('keuangan.kategori.*', 'keuangan.transaksi.*', 'kategori.*', 'transaksi.*') ? 'active' : '' }}">
        <a class="nav-link {{ request()->routeIs('keuangan.kategori.*', 'keuangan.transaksi.*', 'kategori.*', 'transaksi.*') ? '' : 'collapsed' }}"
           href="#" data-toggle="collapse" data-target="#collapseKeuangan"
           aria-expanded="{{ request()->routeIs('keuangan.kategori.*', 'keuangan.transaksi.*', 'kategori.*', 'transaksi.*') ? 'true' : 'false' }}"
           aria-controls="collapseKeuangan">
            <i class="fas fa-fw fa-wallet" aria-hidden="true"></i>
            <span>Keuangan</span>
        </a>
        <div id="collapseKeuangan" class="collapse {{ request()->routeIs('keuangan.kategori.*', 'keuangan.transaksi.*', 'kategori.*', 'transaksi.*') ? 'show' : '' }}" data-parent="#accordionSidebar">
            <div class="collapse-inner">
                <a class="collapse-item {{ request()->routeIs('keuangan.kategori.*', 'kategori.*') ? 'active' : '' }}" href="{{ route('keuangan.kategori.index') }}">Kategori Transaksi</a>
                <a class="collapse-item {{ request()->routeIs('keuangan.transaksi.*', 'transaksi.*') ? 'active' : '' }}" href="{{ route('keuangan.transaksi.index') }}">Buku Kas &amp; SPP</a>
            </div>
        </div>
    </li>

    <li class="nav-item {{ request()->routeIs('keuangan-komite.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('keuangan-komite.index') }}">
            <i class="fas fa-fw fa-hand-holding-usd" aria-hidden="true"></i>
            <span>Keuangan Komite</span>
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('inventaris.*') ? 'active' : '' }}">
        <a class="nav-link {{ request()->routeIs('inventaris.*') ? '' : 'collapsed' }}"
           href="#" data-toggle="collapse" data-target="#collapseInventaris"
           aria-expanded="{{ request()->routeIs('inventaris.*') ? 'true' : 'false' }}"
           aria-controls="collapseInventaris">
            <i class="fas fa-fw fa-boxes" aria-hidden="true"></i>
            <span>Inventaris</span>
        </a>
        <div id="collapseInventaris" class="collapse {{ request()->routeIs('inventaris.*') ? 'show' : '' }}" data-parent="#accordionSidebar">
            <div class="collapse-inner">
                <a class="collapse-item {{ request()->routeIs('inventaris.kategori_barang.*') ? 'active' : '' }}" href="{{ route('inventaris.kategori_barang.index') }}">Kategori Barang</a>
                <a class="collapse-item {{ request()->routeIs('inventaris.ruangan.*') ? 'active' : '' }}" href="{{ route('inventaris.ruangan.index') }}">Ruangan</a>
                <a class="collapse-item {{ request()->routeIs('inventaris.pencatatan.*') ? 'active' : '' }}" href="{{ route('inventaris.pencatatan.index') }}">Pendataan</a>
                <a class="collapse-item {{ request()->routeIs('inventaris.peminjaman.*') ? 'active' : '' }}" href="{{ route('inventaris.peminjaman.index') }}">Peminjaman</a>
            </div>
        </div>
    </li>

    <li class="nav-item {{ request()->routeIs('surat-masuk.*', 'surat-keluar.*') ? 'active' : '' }}">
        <a class="nav-link {{ request()->routeIs('surat-masuk.*', 'surat-keluar.*') ? '' : 'collapsed' }}"
           href="#" data-toggle="collapse" data-target="#collapsePersuratan"
           aria-expanded="{{ request()->routeIs('surat-masuk.*', 'surat-keluar.*') ? 'true' : 'false' }}"
           aria-controls="collapsePersuratan">
            <i class="fas fa-fw fa-envelope-open-text" aria-hidden="true"></i>
            <span>Persuratan</span>
        </a>
        <div id="collapsePersuratan" class="collapse {{ request()->routeIs('surat-masuk.*', 'surat-keluar.*') ? 'show' : '' }}" data-parent="#accordionSidebar">
            <div class="collapse-inner">
                <a class="collapse-item {{ request()->routeIs('surat-masuk.*') ? 'active' : '' }}" href="{{ route('surat-masuk.index') }}">Surat Masuk</a>
                <a class="collapse-item {{ request()->routeIs('surat-keluar.*') ? 'active' : '' }}" href="{{ route('surat-keluar.index') }}">Surat Keluar</a>
            </div>
        </div>
    </li>

    <li class="nav-item {{ request()->routeIs('berita.*', 'admin.parenting.*') ? 'active' : '' }}">
        <a class="nav-link {{ request()->routeIs('berita.*', 'admin.parenting.*') ? '' : 'collapsed' }}"
           href="#" data-toggle="collapse" data-target="#collapseKonten"
           aria-expanded="{{ request()->routeIs('berita.*', 'admin.parenting.*') ? 'true' : 'false' }}"
           aria-controls="collapseKonten">
            <i class="fas fa-fw fa-newspaper" aria-hidden="true"></i>
            <span>Kelola Konten</span>
        </a>
        <div id="collapseKonten" class="collapse {{ request()->routeIs('berita.*', 'admin.parenting.*') ? 'show' : '' }}" data-parent="#accordionSidebar">
            <div class="collapse-inner">
                <a class="collapse-item {{ request()->routeIs('berita.*') ? 'active' : '' }}" href="{{ route('berita.index') }}">Berita Publik</a>
                <a class="collapse-item {{ request()->routeIs('admin.parenting.*') ? 'active' : '' }}" href="{{ route('admin.parenting.index') }}">Ruang Edukasi Ortu</a>
            </div>
        </div>
    </li>

    <hr class="sidebar-divider">
    <div class="sidebar-heading">Pintasan</div>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('ra.home') }}" target="_blank" rel="noopener noreferrer">
            <i class="fas fa-fw fa-globe" aria-hidden="true"></i>
            <span>Lihat Web RA</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.portal') }}">
            <i class="fas fa-fw fa-exchange-alt" aria-hidden="true"></i>
            <span>Pilih Jenjang</span>
        </a>
    </li>
    @endhasanyrole

    <hr class="sidebar-divider d-none d-md-block">

    <div class="text-center d-none d-md-inline py-2">
        <button class="rounded-circle border-0" id="sidebarToggle" type="button" aria-label="Ciutkan atau perluas sidebar"></button>
    </div>
</ul>
</nav>
