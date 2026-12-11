@extends('layouts.website')
@section('content')
<style>
.service-box{
    position:relative;
    z-index:1;
}
.service-box::before{
    content:"";
    position:absolute;
    inset:0;
    z-index:-1;
    background:var(--bs-tertiary-bg);
    border-radius:60% 40% 30% 70% / 60% 30% 70% 40%; /* bentuk blob */
    opacity:0;
    transform:scale(.92);
    transition:opacity .35s, transform .35s, border-radius .6s;
}
.service-box:hover::before,
.service-box.active::before{
    opacity:1;
    transform:scale(1);
    border-radius:30% 70% 70% 30% / 30% 30% 70% 70%;
}

.service-icon{
    width:72px; height:72px;
    display:flex; align-items:center; justify-content:center;
    font-size:32px;
    color:var(--bs-body-color);
    background:var(--bs-tertiary-bg);
    border-radius:50% 40% 50% 60%;
    transition:background .3s, color .3s;
}
.service-box:hover .service-icon{
    background:var(--bs-primary);
    color:#fff;
}
.hero{
    position: relative;
    margin-top: 0;
    height: 100vh;
    overflow: hidden;
}
.hero-caption{
    position:absolute;
    left:12%;
    bottom:22%;
    z-index:3;
    color:#fff;
    text-align:left;
    display:block;
    padding:0;
}

.hero-caption h3{
    margin:0;
    font-family: "Montserrat", serif;
    font-size:38px;
    font-weight:400;
    line-height:1.05;
    letter-spacing:-0.5px;
    color:#fff;
    max-width:720px;
}
.carousel,
.carousel-inner,
.carousel-item{
    height:100vh;
}

.carousel-item img{
    width:100%;
    height:100%;
    object-fit:cover;
    object-position:center;
}
.carousel-control-prev,
.carousel-control-next{

    width:90px;

    z-index:4;

}
.carousel-indicators{

    bottom:40px;

    z-index:4;

}

.carousel-indicators button{

    width:120px !important;

    height:4px !important;

    border-radius:20px;

    margin:0 8px !important;
}
.website-header{
    position: fixed;
    top: 20px;
    left: 0;
    width: 100%;
    z-index:9999;
}
.event-section{
    padding:100px 5% 80px;
    max-width:1500px;
    margin:auto;
}

.event-section-header{
    text-align:center;
    margin-bottom:48px;
}

.event-section-header h2{
    font-size:32px;
    font-weight:700;
    color:#111;
    margin-bottom:10px;
}

.event-section-header p{
    color:#666;
    font-size:15px;
}

.event-grid{
    display:grid;
    grid-template-columns:repeat(3, 1fr);
    gap:28px;
}

.event-card{
    display:flex;
    flex-direction:column;
    background:#fff;
    border-radius:16px;
    overflow:hidden;
    text-decoration:none;
    color:inherit;
    box-shadow:0 8px 24px rgba(0,0,0,.08);
    transition:transform .25s, box-shadow .25s;
}

.event-card:hover{
    transform:translateY(-6px);
    box-shadow:0 16px 36px rgba(0,0,0,.14);
}

.event-card-thumb{
    position:relative;
    height:180px;
    background:#f2f2f2;
}

.event-card-thumb img{
    width:100%;
    height:100%;
    object-fit:cover;
}

.event-card-thumb-placeholder{
    width:100%;
    height:100%;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:40px;
    color:#bbb;
}

.event-card-badge{
    position:absolute;
    top:12px;
    left:12px;
    padding:5px 12px;
    border-radius:20px;
    font-size:11px;
    font-weight:700;
    color:#fff;
    background:#b7965b;
}

