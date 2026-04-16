<?php include '../config/connection.php'; ?>

<link rel="stylesheet" href="../style.css">

<div class="container">
    <h2>Tambah Jadwal</h2>

    <form action="process.php" method="POST">

        <select name="class_id">
            <?php
                $q = mysqli_query($conn, "SELECT * FROM class");
                while ($d = mysqli_fetch_assoc($q)) {
                    echo "<option value='{$d['id_class']}'>{$d['class_name']}</option>";
                }
            ?>
        </select>

        <select name="teacher_id">
            <?php
                $q = mysqli_query($conn, "SELECT * FROM teacher");
                while ($d = mysqli_fetch_assoc($q)){
                    echo "<option value='{$d['id_teacher']}'>{$d['teacher_name']}</option>";
                }
            ?>
        </select>

        <select name="subject_id">
            <?php
                $q = mysqli_query($conn, "SELECT * FROM subject");
                while ($d = mysqli_fetch_assoc($q)) {
                    echo "<option value='{$d['id_subject']}'>{$d['subject_name']}</option>";
                }
            ?>
        </select>

        <select name="slot_id">
            <?php
                $q = mysqli_query($conn, "SELECT * FROM timeslot");
                while ($d = mysqli_fetch_assoc($q)) {
                    echo "<option value='{$d['id_slot']}'>Hari {$d['day']} - Jam {$d['period']}</option>";
                }
            ?>
        </select>

        <button type="submit">Simpan</button>
    </form>
</div>