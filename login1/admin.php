<div class="h1">HALAMAN SISWA</div>

ini adalah halaman siswa
<?php
include 'config.php';

// Query untuk mengambil kelas
                          $query_kelas = "SELECT * FROM tb_kelas";
                          $stmt_kelas = $pdo->prepare($query_kelas);
                          $stmt_kelas->execute();
                          $kelas_list = $stmt_kelas->fetchAll(PDO::FETCH_ASSOC);

                         
                          // Menangani form tambah mata pelajaran
if (isset($_POST['submit_mapel'])) {
    $nama_mapel = $_POST['nama_mapel'];

    try {
        $query = "INSERT INTO tb_mapel (nama_mapel) VALUES (:nama_mapel)";
        $stmt_insert_mapel = $pdo->prepare($query);
        $stmt_insert_mapel->bindParam(':nama_mapel', $nama_mapel);

        if ($stmt_insert_mapel->execute()) {
            echo "<script>
                    Swal.fire({
                        icon: 'success',
                        title: 'Sukses',
                        text: 'Mata Pelajaran berhasil ditambahkan!',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        location.reload();
                    });
                </script>";
        } else {
            echo "<script>
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: 'Terjadi kesalahan saat menambahkan mata pelajaran.',
                        confirmButtonText: 'OK'
                    });
                </script>";
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}


// Menangani form tambah siswa
if (isset($_POST['submit'])) {
    $nis = $_POST['nis'];
    $nama = $_POST['nama'];
    $id_kelas = $_POST['id_kelas'];
    $jk = $_POST['jk'];
    $user = $_POST['user'];
    $pass = password_hash($_POST['pass'], PASSWORD_DEFAULT);
    $foto = $_FILES['foto'];

    // Validasi dan upload foto
    $target_dir = 'uploads/';
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    $foto_name = 'default.png'; // Foto default jika tidak ada file foto yang diupload
    if ($foto['error'] == 0) {
        $file_ext = pathinfo($foto['name'], PATHINFO_EXTENSION);
        $foto_name = time() . '-' . basename($foto['name']);
        $target_file = $target_dir . $foto_name;

        $allowed_ext = ['jpg', 'jpeg', 'png'];
        if (!in_array(strtolower($file_ext), $allowed_ext)) {
            echo "Format file tidak valid!";
            exit;
        }

        if (!move_uploaded_file($foto['tmp_name'], $target_file)) {
            echo "Gagal mengunggah foto.";
            exit;
        }
    }

    try {
        $query = "INSERT INTO tb_siswa (nis, nama, id_kelas, jk, user, pass, foto) 
                  VALUES (:nis, :nama, :id_kelas, :jk, :user, :pass, :foto)";
        $stmt_insert = $pdo->prepare($query);
        $stmt_insert->bindParam(':nis', $nis);
        $stmt_insert->bindParam(':nama', $nama);
        $stmt_insert->bindParam(':id_kelas', $id_kelas);
        $stmt_insert->bindParam(':jk', $jk);
        $stmt_insert->bindParam(':user', $user);
        $stmt_insert->bindParam(':pass', $pass);
        $stmt_insert->bindParam(':foto', $foto_name);

        if ($stmt_insert->execute()) {
            echo "<script>
                    Swal.fire({
                        icon: 'success',
                        title: 'Sukses',
                        text: 'Data siswa berhasil diinput!',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        location.reload();
                    });
                </script>";
        } else {
            echo "<script>
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: 'Terjadi kesalahan saat input data.',
                        confirmButtonText: 'OK'
                    });
                </script>";
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}


