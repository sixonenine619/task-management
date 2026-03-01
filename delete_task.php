<?php
include 'D:\letsC\EasyPHP-Devserver-17\eds-www\task_management\css\includes\db.php';
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Check if a task ID is provided in the URL
if (isset($_GET['id'])) {
    $task_id = intval($_GET['id']); // Sanitize the input to prevent SQL injection

    // Prepare and execute the delete statement
    $stmt = $conn->prepare("DELETE FROM tasks WHERE id = ? AND assigned_to = ?");
    $stmt->bind_param("ii", $task_id, $_SESSION['user_id']);
    
    if ($stmt->execute()) {
        // Task successfully deleted
        header("Location: dashboard.php?message=Task deleted successfully");
    } else {
        // Error in deletion
        $error_message = "Error deleting task: " . $stmt->error;
    }

    $stmt->close();
} else {
    // If no task ID is provided, redirect back to the dashboard
    header("Location: dashboard.php?error=No task ID specified");
    exit();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Task</title>
    <link rel="stylesheet" href="css/styles.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: url('images/delete_task_background.jpg') no-repeat center center fixed;
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            transition: all 0.3s ease;
        }
        body.dark-mode {
            background: #121212;
            color: white;
        }
        .message-container {
            background: rgba(255, 255, 255, 0.9);
            padding: 30px;
            border-radius: 10px;
            width: 100%;
            max-width: 600px;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        .message-container.dark-mode {
            background: rgba(34, 34, 34, 0.9);
        }
        h1 {
            font-size: 2em;
            color: #1a73e8;
        }
        h1.dark-mode {
            color: #4fc3f7;
        }
        .error-message {
            color: red;
            font-weight: bold;
        }
        a {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            color: #1a73e8;
            font-size: 1.1em;
            font-weight: bold;
            transition: color 0.3s;
        }
        a:hover {
            color: #155bb5;
        }
        a.dark-mode {
            color: #4fc3f7;
        }
    </style>
    <script>
        // Apply dark mode based on user preference
        (function () {
            document.addEventListener('DOMContentLoaded', () => {
                if (localStorage.getItem('darkMode') === 'true') {
                    document.body.classList.add('dark-mode');
                    document.querySelector('.message-container').classList.add('dark-mode');
                    document.querySelector('h1').classList.add('dark-mode');
                    document.querySelectorAll('a').forEach(link => link.classList.add('dark-mode'));
                }
            });
        })();
    </script>
</head>
<body>
    <div class="message-container">
        <?php if (isset($error_message)): ?>
            <h1>Task Deletion Failed</h1>
            <p class="error-message"><?= htmlspecialchars($error_message) ?></p>
        <?php else: ?>
            <h1>Task Deletion</h1>
            <p>Redirecting...</p>
        <?php endif; ?>
        <a href="dashboard.php">Back to Dashboard</a>
    </div>
</body>
</html>
