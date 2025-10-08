<?php 
include "koneksi.php"; 
$id = $_GET['id'];
$data = $koneksi->query("SELECT * FROM data_jadwal WHERE id_jadwal=$id");
$row = $data->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Jadwal Sekolah</title>
</head>
<body>
    <h2>Edit Jadwal Pelajaran</h2>
    <form method="post">
        Hari: <input type="text" name="hari" value="<?php echo $row['hari']; ?>" required><br><br>
        Mata Pelajaran: <input type="text" name="mapel" value="<?php echo $row['mapel']; ?>" required><br><br>
        Guru: <input type="text" name="guru" value="<?php echo $row['guru']; ?>" required><br><br>
        Jam Mulai: <input type="time" name="jam_mulai" value="<?php echo $row['jam_mulai']; ?>" required><br><br>
        Jam Selesai: <input type="time" name="jam_selesai" value="<?php echo $row['jam_selesai']; ?>" required><br><br>
        Ruangan: <input type="text" name="ruangan" value="<?php echo $row['ruangan']; ?>" required><br><br>
        <input type="submit" name="update" value="Update">
    </form>

    <?php
    if(isset($_POST['update'])){
        $hari = $_POST['hari'];
        $mapel = $_POST['mapel'];
        $guru = $_POST['guru'];
        $jam_mulai = $_POST['jam_mulai'];
        $jam_selesai = $_POST['jam_selesai'];
        $ruangan = $_POST['ruangan'];

        $koneksi->query("UPDATE data_jadwal SET 
            hari='$hari', 
            mapel='$mapel', 
            guru='$guru', 
            jam_mulai='$jam_mulai', 
            jam_selesai='$jam_selesai', 
            ruangan='$ruangan' 
            WHERE id_jadwal=$id");

        header("Location: index.php");
    }
    ?>
</body>
</html>
