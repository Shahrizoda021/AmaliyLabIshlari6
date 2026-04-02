<?php
session_start();

session_unset();    // sessiya ma’lumotlarini o‘chiradi
session_destroy();  // sessiyani tugatadi

header("Location: login.php");
?>