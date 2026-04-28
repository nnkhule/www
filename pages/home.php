<?php
session_start();
include("../includes/header.php");
include("../includes/sidebar.php");
include("../config/db.php");

$orders   = $conn->query("SELECT COUNT(*) as c FROM order_details")->fetch_assoc()['c'];
$revenue  = $conn->query("SELECT SUM(amount) as s FROM payment")->fetch_assoc()['s'] ?? 0;
$menu     = $conn->query("SELECT COUNT(*) as c FROM food_info")->fetch_assoc()['c'];
$customers= $conn->query("SELECT COUNT(*) as c FROM customer")->fetch_assoc()['c'];
$user     = $_SESSION['user'] ?? 'User';
?>

<div class="page-title">Dashboard</div>
<div class="page-sub">Welcome back, <?= htmlspecialchars($user) ?> 👋</div>

<div class="row g-3 mb-4">
  <div class="col-6 col-md-3">
    <div class="stat-card">
      <div class="stat-label">🍔 MENU ITEMS</div>
      <div class="stat-val"><?= $menu ?></div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="stat-card">
      <div class="stat-label">🧾 ORDERS</div>
      <div class="stat-val"><?= $orders ?></div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="stat-card">
      <div class="stat-label">💰 REVENUE</div>
      <div class="stat-val">$<?= number_format($revenue, 2) ?></div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="stat-card">
      <div class="stat-label">👥 CUSTOMERS</div>
      <div class="stat-val"><?= $customers ?></div>
    </div>
  </div>
</div>

<div class="row g-3">
  <?php
  $cards = [
    ['🍔','Menu','Manage food items','menu.php'],
    ['🧾','Orders','View all orders','order.php'],
    ['💳','Payments','Process payments','payment.php'],
    ['📊','Reports','View reports','report.php'],
  ];
  foreach($cards as [$icon,$title,$desc,$link]): ?>
  <div class="col-6 col-md-3">
    <div class="card card-hover border-0 shadow-sm text-center p-4 h-100">
      <div style="font-size:36px; margin-bottom:10px;"><?= $icon ?></div>
      <h6 style="font-weight:600; color:#1a1a2e;"><?= $title ?></h6>
      <p class="text-muted small mb-3"><?= $desc ?></p>
      <a href="<?= $link ?>" class="btn btn-sm" style="background:#1a1a2e; color:#fff; border-radius:8px;">Open</a>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<?php include("../includes/footer.php"); ?>