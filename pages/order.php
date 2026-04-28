<?php
session_start();
include("../includes/header.php");
include("../includes/sidebar.php");
include("../config/db.php");

// login check
if(!isset($_SESSION['cust_ID'])){
    die("Please login first!");
}

$cust_ID = $_SESSION['cust_ID'];

// ADD ORDER
if(isset($_POST['food_id'])){

    $food = (int)$_POST['food_id'];
    $qty = (int)$_POST['quantity'];

    $foodData = $conn->query("SELECT * FROM food_info WHERE food_ID=$food")->fetch_assoc();
    $price = $foodData['price'];

    $total = $price * $qty;

    $conn->query("
        INSERT INTO order_details (crew_ID, cust_ID, food_ID, quantity, total_price, status)
        VALUES (1, $cust_ID, $food, $qty, $total, 'Pending')
    ");

    echo "<div class='alert alert-success'>Order added! ✅</div>";
}

// USER ORDERS ONLY
$r = $conn->query("
SELECT o.order_ID, f.name, o.quantity, o.total_price, o.status
FROM order_details o
JOIN food_info f ON o.food_ID = f.food_ID
WHERE o.cust_ID = $cust_ID
ORDER BY o.order_ID DESC
");
?>

<h2>🧾 My Orders</h2>

<table class="table table-striped mt-3">
<tr>
<th>ID</th>
<th>Food</th>
<th>Qty</th>
<th>Total</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while($row = $r->fetch_assoc()) { ?>

<tr>
<td><?= $row['order_ID'] ?></td>
<td><?= $row['name'] ?></td>
<td><?= $row['quantity'] ?></td>
<td>$<?= $row['total_price'] ?></td>

<td>
<?php if($row['status'] == 'Paid') { ?>
    <span class="badge bg-success">Paid</span>
<?php } else { ?>
    <span class="badge bg-warning">Pending</span>
<?php } ?>
</td>

<td>
<?php if($row['status'] != 'Paid') { ?>
    <form method="POST" action="../pages/payment.php">
        <input type="hidden" name="order_id" value="<?= $row['order_ID'] ?>">
        <button class="btn btn-sm btn-success">
            💳 Pay
        </button>
    </form>
<?php } else { ?>
    <span class="text-muted">Done</span>
<?php } ?>
</td>

</tr>

<?php } ?>

</table>

<?php include("../includes/footer.php"); ?>