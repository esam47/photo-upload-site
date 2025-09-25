<?php
include 'config.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head><title>Photo Upload</title></head>
<body>
<h2>Welcome! <a href="logout.php">Logout</a></h2>

<form action="upload.php" method="post" enctype="multipart/form-data">
    <input type="file" name="photo" required>
    <button type="submit">Upload</button>
</form>

<h3>Your Photos</h3>
<?php
$user_id = $_SESSION['user_id'];
$result = $conn->query("SELECT * FROM photos WHERE user_id=$user_id ORDER BY uploaded_at DESC");
while ($row = $result->fetch_assoc()) {
    echo "<div style='display:inline-block;margin:10px;'>
            <img src='uploads/{$row['filename']}' width='150'><br>
            {$row['filename']}
          </div>";
}
?>
</body>
</html>
