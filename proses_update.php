<?php
require_once "koneksi.php";

// Pastikan halaman diakses melalui metode POST dan tombol update ditekan
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['update'])) {
    header("Location: data.php");
    exit();
}

// 1. Ambil dan bersihkan input
$id            = isset($_POST['id']) ? (int) $_POST['id'] : 0;
$no_anggota    = isset($_POST['no_anggota']) ? trim($_POST['no_anggota']) : '';
$nama_lengkap  = isset($_POST['nama_lengkap']) ? trim($_POST['nama_lengkap']) : '';
$email         = isset($_POST['email']) ? trim($_POST['email']) : '';
$no_hp         = isset($_POST['no_hp']) ? trim($_POST['no_hp']) : '';
$jenis_anggota = isset($_POST['jenis_anggota']) ? trim($_POST['jenis_anggota']) : '';
$alamat        = isset($_POST['alamat']) ? trim($_POST['alamat']) : '';

$error_message = [];
$allowed_jenis = ['Mahasiswa', 'Dosen', 'Tenaga Kependidikan'];

// 2. Validasi sisi server
if ($id <= 0) {
    $error_message[] = "ID anggota tidak valid.";
}

if (empty($no_anggota)) {
    $error_message[] = "Nomor anggota wajib diisi.";
} elseif (!ctype_digit($no_anggota)) {
    $error_message[] = "Nomor anggota hanya boleh berisi angka.";
} elseif (strlen($no_anggota) > 15) {
    $error_message[] = "Nomor anggota maksimal 15 digit.";
}

if (empty($nama_lengkap)) {
    $error_message[] = "Nama lengkap wajib diisi.";
} elseif (strlen($nama_lengkap) > 100) {
    $error_message[] = "Nama lengkap maksimal 100 karakter.";
}

if (empty($email)) {
    $error_message[] = "Email wajib diisi.";
} elseif (strlen($email) > 100) {
    $error_message[] = "Email maksimal 100 karakter.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error_message[] = "Format email tidak valid.";
}

if (empty($no_hp)) {
    $error_message[] = "Nomor HP wajib diisi.";
} elseif (!ctype_digit($no_hp)) {
    $error_message[] = "Nomor HP hanya boleh berisi angka.";
} elseif (strlen($no_hp) < 10 || strlen($no_hp) > 15) {
    $error_message[] = "Nomor HP harus terdiri dari 10 sampai 15 digit.";
}

if (empty($jenis_anggota) || !in_array($jenis_anggota, $allowed_jenis, true)) {
    $error_message[] = "Jenis anggota harus dipilih (Mahasiswa, Dosen, atau Tenaga Kependidikan).";
}

if (empty($alamat)) {
    $error_message[] = "Alamat wajib diisi.";
}

// 3. Jika tidak ada error validasi, jalankan UPDATE dengan prepared statement
$berhasil = false;
$pesan_db = "";

if (empty($error_message)) {
    $sql = "UPDATE anggota 
            SET no_anggota = ?, nama_lengkap = ?, email = ?, no_hp = ?, jenis_anggota = ?, alamat = ? 
            WHERE id = ?";
    $stmt = mysqli_prepare($koneksi, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param(
            $stmt,
            "ssssssi",
            $no_anggota,
            $nama_lengkap,
            $email,
            $no_hp,
            $jenis_anggota,
            $alamat,
            $id
        );

        if (mysqli_stmt_execute($stmt)) {
            $berhasil = true;
        } else {
            $pesan_db = "Gagal memperbarui data: " . mysqli_error($koneksi);
        }

        mysqli_stmt_close($stmt);
    } else {
        $pesan_db = "Gagal menyiapkan statement: " . mysqli_error($koneksi);
    }
}

mysqli_close($koneksi);

// Jika berhasil, alihkan kembali ke halaman data dengan status sukses
if ($berhasil) {
    header("Location: data.php?status=updated");
    exit();
}

if (!empty($pesan_db)) {
    $error_message[] = $pesan_db;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Update Data Anggota</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }
        h1 {
            color: #1f3864;
        }
        .gagal {
            background: #fdecea;
            border-left: 5px solid #c0392b;
            padding: 10px;
        }
    </style>
</head>
<body>
    <h1>Gagal Memperbarui Data</h1>
    <div class="gagal">
        <p>Perbaiki kesalahan berikut terlebih dahulu:</p>
        <ul>
            <?php foreach ($error_message as $pesan) : ?>
                <li><?= htmlspecialchars($pesan); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
    <br>
    <a href="edit_anggota.php?id=<?= (int) $id; ?>">Kembali ke Form Edit</a> |
    <a href="data.php">Kembali ke Daftar Anggota</a>
</body>
</html>