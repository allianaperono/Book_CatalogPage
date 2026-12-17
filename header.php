<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Yana's Bookstore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Shadows+Into+Light&display=swap" rel="stylesheet">
    <style>
        html { scroll-padding-top: 4.5rem; }
        body { background: #fff; font-family: Inter, sans-serif; }
        .page { background: #fff; max-width: 1140px; }
        .hand { font-family: "Shadows Into Light", cursive; text-transform: uppercase; }
        .nav-text { font-size: .75rem; text-transform: uppercase; color: #000; text-decoration: none; }
        .card { border: 0; border-radius: 0; }
        .tile { background: #f4f4f5; aspect-ratio: 1; display: flex; align-items: center; justify-content: center; }
        .book { width: 55%; height: 78%; padding: 10px; border-left: 6px solid rgba(0,0,0,.15); box-shadow: 4px 6px 12px rgba(0,0,0,.15);
                display: flex; align-items: center; justify-content: center; text-align: center; font-size: 1.1rem; line-height: 1.2; }
        .btn-black { background: #000; border-color: #000; color: #fff; border-radius: 0; font-size: .75rem; text-transform: uppercase; }
        .navbar { background: #c0c0c0; border-radius: 14px; }
        .serif { font-family: Georgia, serif; }
        .btn-peach { background: #fbb878; border-color: #fbb878; color: #000; }
        .book-card { background: #f6c4c0; border-radius: 8px; }
        .book-card .tile { background: transparent; }
        body { background-color: #6b4535;
               background-image: repeating-linear-gradient(0deg, rgba(255,235,220,.14) 0 40px, transparent 40px 80px),
                                 repeating-linear-gradient(90deg, rgba(255,235,220,.14) 0 40px, transparent 40px 80px); }
        .page { background: transparent; }
        .navbar { background: rgba(215,205,200,.92); }
        .summary { background: rgba(255,243,230,.92); border-top: 3px solid #000; border-bottom: 3px solid #000; color: #000; }
        .hero { background: rgba(40,22,14,.45); border-radius: 8px; }
        .cream { color: #fff3e6; }
        .site-footer { background: #f8b4b8; color: #000; }
        .book { background: #e8aab8; }
        .card-img-top { aspect-ratio: 2 / 3; object-fit: cover; }
    </style>
</head>
<body>
    <div class="container page md:my-7 px-7">
        <div class="contains-inline sticky-top pt-3">
        <nav class="navbar md:navbar-expand bg-1">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">Yana's Bookstore</a>
    <button class="btn-icon navbar-toggler" type="button" data-bs-toggle="drawer" data-bs-target="#navbarDrawer" aria-controls="navbarDrawer" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon" aria-hidden="true"></span>
    </button>
    <dialog class="drawer drawer-end" id="navbarDrawer" aria-labelledby="navbarDrawerLabel">
      <div class="drawer-header">
        <h5 class="drawer-title" id="navbarDrawerLabel">Menu</h5>
        <button type="button" class="btn-close" data-bs-dismiss="drawer" aria-label="Close"></button>
      </div>
      <div class="drawer-body mb-2 md:mb-0">
        <ul class="nav navbar-nav me-auto">
          <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="index.php">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="index.php#catalog">Books</a>
          </li>
          <li class="nav-item">
            <button class="nav-link" type="button" data-bs-toggle="menu" aria-expanded="false">
              Categories
            </button>
            <div class="menu">
              <a class="menu-item" href="index.php#catalog">All books</a>
              <hr class="menu-divider">
              <a class="menu-item" href="index.php?category=Fantasy#catalog">Fantasy</a>
              <a class="menu-item" href="index.php?category=Romance#catalog">Romance</a>
              <a class="menu-item" href="index.php?category=Children#catalog">Children</a>
              <a class="menu-item" href="index.php?category=Science+Fiction#catalog">Science Fiction</a>
              <a class="menu-item" href="index.php?category=Mythology#catalog">Mythology</a>
            </div>
          </li>
        </ul>
      </div>
    </dialog>
  </div>
</nav>
        </div>
        <main>