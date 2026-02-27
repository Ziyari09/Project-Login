<?php
session_start();
require 'koneksi.php';

if (isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

    if (mysqli_num_rows($result) === 1) {

        $row = mysqli_fetch_assoc($result);

        if (password_verify($password, $row['password'])) {

            $_SESSION['login'] = true;
            $_SESSION['username'] = $row['username'];

            header("Location: dashboard.php");
            exit;
        }
    }

    $error = true;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body style="background-image: url('img/bg.jpeg');" class=" bg-cover bg-center h-screen min-h-screen flex items-center justify-center">

<div class="bg-white shadow-2xl rounded-2xl p-8 w-full max-w-md">
<h2 class="text-3xl font-bold text-center mb-6">Login</h2>

<?php if(isset($error)) : ?>
<p class="text-red-500 text-center mb-3">Email atau Password salah!</p>
<?php endif; ?>

<form method="POST" class="space-y-4">
<input type="email" name="email" placeholder="Email" required class="w-full p-2 border rounded">
<input type="password" name="password" placeholder="Password" required class="w-full p-2 border rounded">

<button type="submit" name="login" class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">
Masuk
</button>
</form>

<p class="text-center text-sm mt-4">
Belum punya akun? <a href="daftar.php" class="text-blue-600">Daftar</a>
</p>
</div>

</body>
</html>