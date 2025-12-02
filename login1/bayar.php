<?php 
if (isset($_GET['nis'])) { 
    $nis = $_GET['nis'];
} else {
    die('NIS tidak ditemukan!');
}

try {
    // Mengambil data bulan yang sudah dibayar
    $sqlBayar = "
        SELECT b.bulan
        FROM tb_pembayaran b
        WHERE b.nis = :nis AND b.bulan IS NOT NULL
        GROUP BY b.bulan
        ORDER BY b.bulan
    ";
    $stmtBayar = $pdo->prepare($sqlBayar);
    $stmtBayar->execute(['nis' => $nis]);
    $pembayaran = $stmtBayar->fetchAll(PDO::FETCH_COLUMN);
} catch (Exception $e) {
    die('Gagal mengambil data pembayaran: ' . $e->getMessage());
}

$bulanArray = [
    'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
];
?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<div class="container mt-5">
    <div class="card">
        <div class="card-header">
            <h4>Input Pembayaran</h4>
        </div>
        <div class="card-body">
            <form action="" method="POST">
                <input type="hidden" name="nis" value="<?= htmlspecialchars($nis); ?>">
                <div class="form-group">
                    <label for="bulan">Bulan</label>
                    <select class="form-control" id="bulan" name="bulan" required>
                        <?php foreach ($bulanArray as $index => $bulan): ?>
                            <option value="<?= $index + 1; ?>" 
                                <?= in_array($index + 1, $pembayaran) ? 'disabled' : ''; ?>>
                                <?= $bulan; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="spp">SPP</label>
                    <input type="number" name="spp" class="form-control" id="spp" min="0" placeholder="Masukkan jumlah SPP" required>
                </div>
                <div class="form-group">
                    <label for="tabungan">Tabungan</label>
                    <input type="number" name="tabungan" class="form-control" id="tabungan" min="0" placeholder="Masukkan jumlah Tabungan" required>
                </div>
                <div class="form-group">
                    <label for="extra">Extra</label>
                    <input type="number" name="ekstra" class="form-control" id="extra" min="0" placeholder="Masukkan jumlah Extra" required>
                </div>
                <div class="form-group">
                    <button type="submit" name="bayar" class="btn btn-primary">Submit Pembayaran</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
if (isset($_POST['bayar'])) {
    $nis = $_POST['nis'];
    $bulan = $_POST['bulan'];
    $spp = $_POST['spp'];
    $tabungan = $_POST['tabungan'];
    $ekstra = $_POST['ekstra'];
    $iduser = 1;

    // Validasi input
    if (empty($nis) || empty($bulan) || empty($spp) || empty($tabungan) || empty($ekstra)) {
        echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Semua kolom harus diisi!',
                confirmButtonText: 'OK'
            });
        </script>";
        exit;
    }

    try {
        $pdo->beginTransaction();

        // Query untuk menyimpan data pembayaran
        $sql = "
            INSERT INTO tb_pembayaran (nis, bulan, jenis, jumlah, id_user)
            VALUES 
            (:nis, :bulan, 'SPP', :spp, :id_user),
            (:nis, :bulan, 'Tabungan', :tabungan, :id_user),
            (:nis, :bulan, 'Ekstra', :ekstra, :id_user)
        ";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':nis', $nis);
        $stmt->bindParam(':bulan', $bulan);
        $stmt->bindParam(':spp', $spp);
        $stmt->bindParam(':tabungan', $tabungan);
        $stmt->bindParam(':ekstra', $ekstra);
        $stmt->bindParam(':id_user', $iduser);
        $stmt->execute();

        $pdo->commit();
        echo "<script>
            Swal.fire({
                icon: 'success',
                title: 'Sukses',
                text: 'Data pembayaran berhasil diinput!',
                confirmButtonText: 'OK'
            }).then(() => {
                window.location.href = 'index.php';
            });
        </script>";

    } catch (Exception $e) {
        $pdo->rollBack();
        echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: '". addslashes($e->getMessage()) ."',
                confirmButtonText: 'OK'
            });
        </script>";
    }
}
?>
