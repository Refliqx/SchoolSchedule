<?php
    include '../config/connection.php';

    $class = $_POST['class_id'];
    $teacher = $_POST['teacher_id'];
    $subject = $_POST['subject_id'];
    $slot = $_POST['slot_id'];

    $q = mysqli_query($conn, "SELECT id_assignment FROM teaching_assignment WHERE id_teacher='$teacher' AND id_subject='$subject' AND id_class='$class'");

    if (mysqli_num_rows($q) > 0) {
        $d = mysqli_fetch_assoc($q);
        $assignment = $d['id_assignment'];
    } else {
        mysqli_query($conn, "INSERT INTO teaching_assignment (id_teacher,id_subject,id_class) VALUES ('$teacher','$subject','$class')");
        $assignment = mysqli_insert_id($conn);
    }

    $class_check = mysqli_query($conn, "SELECT * FROM schedule s JOIN teaching_assignment ta ON s.id_assignment = ta.id_assignment WHERE ta.id_class='$class' AND s.id_slot='$slot'");

    if (mysqli_num_rows($class_check) > 0){
        die("Class Conflict!");
    }

    $teacher_check = mysqli_query($conn, "SELECT * FROM schedule s JOIN teaching_assignment ta ON s.id_assignment = ta.id_assignment WHERE ta.id_teacher='$teacher' AND s.id_slot='$slot'");

    if (mysqli_num_rows($teacher_check) > 0){
        die("Teacher Conflict!");
    }

    mysqli_query($conn, "INSERT INTO schedule (id_assignment, id_slot) VALUES ('$assignment','$slot')");

    header("Location: ../read/index.php");
?>