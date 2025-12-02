<?php
session_start();
require_once 'config.php'; 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Cek apakah username ada di tb_siswa atau tb_user
    try {
        $stmt = $pdo->prepare("SELECT * FROM tb_user WHERE user = :username");
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            if (password_verify($password, $user['pass'])) {
                // Set session
                $_SESSION['user_id'] = $user['id_user'];
                $_SESSION['user'] = $user['user'];
                $_SESSION['level'] = $user['lvl'];

                // Redirect sesuai dengan level
                if ($user['lvl'] == 'admin') {
                    header('Location: index.php');  // Redirect ke halaman admin
                } elseif ($user['lvl'] == 'petugas') {
                    header('Location: index.php');  // Redirect ke halaman petugas
                } elseif ($user['lvl'] == 'wakasek') {
                    header('Location: index.php');  // Redirect ke halaman wakasek
                } elseif ($user['lvl'] == 'walikelas') {
                    header('Location: index.php');  // Redirect ke halaman walikelas
                }
                exit;
            } else {
                $error = "Invalid username or password";
            }
        } else {
            // Cek di tb_siswa jika user tidak ditemukan di tb_user
            $stmt = $pdo->prepare("SELECT * FROM tb_siswa WHERE user = :username");
            $stmt->bindParam(':username', $username);
            $stmt->execute();
            $siswa = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($siswa) {
                if (password_verify($password, $siswa['pass'])) {
                    // Set session untuk siswa
                    $_SESSION['nis'] = $siswa['nis'];
                    $_SESSION['nama'] = $siswa['nama'];

                    header('Location: index.php');  // Redirect ke halaman siswa
                    exit;
                } else {
                    $error = "Invalid username or password";
                }
            } else {
                $error = "Invalid username or password";
            }
        }
    } catch (PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}
?>

<?php if (isset($error)): ?>
    <div class="alert alert-danger"><?php echo $error; ?></div>
<?php endif; ?>
