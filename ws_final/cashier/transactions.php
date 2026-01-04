<?php
//cashier\transactions.php
include('../includes/header.php');
include('../config/db.php');

$cashier_id = $_SESSION['user']['id'];

$trans = mysqli_query($conn, "
    SELECT * FROM transactions
    WHERE cashier_id = $cashier_id
    ORDER BY created_at DESC
");
?>

<div class="container d-flex justify-content-center mt-4">
  <div style="width: 100%; max-width: 1100px;">
    <h3 class="mb-3">Transaction History</h3>

    <div class="card shadow-sm">
      <div class="card-header bg-dark text-white">
        <strong>Transactions</strong>
      </div>
      <div class="card-body">
        <table class="table table-hover table-bordered mb-0">
          <thead class="table-light">
            <tr>
              <th>ID</th>
              <th>Total</th>
              <th>Payment</th>
              <th>Change</th>
              <th>Date</th>
            </tr>
          </thead>
          <tbody>
            <?php if (mysqli_num_rows($trans) > 0): ?>
              <?php while ($row = mysqli_fetch_assoc($trans)): ?>
                <tr>
                  <td><?= $row['id']; ?></td>
                  <td>₱<?= number_format($row['total'], 2); ?></td>
                  <td>₱<?= number_format($row['payment'], 2); ?></td>
                  <td>₱<?= number_format($row['change_amount'], 2); ?></td>
                  <td><?= $row['created_at']; ?></td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr>
                <td colspan="5" class="text-center text-muted">No transactions yet.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?php include('../includes/footer.php'); ?>