<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="uz">
<head>
  <meta charset="UTF-8">
  <title>Yuk Transferlari</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
  <h2 class="text-center mb-4">Yuk Transferlari Ro‘yxati</h2>
  <a href="create.php" class="btn btn-primary mb-3">+ Yangi Transfer</a>
  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>ID</th>
        <th>Label</th>
        <th>Origin</th>
        <th>Destination</th>
        <th>Dispatch</th>
        <th>Delivery</th>
        <th>Carrier</th>
        <th>Condition</th>
        <th>Amallar</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $result = $conn->query("SELECT * FROM cargo_transfers");
      while($row = $result->fetch_assoc()){
        echo "<tr>
          <td>".$row['transfer_id']."</td>
          <td>".$row['shipment_label']."</td>
          <td>".$row['origin_point']."</td>
          <td>".$row['destination_point']."</td>
          <td>".$row['dispatch_datetime']."</td>
          <td>".$row['delivery_datetime']."</td>
          <td>".$row['carrier_agent']."</td>
          <td>".$row['shipment_condition']."</td>
          <td>
            <a href='update.php?id=".$row['transfer_id']."' class='btn btn-warning btn-sm'>Tahrirlash</a>
            <a href='delete.php?id=".$row['transfer_id']."' class='btn btn-danger btn-sm'>O‘chirish</a>
          </td>
        </tr>";
      }
      ?>
    </tbody>
  </table>
</div>
</body>
</html>
