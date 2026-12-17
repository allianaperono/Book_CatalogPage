<?php
$items = [
    ["name" => "The Summer I Turned Pretty Trilogy", "category" => "Romance", "price" => 1500, "stock" => 12, "description" => "Jenny Han's story of Belly and the summer that changes things between her and two brothers.", "image" => "image/tsitp.png"],
    ["name" => "The Song of Achilles", "category" => "Mythology", "price" => 550, "stock" => 3, "description" => "Madeline Miller retells the story of Achilles through the eyes of Patroclus.", "image" => "image/song.png"],
    ["name" => "The Lord of the Rings", "category" => "Fantasy", "price" => 899, "stock" => 8, "description" => "J.R.R. Tolkien's epic about Frodo's quest to destroy the One Ring.", "image" => "image/rings.png"],
    ["name" => "Harry Potter and the Philosopher's Stone", "category" => "Fantasy", "price" => 650, "stock" => 0, "description" => "J.K. Rowling's first book about a boy who learns he is a wizard and goes to Hogwarts.", "image" => "image/harry.png"],
    ["name" => "Dune", "category" => "Science Fiction", "price" => 699, "stock" => 5, "description" => "Frank Herbert's epic about Paul Atreides on a desert planet that holds a priceless spice.", "image" => "image/Dune.png"],
    ["name" => "The Little Prince", "category" => "Children", "price" => 350, "stock" => 7, "description" => "Antoine de Saint-Exupery's tale of a young prince who travels between planets and learns what matters.", "image" => "image/prince.png"],
];

function formatPrice($amount) {
    return "₱" . number_format($amount, 2);
}

function getInventoryValue($items) {
    $total = 0;
    foreach ($items as $item) {
        $total = $total + ($item["price"] * $item["stock"]);
    }
    return $total;
}

function getCategory($items) {
    $categories = [];
    foreach ($items as $item) {
        $categories[] = $item["category"];
    }
    return array_unique($categories);
}

$category = "All";
if (isset($_GET["category"])) {
    $category = $_GET["category"];
}

function getTotalStock($items) {
    $total = 0;
    foreach ($items as $item) {
        $total = $total + $item["stock"];
    }
    return $total;
}

$search = "";
if (isset($_GET["search"])) {
    $search = $_GET["search"];
}

require "header.php";
?>
            <p class="summary fw-semibold px-5 py-3 my-5">Summary: total inventory value <strong><?php echo formatPrice(getInventoryValue($items)); ?></strong> | Books in stock: <strong><?php echo getTotalStock($items); ?></strong></p>

            <section class="hero row align-items-center px-5 py-7 g-5 mb-7">
                <div class="col-12 md:col-4">
                    <h1 class="serif cream fs-3xl">Book for your<br>other self</h1>
                    <a href="#catalog" class="btn-solid theme-primary btn-peach">Explore more</a>
                </div>
                <div class="col-8 md:col-5 text-center">
                    <img src="image/main.png" alt="Stack of books" style="max-width: 100%">
                </div>
                <div class="col-4 md:col-3"><p class="cream">Find your next favorite story.</p></div>
            </section>

            <div class="d-flex flex-wrap align-items-center gap-3 mb-5">
                <h2 class="cream fw-bold text-uppercase fs-2xl me-auto mb-0">Books</h2>
                <form action="index.php#catalog" method="get">
                    <input class="form-control" type="search" name="search" placeholder="Search....." aria-label="Search" style="max-width: 220px" value="<?php echo htmlspecialchars($search); ?>">
                </form>
            </div>

            <div id="catalog" class="row row-cols-2 md:row-cols-3 g-5">
            <?php $number = 0; ?>
            <?php foreach ($items as $item) { ?>
                <?php
                if ($category != "All" && $item["category"] != $category) {
                    continue;
                }

                if ($search != "" && stripos($item["name"], $search) === false) {
                    continue;
                }

                $number = $number + 1;

                if ($item["stock"] == 0) {
                    $label = "Out of Stock";
                    $color = "theme-danger";
                } elseif ($item["stock"] <= 5) {
                    $label = "Low Stock";
                    $color = "theme-warning";
                } else {
                    $label = "In Stock";
                    $color = "theme-success";
                }
                ?>
                <div class="col">
                    <section class="card book-card" style="max-width: 320px">
                        <img src="<?php echo $item["image"]; ?>" class="card-img-top" alt="<?php echo $item["name"]; ?>">
                        <div class="card-body">
                            <h4 class="card-title"><?php echo $item["name"]; ?></h4>
                            <p class="card-text"><?php echo $item["category"]; ?><br><?php echo formatPrice($item["price"]); ?><br>
                            <span class="badge <?php echo $color; ?>"><?php echo $label; ?></span> <?php echo $item["stock"]; ?> left</p>
                            <a href="#" class="btn-solid theme-primary" data-bs-toggle="dialog" data-bs-target="#book<?php echo $number; ?>">View book</a>
                        </div>
                    </section>
                    <dialog class="dialog" id="book<?php echo $number; ?>">
                        <div class="dialog-header">
                            <h5 class="dialog-title"><?php echo $item["name"]; ?></h5>
                            <button type="button" class="btn-close" data-bs-dismiss="dialog" aria-label="Close"></button>
                        </div>
                        <div class="dialog-body">
                            <p><?php echo $item["description"]; ?></p>
                            <p>Price: <?php echo formatPrice($item["price"]); ?></p>
                            <p>Stock: <?php echo $item["stock"]; ?> left</p>
                        </div>
                    </dialog>
                </div>
            <?php } ?>
            </div>

<?php require "footer.php"; ?>