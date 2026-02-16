<?php
require 'koneksi.php';
session_start();

$error = '';
if (isset($_SESSION['username'])) {
    header('Location: index.php'); exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $repass = $_POST['repassword'] ?? '';

    if ($name === '' || $username === '' || $email === '' || $password === '' || $repass === '') {
        $error = 'Semua field wajib diisi.';
    } elseif ($password !== $repass) {
        $error = 'Password dan Re-Password tidak cocok.';
    } else {
        // cek username/email
        $stmt = mysqli_prepare($con, "SELECT id FROM users WHERE username = ? OR email = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, 'ss', $username, $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        if (mysqli_stmt_num_rows($stmt) > 0) {
            $error = 'Username atau email sudah terdaftar.';
            mysqli_stmt_close($stmt);
        } else {
            mysqli_stmt_close($stmt);
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = mysqli_prepare($con, "INSERT INTO users (username,name,email,password) VALUES (?,?,?,?)");
            mysqli_stmt_bind_param($stmt, 'ssss', $username, $name, $email, $hash);
            $ok = mysqli_stmt_execute($stmt);
            if ($ok) {
                $_SESSION['username'] = $username;
                // ambil user_id
                $user_id = mysqli_insert_id($con);
                $_SESSION['user_id'] = $user_id;
                header('Location: index.php'); exit;
            } else {
                $error = 'Gagal menyimpan data: ' . mysqli_error($con);
            }
            mysqli_stmt_close($stmt);
        }
    }
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Register</title>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container">
  <div class="row justify-content-center mt-5">
    <div class="col-md-5">
      <div class="card p-4">
        <h4 class="card-title text-center">Sign Up</h4>
        <?php if ($error): ?>
          <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <form method="post" action="register.php">
          <div class="form-group">
            <label>Nama</label>
            <input name="name" class="form-control" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
          </div>
          <div class="form-group">
            <label>Alamat Email</label>
            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
          </div>
          <div class="form-group">
            <label>Username</label>
            <input name="username" class="form-control" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
          </div>
          <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" class="form-control">
          </div>
          <div class="form-group">
            <label>Re-Password</label>
            <input type="password" name="repassword" class="form-control">
          </div>
          <button class="btn btn-primary btn-block" type="submit">Register</button>
          <p class="mt-2 text-center">Sudah punya account? <a href="login.php">Login</a></p>
        </form>
      </div>
    </div>
  </div>
</div>
</body>
</html>
