<?php
// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Include database connection
include 'D:\letsC\EasyPHP-Devserver-17\eds-www\task_management\css\includes\db.php';

// Check database connection
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Management System</title>
    <link rel="stylesheet" href="css/styles.css"> <!-- Link to CSS file -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/font-awesome@6.0.0-beta3/css/all.min.css">

    <style>
        /* Global styles */
        body {
            font-family: Arial, sans-serif;
            color: #333;
            margin: 0;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            background: url('images/background.jpg') no-repeat center center fixed;
            background-size: cover;
            transition: all 0.3s ease;
        }

        /* Dark mode body background */
        body.dark-mode {
            background: #121212;
            color: #fff;
        }

        /* Container styling */
        .container {
            background: #f9f9f9;
            border-radius: 20px;
            padding: 40px;
            width: 100%;
            max-width: 600px;
            text-align: center;
            position: relative;
            box-shadow: 10px 10px 30px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
        }

        /* Dark mode container */
        .container.dark-mode {
            background: #2a2a2a;
            box-shadow: 10px 10px 30px rgba(0, 0, 0, 0.3);
        }

        h1 {
            font-size: 2.5em;
            margin-bottom: 20px;
            color: #1a73e8;
            text-shadow: 2px 2px 6px rgba(0, 0, 0, 0.3);
        }

        p {
            font-size: 1.2em;
            color: #555;
            margin-bottom: 30px;
        }

        .button-container {
            margin-top: 20px;
        }

        .btn {
            display: inline-block;
            padding: 12px 25px;
            font-size: 1.1em;
            color: #fff;
            text-decoration: none;
            border-radius: 12px;
            margin: 10px;
            transition: all 0.3s ease;
        }

        .btn-login {
            background: linear-gradient(145deg, #34a853, #4caf50);
            box-shadow: inset 2px 2px 6px rgba(0, 0, 0, 0.1), 4px 4px 10px rgba(0, 0, 0, 0.15);
        }

        .btn-register {
            background: linear-gradient(145deg, #1a73e8, #4285f4);
            box-shadow: inset 2px 2px 6px rgba(0, 0, 0, 0.1), 4px 4px 10px rgba(0, 0, 0, 0.15);
        }

        #darkModeToggle {
            position: absolute;
            top: 20px;
            right: 20px;
            background-color: #1a73e8;
            color: #fff;
            border: none;
            padding: 10px 15px;
            border-radius: 30px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <button id="darkModeToggle">Toggle Dark Mode</button>
    <div class="container">
        <h1><i class="fas fa-tasks"></i> Task Management System</h1>
        <p>Manage your tasks efficiently. Please <a href="login.php" class="btn btn-login">Login</a> or <a href="register.php" class="btn btn-register">Register</a> to continue.</p>
    </div>

    <script>
        const darkModeToggle = document.getElementById('darkModeToggle');
        const body = document.body;
        const container = document.querySelector('.container');
        const buttons = document.querySelectorAll('.btn');

        // Check the user's preference on page load
        const darkModeEnabled = localStorage.getItem('darkMode') === 'enabled';

        if (darkModeEnabled) {
            enableDarkMode();
        }

        // Function to enable dark mode
        function enableDarkMode() {
            body.classList.add('dark-mode');
            container.classList.add('dark-mode');
            buttons.forEach(btn => {
                btn.classList.add('dark-mode');
            });
            darkModeToggle.classList.add('dark-mode');
            localStorage.setItem('darkMode', 'enabled'); // Save preference
        }

        // Function to disable dark mode
        function disableDarkMode() {
            body.classList.remove('dark-mode');
            container.classList.remove('dark-mode');
            buttons.forEach(btn => {
                btn.classList.remove('dark-mode');
            });
            darkModeToggle.classList.remove('dark-mode');
            localStorage.setItem('darkMode', 'disabled'); // Save preference
        }

        // Toggle Dark Mode on button click
        darkModeToggle.addEventListener('click', function () {
            if (localStorage.getItem('darkMode') === 'enabled') {
                disableDarkMode();
            } else {
                enableDarkMode();
            }
        });
    </script>
</body>
</html>
