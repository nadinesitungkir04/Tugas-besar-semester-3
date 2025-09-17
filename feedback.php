<?php
include "koneksi.php";

// Proses input form
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $komentar = $_POST['komentar'];
    $rating = $_POST['rating'];
    $id_wisatawan = $_POST['id_wisatawan'];

    if (!empty($komentar) && !empty($rating) && !empty($id_wisatawan)) {
        $stmt = $conn->prepare("INSERT INTO feedback (komentar, rating, id_wisatawan) VALUES (?, ?, ?)");
        $stmt->bind_param("sis", $komentar, $rating, $id_wisatawan);
        $stmt->execute();
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Feedback - Sinergi Pariwisata Garut</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .star {
            color: gold;
            font-size: 1.2em;
        }
        .review-box {
            background: #fff;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            margin-bottom: 15px;
        }
    </style>
</head>
<body class="bg-light">
    <div class="container py-5">
        <h2 class="mb-4 text-center">📝 Beri Ulasan</h2>

        <!-- Form Input -->
        <form method="POST" class="mb-5">
            <div class="mb-3">
                <label for="komentar" class="form-label">Komentar Anda</label>
                <textarea class="form-control" id="komentar" name="komentar" required></textarea>
            </div>
            <div class="mb-3">
                <label for="rating" class="form-label">Rating (1–5)</label>
                <select class="form-select" id="rating" name="rating" required>
                    <option value="">Pilih rating</option>
                    <?php
                    for ($i = 1; $i <= 5; $i++) {
                        echo "<option value='$i'>$i</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="id_wisatawan" class="form-label">ID Wisatawan</label>
                <input type="text" class="form-control" id="id_wisatawan" name="id_wisatawan" required>
            </div>
            <button type="submit" class="btn btn-success">Kirim Ulasan</button>
        </form>

        <hr>

        <!-- Tampilkan Feedback -->
        <h2 class="mb-4 text-center">🗣 Ulasan Wisatawan</h2>
        <a href="index.php" class="btn btn-secondary mb-3">← Kembali ke Beranda</a>

        <?php
        $sql = "SELECT * FROM feedback ORDER BY id_feedback DESC";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<div class='review-box'>
                        <h5 class='mb-1'>Feedback #{$row['id_feedback']} <small class='text-muted'>(ID Wisatawan: {$row['id_wisatawan']})</small></h5>
                        <p class='mb-2'>{$row['komentar']}</p>
                        <div>";
                for ($i = 1; $i <= 5; $i++) {
                    echo $i <= $row['rating'] ? "<span class='star'>★</span>" : "<span class='text-muted'>★</span>";
                }
                echo "</div></div>";
            }
        } else {
            echo "<div class='alert alert-info text-center'>Belum ada feedback yang masuk.</div>";
        }

        $conn->close();
        ?>
    </div>
</body>
</html>