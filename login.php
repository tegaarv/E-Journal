<?php
// =====================================================
// LOGIN LOGIC (HARUS DIATAS SEBELUM OUTPUT HTML)
// =====================================================

session_start(); 
include('includes/db_connect.php');

$login_message = "";

// Jika POST dari form login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Ambil input
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Validasi
    if (empty($username) || empty($password)) {
        $login_message = "<div class='alert alert-danger text-center'>Isi semua field terlebih dahulu.</div>";
    } else {

        // Cek username
        $stmt = $conn->prepare("
            SELECT id, username, password, full_name, role 
            FROM users 
            WHERE username = ?
        ");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {

            $user = $result->fetch_assoc();

            // Verifikasi password
            if (password_verify($password, $user['password'])) {

                // Prevent Session Fixation
                session_regenerate_id(true);

                // Data session
                $_SESSION['user_id']   = $user['id'];
                $_SESSION['username']  = $user['full_name'];
                $_SESSION['user_role'] = $user['role'];
                $_SESSION['new_login'] = true;

                // Redirect
                header("Location: index.php");
                exit();
            } else {
                $login_message = "<div class='alert alert-danger text-center'>Password salah.</div>";
            }

        } else {
            $login_message = "<div class='alert alert-danger text-center'>Username tidak ditemukan.</div>";
        }

        $stmt->close();
    }
}
?>

<?php include('includes/header.php'); ?>
<!-- HTML dimulai SETELAH header.php -->

<style>
body {
    background: #f3efff;
    font-family: 'Poppins', sans-serif;
}

h2 {
    font-weight: 700;
    color: #4A148C;
    text-align: center;
    margin-bottom: 18px;
}

.login-card {
    background: #ffffff;
    padding: 32px;
    border-radius: 16px;
    border: 1px solid #ececec;
    box-shadow: 0 6px 20px rgba(0,0,0,0.06);
}

label {
    font-weight: 600;
    color: #4A148C;
}

.form-control {
    border-radius: 10px;
    border: 1px solid #c5add8;
}

.btn-purple {
    background: #4A148C;
    border: none;
    border-radius: 10px;
    padding: 10px;
    font-size: 15px;
    width: 100%;
    font-weight: 600;
}

.btn-purple:hover {
    background: #380c6a;
}

.register-link {
    display: block;
    text-align: center;
    margin-top: 12px;
    font-weight: 500;
    color: #4A148C;
}
</style>

<div class="row justify-content-center mt-5 mb-4">
    <div class="col-md-5">

        <!-- Pesan Error -->
        <?php if (!empty($login_message)) echo $login_message; ?>

        <div class="login-card">
            <h2>Login Pengguna</h2>

            <form method="POST" action="login.php">

                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" class="form-control" name="username" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" class="form-control" name="password" required>
                </div>

                <button type="submit" class="btn-purple">Login</button>

                <a href="register.php" class="register-link">
                    Belum punya akun? Daftar di sini
                </a>

            </form>

        </div>
    </div>
</div>

<footer class="text-center mt-4 mb-3" style="color:#4A148C; font-size:13px; background:#ffffff; padding:12px;">
    &copy; <?php echo date('Y'); ?> FKIP Universitas Lampung — All Rights Reserved.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

<?php
if (isset($conn) && $conn instanceof mysqli) {
    $conn->close();
}
?>
