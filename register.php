<?php
include 'D:\letsC\EasyPHP-Devserver-17\eds-www\task_management\css\includes\db.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Server-side password validation
    if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/', $password)) {
        $error = "Password must be at least 8 characters long, include uppercase, lowercase, a number, and a special character.";
    } else {
        $password = password_hash($password, PASSWORD_DEFAULT);

        // Check for duplicate username
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $error = "Username already exists.";
        } else {
            // Check for duplicate email
            $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $error = "Email already exists.";
            } else {
                // Insert new user
                $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
                $stmt->bind_param("sss", $username, $email, $password);

                if ($stmt->execute()) {
                    header("Location: login.php");
                    exit();
                } else {
                    $error = "Error during registration: " . $stmt->error;
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="css/styles.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: url('images/register_background.jpg') no-repeat center center fixed;
            background-size: cover;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            transition: all 0.3s ease;
        }
        body.dark-mode {
            background: #121212;
            color: white;
        }
        .form-container {
            background: rgba(255, 255, 255, 0.9);
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            width: 300px;
            text-align: center;
        }
        .form-container.dark-mode {
            background: rgba(34, 34, 34, 0.9);
        }
        h1 {
            color: #333;
        }
        h1.dark-mode {
            color: white;
        }
        label {
            font-weight: bold;
            margin-top: 10px;
            display: block;
        }
        input[type="text"], input[type="email"], input[type="password"] {
            width: 100%;
            padding: 8px;
            margin: 5px 0;
            border-radius: 5px;
            border: 1px solid #ddd;
        }
        button {
            width: 100%;
            padding: 10px;
            background-color: #1a73e8;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 1em;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        button:hover {
            background-color: #155bb5;
        }
        .password-hint {
            font-size: 0.85em;
            color: #555;
            margin-top: 5px;
            text-align: left;
        }
        .error-message {
            color: red;
            font-size: 0.9em;
            margin-top: 10px;
        }
    </style>
    <script>
        (function () {
            const passwordInput = document.getElementById('password');
            const errorMessage = document.getElementById('error-message');
            const passwordHint = document.querySelector('.password-hint');

            function validatePassword() {
                const password = passwordInput.value;
                const strongPassword = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/;

                if (strongPassword.test(password)) {
                    errorMessage.style.display = 'none';
                    return true;
                } else {
                    errorMessage.style.display = 'block';
                    return false;
                }
            }

            passwordInput.addEventListener('input', validatePassword);

            document.querySelector('form').addEventListener('submit', function (e) {
                if (!validatePassword()) {
                    e.preventDefault();
                }
            });
        })();
    </script>
</head>
<body>
    <div class="form-container">
        <h1>Register</h1>
        <?php if (!empty($error)): ?>
            <div class="error-message"><?= $error ?></div>
        <?php endif; ?>
        <form method="POST" action="">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
            <div class="password-hint">
                Password must contain at least 8 characters, including uppercase, lowercase, number, and special character.
            </div>
            <div id="error-message" class="error-message">
                Password is not strong enough.
            </div>

            <button type="submit">Register</button>
        </form>
    </div>
</body>
</html>
