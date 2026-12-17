<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Yanna's Bookstore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Shadows+Into+Light&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container page md:my-7 px-7">
        <div class="contains-inline sticky-top pt-3">
        <nav class="navbar md:navbar-expand bg-1">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">Yanna</a>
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
              <a class="menu-item" href="index.php?category=Filipino+Classics#catalog">Filipino Classics</a>
              <a class="menu-item" href="index.php?category=Poetry#catalog">Poetry</a>
              <a class="menu-item" href="index.php?category=Romance#catalog">Romance</a>
              <a class="menu-item" href="index.php?category=Children#catalog">Children</a>
              <a class="menu-item" href="index.php?category=Science+Fiction#catalog">Science Fiction</a>
              <a class="menu-item" href="index.php?category=Classics#catalog">Classics</a>
            </div>
          </li>
          <li class="nav-item">
            <a class="nav-link disabled" aria-disabled="true">Coming soon</a>
          </li>
        </ul>
      </div>
    </dialog>
  </div>
</nav>
        </div>
        <main>