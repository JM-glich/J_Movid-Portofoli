<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>J_Movid</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
html {
    scroll-behavior: smooth;
}
body{
    padding-top:50px;
    margin:0;
    background:#0b0b0b;
    color:white;
    font-family: 'Segoe UI', sans-serif;
}

/* NAVBAR */
#navbar {
    position: fixed; /* 🔥 biar nempel */
    top: 0;
    left: 0;
    width: 100%;
    z-index: 9999;

    padding: 15px 40px;

    background: transparent; /* awal transparan */
    transition: all 0.3s ease;
}

/* GLASS EFFECT SAAT SCROLL */
#navbar.scrolled {
    background: rgba(0, 0, 0, 0.6);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
}

/* NAV LINK */
.nav-link {
    color: white !important;
    opacity: 0.7;
    transition: 0.3s;
    position: relative;
    font-size: 15px;
}

/* HOVER */
.nav-link:hover {
    opacity: 1;
    color: #ff5e00 !important;
}

/* ACTIVE */
.nav-link.active {
    opacity: 1;
    color: #ff5e00 !important;
}

/* UNDERLINE */
.nav-link::after {
    content: "";
    position: absolute;
    bottom: -5px;
    left: 0;
    width: 0%;
    height: 2px;
    background: #ff5e00;
    transition: 0.3s;
}

.nav-link:hover::after,
.nav-link.active::after {
    width: 100%;
}

/* HERO */
.hero{
    height:90vh;
    display:flex;
    flex-direction:column; /* ⬅️ penting */
    justify-content:center;
    border-radius:30px;
    margin:20px;
    padding:70px;
    background:
        linear-gradient(90deg, rgba(255,94,0,0), rgba(232,202,102,0.3)),
        url('image/120963418_p0.jpg');
    background-size:cover;
    background-position:center;
    position:relative;
}

/* HERO TEXT */
.hero-right{
    max-width:420px; /* batas biar gak kepanjangan */
    margin-left: auto;
}

.hero-right h4{
    font-size:28px;        /* ukuran judul */
    font-weight:600;
    line-height:1.4;       /* jarak antar baris */
    margin-bottom:15px;
}

.hero-right p{
    font-size:16px;        /* ukuran deskripsi */
    line-height:1.7;       /* biar lebih lega */
    opacity:0.75;
}

/* NUMBER FEATURES */
.features{
    position:absolute;
    bottom:30px;
    left:50%;
    transform:translateX(-50%);
    
    display:flex;
    justify-content:center; /* ⬅️ ini kunci */
    gap:60px; /* ⬅️ atur jarak manual biar konsisten */

    width:auto; /* ⬅️ jangan full width */
    opacity:0.85;
}

.features div{
    text-align:center;
    font-size:14px;
    min-width:120px; /* biar rata */
}

/* SECTION 2 */
.section-dark{
    background:#0b0b0b;
    padding:100px 50px;
}

.section-title{
    font-size:50px;
    font-weight:bold;
}

/* RIGHT TEXT */
.section-desc{
    font-size:25px;
    opacity:0.8;
}

