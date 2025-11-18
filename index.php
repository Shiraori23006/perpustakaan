<?php
session_start();
include 'koneksi.php';

if(isset($_POST['tambah'])){
    $judul = $_POST['judul'];
    $penggarang = $_POST['penggarang'];
    $tahun = $_POST['tahun'];
    mysqli_query($conn, "INSERT INTO buku (judul, penggarang, tahun) VALUES ('$judul', '$penggarang', '$tahun')");

    header("Location: index.php");
    exit;
}

if(isset($_POST['update'])){
    $id = $_POST['id'];
    $judul = $_POST['judul'];
    $penggarang = $_POST['penggarang'];
    $tahun = $_POST['tahun'];

    mysqli_query($conn, "UPDATE buku SET judul='$judul', penggarang='$penggarang', tahun='$tahun' WHERE id='$id'");
    header("Location: index.php");
    exit;
}

if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM buku WHERE id='$id'");
}

if(isset($_GET['cari'])){
    $cari = mysqli_real_escape_string($conn, $_GET['cari']);
    $sql = "SELECT * FROM buku WHERE judul LIKE '%$cari%' OR penggarang LIKE '%$cari%' OR tahun LIKE '%$cari%'";
}else{
    $sql = "SELECT * FROM buku";
}

$data = mysqli_query($conn, $sql);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <style>
    body {
        background-color: #f4f7fe;
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 30px;
        display: flex;
        justify-content: center;
        align-items: flex-start;
        min-height: 100vh;
    }

    .container {
        width: 600px;
        background: white;
        padding: 20px 30px;
        border-radius: 10px;
        text-align: center;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    form {
        margin-bottom: 25px;
        text-align: left;
    }

    label {
        font-weight: bold;
    }

    input {
        width: 100%;
        padding: 6px;
        margin-top: 5px;
        border-radius: 5px;
        border: 1px solid #ccc;
    }

    button {
        background-color: #3b82f6;
        color: white;
        border-radius: 5px;
        padding: 8px;
        width: 100%;
        margin-top: 10px;
        border: none;
    }
    button:hover {
        background-color: #2563eb;
        cursor: pointer;
    }

    a {
        text-decoration: none;
        font-size: 14px;
        margin-top: 10px;
    }
    .link {
        color: #3b82f6;
        cursor: pointer;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        text-align: center;
        margin-top: 15px;
    }
    table th, table td {
        padding: 10px;
        border: 1px solid #ddd;
    }

    #editPopup {
        display:none;
        position:fixed;
        top:0; left:0;
        width:100%; height:100%;
        background:rgba(0,0,0,0.5);
        justify-content:center;
        align-items:center;
    }
    .popup-box {
        background:white;
        padding:20px;
        width:300px;
        border-radius:10px;
    }
</style>


</head>
<body>

<div class="container">

    <h2>Tambah Buku</h2>
    <form action="" method="post">
        <label>Judul:</label>
        <input type="text" name="judul" required><br><br>

        <label>Penggarang:</label>
        <input type="text" name="penggarang" required><br><br>

        <label>Tahun:</label>
        <input type="text" name="tahun" required><br><br>

        <button type="submit" name="tambah">Tambah Buku</button>
    </form>

    <form method="GET" style="text-align:center;">
        <input type="text" name="cari" placeholder="Cari buku/Penggarang">
        <button type="submit">Cari</button><br><br>
        <a href="index.php">Refresh</a>
    </form>

    <h2>Daftar Buku</h2>

    <table>
        <tr>
            <th>No.</th>
            <th>Judul</th>
            <th>Penggarang</th>
            <th>Tahun</th>
            <th>Aksi</th>
        </tr>

        <?php $no=1; while($b = mysqli_fetch_array($data)) { ?>
        <tr>
            <td><?=$no++?></td>
            <td><?=$b['judul']?></td>
            <td><?=$b['penggarang']?></td>
            <td><?=$b['tahun']?></td>
            <td>
                <a class="link" onclick="openEditPopup('<?=$b['id']?>','<?=$b['judul']?>','<?=$b['penggarang']?>','<?=$b['tahun']?>')">Edit</a>
                | 
                <a class="link" href="?hapus=<?=$b['id']?>" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>

    <div id="editPopup">
        <div class="popup-box">
            <h3>Edit Buku</h3>
            <form method="post">
                <input type="hidden" name="id" id="edit_id">
            
                Judul:<br>
                <input type="text" name="judul" id="edit_judul" required><br><br>
            
                Penggarang:<br>
                <input type="text" name="penggarang" id="edit_penggarang" required><br><br>
            
                Tahun:<br>
                <input type="text" name="tahun" id="edit_tahun" required><br><br>
            
                <button type="submit" name="update">Update</button>
                <button type="button" onclick="closeEditPopup()">Batal</button>
            </form>
        </div>
    </div>


</div>
</body>
</html>

<script>
function openEditPopup(id, judul, penggarang, tahun){
    document.getElementById("editPopup").style.display = "flex";
    document.getElementById("edit_id").value = id;
    document.getElementById("edit_judul").value = judul;
    document.getElementById("edit_penggarang").value = penggarang;
    document.getElementById("edit_tahun").value = tahun;
}

function closeEditPopup(){
    document.getElementById("editPopup").style.display = "none";
}
</script>
