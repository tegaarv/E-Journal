<?php
include('includes/db_connect.php');
include('includes/header.php'); // Mengandung session_start()

// Logika pendaftaran
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $username   = trim($_POST['username']);
    $password   = trim($_POST['password']);
    $full_name  = trim($_POST['full_name']);
    $role       = $_POST['role']; // role dipilih dari form (pembaca / penulis)

    // Validasi role agar tidak bisa memilih admin melalui inspect element
    if ($role !== 'penulis' && $role !== 'pembaca') {
        $role = 'pembaca';
    }

    // HASH Password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // ---- CEK USERNAME SUDAH ADA ----
    $check_stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $check_stmt->bind_param("s", $username);
    $check_stmt->execute();
    $check_stmt->store_result();

    if ($check_stmt->num_rows > 0) {
        $register_message = "<div class='alert alert-danger'>Username sudah digunakan. Coba yang lain.</div>";
    } else {

        // ---- PROSES INSERT ----
        $stmt = $conn->prepare("INSERT INTO users (username, password, full_name, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $username, $hashed_password, $full_name, $role);

        if ($stmt->execute()) {
            $register_message = "<div class='alert alert-success'>
                Pendaftaran berhasil! Silakan <a href='login.php'>Login</a>.
            </div>";
        } else {
            $register_message = "<div class='alert alert-danger'>
                Pendaftaran gagal. Terjadi kesalahan pada server.
            </div>";
        }

        $stmt->close();
    }
    $check_stmt->close();
}
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <h2 class="mb-4">Daftar Akun Baru</h2>

        <?php if (isset($register_message)) echo $register_message; ?>

        <form method="POST" action="register.php">

            <div class="mb-3">
                <label for="full_name" class="form-label">Nama Lengkap</label>
                <input type="text" class="form-control" id="full_name" name="full_name" required>
            </div>

            <div class="mb-3">
                <label for="username" class="form-label">Username (untuk Login)</label>
                <input type="text" class="form-control" id="username" name="username" required>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>

            <!-- ROLE SELECTION -->
            <div class="mb-3">
                <label for="role" class="form-label">Daftar Sebagai</label>
                <select class="form-control" id="role" name="role" required>
                    <option value="pembaca">Pembaca (User Biasa)</option>
                    <option value="penulis">Penulis (Bisa unggah artikel)</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Daftar</button>
            <a href="login.php" class="btn btn-link">Sudah punya akun? Login di sini.</a>

        </form>
    </div>
</div>

<?php
include('includes/footer.php');
$conn->close();
?>
