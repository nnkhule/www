<div class="d-flex" style="min-height:100vh;">
  <div style="width:220px; background:#1a1a2e; display:flex; flex-direction:column; flex-shrink:0;">

    <div style="padding:20px 16px 14px; border-bottom:1px solid rgba(121, 5, 5, 0.07);">
      <div style="font-size:18px; font-weight:600; color:#fff;">🍽 RMS</div>
      <div style="font-size:10px; color:rgba(255,255,255,0.35); margin-top:3px; letter-spacing:0.8px;">RESTAURANT SYSTEM</div>
    </div>

    <nav style="padding:10px 8px; flex:1; display:flex; flex-direction:column; gap:2px;">
      <?php
      $page = basename($_SERVER['PHP_SELF']);
      $links = [
        'home.php'    => ['🏠', 'Dashboard'],
        'menu.php'    => ['🍔', 'Menu'],
        'order.php'   => ['🧾', 'Orders'],
        'payment.php' => ['💳', 'Payments'],
        'report.php'  => ['📊', 'Reports'],
      ];
      foreach($links as $file => [$icon, $label]) {
        $active = $page === $file ? 'nav-active' : '';
        echo "<a href='$file' class='nav-btn $active'><span>$icon</span> $label</a>";
      }
      ?>
    </nav>

    <div style="padding:10px 8px; border-top:1px solid rgba(255,255,255,0.07);">
      <a href="../auth/logout.php" class="nav-btn" style="color:rgba(255,255,255,0.4);">
        <span>🚪</span> Logout
      </a>
    </div>
  </div>

  <div class="flex-grow-1 p-4">