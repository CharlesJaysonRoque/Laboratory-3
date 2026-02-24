<?php
include "../db.php";
$result = mysqli_query($conn, "SELECT * FROM services ORDER BY service_id DESC");
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Services</title>
  <link rel="stylesheet" href="/assessment_beginner/assets/nav_styles.css">
  <link rel="stylesheet" href="/assessment_beginner/assets/services_list_styles.css">
</head>
<body>
<?php include "../nav.php"; ?>

<div class="page-container">
  <h2>Services</h2>

  <table>
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Rate</th>
      <th>Active</th>
      <th>Action</th>
    </tr>

    <?php if($result && mysqli_num_rows($result) > 0): ?>
        <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
          <td><?php echo $row['service_id']; ?></td>
          <td><?php echo htmlspecialchars($row['service_name']); ?></td>
          <td>₱<?php echo number_format($row['hourly_rate'],2); ?></td>
          <td>
            <?php if($row['is_active']): ?>
                <span class="badge badge-yes">Yes</span>
            <?php else: ?>
                <span class="badge badge-no">No</span>
            <?php endif; ?>
          </td>
          <td>
            <a href="services_edit.php?id=<?php echo $row['service_id']; ?>">Edit</a>
          </td>
        </tr>
        <?php } ?>
    <?php else: ?>
        <tr>
          <td colspan="5" style="text-align:center;">No services found.</td>
        </tr>
    <?php endif; ?>
  </table>
</div>
</body>
</html>