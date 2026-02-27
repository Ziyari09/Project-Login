<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">

<div class="bg-white p-8 rounded shadow text-center">
<h1 class="text-2xl font-bold mb-4">
Halo, <?= $_SESSION['username']; ?> 👋
</h1>

<a href="logout.php" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">
Logout
</a>
</div>

</body>
</html>