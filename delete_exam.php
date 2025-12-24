<?php

include "admin_auth.php";
include "../database.php";

if(!isset($_GET['id'])){
    header("Location: manage_exams.php");
    exit();
}

$exam_id = intval($_GET['id']);
$stmt = $conn->prepare("DELETE FROM exams WHERE id=?");
$stmt->bind_param("i", $exam_id);
$stmt->execute();
$stmt->close();

header("Location: manage_exams.php");
exit();
?>