.event-card-badge.status-coming-soon{ background:#8a8a8a; }
.event-card-badge.status-pendaftaran{ background:#2f9e44; }
.event-card-badge.status-sold-out{ background:#c92a2a; }
.event-card-badge.status-sedang-berlangsung{ background:#1971c2; }
.event-card-badge.status-selesai{ background:#868e96; }

.event-card-body{
    padding:20px;
    display:flex;
    flex-direction:column;
    gap:8px;
}

.event-card-category{
    font-size:11px;
    font-weight:700;
    text-transform:uppercase;
    letter-spacing:.5px;
    color:#b7965b;
}

.event-card-title{
    font-size:17px;
    font-weight:700;
    color:#111;
    line-height:1.35;
}

.event-card-meta{
    display:flex;
    flex-direction:column;
    gap:4px;
    font-size:13px;
    color:#666;
    margin:4px 0 10px;
}

.event-card-meta span{
    display:flex;
    align-items:center;
    gap:6px;
}

.event-card-footer{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding-top:12px;
    border-top:1px solid #f0f0f0;
}

.event-card-price{
    font-weight:700;
    color:#111;
    font-size:14px;
}

.event-card-cta{
    display:flex;
    align-items:center;
    gap:4px;
    font-size:13px;
    font-weight:600;
    color:#b7965b;
}

.event-empty{
    grid-column:1 / -1;
    text-align:center;
    color:#888;
    padding:40px 0;
}

.join-section{
    padding:0 5% 100px;
    max-width:1500px;
    margin:auto;
}

.join-card{
    background:linear-gradient(135deg, #DCCBA8, #C9AF7C);
    border-radius:24px;
    padding:70px 40px;
    text-align:center;
    color:#2b2318;
}

.join-card h2{
    font-size:30px;
    font-weight:700;
    margin-bottom:14px;
    color:#1f1a12;
}

.join-card p{
    font-size:15px;
    color:#3d3423;
    max-width:520px;
    margin:0 auto 28px;
    line-height:1.6;
}

.btn-join{
    display:inline-flex;
    align-items:center;
    gap:8px;
    background:#1f1a12;
    color:#fff;
    font-weight:600;
    font-size:14px;
    padding:14px 32px;
    border-radius:12px;
    text-decoration:none;
    transition:.25s;
}

.btn-join:hover{
    background:#332a1d;
    color:#fff;
}

@media (min-width: 992px) and (max-width: 1200px) {
    .hero-content {
        gap: 40px;
    }
    .brand-logo {
        width: 130px;
    }
    .btn-hero {
        min-width: 180px;
    }
    .event-grid{
        grid-template-columns:repeat(2, 1fr);
    }
}

@media (max-width:768px){
    .hero {
        background:
            linear-gradient(
                to bottom,
                rgba(0,0,0,0.65),
                rgba(0,0,0,0.35)
            ),
            url('{{ asset("images/lebihtersistem.jpeg") }}');
        background-size: cover;
        background-repeat: no-repeat;
        background-position: 85% top;
        margin-top:0;
        height:100vh;
        position:relative;
    }
    .hero-caption{
        position: absolute;
        z-index: 10;
        color: #fff;
    }
    .hero-caption h3{
        font-size:28px;
        line-height:1.2;
    }
    .brand-logo {
        width: 120px;
        margin-top: -25px;
    }
    .button-group {
        display: flex;
        flex-direction: column;
        align-items: center;
        width: 100%;
        gap: 16px;
    }
    .btn-hero {
        width: 100%;
        max-width: 270px;
        min-width: unset;
        padding: 13px 20px;
        font-size: 15px;
        border-radius: 12px;
    }
    .footer-text {
        font-size: 11px;
        bottom: 18px;
        padding: 0 18px;
    }
    .carousel{
        display:none;
    }
    .carousel,
    .carousel-inner,
    .carousel-item{
        height:100%;
    }

    .carousel-item img{
        width:100%;
        height:100%;
        object-fit:cover;
    }
    .event-grid{
        grid-template-columns:1fr;
    }

    .event-section{
        padding:70px 5% 50px;
    }
    .footer-info-grid{
        grid-template-columns:1fr;
    }
    .join-card{
        padding:50px 24px;
    }

    .join-card h2{
        font-size:24px;
    }
}

/* ===== Artikel Terbaru ===== */
.article-section{
    padding:0 5% 80px;
    max-width:1500px;
    margin:auto;
}
.article-grid{
    display:grid;
    grid-template-columns:repeat(3, 1fr);
    gap:28px;
}
.article-card{
    display:flex;
    flex-direction:column;
    background:#fff;
    border-radius:16px;
    overflow:hidden;
    text-decoration:none;
    color:inherit;
    box-shadow:0 8px 24px rgba(0,0,0,.08);
    transition:transform .25s, box-shadow .25s;
}
.article-card:hover{
    transform:translateY(-6px);
    box-shadow:0 16px 36px rgba(0,0,0,.14);
}
.article-card-thumb{
    position:relative;
    aspect-ratio:16/10;
    background:#f2f2f2;
    overflow:hidden;
}
.article-card-thumb img{
    width:100%;
    height:100%;
    object-fit:cover;
    display:block;
    transition:transform .5s;
}
.article-card:hover .article-card-thumb img{ transform:scale(1.05); }
.article-card-thumb-placeholder{
    width:100%;
    height:100%;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:40px;
    color:#bbb;
}
.article-card-body{
    padding:20px;
    display:flex;
    flex-direction:column;
    gap:8px;
    flex:1;
}
.article-card-category{
    font-size:11px;
    font-weight:700;
    text-transform:uppercase;
    letter-spacing:.5px;
    color:#b7965b;
}
.article-card-title{
    font-size:17px;
    font-weight:700;
    color:#111;
    line-height:1.35;
    margin:0;
    display:-webkit-box;
    -webkit-line-clamp:2;
    -webkit-box-orient:vertical;
    overflow:hidden;
}
.article-card-excerpt{
    font-size:14px;
    color:#666;
    line-height:1.6;
    margin:0;
    display:-webkit-box;
    -webkit-line-clamp:3;
    -webkit-box-orient:vertical;
    overflow:hidden;
}
.article-card-footer{
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:10px;
    margin-top:auto;
    padding-top:12px;
    border-top:1px solid #f0f0f0;
}
.article-card-date{
    display:flex;
    align-items:center;
    gap:6px;
    font-size:13px;
    color:#888;
}
.article-card-cta{
    display:flex;
    align-items:center;
    gap:4px;
    font-size:13px;
    font-weight:600;
    color:#b7965b;
    white-space:nowrap;
}
.article-more{
    text-align:center;
    margin-top:36px;
}
.btn-article-more{
    display:inline-flex;
    align-items:center;
    gap:8px;
    border:1.5px solid #b7965b;
    color:#8a6d36;
    font-weight:600;
    font-size:14px;
    padding:12px 28px;
    border-radius:12px;
    text-decoration:none;
    transition:.25s;
}
.btn-article-more:hover{
    background:#b7965b;
    color:#fff;
}
@media (max-width:1100px){
    .article-grid{ grid-template-columns:repeat(2, 1fr); }
}
@media (max-width:768px){
    .article-section{ padding:0 5% 50px; }
    .article-grid{ grid-template-columns:1fr; gap:20px; }
    .article-card-body{ padding:16px; }
    .article-more{ margin-top:28px; }
    .btn-article-more{ width:100%; justify-content:center; }
}

/* ===== Layanan (data dari tabel projects) ===== */
.service-section{ padding:0 5% 80px; max-width:1500px; margin:auto; }
.service-grid{ display:grid; grid-template-columns:repeat(3, 1fr); gap:28px; }
.art-feature-img{ position:relative; }
.art-feature-img img{ aspect-ratio:16/10; object-fit:cover; }

.art-feature-img::before{
    content:"";
    position:absolute;
    width:140px; height:140px;
    z-index:-1;
    background-image:radial-gradient(var(--bs-primary) 2px, transparent 2px);
    background-size:16px 16px;
    opacity:.35;
}
.art-feature-img.dots-left::before{ left:-24px; bottom:-24px; }
.art-feature-img.dots-right::before{ right:-24px; bottom:-24px; }

.art-feature-placeholder{
    aspect-ratio:16/10;
    display:flex; align-items:center; justify-content:center;
    font-size:64px; color:var(--bs-secondary-color);
    background:var(--bs-secondary-bg);
}

@media (max-width:767.98px){
    .art-feature-img::before{ display:none; }
}

/* ===== CTA Bergabung (gaya hero: gelap + aksen neon cyan) ===== */
.cta-card{
    position:relative;
    overflow:hidden;
    border-radius:20px;
    background-color:#0b0d10;
    background-image:url('{{ asset("images/lebihtersistem.jpeg") }}');
    background-size:cover;
    background-position:right center;
    border:1px solid rgba(25,211,218,.18);
    box-shadow:0 20px 60px rgba(0,0,0,.35), 0 0 0 1px rgba(255,255,255,.03) inset;
}
/* lapisan gelap supaya teks tetap terbaca di atas garis neon */
.cta-card::before{
    content:"";
    position:absolute;
    inset:0;
    background:linear-gradient(90deg, rgba(8,10,12,.92) 0%, rgba(8,10,12,.78) 50%, rgba(8,10,12,.55) 100%);
    pointer-events:none;
}
.cta-card-body{ position:relative; z-index:1; }
.cta-card h2{ font-size:clamp(24px, 3.2vw, 34px); }
.cta-card-text{
    color:rgba(255,255,255,.72);
    font-size:16px;
    line-height:1.7;
}
.btn-cta{
    background:#19d3da;
    color:#041417;
    border:0;
    box-shadow:0 0 24px rgba(25,211,218,.35);
    transition:transform .2s, box-shadow .2s, background .2s;
}
.btn-cta:hover{
    background:#3ee0e6;
    color:#041417;
    transform:translateY(-2px);
    box-shadow:0 0 32px rgba(25,211,218,.55);
}
</style>
<section class="hero">
    <div id="heroSlider" class="carousel slide carousel-fade" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="{{ asset('images/lebihtersistem.jpeg') }}">
            </div>
            {{-- <div class="carousel-item">
                <img src="{{ asset('images/coba-hero.jpeg') }}">
            </div> --}}
        </div>
        <div class="hero-overlay"></div>

        {{-- <button class="carousel-control-prev"
                data-bs-target="#heroSlider"
                data-bs-slide="prev">

            <span class="carousel-control-prev-icon"></span>

        </button>

        <button class="carousel-control-next"
                data-bs-target="#heroSlider"
                data-bs-slide="next">

            <span class="carousel-control-next-icon"></span>

        </button> --}}

        {{-- <div class="carousel-indicators">

            <button data-bs-target="#heroSlider"
                    data-bs-slide-to="0"
                    class="active"></button>

            <button data-bs-target="#heroSlider"
                    data-bs-slide-to="1"></button>

        </div> --}}

    </div>
        {{-- <div class="hero-caption">

            <h3>
                Sebuah Ruang untuk Bertumbuh
                <br>
                Sebuah Ruang untuk Kembali
            </h3>

        </div> --}}
</section>

@php
    $projectTypes = collect($projectTypes ?? []);
    $svcShowName  = collect(['layanan.show'])->first(fn ($r) => Route::has($r));
@endphp
@if ($projectTypes->isNotEmpty())
<section class="py-5" id="layanan">
    <div class="container py-4">
        <div class="row justify-content-center mb-5">
            <div class="col-lg-7 text-center">
                <h2 class="fw-bold">Layanan</h2>
                <p class="text-muted">Pilihan layanan pengerjaan website dan hosting domain untuk setiap kebutuhanmu</p>
            </div>
        </div>

        <div class="row justify-content-center">
            @foreach ($projectTypes as $t)
                @php
                    $txt = \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags((string) $t->description))), 130);
                    $tag = $svcShowName ? 'a' : 'div';
                @endphp
                <div class="col-lg-4 col-md-6">
                    <{{ $tag }} @if ($svcShowName) href="{{ route($svcShowName, $t->code) }}" @endif
                        class="service-box d-block text-center text-decoration-none px-4 py-5 position-relative mb-4">
                        <div class="service-box-content p-4">
                            <div class="service-icon mx-auto mb-4">
                                <i class="ti {{ $t->icon }}"></i>
                            </div>
                            <h4 class="mb-3 fs-5 fw-semibold text-body">{{ $t->name }}</h4>
                            @if ($txt)<p class="text-muted mb-0">{{ $txt }}</p>@endif
                        </div>
                    </{{ $tag }}>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif
@php
    $articles = collect($articles ?? []);
    $artIndexUrl = collect(['artikel.index', 'articles.index'])->first(fn ($r) => Route::has($r));
    $artShowName = collect(['articles.show', 'artikel.show'])->first(fn ($r) => Route::has($r));
    $artTitle = fn ($a) => data_get($a, 'title') ?? data_get($a, 'judul');
    $artImg   = fn ($a) => data_get($a, 'featured_image') ?? data_get($a, 'thumbnail') ?? data_get($a, 'image') ?? data_get($a, 'cover');
    $artUrl   = fn ($a) => $artShowName ? route($artShowName, $a) : '#';
    $artCat   = fn ($a) => collect(data_get($a, 'categories', []))->pluck('name')->first() ?: data_get($a, 'category.name');
    $artText  = fn ($a) => data_get($a, 'excerpt') ?: \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags(str_replace('<', ' <', (string) data_get($a, 'content'))))), 140);
