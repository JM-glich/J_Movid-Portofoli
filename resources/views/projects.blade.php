<!DOCTYPE html>
<html>
<head>
<title>Projects</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#0b0b0b;
    color:white;
    font-family: 'Segoe UI', sans-serif;
}

/* CARD */
.project-card{
    background:#111;
    padding:15px;
    border-radius:15px;
    transition:0.3s;
}

.project-card:hover{
    transform:translateY(-5px);
}

/* AUDIO */
audio{
    width:100%;
    margin-top:10px;
}

/* TITLE */
.section-title{
    font-size:40px;
    font-weight:bold;
}

/* FOOTER */
.footer{
    background:#000;
    padding:40px;
    margin-top:80px;
}

.footer a{
    color:white;
    margin-right:15px;
    text-decoration:none;
    opacity:0.7;
}

.footer a:hover{
    opacity:1;
    color:#ff5e00;
}
</style>

</head>

<body>

<div class="container py-5">

    <h2 class="section-title mb-4">My Projects 🎧</h2>

    <div class="row g-4">

        @forelse($beats as $beat)
            <div class="col-md-4">
                <div class="project-card">

                    <h5>{{ $beat->title }}</h5>
                    <p>{{ $beat->genre }}</p>

                    @if($beat->file)
                        <audio controls>
                            <source src="{{ asset('storage/'.$beat->file) }}">
                        </audio>
                    @else
                        <p class="text-warning">No Audio</p>
                    @endif

                </div>
            </div>
        @empty
            <p>Belum ada beat 😢</p>
        @endforelse

    </div>

</div>

<!-- FOOTER -->
<footer class="footer text-center">

    <h5>J_Movid</h5>
    <p>Music Producer | Beat Maker</p>

    <div class="mt-3">
        <a href="#">Instagram</a>
        <a href="#">YouTube</a>
        <a href="#">Spotify</a>
        <a href="#">SoundCloud</a>
    </div>

    <p class="mt-3 opacity-50">© 2026 J_Movid</p>

</footer>

</body>
</html>