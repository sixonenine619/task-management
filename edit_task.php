<?php
session_start(); // Start session at the very beginning

include_once 'D:\letsC\EasyPHP-Devserver-17\eds-www\task_management\css\includes\db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Securely fetch task ID from the query string
$task_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$task_id) {
    header("Location: dashboard.php?error=Invalid Task ID");
    exit();
}

// Fetch task details
$stmt = $conn->prepare("SELECT * FROM tasks WHERE id = ?");
$stmt->bind_param("i", $task_id);
$stmt->execute();
$task = $stmt->get_result()->fetch_assoc();

if (!$task) {
    header("Location: dashboard.php?error=Task not found");
    exit();
}

// Fetch users for dropdown
$users = $conn->query("SELECT id, username FROM users");

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = filter_input(INPUT_POST, 'title', FILTER_SANITIZE_STRING);
    $description = filter_input(INPUT_POST, 'description', FILTER_SANITIZE_STRING);
    $assigned_to = filter_input(INPUT_POST, 'assigned_to', FILTER_VALIDATE_INT);
    $due_date = filter_input(INPUT_POST, 'due_date', FILTER_SANITIZE_STRING);
    $status = filter_input(INPUT_POST, 'status', FILTER_SANITIZE_STRING);

    if ($title && $description && $assigned_to && $due_date && $status) {
        try {
            // Update task details
            $stmt = $conn->prepare("UPDATE tasks SET title = ?, description = ?, assigned_to = ?, due_date = ?, status = ? WHERE id = ?");
            $stmt->bind_param("ssissi", $title, $description, $assigned_to, $due_date, $status, $task_id);
            
            if ($stmt->execute()) {
                header("Location: dashboard.php?message=Task updated successfully");
                exit();
            } else {
                $error_message = "Error updating task: " . $stmt->error;
            }
        } catch (Exception $e) {
            $error_message = "Error: " . $e->getMessage();
        }
    } else {
        $error_message = "Please fill in all required fields.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Task</title>
    <link rel="stylesheet" href="css/styles.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: url('images/edit_task_background.jpg') no-repeat center center fixed;
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .form-card {
            background: rgba(255, 255, 255, 0.9);
            padding: 30px;
            border-radius: 10px;
            width: 100%;
            max-width: 600px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        h1 {
            font-size: 2em;
            color: #1a73e8;
            text-align: center;
            margin-bottom: 20px;
        }
        label {
            font-weight: bold;
            color: #333;
            margin-top: 10px;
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
        .error-message {
            color: red;
            font-weight: bold;
            text-align: center;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="form-card">
        <h1>Edit Task</h1>
        <?php if (!empty($error_message)): ?>
            <div class="error-message"><?= htmlspecialchars($error_message) ?></div>
        <?php endif; ?>
        <form method="POST" action="">
            <label>Title:</label>
            <input type="text" name="title" value="<?= htmlspecialchars($task['title']) ?>" required>

            <label>Description:</label>
            <textarea name="description" rows="4" required><?= htmlspecialchars($task['description']) ?></textarea>

            <label>Assign To:</label>
            <select name="assigned_to" required>
                <?php while ($user = $users->fetch_assoc()): ?>
                    <option value="<?= htmlspecialchars($user['id']) ?>" <?= $user['id'] == $task['assigned_to'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($user['username']) ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <label>Due Date:</label>
            <input type="date" name="due_date" value="<?= htmlspecialchars($task['due_date']) ?>" required>

            <label>Status:</label>
            <select name="status" required>
                <option value="Pending" <?= $task['status'] == 'Pending' ? 'selected' : '' ?>>Pending</option>
                <option value="In Progress" <?= $task['status'] == 'In Progress' ? 'selected' : '' ?>>In Progress</option>
                <option value="Completed" <?= $task['status'] == 'Completed' ? 'selected' : '' ?>>Completed</option>
            </select>

            <button type="submit">Update Task</button>
            <a class="back-link" href="dashboard.php">Back to Dashboard</a>
        </form>
    </div>
</body>
</html>
