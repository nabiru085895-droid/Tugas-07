<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>CRUD Jadwal Sekolah</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #aaa; padding: 8px; text-align: center; }
        th { background: #4CAF50; color: white; }
        a { text-decoration: none; color: blue; }
        .btn { padding: 5px 10px; border: 1px solid #4CAF50; border-radius: 4px; }
        .btn-add { background: #4CAF50; color: white; }
    </style>
</head>
<body>
    <h2>📚 Data Jadwal Sekolah</h2>
    <a href="tambah.php" class="btn btn-add">+ Tambah Jadwal</a><br><br>

    <table>
        <tr>
            <th>ID</th>
            <th>Hari</th>
            <th>Mata Pelajaran</th>
            <th>Guru</th>
            <th>Jam Mulai</th>
            <th>Jam Selesai</th>
            <th>Ruangan</th>
            <th>Aksi</th>
        </tr>
        <?php
        $data = $koneksi->query("SELECT * FROM data_jadwal");
        while($row = $data->fetch_assoc()) {
            echo "<tr>
                <td>".$row['id_jadwal']."</td>
                <td>".$row['hari']."</td>
                <td>".$row['mapel']."</td>
                <td>".$row['guru']."</td>
                <td>".$row['jam_mulai']."</td>
                <td>".$row['jam_selesai']."</td>
                <td>".$row['ruangan']."</td>
                <td>
                    <a href='edit.php?id=".$row['id_jadwal']."'>Edit</a> | 
                    <a href='hapus.php?id=".$row['id_jadwal']."' onclick='return confirm(\"Yakin hapus data ini?\")'>Hapus</a>
                </td>
            </tr>";
        }
        ?>
    </table>
</body>
</html>
