<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="uz">
<head>
  <meta charset="UTF-8">
  <title>Yangi Yuk Transferi</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
  <h2 class="text-center mb-4">Yangi Yuk Transferi Qo‘shish</h2>
  <form method="POST" action="">
    <div class="mb-3">
      <label class="form-label">Shipment Label</label>
      <input type="text" name="shipment_label" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Origin Point</label>
      <input type="text" name="origin_point" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Destination Point</label>
      <input type="text" name="destination_point" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Dispatch Datetime</label>
      <input type="datetime-local" name="dispatch_datetime" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Delivery Datetime</label>
      <input type="datetime-local" name="delivery_datetime" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Carrier Agent</label>
      <input type="text" name="carrier_agent" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Shipment Condition</label>
      <input type="text" name="shipment_condition" class="form-control" required>
    </div>
    <button type="submit" name="save" class="btn btn-success">Saqlash</button>
  </form>
</div>
</body>
</html>
<?php
if(isset($_POST['save'])){
    $sql = "INSERT INTO cargo_transfers (shipment_label, origin_point, destination_point, dispatch_datetime, delivery_datetime, carrier_agent, shipment_condition)
            VALUES ('".$_POST['shipment_label']."','".$_POST['origin_point']."','".$_POST['destination_point']."','".$_POST['dispatch_datetime']."','".$_POST['delivery_datetime']."','".$_POST['carrier_agent']."','".$_POST['shipment_condition']."')";
    if($conn->query($sql) === TRUE){
        echo "<div class='alert alert-success text-center mt-3'>Yuk transferi muvaffaqiyatli qo‘shildi!</div>";
    } else {
        echo "Xato: " . $conn->error;
    }
}
?>
