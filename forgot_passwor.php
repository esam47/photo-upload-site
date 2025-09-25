<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head><title>Forgot Password</title></head>
<body>
<h2>Forgot Password</h2>
<form method="post">
    <input type="email" name="email" placeholder="Enter your email" required><br>
    <button type="submit" name="forgot">Send Reset Link</button>
</form>
</body>
</html>

<?php
if (isset($_POST['forgot'])) {
    $email = $_POST['email'];
    $token = bin2hex(random_bytes(16));

    $stmt = $conn->prepare("UPDATE users SET reset_token=? WHERE email=?");
    $stmt->bind_param("ss", $token, $email);
    if ($stmt->execute()) {
        $resetLink = "http://localhost/photo-upload/reset_password.php?token=$token";
        echo "Password reset link: <a href='$resetLink'>$resetLink</a>";
        // Normally, you would send this via email
    } else {
        echo "Error processing request.";
    }
}
?>
