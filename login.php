<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>

<style>
    body {
        background-color: #f4f7fe;
        font-family: Arial, sans-serif;
        margin: 0;
    }

    form {
        background-color: #ffffff;
        padding: 20px;
        width: 250px;
        margin: 15% auto;
        display: flex;
        flex-direction: column;
        border: 1px solid #d1d5db;
        border-radius: 6px;
    }

    label {
        margin-bottom: 5px;
        font-size: 14px;
        color: #374151;
    }

    input {
        padding: 8px;
        border: 1px solid #cbd5e1;
        border-radius: 4px;
        margin-bottom: 12px;
        font-size: 14px;
    }

    button {
        background-color: #3b82f6;
        color: white;
        border: none;
        padding: 8px;
        border-radius: 5px;
        font-size: 14px;
    }

    button:hover {
        background-color: #2563eb;
        cursor: pointer;
    }

    a {
        margin-top: 10px;
        font-size: 13px;
        text-align: center;
        color: #3b82f6;
    }
</style>
</head>
<body>

<form action="autentikasi.php" method="post">
    <label for="username">Username</label>
    <input type="text" name="username" id="username" placeholder="Username" required>

    <label for="password">Password</label>
    <input type="password" name="password" id="password" placeholder="Password" required>

    <button type="submit">Login</button>
    <a href="registrasi.php">Belum punya akun? Daftar di sini</a>
</form>

</body>
</html>

<?php
if(isset($_GET['error'])){
    echo 'login gagal, silahkan coba lagi';
}
?>
