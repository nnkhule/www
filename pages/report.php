<?php
include("../includes/header.php");
include("../includes/sidebar.php");
include("../config/db.php");

$r=$conn->query("SELECT * FROM transaction_report");
?>

<h2>Report</h2>

<table class="table">
<tr><th>ID</th><th>Date</th></tr>

<?php while($row=$r->fetch_assoc()){ ?>
<tr>
<td><?= $row['trans_ID'] ?></td>
<td><?= $row['trans_date'] ?></td>
</tr>
<?php } ?>

</table>

<?php include("../includes/footer.php"); ?>