// Menangani update data siswa
if (isset($_POST['update'])) {
    $nis = $_POST['nis'];
    $nama = $_POST['nama'];
    $id_kelas = $_POST['id_kelas'];
    $jk = $_POST['jk'];
    $user = $_POST['user'];
    $foto = $_FILES['foto'];

    // Cek dan upload foto jika ada
    $foto_name = '';
    if ($foto['error'] == 0) {
        $target_dir = 'uploads/';
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $file_ext = pathinfo($foto['name'], PATHINFO_EXTENSION);
        $foto_name = time() . '-' . basename($foto['name']);
        $target_file = $target_dir . $foto_name;
        $allowed_ext = ['jpg', 'jpeg', 'png'];

        if (in_array(strtolower($file_ext), $allowed_ext)) {
            move_uploaded_file($foto['tmp_name'], $target_file);
        }
    }

    // Update data siswa
    $query = "UPDATE tb_siswa SET nama = :nama, id_kelas = :id_kelas, jk = :jk, user = :user";
    if ($foto_name) {
        $query .= ", foto = :foto";
    }
    $query .= " WHERE nis = :nis";

    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':nama', $nama);
    $stmt->bindParam(':id_kelas', $id_kelas);
    $stmt->bindParam(':jk', $jk);
    $stmt->bindParam(':user', $user);
    $stmt->bindParam(':nis', $nis);

    if ($foto_name) {
        $stmt->bindParam(':foto', $foto_name);
    }

    if ($stmt->execute()) {
        echo "<script>
                Swal.fire({
                    icon: 'success',
                    title: 'Sukses',
                    text: 'Data siswa berhasil diperbarui!',
                    confirmButtonText: 'OK'
                }).then(() => {
                    window.location.href = 'index.php';
                });
            </script>";
    } else {
        echo "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: 'Terjadi kesalahan saat memperbarui data!',
                    confirmButtonText: 'OK'
                });
            </script>";
    }
}

//hapus data


// Menampilkan data siswa untuk tabel
$sqlSiswa = "SELECT s.nis, s.nama, k.nama_kelas, s.jk, s.user, s.foto FROM tb_siswa s LEFT JOIN tb_kelas k ON s.id_kelas = k.id_kelas
";
$stmt = $pdo->query($sqlSiswa);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa</title>
    <!-- Include your stylesheets and libraries (e.g., Bootstrap, SweetAlert) -->
</head>
<body>
<div class="container mt-5">
    <h1>Data Siswa</h1>

    <!-- Button untuk modal tambah siswa -->
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">Tambah Siswa</button>

    <!-- Modal untuk tambah siswa -->
    <div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addModalLabel">Tambah/Edit Siswa</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="" method="POST" enctype="multipart/form-data">
                        <!-- NIS -->
                        <div class="row mb-3">
                            <label for="nis" class="col-3">NIS</label>
                            <div class="col"><input type="number" name="nis" id="nis" class="form-control" required></div>
                        </div>
                        <!-- Nama Siswa -->
                        <div class="row mb-3">
                            <label for="nama" class="col-3">Nama Siswa</label>
                            <div class="col"><input type="text" name="nama" id="nama" class="form-control" required></div>
                        </div>
                        <!-- Kelas -->

                        <div class="row mb-3">
                            <div class="col">
                                <label for="id_kelas" class="form-label">Kelas</label>
                                <select class="form-select" name="id_kelas" id="id_kelas" required>
                                    <option value="" disabled selected>Pilih Kelas</option>
                                    <?php 
                                    
                                    foreach ($kelas_list as $kelas): ?>
                                        <option value="<?= $kelas['id_kelas'];?>"><?= $kelas['nama_kelas']; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <!-- Jenis Kelamin -->
                        <div class="row mb-3">
                            <label for="jk" class="col-3">Jenis Kelamin</label>
                            <div class="col">
                                <select name="jk" id="jk" class="form-select" required>
                                    <option value="laki laki">Laki-laki</option>
                                    <option value="perempuan">Perempuan</option>
                                </select>
                            </div>
                        </div>
                        <!-- Username -->
                        <div class="row mb-3">
                            <label for="user" class="col-3">Username</label>
                            <div class="col"><input type="text" name="user" id="user" class="form-control" required></div>
                        </div>
                        <!-- Password -->
                        <div class="row mb-3">
                            <label for="pass" class="col-3">Password</label>
                            <div class="col"><input type="password" name="pass" id="pass" class="form-control" required></div>
                        </div>
                        <!-- Foto -->
                        <div class="row mb-3">
                            <label for="foto" class="col-3">Foto</label>
                            <div class="col"><input type="file" name="foto" id="foto" class="form-control"></div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary" name="submit">Save changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Button untuk modal tambah mapel -->
