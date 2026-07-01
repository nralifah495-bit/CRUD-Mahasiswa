<?php
include "koneksi.php";

if (isset($_POST['simpan'])) {
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $prodi = $_POST['prodi'];

    $query = "INSERT INTO mahasiswa (nim, nama, prodi)
              VALUES ('$nim', '$nama', '$prodi')";

   if(mysqli_query($conn, $query)){
    echo "Data berhasil disimpan";
}else{
    echo mysqli_error($conn);
}
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
    <link rel="manifest" href="manifest.json">
<meta name="theme-color" content="#2196f3">
</head>
<body>
    

    <h1>CRUD Data Mahasiswa</h1>

<form id="formMahasiswa" method="POST">
   <label>NIM</label><br>
<input type="text" id="nim" name="nim">

<label>Nama</label><br>
<input type="text" id="nama" name="nama">

<label>Prodi</label><br>
<input type="text" id="prodi" name="prodi">

<button type="submit" name="simpan">Simpan</button>
</form>
<h2>Data Mahasiswa</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>NIM</th>
        <th>Nama</th>
        <th>Prodi</th>
        <th>Aksi</th>
    </tr>

    <?php
    $data = mysqli_query($conn, "SELECT * FROM mahasiswa");

    while($row = mysqli_fetch_assoc($data)){
    ?>

    <tr>
        <td><?= $row['nim']; ?></td>
        <td><?= $row['nama']; ?></td>
        <td><?= $row['prodi']; ?></td>
        <td>
            <a href="edit.php?id=<?= $row['id']; ?>">Edit</a>
            <a href="hapus.php?id=<?= $row['id']; ?>" onclick="return confirm('Yakin ingin menghapus data?')">Hapus</a>
        </td>
    </tr>

    <?php } ?>

</table>
<script src="script.js"></script>

<script>
if ("serviceWorker" in navigator) {
    navigator.serviceWorker.register("service-worker.js")
    .then(() => console.log("Service Worker berhasil didaftarkan"))
    .catch(err => console.log(err));
}
</script>
</body>
</html>