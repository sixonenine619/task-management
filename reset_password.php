<?php
include 'D:\letsC\EasyPHP-Devserver-17\eds-www\task_management\css\includes\db.php';

if (isset($_GET['token'])) {
    $token = $_GET['token'];

    // Validate token
    $stmt = $conn->prepare("SELECT * FROM password_resets WHERE token = ? AND expires_at > NOW()");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $resetRequest = $stmt->get_result()->fetch_assoc();

    if ($resetRequest) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $newPassword = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
            $email = $resetRequest['email'];

            // Update the user's password
            $stmt = $conn->prepare("UPDATE users SET password = ? WHERE email = ?");
            $stmt->bind_param("ss", $newPassword, $email);
            if ($stmt->execute()) {
                // Delete the token
                $stmt = $conn->prepare("DELETE FROM password_resets WHERE token = ?");
                $stmt->bind_param("s", $token);
                $stmt->execute();

                echo "Password reset successfully!";
                header("Location: login.php");
                exit();
            } else {
                echo "Error updating password.";
            }
        }
    } else {
        echo "Invalid or expired token.";
    }
} else {
    echo "No token provided.";
}
?>

<form method="POST">
    <label for="new_password">Enter New Password:</label>
    <input type="password" id="new_password" name="new_password" required>
    <button type="submit">Reset Password</button>
</form>
