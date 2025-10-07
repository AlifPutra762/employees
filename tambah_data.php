<?php
// Cek apakah data dikirim melalui metode POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Ambil data dari form dan pastikan tidak ada tag HTML berbahaya
    $id = htmlspecialchars($_POST['id']);
    $name = htmlspecialchars($_POST['name']);
    $position = htmlspecialchars($_POST['position']);
    $salary = htmlspecialchars($_POST['salary']);

    // Buat array dari data baru
    $newData = [$id, $name, $position, $salary];

    // Buka file employees.csv dalam mode 'append' (menambahkan di akhir)
    $fileHandle = fopen("employees.csv", "a");

    if ($fileHandle !== FALSE) {
        // Tulis data baru ke file CSV
        fputcsv($fileHandle, $newData);

        // Tutup file
        fclose($fileHandle);

        echo "<h3>✅ Data berhasil ditambahkan!</h3>";
        echo "<a href='index.php'>Kembali ke Daftar Karyawan</a>";
    } else {
        echo "<h3>❌ Gagal membuka file CSV.</h3>";
    }
} else {
    // Jika file diakses langsung tanpa mengirim data, redirect ke halaman utama
    header("Location: index.php");
    exit();
}
