<?php
session_start();


if (!isset($_SESSION['tasks'])) {
    $_SESSION['tasks'] = [];
}


function findTaskIndex($tasks, $id) {
    foreach ($tasks as $index => $task) {
        if ($task['id'] === $id) {
            return $index;
        }
    }
    return -1;
}

$errors = [];
$editingTask = null; 


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $action = $_POST['action'] ?? '';

    // CREATE
    if ($action === 'add') {
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if ($title === '') {
            $errors[] = 'Task title cannot be empty.';
        } else {
            $_SESSION['tasks'][] = [
                'id'          => uniqid('task_', true),
                'title'       => $title,
                'description' => $description,
                'done'        => false,
                'created_at'  => date('Y-m-d H:i:s'),
            ];
        }
    }

    
    if ($action === 'update') {
        $id = $_POST['id'] ?? '';
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');

        $index = findTaskIndex($_SESSION['tasks'], $id);

        if ($title === '') {
            $errors[] = 'Task title cannot be empty.';
        }

        if ($index !== -1 && $title !== '') {
            $_SESSION['tasks'][$index]['title'] = $title;
            $_SESSION['tasks'][$index]['description'] = $description;
        }
    }

    
    if ($action === 'delete') {
        $id = $_POST['id'] ?? '';
        $index = findTaskIndex($_SESSION['tasks'], $id);
        if ($index !== -1) {
            array_splice($_SESSION['tasks'], $index, 1);
        }
    }

    
    if ($action === 'toggle') {
        $id = $_POST['id'] ?? '';
        $index = findTaskIndex($_SESSION['tasks'], $id);
        if ($index !== -1) {
            $_SESSION['tasks'][$index]['done'] = !$_SESSION['tasks'][$index]['done'];
        }
    }

    
    if (empty($errors)) {
        header('Location: index.php');
        exit;
    }

    
    if ($action === 'update') {
        $editingTask = $_SESSION['tasks'][findTaskIndex($_SESSION['tasks'], $_POST['id'] ?? '')] ?? null;
    }
}


if (isset($_GET['edit'])) {
    $index = findTaskIndex($_SESSION['tasks'], $_GET['edit']);
    if ($index !== -1) {
        $editingTask = $_SESSION['tasks'][$index];
    }
}

$tasks = $_SESSION['tasks'];
$totalCount = count($tasks);
$doneCount = count(array_filter($tasks, fn($t) => $t['done']));


require __DIR__ . '/view.php';
