<?php include '../config/db.php'; ?>

<link rel="stylesheet" href="../style.css">

<h1 style="text-align:center;">Jadwal Sekolah</h1>

<a href="../create/form.php">
    <button style="width:200px; display:block; margin:auto;">Tambah</button>
</a>

<table>
    <tr>
        <th>Hari</th>
        <th>Jam</th>
        <th>Kelas</th>
        <th>Mapel</th>
        <th>Guru</th>
    </tr>

    <?php
        function hari($d){
            return [1 => "Senin", 2 => "Selasa", 3 => "Rabu", 4 => "Kamis", 5 => "Jumat"][$d];
        }

        $q = mysqli_query($conn, "SELECT c.class_name, t.teacher_name, sub.subject_name, ts.day, ts.period
        FROM schedule s JOIN teaching_assignment ta ON s.id_assignment = ta.id_assignment JOIN class c ON ta.id_class = c.id_class
        JOIN teacher t ON ta.id_teacher = t.id_teacher JOIN subject sub ON ta.id_subject = sub.id_subject JOIN time_slot ts ON s.id_slot = ts.id_slot ORDER BY ts.day, ts.period");

        while ($r = mysqli_fetch_assoc($q)) {
            echo "<tr>
                <td>".hari($r['day'])."</td>
                <td>{$r['period']}</td>
                <td>{$r['class_name']}</td>
                <td>{$r['subject_name']}</td>
                <td>{$r['teacher_name']}</td>
            </tr>";
        }
    ?>
</table>