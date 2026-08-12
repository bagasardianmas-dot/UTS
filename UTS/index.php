<?php
require_once 'user.php';

$user = new User();

// Tambah data (jika form disubmit)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $NIM = $_POST['NIM'];
    $kode_jurusan = $_POST['kode_jurusan'];
    $gender = $_POST['gender'];
    $tempat = $_POST['tempat'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $alamat = $_POST['alamat'];
    $no_hp = $_POST ['no_hp'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    if ($user->create($nama, $email, $NIM, $kode_jurusan, $gender, $tempat, $tanggal_lahir, $alamat, $no_hp, $password)) {
        echo "<p>Data berhasil ditambahkan!</p>";
    } else {
        echo "<p>Gagal menambahkan data.</p>";
    }
}

// Hapus data (jika link hapus diklik)
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $user->delete($id);
    header("Location: index.php");
    exit;
}
?>

<h2>Tambah Pengguna</h2>
<form method="POST" action="">
    <input type="text" name="nama" placeholder="Nama" required><br><br>
    <input type="email" name="email" placeholder="Email" required><br><br>
    <input type="NIM" name= "NIM" placeholder= "NIM" required><br><br>
    <input type= "kode_jurusan" name= "kode_jurusan" placeholder= "kode_jurusan" required><br><br>
    <input type= "gender" name= "gender" placeholder="gender" required><br><br>
    <input type= "tempat" name= "tempat" placeholder= "tempat" required><br><br>
    <input type= "tanggal_lahir" name= "tanggal_lahir" placeholder= "tanggal_lahir required"><br><br>
    <input type= "alamat" name= "alamat" placeholder= "alamat" required><br><br>
    <input type= "no_hp" name= "no_hp" placeholder= "no_hp" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>
    <button type="submit">Simpan</button>
</form>

<hr>

<h2>Daftar Pengguna</h2>
<table border="1" cellpadding="6">
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Email</th>
        <th>NIM</th>
        <th>kode_jurusan</th>
        <th>gender</th>
        <th>tempat</th>
        <th>tanggal_lahir</th>
        <th>alamat</th>
        <th>no_hp</th>
        <th>Aksi</th>
    </tr>

    <?php
    $data = $user->readAll();
    if ($data->num_rows > 0) {
        while ($row = $data->fetch_assoc()) {
            echo "
            <tr>
                <td>{$row['id']}</td>
                <td>{$row['nama']}</td>
                <td>{$row['email']}</td>
                <td>{$row['NIM']}</td>
                <td>{$row['kode_jurusan']}</td>
                <td>{$row['gender']}</td>
                <td>{$row['tempat']}</td>
                <td>{$row['tanggal_lahir']}</td>
                <td>{$row['alamat']}</td>
                <td>{$row['no_hp']}</td>
                <td>
                    <a href='?hapus={$row['id']}'>Hapus</a>
                    <a href='?Edit={$row['id']}'>Edit</a>
                </td>
            </tr>";
        }
    } else {
        echo "<tr><td colspan='4'>Belum ada data</td></tr>";
    }
    ?>
</table>
