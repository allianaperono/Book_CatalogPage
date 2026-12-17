<?php
$items = [
    ["name" => "Noli Me Tangere", "category" => "Filipino Classics", "price" => 395, "stock" => 12, "description" => "Jose Rizal's novel about Crisostomo Ibarra, who returns home and confronts abuses under Spanish colonial rule."],
    ["name" => "El Filibusterismo", "category" => "Filipino Classics", "price" => 450, "stock" => 8, "description" => "Rizal's darker sequel, where Ibarra returns disguised as the jeweler Simoun to plot revenge."],
    ["name" => "Florante at Laura", "category" => "Poetry", "price" => 299, "stock" => 3, "description" => "Francisco Balagtas's narrative poem of love, betrayal and courage in the kingdom of Albania."],
    ["name" => "Pride and Prejudice", "category" => "Romance", "price" => 420, "stock" => 0, "description" => "Jane Austen's story of Elizabeth Bennet and Mr. Darcy, and how first impressions can mislead."],
    ["name" => "The Little Prince", "category" => "Children", "price" => 350, "stock" => 5, "description" => "Antoine de Saint-Exupery's tale of a young prince who travels between planets and learns what matters."],
    ["name" => "Dune", "category" => "Science Fiction", "price" => 699, "stock" => 0, "description" => "Frank Herbert's epic about Paul Atreides on a desert planet that holds a priceless spice."],
    ["name" => "Jane Eyre", "category" => "Romance", "price" => 380, "stock" => 10, "description" => "Charlotte Bronte's novel of an orphaned governess who holds on to her independence and finds love."],
    ["name" => "Little Women", "category" => "Classics", "price" => 360, "stock" => 2, "description" => "Louisa May Alcott's story of the four March sisters growing up."],
    ["name" => "Ibong Adarna", "category" => "Filipino Classics", "price" => 250, "stock" => 7, "description" => "A Filipino narrative poem about three princes searching for a magical bird to cure their father."],
    ["name" => "Emma", "category" => "Romance", "price" => 390, "stock" => 4, "description" => "Jane Austen's comedy about a young woman whose matchmaking keeps going wrong."],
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


$category = "All";
if (isset($_GET["category"])) {
    $category = $_GET["category"];
}

require "header.php";
?>
            <p class="summary fw-semibold px-5 py-3 my-5">Summary: total inventory value <strong><?php echo formatPrice(getInventoryValue($items)); ?></strong></p>

            <section class="hero row align-items-center px-5 py-7 g-5 mb-7">
                <div class="col-12 md:col-4">
                    <h1 class="serif cream fs-3xl">Book for your<br>other self</h1>
                    <a href="#catalog" class="btn-solid theme-primary btn-peach">Explore more</a>
                </div>
                <div class="col-8 md:col-5 text-center">
                    <svg viewBox="0 0 220 170" width="100%" style="max-width: 280px" role="img" aria-label="Open book on a stack of books">
                            <rect x="30" y="128" width="160" height="28" rx="4" fill="#8a4b22"/><rect x="38" y="135" width="150" height="14" fill="#f3e3c3"/>
                            <rect x="42" y="100" width="140" height="28" rx="4" fill="#2f5d50"/><rect x="50" y="107" width="130" height="14" fill="#f3e3c3"/>
                            <path d="M110 40 Q70 15 25 35 V92 Q70 75 110 100 Q150 75 195 92 V35 Q150 15 110 40Z" fill="#fbefd5" stroke="#8a4b22" stroke-width="4"/>
                            <path d="M110 40V100" stroke="#8a4b22" stroke-width="3"/>
                        </svg>
                </div>
                <div class="col-4 md:col-3"><p class="cream">Find your next favorite story.</p></div>
            </section>

            <div class="d-flex flex-wrap align-items-center gap-3 mb-5">
                <h2 class="cream fw-bold text-uppercase fs-2xl me-auto mb-0">Books</h2>
                <input class="form-control" type="search" placeholder="Search....." aria-label="Search" style="max-width: 220px">
            </div>

            <div id="catalog" class="row row-cols-2 md:row-cols-3 g-5">
            <?php $number = 0; ?>
            <?php foreach ($items as $item) { ?>
                <?php
                if ($category != "All" && $item["category"] != $category) {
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
                        <div class="card-img-top tile">
                            <div class="book hand"><?php echo $item["name"]; ?></div>
                        </div>
                        <div class="card-body">
                            <h4 class="card-title"><?php echo $item["name"]; ?></h4>
                            <p class="card-text"><span class="book-category"><?php echo $item["category"]; ?></span><br><?php echo formatPrice($item["price"]); ?><br>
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
            <script>
                var selectedCategory = new URLSearchParams(window.location.search).get("category");
                if (selectedCategory) {
                    var books = document.getElementsByClassName("book-card");
                    for (var i = 0; i < books.length; i++) {
                        var category = books[i].getElementsByClassName("book-category")[0].textContent.trim();
                        if (category !== selectedCategory) {
                            books[i].parentElement.style.display = "none";
                        }
                    }
                }
            </script>
<?php require "footer.php"; ?>