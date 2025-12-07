<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- library boothstrapp -->
    
    <link rel="stylesheet" href="style.css"> 
    
    <title>Bimbel Sparta | Pelatihan Ketat</title>
</head>
<body>

   <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container d-flex justify-content-center align-items-center">
            <a class="navbar-brand" href="index.php">
                <span>SELAMAT DATANG DI </span><span class="fw-bold">PELATIHAN KETAT BIMBEL SPARTA</span>
            </a>
        </div>
    </nav>

    <div class="container my-5">
        <h2 class="text-center mb-4">DAFTAR PESERTA BIMBEL SPARTA</h2>

        <?php
        // 1. Inisialisasi Koneksi
        require_once "koneksi.php";

        // 2. Logika Penghapusan Data (Delete)
        if (isset($_GET['id_peserta'])) {
            $id_peserta = htmlspecialchars($_GET['id_peserta']);
            $stmt = $kon->prepare("DELETE FROM peserta WHERE id_peserta = ?");
            $stmt->bind_param("i", $id_peserta);
            
            if ($stmt->execute()) {
                header("Location: index.php");
                exit; 
            } else {
                echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                        Data Gagal dihapus. Error: ' . $stmt->error . '
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                      </div>';
            }
            $stmt->close();
        }
        ?>
        
        <a href="create.php" class="btn btn-primary mb-3" role="button">
            <i class="bi bi-plus-circle"></i> Tambah Data Baru
        </a>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th style="width: 5%;">No</th>
                        <th>Nama</th>
                        <th>Sekolah</th>
                        <th>Jurusan</th>
                        <th>No Hp</th>
                        <th>Alamat</th>
                        <th colspan='2' class="text-center" style="width: 15%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT * FROM peserta ORDER BY id_peserta ASC";
                    $hasil = mysqli_query($kon, $sql);
                    $no = 0;

                    if (mysqli_num_rows($hasil) > 0) {
                        while ($data = mysqli_fetch_array($hasil)) {
                            $no++;
                            ?>
                            <tr>
                                <td><?php echo $no; ?></td>
                                <td><?php echo htmlspecialchars($data["nama"]); ?></td>
                                <td><?php echo htmlspecialchars($data["sekolah"]); ?></td>
                                <td><?php echo htmlspecialchars($data["jurusan"]); ?></td>
                                <td><?php echo htmlspecialchars($data["no_hp"]); ?></td>
                                <td><?php echo htmlspecialchars($data["alamat"]); ?></td>
                                <td class="text-center">
                                    <a href="update.php?id_peserta=<?php echo htmlspecialchars($data['id_peserta']); ?>" 
                                       class="btn btn-sm btn-warning">Edit</a>
                                </td>
                                <td class="text-center">
                                    <a href="index.php?id_peserta=<?php echo htmlspecialchars($data['id_peserta']); ?>" 
                                       class="btn btn-sm btn-danger" 
                                       onclick="return confirm('Apakah Anda yakin ingin menghapus data <?php echo htmlspecialchars($data['nama']); ?>?');">Hapus</a>
                                </td>
                            </tr>
                            <?php
                        }
                    } else {
                        echo '<tr><td colspan="8" class="text-center text-muted">Belum ada data peserta.</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>