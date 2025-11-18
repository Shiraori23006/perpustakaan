<?php
session_start();
unset($_SESSION['reg_success']);
include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register</title>
<style>

body {
    font-family: Arial, sans-serif;
    background: #f4f7fe;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}
form {
    background: white;
    padding: 20px;
    width: 300px;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}
label {
    display: block;
    margin-top: 10px;
    font-weight: bold;
}
input {
    width: 100%;
    padding: 8px;
    margin-top: 5px;
    border-radius: 5px;
    border: 1px solid #ccc;
}
button {
    width: 100%;
    margin-top: 15px;
    padding: 10px;
    background: #3b82f6;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}
button:hover {
    background: #2563eb;
}
.msg {
    margin-top: 15px;
    text-align: center;
    padding: 10px;
    border-radius: 5px;
}
.success {
    background: #d1fae5;
    color: #065f46;
}
.error {
    background: #fee2e2;
    color: #991b1b;
}
</style>
</head>
<body>

<form action="proses-registrasi.php" method="post">
    <h3 style="text-align:center; margin-bottom:10px;">Register</h3>

    <label for="username">Username</label>
    <input type="text" id="username" name="username" required>

    <label for="password">Password</label>
    <input type="password" id="password" name="password" required>

    <label for="password2">Konfirmasi Password</label>
    <input type="password" id="password2" name="password2" required>

    <button type="submit">Register</button>

    <?php if(isset($_SESSION['reg_error'])) { ?>
        <div class="msg error"><?= $_SESSION['reg_error']; ?></div>
    <?php unset($_SESSION['reg_error']); } ?>

    <?php if(isset($_SESSION['reg_success'])) { ?>
        <div class="msg success"><?= $_SESSION['reg_success']; ?></div>
    <?php unset($_SESSION['reg_success']); } ?>
</form>

</body>
</html>
