<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head><title>Reset Password</title></head>
<body>
<h2>Reset Password</h2>
<form method="post">
    <input type="hidden" name="token" value="<?php echo $_GET['token']; ?>">
    <input type="password" name="new_password" placeholder="New Password" required><br>
    <button type="submit" name="reset">Reset</button>
</form>
</body>
</html>

<?php
if (isset($_POST['reset'])) {
    $token = $_POST['token'];
    $new_password = password_hash($_POST['new_password'], PASSWORD_BCRYPT);

    $stmt = $conn->prepare("UPDATE users SET password=?, reset_token=NULL WHERE reset_token=?");
    $stmt->bind_param("ss", $new_password, $token);
    if ($stmt->execute()) {
        echo "Password reset successful. <a href='login.php'>Login</a>";
    } else {
        echo "Error resetting password.";
    }
}
?>