<button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addMapelModal">Tambah Mata Pelajaran</button>

<!-- Modal untuk tambah mapel -->
<div class="modal fade" id="addMapelModal" tabindex="-1" aria-labelledby="addMapelModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addMapelModalLabel">Tambah Mata Pelajaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="" method="POST">
                    <!-- Nama Mata Pelajaran -->
                    <div class="row mb-3">
                        <label for="nama_mapel" class="col-3">Nama Mata Pelajaran</label>
                        <div class="col"><input type="text" name="nama_mapel" id="nama_mapel" class="form-control" required></div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-success" name="submit_mapel">Tambah Mata Pelajaran</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

    <!-- Tabel Data Siswa -->
    <table class="table table-hover mt-3">
        <thead>
            <tr>
                <th>No</th>
                <th>NIS</th>
                <th>Nama Siswa</th>
                <th>Kelas</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            foreach ($stmt as $row):
            ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo htmlspecialchars($row['nis']); ?></td>
                    <td><?php echo htmlspecialchars($row['nama']); ?></td>
                    <td><?php echo htmlspecialchars($row['nama_kelas']); ?></td>
                    <td>
 <!-- Tombol mapel -->
<button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#detailModal<?php echo $row['nis']; ?>">input data</button>

<!-- Tombol pembayaran -->
<button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $row['nis']; ?>">pembayaran</button>


<!-- Tombol Hapus -->
<a href="delete.php?id=<?php echo $row['nis']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')">Delete</a>


<!-- Tombol Edit -->
<button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#editDataModal<?php echo $row['nis']; ?>">Edit</button>

<!-- Modal Edit Data Siswa -->
<div class="modal fade" id="editDataModal<?php echo $row['nis']; ?>" tabindex="-1" aria-labelledby="editDataModalLabel<?php echo $row['nis']; ?>" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editDataModalLabel<?php echo $row['nis']; ?>">Edit Data Siswa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="nis" value="<?php echo $row['nis']; ?>">
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama</label>
                        <input type="text" name="nama" class="form-control" value="<?php echo htmlspecialchars($row['nama']); ?>" required>
                    </div>
                    <!-- Kelas -->
                    <div class="row mb-3">
                                      <div class="col">
                                            <label for="id_kelas" class="form-label">Kelas</label>
                                            <select class="form-select" name="id_kelas" required>
                                     
                                                <?php foreach ($kelas_list as $kelas): ?>
                                                    <option value="<?= $kelas['id_kelas']; ?>" <?php echo ($row['nama_kelas'] == $kelas['nama_kelas']) ? 'selected' : ''; ?>>
                                                        <?= $kelas['nama_kelas']; ?>
                                                    </option>
                                     
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                    <div class="mb-3">
                        <label for="jk" class="form-label">Jenis Kelamin</label>
                        <select name="jk" class="form-select" required>
                            <option value="laki laki" <?= ($row['jk'] == 'laki laki') ? 'selected' : ''; ?>>Laki-laki</option>
                            <option value="perempuan" <?= ($row['jk'] == 'perempuan') ? 'selected' : ''; ?>>Perempuan</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="user" class="form-label">Username</label>
                        <input type="text" name="user" class="form-control" value="<?php echo htmlspecialchars($row['user']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="foto" class="form-label">Foto</label>
                        <input type="file" name="foto" class="form-control">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary" name="update">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


            <!-- Modal pembayaran untuk setiap siswa -->
            <div class="modal fade" id="editModal<?php echo $row['nis']; ?>" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="editModalLabel">pembayaran</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
<?php
$nis = $row ['nis'];
$sqlBayar = "
SELECT
    b.bulan,
    SUM(CASE WHEN b.jenis = 'SPP' THEN b.jumlah ELSE 0 END) AS spp,
    SUM(CASE WHEN b.jenis = 'Tabungan' THEN b.jumlah ELSE 0 END) AS tabungan,
    SUM(CASE WHEN b.jenis = 'Ekstra' THEN b.jumlah ELSE 0 END) AS ekstra,
    SUM(b.jumlah) AS total
