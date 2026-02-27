<?php
require 'koneksi.php';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

if (isset($_POST['daftar'])) {

    $username = htmlspecialchars($_POST['username']);
    $email    = htmlspecialchars($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Cek email sudah ada atau belum
    $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_fetch_assoc($result)) {
        $error = "Email sudah terdaftar!";
    } else {

        // Insert user baru
        $stmt = mysqli_prepare($conn, 
            "INSERT INTO users (username, email, password) VALUES (?, ?, ?)"
        );
        mysqli_stmt_bind_param($stmt, "sss", $username, $email, $password);
        mysqli_stmt_execute($stmt);

        if (mysqli_stmt_affected_rows($stmt) > 0) {
            echo "<script>alert('Akun berhasil dibuat!');document.location.href='index.php';</script>";
            exit;
        } else {
            $error = "Gagal daftar!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Daftar</title>
<link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>

<body style="background-image: url('img/bg.jpeg');" 
class="bg-cover bg-center min-h-screen flex items-center justify-center">

<div class="bg-white p-8 rounded-2xl shadow-2xl w-full max-w-md">
<h2 class="text-3xl font-bold text-center mb-6">Daftar</h2>

<?php if(isset($error)) : ?>
<p class="text-red-500 text-center mb-3"><?= $error; ?></p>
<?php endif; ?>

<form method="POST" class="space-y-4">
<input type="text" name="username" placeholder="Username" required 
class="w-full p-2 border rounded">

<input type="email" name="email" placeholder="Email" required 
class="w-full p-2 border rounded">

<input type="password" name="password" placeholder="Password" required 
class="w-full p-2 border rounded">

<button type="submit" name="daftar" 
class="w-full bg-indigo-600 text-white py-2 rounded hover:bg-indigo-700">
Daftar
</button>
</form>

<p class="text-center text-sm mt-4">
Sudah punya akun? 
<a href="index.php" class="text-blue-600">Login</a>
</p>
</div>

</body>
</html>