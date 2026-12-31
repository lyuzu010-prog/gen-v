<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username    = htmlspecialchars($_POST["username"] ?? "");
    $password    = $_POST["password"] ?? "";
    $mata_kuliah = htmlspecialchars($_POST["mata_kuliah"] ?? "");
    $nilai       = (float) ($_POST["nilai"] ?? 0);

    if ($nilai >= 85) {
        $grade = "A";
    } elseif ($nilai >= 75) {
        $grade = "B";
    } elseif ($nilai >= 65) {
        $grade = "C";
    } elseif ($nilai >= 50) {
        $grade = "D";
    } else {
        $grade = "E";
    }

    $status = ($nilai >= 65) ? "Lulus" : "Tidak Lulus";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Penilaian Mahasantri</title>
</head>
<body>
    <h2>Form Penilaian Mahasantri</h2>

    <form action="" method="POST">
        <label>Username:</label><br>
        <input type="text" name="username" required><br><br>

        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>

        <label>Mata Kuliah:</label><br>
        <input type="text" name="mata_kuliah" required><br><br>

        <label>Nilai:</label><br>
        <input type="number" name="nilai" min="0" max="100" required><br><br>

        <button type="submit" name="proses">Proses</button>
    </form>

    <?php if ($_SERVER["REQUEST_METHOD"] === "POST"): ?>
        <h3>Hasil Penilaian</h3>
        <p>Username: <?= $username ?></p>
        <p>Password: <?= str_repeat("*", strlen($password)) ?></p>
        <p>Mata Kuliah: <?= $mata_kuliah ?></p>
        <p>Nilai: <?= $nilai ?> (Grade: <?= $grade ?> - <?= $status ?>)</p>
    <?php endif; ?>
</body>
</html>
