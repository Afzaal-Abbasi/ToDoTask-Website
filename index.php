<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modern Task Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }

        .todo-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            border: none;
        }

        .header-section {
            background: #764ba2;
            color: white;
            padding: 30px;
            text-align: center;
        }

        .form-control {
            border-radius: 10px;
            padding: 12px 20px;
            border: 2px solid #eee;
        }

        .form-control:focus {
            box-shadow: none;
            border-color: #667eea;
        }

        .btn-add {
            border-radius: 10px;
            padding: 10px 25px;
            background: #667eea;
            border: none;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-add:hover {
            background: #5a67d8;
            transform: translateY(-2px);
        }

        .list-group-item {
            border: none;
            margin-bottom: 10px;
            border-radius: 12px !important;
            background: #f8f9fa;
            transition: 0.2s;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .list-group-item:hover {
            background: #fff;
            transform: scale(1.02);
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }

        .task-text {
            font-weight: 400;
            color: #4a5568;
        }

        .task-done {
            text-decoration: line-through;
            color: #cbd5e0;
        }

        .action-btns .btn {
            border-radius: 8px;
            margin-left: 5px;
            width: 35px;
            height: 35px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card todo-container">
                <div class="header-section">
                    <h3 class="mb-0">My Daily Tasks</h3>
                    <small class="opacity-75">Stay organized, stay productive</small>
                </div>
                
                <div class="card-body p-4">
                    <form action="todo_handler.php" method="POST" class="d-flex gap-2 mb-4">
                        <input type="text" name="task" class="form-control" placeholder="Add a new task..." required>
                        <button class="btn btn-primary btn-add" type="submit" name="add_task">Add</button>
                    </form>

                    <ul class="list-group">
                        <?php
                        $todos = json_decode(file_get_contents('todos.json'), true) ?? [];
                        if (empty($todos)): ?>
                            <div class="text-center py-4 text-muted">
                                <p>No tasks yet. Enjoy your day!</p>
                            </div>
                        <?php endif; ?>

                        <?php foreach ($todos as $id => $todo): ?>
                            <li class="list-group-item">
                                <span class="task-text <?= $todo['completed'] ? 'task-done' : '' ?>">
                                    <?= htmlspecialchars($todo['text']) ?>
                                </span>
                                <div class="action-btns">
                                    <a href="todo_handler.php?toggle=<?= $id ?>" class="btn btn-outline-success">✓</a>
                                    <a href="todo_handler.php?delete=<?= $id ?>" class="btn btn-outline-danger">×</a>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>