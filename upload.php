<?php
include 'config.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$targetDir = "uploads/";
$filename  = time() . "_" . basename($_FILES["photo"]["name"]);
$targetFile = $targetDir . $filename;

$imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
$allowed = ["jpg", "jpeg", "png", "gif"];

$check = getimagesize($_FILES["photo"]["tmp_name"]);
if ($check === false) {
    die("File is not an image.");
}

if (!in_array($imageFileType, $allowed)) {
    die("Only JPG, JPEG, PNG & GIF allowed.");
}

if (move_uploaded_file($_FILES["photo"]["tmp_name"], $targetFile)) {
    $user_id = $_SESSION['user_id'];
    $stmt = $conn->prepare("INSERT INTO photos (user_id, filename) VALUES (?, ?)");
    $stmt->bind_param("is", $user_id, $filename);
    $stmt->execute();
    header("Location: index.php");
} else {
    echo "Error uploading file.";
}
?>
