<?php
session_start();
require_once "Fefetch.php";

// must be logged in
if (!isset($_SESSION["student_id"])) {
    header("Location: index.html");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["assignment_id"])) {
    $assignment_id = (int)$_POST["assignment_id"];
    $student_id = (int)$_SESSION["student_id"];

    // Flip completed (0 -> 1, 1 -> 0). The JOIN + student_id check makes sure
    // a student can only change THEIR OWN assignments.
    $stmt = $conn->prepare(
        "UPDATE assignments a
         JOIN classes c ON a.class_id = c.id
         SET a.completed = IF(a.completed = 1, 0, 1)
         WHERE a.id = ? AND c.student_id = ?"
    );
    $stmt->bind_param("ii", $assignment_id, $student_id);
    $stmt->execute();
}

// go back to the dashboard (this also stops a refresh from re-submitting)
header("Location: mainboard.php");
exit;