/* BUTTON */
.btn-orange{
    background:linear-gradient(90deg,#ff5e00,#ff0000);
    border:none;
    padding:10px 20px;
    border-radius:25px;
    color:white;
}

/* IMAGE CARDS */
.card-img{
    border-radius:20px;
    overflow:hidden;
}

.card-img img{
    width:100%;
    height:300px;
    object-fit:cover;
}

/* PROJECTS SECTION */
.project-card{
    background:#111;
    padding:20px;
    border-radius:15px;
    transition:0.3s;
}

.project-card:hover{
    transform:translateY(-5px);
}

audio{
    width:100%;
    border-radius:10px;
}


/* GRID */
.image-grid{
    margin-top:40px;
}

.features div{
    transition:0.3s;
}

.features div:hover{
    transform:translateY(-5px);
    color:#fff;
}

.hero-right h4 span{
    color:#ffc973;
}

.main-title{
    font-size: 90px;
    font-weight:bold;
}

</style>

<script>
document.addEventListener("DOMContentLoaded", function() {

    const sections = document.querySelectorAll("section");
    const navLinks = document.querySelectorAll(".nav-link");
    const navbar = document.getElementById("navbar");

    window.addEventListener("scroll", () => {

        let current = "";

        sections.forEach(section => {
            const sectionTop = section.offsetTop - 120;
            if (window.scrollY >= sectionTop) {
                current = section.getAttribute("id");
            }
        });

        navLinks.forEach(link => {
            link.classList.remove("active");
            if (link.getAttribute("href") === "#" + current) {
                link.classList.add("active");
            }
        });

        if (window.scrollY > 50) {
            navbar.classList.add("scrolled");
        } else {
            navbar.classList.remove("scrolled");
        }

    });

});
</script>

</body>

</head>

<body>

<!-- NAVBAR -->
<nav id="navbar" class="navbar fixed-top">

    <div class="w-100 d-flex align-items-center justify-content-between px-5">

        <!-- KIRI -->
        <h4 class="text-white fw-bold m-0">J_Movid</h4>

        <!-- KANAN -->
        <div class="d-flex align-items-center gap-4">
            <a href="#home" class="nav-link">Home</a>
            <a href="#about" class="nav-link">About</a>
            <a href="#projects" class="nav-link">Projects</a>

            <button class="btn btn-light rounded-pill">
                Get in touch →
            </button>
        </div>

    </div>

</nav>

<!-- HERO -->
<section class="hero" id="home">

    <div class="row w-100">
        <div class="col-md-6">
            <h4>Hey, I'm a</h4>
            <h1 class="main-title">
                Music<br>Producer
            </h1>
        </div>

        <div class="col-md-6 d-flex align-items-center justify-content-end">
            <div class="hero-right text-end">
                <h4>
                    Great sound should feel <span>invisible</span>.
                </h4>
                <p>
                    I create beats, mix tracks, and build sound that connects emotionally.
                </p>
            </div>
        </div>
    </div>

    <!-- PINDAH KE BAWAH -->
    <div class="features">
        <div>#01<br>Beat Production</div>
        <div>#02<br>Mixing & Mastering</div>
        <div>#03<br>Sound Design</div>
        <div>#04<br>Creative Direction</div>
    </div>

</section>

<!-- SECTION 2 -->
<section class="section-dark" id="about">

    <div class="row">

        <div class="col-md-6">
            <p style="color:#ff5e00;">Behind the Sound</p>
            <h1 class="section-title">
                Shaping Instrument That Move People
            </h1>
        </div>

        <div class="col-md-6 d-flex flex-column justify-content-center">
            <p class="section-desc">
                I'm a music producer focused on creating clean, powerful, and emotional sounds that connect with listeners.
            </p>

            <button class="btn-orange mt-3">Get in touch →</button>
        </div>

    </div>

    <!-- IMAGE GRID -->
    <div class="row image-grid g-4">

        <div class="col-md-4">
            <div class="card-img">
                <img src="image/IMG_20260317_223626.jpg">
            </div>
        </div>

        <div class="col-md-4">
            <div class="card-img">
                <img src="image/NFqyFSvYoBU.jpg">
            </div>
        </div>

        <div class="col-md-4">
            <div class="card-img">
                <img src="image/IMG-20251022-WA0002.jpg">
            </div>
        </div>

    </div>

</section>

<!--PROJECTS-->
<section class="section-dark" id="projects">

    <div class="container">

        <h1 class="section-title mb-5">My Projects 🎧</h1>

        <div class="row g-4">

            @forelse($beats ?? [] as $beat)
                <div>
                    <h5>{{ $beat->title }}</h5>
                    <p>{{ $beat->genre }}</p>

                    @if($beat->file)
                        <audio controls>
                            <source src="{{ asset('storage/'.$beat->file) }}">
                        </audio>
                    @endif
                </div>
            @empty
                <p>Belum ada beat</p>
            @endforelse

        </div>

    </div>

<!--AUDIO>
    <audio controls>
        <source src="asset('storage/'.$beat->file)">
    </audio>
-->
</section>

</body>
</html>