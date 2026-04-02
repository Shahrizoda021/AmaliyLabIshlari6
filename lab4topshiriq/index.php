<?php
// MySQL ulanish
$host = "localhost";
$user = "root"; // OpenServer default
$pass = "";
$db   = "db_qurilish";

$conn = new mysqli($host, $user, $pass, $db);

// Xatolikni tekshirish
if ($conn->connect_error) {
    die("Ulanishda xato: " . $conn->connect_error);
}

// JOIN so‘rov
$sql = "SELECT ishchilar.ism, obyektlar.nomi AS obyekt_nomi, topshiriqlar.sana
        FROM topshiriqlar
        JOIN ishchilar ON topshiriqlar.ishchi_id = ishchilar.id
        JOIN obyektlar ON topshiriqlar.obyekt_id = obyektlar.id";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <title>Qurilish kompaniya topshiriqlari</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h2 class="text-center mb-4 text-primary">Ishchilar va obyektlar topshiriqlari</h2>
        <div class="card shadow">
            <div class="card-body">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th scope="col">Ishchi</th>
                            <th scope="col">Obyekt</th>
                            <th scope="col">Sana</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($result->num_rows > 0) {
                            while($row = $result->fetch_assoc()) {
                                echo "<tr>
                                        <td>".$row['ism']."</td>
                                        <td>".$row['obyekt_nomi']."</td>
                                        <td>".$row['sana']."</td>
                                      </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='3' class='text-center text-muted'>Ma’lumot topilmadi</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
$conn->close();
?>
