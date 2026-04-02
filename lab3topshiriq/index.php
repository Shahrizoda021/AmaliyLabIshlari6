<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <title>Topshiriq-19</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4>Topshiriq-19: PHP explode() funksiyasi</h4>
        </div>
        <div class="card-body">
            <p><strong>Dastur haqida:</strong> Ushbu dastur foydalanuvchidan matn qabul qilib, uni bo‘shliq orqali bo‘lib massivga aylantiradi.</p>
            <!-- Form -->
            <form method="post" class="mb-3">
                <div class="mb-3">
                    <label for="matn" class="form-label">So‘zli satr kiriting:</label>
                    <input type="text" class="form-control" id="matn" name="matn" placeholder="Masalan: Salom dunyo PHP">
                </div>
                <button type="submit" class="btn btn-success">Yuborish</button>
            </form>
            <?php
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $satr = $_POST["matn"];
                // explode orqali massivga aylantirish
                $massiv = explode(" ", $satr);
                echo "<h5>Natija:</h5>";
                echo "<pre class='bg-light p-3 border'>";
                print_r($massiv);
                echo "</pre>";
            }
            ?>
        </div>
    </div>
</div>
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


