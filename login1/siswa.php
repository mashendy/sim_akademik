
<?php
include 'config.php';
$nis=$_SESSION['nis'];
// Query untuk mengambil kelas
                          $query_kelas = "SELECT * FROM tb_kelas";
                          $stmt_kelas = $pdo->prepare($query_kelas);
                          $stmt_kelas->execute();
                          $kelas_list = $stmt_kelas->fetchAll(PDO::FETCH_ASSOC);

                         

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

// Menangani form edit siswa
if (isset($_POST['update'])) {
    $nis = $_POST['nis'];
    $nama = $_POST['nama'];
    $id_kelas = $_POST['id_kelas'];
    $jk = $_POST['jk'];
    $user = $_POST['user'];
    $foto = $_FILES['foto'];

    $foto_name = $_POST['foto_lama']; // Menggunakan foto lama jika tidak ada foto baru
    if ($foto['error'] == 0) {
        $file_ext = pathinfo($foto['name'], PATHINFO_EXTENSION);
        $foto_name = time() . '-' . basename($foto['name']);
        $target_file = 'uploads/' . $foto_name;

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
        $query = "UPDATE tb_siswa SET nama = :nama, id_kelas = :id_kelas, jk = :jk, user = :user, foto = :foto 
                  WHERE nis = :nis";
        $stmt_update = $pdo->prepare($query);
        $stmt_update->bindParam(':nis', $nis);
        $stmt_update->bindParam(':nama', $nama);
        $stmt_update->bindParam(':id_kelas', $id_kelas);
        $stmt_update->bindParam(':jk', $jk);
        $stmt_update->bindParam(':user', $user);
        $stmt_update->bindParam(':foto', $foto_name);

        if ($stmt_update->execute()) {
            echo "<script>
                    Swal.fire({
                        icon: 'success',
                        title: 'Sukses',
                        text: 'Data siswa berhasil diperbarui!',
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
                        text: 'Terjadi kesalahan saat memperbarui data.',
                        confirmButtonText: 'OK'
                    });
                </script>";
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}

// Menangani penghapusan data siswa
if (isset($_GET['delete'])) {
    $nis = $_GET['delete'];
    try {
        $query = "DELETE FROM tb_siswa WHERE nis = :nis";
        $stmt_delete = $pdo->prepare($query);
        $stmt_delete->bindParam(':nis', $nis);

        if ($stmt_delete->execute()) {
            echo "<script>
                    Swal.fire({
                        icon: 'success',
                        title: 'Sukses',
                        text: 'Data siswa berhasil dihapus!',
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
                        text: 'Terjadi kesalahan saat menghapus data.',
                        confirmButtonText: 'OK'
                    });
                </script>";
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}

// Menampilkan data siswa untuk tabel
$sqlSiswa = "SELECT s.nis, s.nama, k.nama_kelas, s.jk, s.user, s.foto FROM tb_siswa s LEFT JOIN tb_kelas k ON s.id_kelas = k.id_kelas
where s.nis = '$nis'";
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
                       

                        <!-- Tombol Detail -->
                        <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#detailModal<?php echo $row['nis']; ?>">Detail</button>
                    </td>
                </tr>

               
                
                <!-- Modal Detail untuk setiap siswa -->
                <div class="modal fade" id="detailModal<?php echo $row['nis']; ?>" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="detailModalLabel">Detail Siswa</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <!-- Detail Siswa -->
                                <div class="row mb-3">
                                    <label for="nis" class="col-3">NIS</label>
                                    <div class="col"><input type="text" class="form-control" value="<?php echo $row['nis']; ?>" readonly></div>
                                </div>
                                <div class="row mb-3">
                                    <label for="nama" class="col-3">Nama Siswa</label>
                                    <div class="col"><input type="text" class="form-control" value="<?php echo htmlspecialchars($row['nama']); ?>" readonly></div>
                                </div>
                                <div class="row mb-3">
                                    <label for="id_kelas" class="col-3">Kelas</label>
                                    <div class="col"><input type="text" class="form-control" value="<?php echo htmlspecialchars($row['nama_kelas']); ?>" readonly></div>
                                </div>
                                <div class="row mb-3">
                                    <label for="jk" class="col-3">Jenis Kelamin</label>
                                    <div class="col"><input type="text" class="form-control" value="<?php echo ucfirst($row['jk']); ?>" readonly></div>
                                </div>
                                <div class="row mb-3">
                                    <label for="user" class="col-3">Username</label>
                                    <div class="col"><input type="text" class="form-control" value="<?php echo htmlspecialchars($row['user']); ?>" readonly></div>
                                </div>
                                <div class="row mb-3">
                                    <label for="foto" class="col-3">Foto</label>
                                    <div class="col">
                                        <img src="uploads/<?php echo htmlspecialchars($row['foto']); ?>" width="100" class="mt-2" alt="Foto">
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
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
