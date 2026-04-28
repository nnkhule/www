<?php
session_start();
include("../includes/header.php");
include("../includes/sidebar.php");
include("../config/db.php");

$r = $conn->query("SELECT * FROM food_info");
?>

<h2 class="mb-4">🍽 Our Menu</h2>

<div class="row g-4">

<?php while($row = $r->fetch_assoc()) { ?>

<div class="col-md-3">
    <div class="card shadow-sm border-0 h-100">

        <img src="https://source.unsplash.com/400x300/?<?= urlencode($row['name']) ?>,food"
             onerror="this.src='https://via.placeholder.com/400x300?text=Food';"
             class="card-img-top"
             style="height:200px; object-fit:cover;">

        <div class="card-body d-flex flex-column">

            <h5><?= $row['name'] ?></h5>

            <p class="text-muted small">
                Delicious <?= $row['name'] ?> 🍽
            </p>

            <h6 class="text-success mb-3">$<?= $row['price'] ?></h6>

            <!-- ORDER FORM -->
            <form method="POST" action="order.php" class="mt-auto">

                <input type="hidden" name="food_id" value="<?= $row['food_ID'] ?>">

                <!-- QUANTITY -->
                <div class="input-group mb-2">
                    <button type="button" class="btn btn-outline-secondary btn-sm" onclick="decreaseQty(this)">-</button>

                    <input type="number"
                           name="quantity"
                           class="form-control text-center"
                           value="1"
                           min="1">

                    <button type="button" class="btn btn-outline-secondary btn-sm" onclick="increaseQty(this)">+</button>
                </div>

                <button class="btn btn-dark w-100">Add to Order</button>
            </form>

        </div>
    </div>
</div>

<?php } ?>

</div>

<script>
function increaseQty(btn){
    let input = btn.parentElement.querySelector("input");
    input.value = parseInt(input.value) + 1;
}

function decreaseQty(btn){
    let input = btn.parentElement.querySelector("input");
    if(input.value > 1){
        input.value = parseInt(input.value) - 1;
    }
}
</script>

<?php include("../includes/footer.php"); ?>