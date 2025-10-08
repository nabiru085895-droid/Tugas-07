<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Jadwal Sekolah</title>
</head>
<body>
    <h2>Tambah Jadwal Pelajaran</h2>
    <form method="post">
        Hari: <input type="text" name="hari" required><br><br>
        Mata Pelajaran: <input type="text" name="mapel" required><br><br>
        Guru: <input type="text" name="guru" required><br><br>
        Jam Mulai: <input type="time" name="jam_mulai" required><br><br>
        Jam Selesai: <input type="time" name="jam_selesai" required><br><br>
        Ruangan: <input type="text" name="ruangan" required><br><br>
        <input type="submit" name="simpan" value="Simpan">
    </form>

    <?php
    if(isset($_POST['simpan'])){
        $hari = $_POST['hari'];
        $mapel = $_POST['mapel'];
        $guru = $_POST['guru'];
        $jam_mulai = $_POST['jam_mulai'];
        $jam_selesai = $_POST['jam_selesai'];
        $ruangan = $_POST['ruangan'];

        $sql = "INSERT INTO data_jadwal (hari, mapel, guru, jam_mulai, jam_selesai, ruangan)
                VALUES ('$hari', '$mapel', '$guru', '$jam_mulai', '$jam_selesai', '$ruangan')";
        $koneksi->query($sql);
        header("Location: index.php");
    }
    ?>
</body>
</html>