FROM tb_pembayaran b
WHERE b.nis = :nis AND b.bulan IS NOT NULL
GROUP BY b.bulan
ORDER BY b.bulan
";
$stmtBayar = $pdo->prepare($sqlBayar);
$stmtBayar->execute(['nis' => $nis]);

$pembayaran = [];
while ($rowBayar = $stmtBayar->fetch(PDO::FETCH_ASSOC)) {
$pembayaran[$rowBayar['bulan']] = $rowBayar;
}
?>
<div class="table-responsive">
<table class="table table-bordered table-striped table-hover">
    <thead class="thead-dark">
        <tr>
            <th>Bulan</th>
            <th>SPP</th>
            <th>Tabungan</th>
            <th>Extra</th>
            <th>Total</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $bulanArray = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];

        foreach ($bulanArray as $index => $bulan) :
            $data = isset($pembayaran[$index + 1]) ? $pembayaran[$index + 1] : null;
        
        ?>
            <tr>
                <td><?php echo $bulan; ?></td>
                <td><?php echo $data ? "Rp " . number_format($data['spp'], 0, ',', '.') : '-'; ?></td>
                <td><?php echo $data ? "Rp " . number_format($data['tabungan'], 0, ',', '.') : '-'; ?></td>
                <td><?php echo $data ? "Rp " . number_format($data['ekstra'], 0, ',', '.') : '-'; ?></td>
                <td><?php echo $data ? "Rp " . number_format($data['total'], 0, ',', '.') : '-'; ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
</div>
<div class="modal-footer">
<a href="index.php?page=bayar&nis=<?php echo $nis; ?>" class="btn btn-primary">Input Pembayaran</a>
<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
</div>

                    </div>
                </div>
            </div>
</td>
            </tr>     
            <!-- Modal mapel untuk setiap siswa -->
            <div class="modal fade" id="detailModal<?php echo $row['nis']; ?>" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="detailModalLabel">Detail Siswa</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <!-- mapel Siswa -->
                           
<?php
$nis = $row['nis'];
$sqlNilai = "
    SELECT
        s.nis,
        s.nama,
        m.id_mapel,
        m.nama_mapel,
        COALESCE(n.nilai, '-') AS nilai
    FROM tb_siswa s
    LEFT JOIN tb_mapel m ON 1 = 1
    LEFT JOIN tb_nilai n ON s.nis = n.nis AND m.id_mapel = n.id_mapel
    WHERE s.nis = :nis
    ORDER BY m.id_mapel
";

$stmtNilai = $pdo->prepare($sqlNilai);
$stmtNilai->execute(['nis' => $nis]);

$rowSiswa = $stmtNilai->fetch(PDO::FETCH_ASSOC);
?>

<?php if ($rowSiswa) : ?>
<div class="card shadow-sm">
    <div class="card-body">
        <h5 class="card-title text-center mb-4">Nilai Mata Pelajaran</h5>
        <div class="container">
            <?php
            do {
            ?>
            <div class="row">
                <div class="col-4"><strong><?php echo htmlspecialchars($rowSiswa['nama_mapel']); ?></strong></div>
                <div class="col-8"><span><?php echo htmlspecialchars($rowSiswa['nilai']); ?></span></div>
            </div>
            <?php
            } while ($rowSiswa = $stmtNilai->fetch(PDO::FETCH_ASSOC));
            ?>
        </div>
    </div>
</div>
<?php else : ?>
<div class="alert alert-danger mt-4 text-center">
    <i class="fas fa-exclamation-circle"></i> Nilai untuk NIS <?php echo $nis; ?> tidak ditemukan.
</div>
<?php endif; ?>

<div class="modal-footer">
<a href="index.php?page=nilai&nis=<?php echo $nis; ?>" class="btn btn-primary">Input Nilai</a>
<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
</div>                
                    </div>
                </div>
            </div>
        <?php endforeach; ?>

        

                             
    </tbody>
</table>
</div>

</body>
</html>
