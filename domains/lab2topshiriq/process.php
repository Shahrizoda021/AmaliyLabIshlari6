<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ism = htmlspecialchars($_POST['ism']);
    $familiya = htmlspecialchars($_POST['familiya']);
    $email = htmlspecialchars($_POST['email']);
    $telefon = htmlspecialchars($_POST['telefon']);
    $kasb = htmlspecialchars($_POST['kasb']);
}
?>
<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <title>Natija</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="mb-4 text-success">Kiritilgan ma'lumotlar</h2>
    <table class="table table-bordered table-striped shadow">
        <thead class="table-dark">
            <tr>
                <th>Maydon</th>
                <th>Qiymat</th>
            </tr>
        </thead>
        <tbody>
            <tr><td>Ism</td><td><?= $ism ?></td></tr>
            <tr><td>Familiya</td><td><?= $familiya ?></td></tr>
            <tr><td>Email</td><td><?= $email ?></td></tr>
            <tr><td>Telefon</td><td><?= $telefon ?></td></tr>
            <tr><td>Kasb</td><td><?= $kasb ?></td></tr>
        </tbody>
    </table>
    <a href="lab2.html" class="btn btn-primary mt-3">Ortga qaytish</a>
</div>
</body>
</html>
