<?php
include_once 'D:\letsC\EasyPHP-Devserver-17\eds-www\task_management\css\includes\db.php';

session_start();

// Redirect to login if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $assigned_to = $_POST['assigned_to'];
    $due_date = $_POST['due_date'];
    $status = 'Pending';

    // Insert task into the database
    $stmt = $conn->prepare("INSERT INTO tasks (title, description, assigned_to, due_date, status) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssiss", $title, $description, $assigned_to, $due_date, $status);

    if ($stmt->execute()) {
        header("Location: dashboard.php?message=Task added successfully");
        exit();
    } else {
        echo "Error adding task: " . $stmt->error;
    }
}

// Fetch users for the assignment dropdown
$users = $conn->query("SELECT id, username FROM users");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Task</title>
    <link rel="stylesheet" href="css/styles.css">
    <style>
        /* Base styles */
        body {
            font-family: Arial, sans-serif;
            background: url('images/add_task_background.jpg') no-repeat center center fixed;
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
        .form-container {
            background: rgba(255, 255, 255, 0.9);
            padding: 30px;
            border-radius: 10px;
            width: 100%;
            max-width: 600px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        .form-container.dark-mode {
            background: rgba(34, 34, 34, 0.9);
        }
        h1 {
            font-size: 2em;
            color: #1a73e8;
            text-align: center;
            margin-bottom: 20px;
        }
        h1.dark-mode {
            color: #4fc3f7;
        }
        label {
            font-weight: bold;
            color: #333;
            margin-top: 10px;
        }
        label.dark-mode {
            color: #ccc;
        }
        input[type="text"],
        input[type="date"],
        select,
        textarea {
            width: 100%;
            padding: 10px;
            margin: 8px 0 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 1em;
            box-sizing: border-box;
        }
        input[type="text"].dark-mode,
        input[type="date"].dark-mode,
        select.dark-mode,
        textarea.dark-mode {
            background-color: #333;
            color: white;
            border: 1px solid #444;
        }
        button[type="submit"] {
            background-color: #1a73e8;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            font-size: 1.1em;
            cursor: pointer;
            width: 100%;
            transition: background-color 0.3s;
        }
        button[type="submit"]:hover {
            background-color: #155bb5;
        }
        .back-link {
            display: block;
            margin-top: 20px;
            text-align: center;
            color: #1a73e8;
            text-decoration: none;
            font-weight: bold;
        }
        .back-link:hover {
            color: #155bb5;
        }
        .back-link.dark-mode {
            color: #4fc3f7;
        }
    </style>
    <script>
        // Apply dark mode based on user preference
        (function () {
            document.addEventListener('DOMContentLoaded', () => {
                if (localStorage.getItem('darkMode') === 'true') {
                    document.body.classList.add('dark-mode');
                    document.querySelector('.form-container').classList.add('dark-mode');
                    document.querySelector('h1').classList.add('dark-mode');
                    document.querySelectorAll('label').forEach(label => label.classList.add('dark-mode'));
                    document.querySelectorAll('input, textarea, select').forEach(input => input.classList.add('dark-mode'));
                    document.querySelector('.back-link').classList.add('dark-mode');
                }
            });
        })();
    </script>
</head>
<body>
    <div class="form-container">
        <h1>Add Task</h1>
        <form method="POST" action="">
            <label>Title:</label>
            <input type="text" name="title" placeholder="Task title" required>

            <label>Description:</label>
            <textarea name="description" placeholder="Task description" rows="4" required></textarea>

            <label>Assign To:</label>
            <select name="assigned_to" required>
                <option value="">Select a user</option>
                <?php while ($user = $users->fetch_assoc()): ?>
                    <option value="<?= htmlspecialchars($user['id']) ?>"><?= htmlspecialchars($user['username']) ?></option>
                <?php endwhile; ?>
            </select>

            <label>Due Date:</label>
            <input type="date" name="due_date" required>

            <button type="submit">Add Task</button>
            <a class="back-link" href="dashboard.php">Back to Dashboard</a>
        </form>
    </div>
</body>
</html>