@endphp
@if ($articles->isNotEmpty())
<section class="py-5 bg-body-tertiary" id="artikel">
    <div class="container py-4">
        <div class="row justify-content-center mb-5">
            <div class="col-lg-7 text-center">
                <h2 class="fw-bold">Artikel Terbaru</h2>
                <p class="text-muted">Bacaan pilihan untuk menemani langkahmu bertumbuh</p>
            </div>
        </div>

        @foreach ($articles->take(3) as $a)
            @php
                $img  = $artImg($a);
                $cat  = $artCat($a);
                $date = data_get($a, 'published_at');
                $flip = $loop->even;
            @endphp
            <div class="row align-items-center {{ $loop->last ? '' : 'mb-5 pb-md-4' }}">

                {{-- Gambar --}}
                <div class="col-md-6 {{ $flip ? 'order-md-2 ms-md-auto' : '' }} mb-4 mb-md-0">
                    <div class="art-feature-img {{ $flip ? 'dots-right' : 'dots-left' }}">
                        <a href="{{ $artUrl($a) }}" class="d-block">
                            @if ($img)
                                <img src="{{ asset('storage/' . $img) }}" alt="{{ $artTitle($a) }}"
                                     class="img-fluid d-block w-100 rounded shadow" loading="lazy">
                            @else
                                <div class="art-feature-placeholder rounded shadow">
                                    <i class="ti ti-article"></i>
                                </div>
                            @endif
                        </a>
                    </div>
                </div>

                {{-- Teks --}}
                <div class="col-md-5 {{ $flip ? 'order-md-1' : 'ms-md-auto' }}">
                    @if ($cat)
                        <span class="badge bg-primary-subtle text-primary-emphasis mb-3">{{ $cat }}</span>
                    @endif
                    <h2 class="h3 mb-3">
                        <a href="{{ $artUrl($a) }}" class="text-body text-decoration-none">{{ $artTitle($a) }}</a>
                    </h2>
                    <p class="text-muted mb-3">{{ $artText($a) }}</p>
                    @if ($date)
                        <p class="small text-muted mb-4">
                            <i class="ti ti-calendar"></i>
                            {{ \Illuminate\Support\Carbon::parse($date)->translatedFormat('d M Y') }}
                        </p>
                    @endif
                    <a href="{{ $artUrl($a) }}" class="btn btn-primary">
                        Baca selengkapnya <i class="ti ti-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        @endforeach

        @if ($artIndexUrl)
            <div class="text-center mt-5">
                <a href="{{ route($artIndexUrl) }}" class="btn btn-outline-primary">
                    Lihat Semua Artikel <i class="ti ti-arrow-right ms-1"></i>
                </a>
            </div>
        @endif
    </div>
</section>
@endif

<section class="py-5 bg-body" id="bergabung">
    <div class="container py-4">
        <div class="cta-card text-center">
            <div class="cta-card-body mx-auto p-4 p-sm-5">
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <div class="p-3">
                            <h2 class="text-white fw-semibold mb-4">Bergabung Bersama Kami</h2>
                            <p class="cta-card-text mb-4 pb-3">
                                Wujudkan website dan sistem yang lebih tertata bersama kami.
                                Daftar sekarang dan mulai dari layanan yang kamu butuhkan.
                            </p>
                            @guest
                                <a href="{{ route('register') }}" class="btn btn-cta rounded-pill px-4 py-2 fw-semibold">
                                    Daftar Gratis
                                </a>
                            @else
                                <a href="{{ route('dashboard') }}" class="btn btn-cta rounded-pill px-4 py-2 fw-semibold">
                                    Buka Dashboard
                                </a>
                            @endguest
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection