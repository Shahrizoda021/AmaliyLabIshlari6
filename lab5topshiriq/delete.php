<?php 
include 'config.php'; 
$id = $_GET['id'];
$sql = "DELETE FROM cargo_transfers WHERE transfer_id=$id";
if($conn->query($sql) === TRUE){
    echo "<div class='alert alert-success text-center mt-3'>Yuk transferi muvaffaqiyatli o‘chirildi!</div>";
    echo "<div class='text-center'><a href='index.php' class='btn btn-primary mt-3'>Orqaga qaytish</a></div>";
} else {
    echo "Xato: " . $conn->error;
}
?>
