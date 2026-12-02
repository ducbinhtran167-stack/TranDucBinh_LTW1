<?php require_once __DIR__ . "/includes/header.php"; ?>
<?php require_once __DIR__ . "/functions/common.php"; ?>
            <?php
                $products_C1 = [
                    ["id" => "C1-001", "proname" => "Sản phẩm C1 - 1", "quantity" => 10, "price" => 10000],
                    ["id" => "C1-002", "proname" => "Sản phẩm C1 - 2", "quantity" => 5, "price" => 15000],
                    ["id" => "C1-003", "proname" => "Sản phẩm C1 - 3", "quantity" => 8, "price" => 12000],
                ];
                $products_C2 = [
                    ["id" => "C2-001", "proname" => "Sản phẩm C2 - 1", "quantity" => 20, "price" => 20000],
                    ["id" => "C2-002", "proname" => "Sản phẩm C2 - 2", "quantity" => 15, "price" => 25000],
                    ["id" => "C2-003", "proname" => "Sản phẩm C2 - 3", "quantity" => 12, "price" => 22000],
                ];
            ?>
        <main class="container my-4">
            <section class="content-box mb-5">
                <?php showProductTable($products_C1, "Danh sách loại C1"); ?>
            </section>
            <section class="content-box mb-5">
                <?php showProductTable($products_C2, "Danh sách loại C2", "VNĐ", 2); ?>
            </section>
    </section>
    <section class="content-box mb-5">
            <h2>Lorem ipsum dolor sit amet consectetur.</h2>
            <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Itaque pariatur quos tenetur. Debitis eius, necessitatibus eum amet consequatur eos explicabo a! Consequatur iure molestiae quae vel. Nostrum, totam nulla? Dignissimos minima vitae nulla repellendus odio numquam, magnam quis distinctio animi debitis? Illum, voluptates laborum hic placeat inventore a natus expedita reprehenderit nisi in beatae! Praesentium, molestiae perferendis qui ab architecto iste quae recusandae adipisci ex cumque eius beatae ullam, natus dolore aperiam expedita accusamus obcaecati fugit? Asperiores eaque, esse non deserunt voluptatibus, magni accusamus nulla, cum amet enim expedita illum blanditiis? Magnam sunt accusantium unde, adipisci eum sit obcaecati id.</p>
    </section>
        </main>
<?php require_once __DIR__ . "/includes/footer.php"; ?>