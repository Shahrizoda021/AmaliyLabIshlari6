<?php
// Foydalanuvchi FIO
$fio = trim($_POST['fio']);
$fio = preg_replace('/[^a-zA-Z0-9_-]/', '_', $fio); // xavfsizlik uchun
// Yuklangan fayl haqida ma'lumot
$file = $_FILES['myfile'];
?>
<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <title>Natija</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-5">
    <h2 class="mb-4">Fayl yuklash natijasi</h2>
    <div class="card p-4 shadow-sm">
        <?php
        if ($file['error'] === UPLOAD_ERR_OK) {
            $tmp_name = $file['tmp_name'];
            $original_name = basename($file['name']);
            $extension = pathinfo($original_name, PATHINFO_EXTENSION);
            // FIO papkasini yaratish
            $upload_dir = __DIR__ . "/uploads/$fio/";
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            // Yangi fayl nomi
            $new_name = $fio . "_" . time() . "." . $extension;
            $destination = $upload_dir . $new_name;
            if (move_uploaded_file($tmp_name, $destination)) {
                echo "<div class='alert alert-success'>✅ Fayl muvaffaqiyatli yuklandi va saqlandi: <strong>uploads/$fio/$new_name</strong></div>";
            } else {
                echo "<div class='alert alert-danger'>❌ Faylni saqlashda xatolik yuz berdi.</div>";
            }
        } else {
            echo "<div class='alert alert-danger'>❌ Fayl yuklashda xatolik.</div>";
        }
        ?>
        <a href="index.php" class="btn btn-secondary mt-3">Orqaga qaytish</a>
    </div>
</body>
</html>
