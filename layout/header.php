<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minimalist Blog</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #fcfcfc; color: #1a1a1a; }
        .navbar { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(10px); border-bottom: 1px solid #eee; }
        .card { border: none; border-radius: 16px; transition: all 0.3s ease; }
        .card:hover { transform: translateY(-5px); box-shadow: 0 10px 30px rgba(0,0,0,0.05) !important; }
        .btn-primary { border-radius: 10px; background: #000; border: none; padding: 10px 20px; }
        .btn-primary:hover { background: #333; }
        .admin-nav { font-size: 0.9rem; font-weight: 600; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg sticky-top mb-5">
    <div class="container">
        <a class="navbar-brand fw-bold fs-3" href="/blogspot/index.php" style="letter-spacing: -1.5px;">BLOG.</a>
        <div class="collapse navbar-collapse admin-nav" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item"><a class="nav-link" href="/blogspot/index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="/blogspot/posts/index.php">Posts</a></li>
                <li class="nav-item"><a class="nav-link" href="/blogspot/categories/index.php">Categories</a></li>
                <li class="nav-item ms-lg-3"><a class="btn btn-dark btn-sm text-white" href="/blogspot/posts/create.php">New Story</a></li>
            </ul>
        </div>
    </div>
</nav>
<div class="container pb-5">