<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <title>Fayl yuklash</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-5">
    <h2 class="mb-4">Fayl yuklash formasi</h2>
    <div class="card p-4 shadow-sm">
        <form action="upload.php" method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">Ismingiz (FIO):</label>
                <input type="text" name="fio" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Faylni tanlang:</label>
                <input type="file" name="myfile" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary">Yuklash</button>
        </form>
    </div>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
