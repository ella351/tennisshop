<?php
include_once "connect.php";

$result = mysqli_query($con, "SELECT CustomerID, CustomerName, ContactName, Address, City, PostalCode, Country FROM customer ORDER BY CustomerID");
?>
<table>
  <thead><tr><th>ID</th><th>Customer</th><th>Contact</th><th>Address</th><th>City</th><th>Postal Code</th><th>Country</th><th>Actions</th></tr></thead>
  <tbody>
<?php if ($result && mysqli_num_rows($result) > 0): ?>
  <?php while ($row = mysqli_fetch_assoc($result)): ?>
    <tr>
      <td><?= htmlspecialchars($row['CustomerID']) ?></td><td><?= htmlspecialchars($row['CustomerName']) ?></td><td><?= htmlspecialchars($row['ContactName']) ?></td><td><?= htmlspecialchars($row['Address']) ?></td><td><?= htmlspecialchars($row['City']) ?></td><td><?= htmlspecialchars($row['PostalCode']) ?></td><td><?= htmlspecialchars($row['Country']) ?></td>
      <td class="action-cell"><div class="action-buttons"><button type="button" class="action-button edit-button" data-id="<?= htmlspecialchars($row['CustomerID']) ?>" data-customer="<?= htmlspecialchars($row['CustomerName'], ENT_QUOTES) ?>" data-contact="<?= htmlspecialchars($row['ContactName'], ENT_QUOTES) ?>" data-address="<?= htmlspecialchars($row['Address'], ENT_QUOTES) ?>" data-city="<?= htmlspecialchars($row['City'], ENT_QUOTES) ?>" data-postal="<?= htmlspecialchars($row['PostalCode'], ENT_QUOTES) ?>" data-country="<?= htmlspecialchars($row['Country'], ENT_QUOTES) ?>">Edit</button><button type="button" class="action-button delete-button" data-id="<?= htmlspecialchars($row['CustomerID']) ?>" data-name="<?= htmlspecialchars($row['CustomerName'], ENT_QUOTES) ?>">Delete</button></div></td>
    </tr>
  <?php endwhile; ?>
<?php else: ?>
    <tr><td colspan="8" class="empty-row">No customer records found.</td></tr>
<?php endif; ?>
  </tbody>
</table>
