<?php
session_start();
include("../includes/header.php");
include("../includes/sidebar.php");
include("../config/db.php");

if(!isset($_SESSION['cust_ID'])){
    die("Please login first!");
}

$cust_ID = $_SESSION['cust_ID'];

$msg = '';

$order_id = $_POST['order_id'] ?? null;

// ORDER мэдээлэл авах
$order = null;
if($order_id){
    $order = $conn->query("
        SELECT * FROM order_details
        WHERE order_ID=".(int)$order_id." AND cust_ID=$cust_ID
    ")->fetch_assoc();

    if(!$order){
        die("Invalid order!");
    }
}

// PAYMENT хийх
if(isset($_POST['pay'])){

    $oid = (int)$_POST['order_id'];
    $method = $conn->real_escape_string($_POST['method']);

    $order = $conn->query("
        SELECT total_price FROM order_details
        WHERE order_ID=$oid AND cust_ID=$cust_ID
    ")->fetch_assoc();

    if(!$order){
        die("Invalid order!");
    }

    $amt = $order['total_price'];

    // insert payment
    $conn->query("
        INSERT INTO payment (cust_ID, order_ID, delivery_ID, method, amount, date)
        VALUES ($cust_ID, $oid, 1, '$method', $amt, NOW())
    ");

    // update order status
    $conn->query("
        UPDATE order_details SET status='Paid'
        WHERE order_ID=$oid
    ");

    $msg = "success";
}
?>

<div class="page-title">💳 Payment</div>

<?php if($msg == "success"): ?>
<div class="alert alert-success">✅ Payment successful!</div>
<?php endif; ?>

<?php if($order): ?>

<div class="card p-4 shadow-sm" style="max-width:420px; border-radius:14px;">

    <h5>Order #<?= $order['order_ID'] ?></h5>

    <p><b>Amount:</b> $<?= $order['total_price'] ?></p>

    <form method="POST">

        <input type="hidden" name="order_id" value="<?= $order['order_ID'] ?>">

        <div class="mb-3">
            <label>Payment Method</label>
            <select name="method" class="form-control" required>
                <option value="Cash">Cash</option>
                <option value="Card">Card</option>
                <option value="Online">Online</option>
            </select>
        </div>

        <button name="pay" class="btn btn-success w-100">
            💳 Confirm Payment
        </button>

    </form>

</div>

<?php endif; ?>

<?php include("../includes/footer.php"); ?>