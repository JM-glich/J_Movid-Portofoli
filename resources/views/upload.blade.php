<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Upload Beat</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: radial-gradient(circle at top, #1a1a1a, #000);
    color:white;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

/* CARD */
.card-custom {
    background: rgba(255,255,255,0.05);
    backdrop-filter: blur(10px);
    padding:30px;
    border-radius:20px;
    width:400px;
}

/* BUTTON */
.btn-glow {
    background: linear-gradient(90deg, #ff5e00, #ff0000);
    border:none;
    color:white;
    border-radius:20px;
}
</style>
</head>

<body>

<div class="card-custom">
    <h3 class="mb-3">Upload Beat 🎧</h3>

    <form method="POST" action="/upload" enctype="multipart/form-data">
        @csrf

        <div class="mb-2">
            <label>Judul Beat</label>
            <input type="text" name="title" class="form-control">
        </div>

        <div class="mb-2">
            <label>Genre</label>
            <input type="text" name="genre" class="form-control">
        </div>

        <div class="mb-2">
            <label>File Audio</label>
            <input type="file" name="file" class="form-control">
        </div>

        <button class="btn btn-glow w-100 mt-3">Upload</button>
    </form>

    <a href="/" class="btn btn-secondary w-100 mt-2">Kembali</a>
</div>

</body>
</html>