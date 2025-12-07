<?php

require_once "koneksi.php";

// Fungsi Sanitasi Input 
function input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}


// Inisialisasi variabel $data dan $id_peserta
$data = [];
$id_peserta = null;
$pesan_error = '';

// 1. Proses Pengambilan Data Peserta untuk Form (GET)
if (isset($_GET['id_peserta'])) {
    $id_peserta = input($_GET["id_peserta"]);

    // Menggunakan Prepared Statement untuk mengambil data
    $stmt = $kon->prepare("SELECT * FROM peserta WHERE id_peserta = ?");
    $stmt->bind_param("i", $id_peserta);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc();
    } else {
        $pesan_error = "Data peserta tidak ditemukan.";
    }
    $stmt->close();
} elseif ($_SERVER["REQUEST_METHOD"] != "POST") {
    // Jika tidak ada GET dan bukan POST, berarti akses halaman tidak benar
    header("Location: index.php");
    exit;
}

// 2. Proses Pembaruan Data (POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Mengambil dan membersihkan data dari form
    $id_peserta = input($_POST["id_peserta"]);
    $nama = input($_POST["nama"]);
    $sekolah = input($_POST["sekolah"]);
    $jurusan = input($_POST["jurusan"]);
    $no_hp = input($_POST["no_hp"]);
    $alamat = input($_POST["alamat"]);

    // Menggunakan Prepared Statement untuk query UPDATE 
    $stmt = $kon->prepare("UPDATE peserta SET 
                           nama = ?, sekolah = ?, jurusan = ?, no_hp = ?, alamat = ?
                           WHERE id_peserta = ?");
    
    // 's' untuk string, 'i' untuk integer
    $stmt->bind_param("sssssi", $nama, $sekolah, $jurusan, $no_hp, $alamat, $id_peserta);
    
    if ($stmt->execute()) {
        header("Location: index.php?status=update_sukses");
        exit;
    } else {
        $pesan_error = "Data Gagal disimpan (Update Gagal). Error: " . $stmt->error;
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <title>Update Data Peserta | Bimbel Sparta</title>
</head>
<body class="bg-light"> 
    <div class="container py-5">
        
        <div class="mx-auto p-4" style="max-width: 650px;">
            <h2 class="text-primary border-bottom pb-2 mb-4 text-center">
                <i class="bi bi-pencil-square"></i> Update Data Peserta
            </h2>
            
            <?php 
            // Menampilkan pesan error jika ada
            if (!empty($pesan_error)) {
                echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Gagal!</strong> ' . $pesan_error . '
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                      </div>';
            }
            ?>

            <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
                
                <input type="hidden" name="id_peserta" value="<?php echo htmlspecialchars($data['id_peserta'] ?? $id_peserta); ?>" />

                <div class="mb-3">
                    <label for="nama" class="form-label fw-bold">Nama Peserta:</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text" id="nama" name="nama" class="form-control" placeholder="Masukkan Nama Lengkap" required 
                               value="<?php echo htmlspecialchars($data['nama'] ?? ''); ?>" />
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="sekolah" class="form-label fw-bold">Asal Sekolah:</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-building"></i></span>
                        <input type="text" id="sekolah" name="sekolah" class="form-control" placeholder="Masukkan Nama Sekolah" required
                               value="<?php echo htmlspecialchars($data['sekolah'] ?? ''); ?>" />
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="jurusan" class="form-label fw-bold">Jurusan:</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-journal-text"></i></span>
                        <input type="text" id="jurusan" name="jurusan" class="form-control" placeholder="Masukkan Jurusan" required
                               value="<?php echo htmlspecialchars($data['jurusan'] ?? ''); ?>" />
                    </div>
                </div>

                <div class="mb-3">
                    <label for="no_hp" class="form-label fw-bold">Nomor HP:</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-phone"></i></span>
                        <input type="text" id="no_hp" name="no_hp" class="form-control" placeholder="Masukkan No HP Aktif" required
                               value="<?php echo htmlspecialchars($data['no_hp'] ?? ''); ?>" />
                    </div>
                </div>
                
                <div class="mb-4">
                    <label for="alamat" class="form-label fw-bold">Alamat Lengkap:</label>
                    <textarea id="alamat" name="alamat" class="form-control" rows="4" placeholder="Masukkan Alamat Tinggal" required><?php echo htmlspecialchars($data['alamat'] ?? ''); ?></textarea>
                </div>
                
                <div class="d-grid gap-2 d-md-flex justify-content-md-end pt-3">
                    <a href="index.php" class="btn btn-secondary me-md-2" type="button">
                        <i class="bi bi-x-circle"></i> Batal
                    </a>
                    <button type="submit" name="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
</body>
</html>