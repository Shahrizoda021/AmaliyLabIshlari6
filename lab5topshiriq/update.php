<?php 
include 'config.php'; 
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM cargo_transfers WHERE transfer_id=$id");
$row = $result->fetch_assoc();
if(isset($_POST['update'])){
    $sql = "UPDATE cargo_transfers SET 
        shipment_label='".$_POST['shipment_label']."',
        origin_point='".$_POST['origin_point']."',
        destination_point='".$_POST['destination_point']."',
        dispatch_datetime='".$_POST['dispatch_datetime']."',
        delivery_datetime='".$_POST['delivery_datetime']."',
        carrier_agent='".$_POST['carrier_agent']."',
        shipment_condition='".$_POST['shipment_condition']."'
        WHERE transfer_id=$id";
    if($conn->query($sql) === TRUE){
        echo "<div class='alert alert-success text-center mt-3'>Ma’lumot muvaffaqiyatli yangilandi!</div>";
    } else {
        echo "Xato: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="uz">
<head>
  <meta charset="UTF-8">
  <title>Yuk Transferini Tahrirlash</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
  <h2 class="text-center mb-4">Yuk Transferini Tahrirlash</h2>
  <form method="POST">
    <div class="mb-3">
      <label class="form-label">Shipment Label</label>
      <input type="text" name="shipment_label" class="form-control" value="<?php echo $row['shipment_label']; ?>" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Origin Point</label>
      <input type="text" name="origin_point" class="form-control" value="<?php echo $row['origin_point']; ?>" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Destination Point</label>
      <input type="text" name="destination_point" class="form-control" value="<?php echo $row['destination_point']; ?>" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Dispatch Datetime</label>
      <input type="datetime-local" name="dispatch_datetime" class="form-control" value="<?php echo date('Y-m-d\TH:i', strtotime($row['dispatch_datetime'])); ?>" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Delivery Datetime</label>
      <input type="datetime-local" name="delivery_datetime" class="form-control" value="<?php echo date('Y-m-d\TH:i', strtotime($row['delivery_datetime'])); ?>" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Carrier Agent</label>
      <input type="text" name="carrier_agent" class="form-control" value="<?php echo $row['carrier_agent']; ?>" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Shipment Condition</label>
      <input type="text" name="shipment_condition" class="form-control" value="<?php echo $row['shipment_condition']; ?>" required>
    </div>
    <button type="submit" name="update" class="btn btn-warning">Yangilash</button>
    <a href="index.php" class="btn btn-secondary">Orqaga</a>
  </form>
</div>
</body>
</html>
