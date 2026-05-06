<?php
$file = 'todos.json';

// Initialize file if it doesn't exist
if (!file_exists($file)) {
    file_put_contents($file, json_encode([]));
}

$todos = json_decode(file_get_contents($file), true);

// Add Task
if (isset($_POST['add_task']) && !empty(trim($_POST['task']))) {
    $todos[] = [
        'text' => trim($_POST['task']),
        'completed' => false
    ];
}

// Toggle Task Status
if (isset($_GET['toggle'])) {
    $id = $_GET['toggle'];
    if (isset($todos[$id])) {
        $todos[$id]['completed'] = !$todos[$id]['completed'];
    }
}

// Delete Task
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    if (isset($todos[$id])) {
        array_splice($todos, $id, 1);
    }
}

// Save and Redirect
file_put_contents($file, json_encode($todos));
header('Location: index.php');
exit();