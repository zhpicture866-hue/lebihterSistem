@php
    $navProjectTypes = \App\Models\ProjectType::where('is_active', true)
        ->orderBy('name')
        ->get(['id', 'name', 'code']);

    // Transparan hanya di halaman yang punya hero (beranda). Halaman lain langsung putih.
    $navTransparent = request()->is('/');
@endphp

<nav id="navbar"
     class="navbar navbar-expand-lg fixed-top {{ $navTransparent ? 'nav-top' : 'nav-sticky' }}"
     data-transparent="{{ $navTransparent ? '1' : '0' }}">
    <div class="container">

        <a class="navbar-brand" href="/">
            <img src="{{ asset('images/logo-landscape.png') }}" alt="ZH Picture" class="nav-logo" height="48">
        </a>

        {{-- Ikon user + hamburger (mobile) --}}
        <div class="d-flex align-items-center gap-4 ms-auto order-lg-3">
            <a href="#" class="nav-icon d-none d-lg-block" aria-label="Cari"><i class="ti ti-search"></i></a>
            <a href="#" class="nav-icon d-none d-lg-block" aria-label="Keranjang"><i class="ti ti-shopping-bag"></i></a>

            <div class="dropdown">
                <button type="button" class="nav-icon btn border-0 p-0" data-bs-toggle="dropdown"
                        aria-expanded="false" aria-label="Akun">
                    <i class="ti ti-user"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3">
                    @guest
                        <li><a class="dropdown-item py-2" href="{{ route('login') }}"><i class="ti ti-login me-2"></i>Masuk</a></li>
                        <li><a class="dropdown-item py-2" href="{{ route('register') }}"><i class="ti ti-user-plus me-2"></i>Daftar</a></li>
                    @else
                        <li><a class="dropdown-item py-2" href="{{ route('dashboard') }}"><i class="ti ti-layout-dashboard me-2"></i>Dashboard</a></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item py-2"><i class="ti ti-logout me-2"></i>Logout</button>
                            </form>
                        </li>
                    @endguest
                </ul>
            </div>

            <button class="navbar-toggler border-0 px-1" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarCollapse" aria-controls="navbarCollapse"
                    aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>

        {{-- Menu --}}
        <div class="collapse navbar-collapse order-lg-2" id="navbarCollapse">
            <ul class="navbar-nav ms-auto me-lg-4 text-uppercase fw-semibold small">
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="/">Home</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ request()->routeIs('layanan.*') ? 'active' : '' }}"
                       href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Layanan</a>
                    <ul class="dropdown-menu shadow border-0 rounded-3">
                        @forelse ($navProjectTypes as $type)
                            <li><a class="dropdown-item py-2" href="{{ route('layanan.show', $type->code) }}">{{ $type->name }}</a></li>
                        @empty
                            <li><span class="dropdown-item-text text-muted">Belum ada layanan tersedia</span></li>
                        @endforelse
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('artikel.*') ? 'active' : '' }}" href="{{ route('artikel.index') }}">Artikel</a>
                </li>
                {{-- <li class="nav-item">
                    <a class="nav-link" href="{{ route('register') }}">Bergabung</a>
                </li> --}}
                <li class="nav-item">
                    <a class="nav-link" href="#">Tentang Kami</a>
                </li>
            </ul>
        </div>

    </div>
</nav>

<style>
#navbar{
    padding:14px 0;
    background:transparent;
    transition:background-color .3s ease, box-shadow .3s ease, padding .3s ease;
    z-index:1030;
}

/* ===== State: di atas (transparan) ===== */
#navbar .nav-link,
#navbar .nav-icon{ color:#fff; letter-spacing:.4px; transition:color .25s; }
#navbar .nav-link:hover,
#navbar .nav-link.active{ color:rgba(255,255,255,.7); }
#navbar .nav-logo{ filter:brightness(0) invert(1); transition:filter .3s; }
#navbar .navbar-toggler-icon{ filter:invert(1); }
#navbar .navbar-toggler:focus{ box-shadow:none; }

/* ===== State: sudah scroll / halaman biasa / menu mobile terbuka (putih) ===== */
#navbar.nav-sticky,
#navbar.menu-open{
    background:#fff;
    box-shadow:0 4px 24px rgba(0,0,0,.08);
}
#navbar.nav-sticky{ padding:6px 0; }

#navbar.nav-sticky .nav-link,
#navbar.nav-sticky .nav-icon,
#navbar.menu-open .nav-link,
#navbar.menu-open .nav-icon{ color:#111; }

#navbar.nav-sticky .nav-link:hover,
#navbar.nav-sticky .nav-link.active,
#navbar.menu-open .nav-link:hover,
#navbar.menu-open .nav-link.active,
#navbar.nav-sticky .nav-icon:hover,
#navbar.menu-open .nav-icon:hover{ color:var(--bs-primary); }

#navbar.nav-sticky .nav-logo,
#navbar.menu-open .nav-logo{ filter:none; }
#navbar.nav-sticky .navbar-toggler-icon,
#navbar.menu-open .navbar-toggler-icon{ filter:none; }
#navbar.nav-top::before{
    content:""; position:absolute; inset:0; z-index:-1;
    background:linear-gradient(rgba(0,0,0,.45), transparent);
}
.nav-icon{ font-size:24px; line-height:1; text-decoration:none; }
/* Kunci ukuran logo supaya tidak ditimpa CSS Tablar/Tabler */
#navbar .navbar-brand{
    padding:0;
    margin-right:0;
}
#navbar .nav-logo{
    height:48px;
    width:auto;
    max-width:none;
    display:block;
}

/* Menu tidak boleh pecah jadi dua baris */
#navbar .nav-link{
    white-space:nowrap;
}
@media (min-width:992px){
    #navbar .navbar-nav{
        --bs-navbar-nav-link-padding-x: 1.1rem;   /* jarak kiri-kanan antar menu */
    }
    #navbar .nav-link{
        padding-top: .75rem;
        padding-bottom: .75rem;
    }
    #navbar .navbar-collapse{
        padding-left: 1.5rem;                     /* jarak menu dari logo */
    }
}

/* Dropdown Layanan sedikit lebih lega */
#navbar .dropdown-menu{
    padding: .5rem 0;
    min-width: 220px;
}
#navbar .dropdown-item{
    padding: .65rem 1.4rem;
}
@media (max-width:991.98px){
    #navbar .navbar-nav{ padding:18px 0; }
    #navbar .nav-link{ padding:18px 0; border-bottom:1px solid #f1f1f1; }
}
</style>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const nav = document.getElementById("navbar");
    if (!nav) return;

    const transparent = nav.dataset.transparent === "1";
    const collapse = document.getElementById("navbarCollapse");

    // Transparan -> putih saat scroll
    function onScroll() {
        if (!transparent) return;
        nav.classList.toggle("nav-sticky", window.scrollY > 50);
        nav.classList.toggle("nav-top", window.scrollY <= 50);
    }
    onScroll();
    window.addEventListener("scroll", onScroll, { passive: true });

    // Menu mobile terbuka saat masih di atas: paksa putih supaya teks terbaca
    if (collapse) {
        collapse.addEventListener("show.bs.collapse", () => nav.classList.add("menu-open"));
        collapse.addEventListener("hidden.bs.collapse", () => nav.classList.remove("menu-open"));
    }
});
</script>