<?php
session_start();
if (isset($_POST['panel'])) {
    setcookie('panel_state', $_POST['panel'], time() + 3600, '/');
    $_COOKIE['panel_state'] = $_POST['panel'];
}
// Dark mode cookie
if (isset($_POST['dark'])) {
    setcookie('dark_mode', $_POST['dark'], time() + 3600, '/');
    $_COOKIE['dark_mode'] = $_POST['dark'];
}
// Font size session
if (isset($_POST['font'])) {
    $_SESSION['font_size'] = $_POST['font'];
}
// Qiymatlarni olish
$panel_state = $_COOKIE['panel_state'] ?? 'closed';
$dark_mode   = $_COOKIE['dark_mode'] ?? 'light';
$font_size   = $_SESSION['font_size'] ?? '16px';
?>
<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <title>Accessibility Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: <?= $dark_mode === 'dark' ? '#222' : '#fff' ?>;
            color: <?= $dark_mode === 'dark' ? '#fff' : '#000' ?>;
            font-size: <?= $font_size ?>;
            transition: all 0.3s ease;
        }
        .panel {
            display: <?= $panel_state === 'open' ? 'block' : 'none' ?>;
            border: 1px solid #ccc;
            padding: 15px;
            margin: 15px 0;
            border-radius: 8px;
            background: <?= $dark_mode === 'dark' ? '#333' : '#f9f9f9' ?>;
        }
    </style>
</head>
<body class="container py-4">
    <h1 class="mb-4">Accessibility Panel Demo</h1>
    <!-- Panel toggle -->
    <form method="post" class="mb-3">
        <button class="btn btn-primary" name="panel" value="<?= $panel_state === 'open' ? 'closed' : 'open' ?>">
            <?= $panel_state === 'open' ? 'Panelni yopish' : 'Panelni ochish' ?>
        </button>
    </form>
    <!-- Panel ichidagi sozlamalar -->
    <div class="panel">
        <form method="post" class="mb-3">
            <!-- Dark mode -->
            <button class="btn btn-dark" name="dark" value="<?= $dark_mode === 'dark' ? 'light' : 'dark' ?>">
                <?= $dark_mode === 'dark' ? 'Light Mode' : 'Dark Mode' ?>
            </button>
        </form>
        <form method="post" class="mb-3">
            <!-- Font size -->
            <label class="form-label">Font size:</label>
            <select class="form-select w-auto d-inline" name="font" onchange="this.form.submit()">
                <option value="14px" <?= $font_size==='14px'?'selected':'' ?>>14px</option>
                <option value="16px" <?= $font_size==='16px'?'selected':'' ?>>16px</option>
                <option value="18px" <?= $font_size==='18px'?'selected':'' ?>>18px</option>
                <option value="20px" <?= $font_size==='20px'?'selected':'' ?>>20px</option>
            </select>
        </form>
    </div>
    <!-- Bootstrap JS (optional) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
