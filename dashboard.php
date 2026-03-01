<?php
include_once 'D:\letsC\EasyPHP-Devserver-17\eds-www\task_management\css\includes\db.php';

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$tasks = $conn->query("SELECT * FROM tasks WHERE assigned_to = $user_id");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Base styles */
        body {
            font-family: Arial, sans-serif;
            background: url('images/dashboard_background.jpg') no-repeat center center fixed;
            background-size: cover;
            color: #333;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            transition: all 0.3s ease;
        }
        body.dark-mode {
            background: #121212;
            color: white;
        }
        .dashboard-container {
            background: rgba(255, 255, 255, 0.9);
            padding: 20px;
            border-radius: 10px;
            width: 90%;
            max-width: 800px;
            margin-top: 50px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        .dashboard-container.dark-mode {
            background: rgba(34, 34, 34, 0.9);
        }
        h1, h2 {
            text-align: center;
        }
        h1 {
            font-size: 2em;
            color: #1a73e8;
        }
        h1.dark-mode {
            color: #4fc3f7;
        }
        .actions {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }
        .actions a {
            text-decoration: none;
            background-color: #1a73e8;
            color: white;
            padding: 10px 15px;
            border-radius: 5px;
            transition: background-color 0.3s;
            font-size: 1em;
        }
        .actions a:hover {
            background-color: #155bb5;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #f4f4f4;
        }
        th.dark-mode {
            background-color: #333;
        }
        td a {
            color: #1a73e8;
            margin: 0 5px;
            text-decoration: none;
        }
        td a:hover {
            color: #155bb5;
        }
        .task-status {
            font-weight: bold;
            color: #333;
            padding: 4px 8px;
            border-radius: 5px;
        }
        .task-status.in-progress { background-color: #ffe08a; }
        .task-status.completed { background-color: #90ee90; }
        .task-status.pending { background-color: #ffcccb; }
    </style>
    <script>
        // Apply dark mode based on user preference
        (function () {
            document.addEventListener('DOMContentLoaded', () => {
                if (localStorage.getItem('darkMode') === 'true') {
                    document.body.classList.add('dark-mode');
                    document.querySelector('.dashboard-container').classList.add('dark-mode');
                    document.querySelector('h1').classList.add('dark-mode');
                }
            });
        })();
    </script>
</head>
<body>
    <div class="dashboard-container">
        <h1>Dashboard</h1>
        <div class="actions">
            <a href="add_task.php"><i class="fas fa-plus-circle"></i> Add New Task</a>
            <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
        <h2>Your Tasks</h2>
        <table>
            <tr>
                <th>Title</th>
                <th>Description</th>
                <th>Due Date</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
            <?php while($task = $tasks->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($task['title']) ?></td>
                    <td><?= htmlspecialchars($task['description']) ?></td>
                    <td><?= htmlspecialchars($task['due_date']) ?></td>
                    <td>
                        <span class="task-status <?= strtolower(htmlspecialchars($task['status'])) ?>">
                            <?= htmlspecialchars($task['status']) ?>
                        </span>
                    </td>
                    <td>
                        <a href="edit_task.php?id=<?= $task['id'] ?>"><i class="fas fa-edit"></i> Edit</a>
                        <a href="delete_task.php?id=<?= $task['id'] ?>" onclick="return confirm('Are you sure?')">
                            <i class="fas fa-trash-alt"></i> Delete
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>
</html>
