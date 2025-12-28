<?php
    require './config.php';
    session_start();
    $_SESSION['message'] = "";
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['task_name'])) {
        $task_name = trim($_POST['task_name']);
        // write data
        if (!empty($task_name)) {
            try {
                $stml = $conn->prepare("INSERT INTO task (TASK_NAME) VALUES (:task_name)");
                $stml->bindParam(':task_name', $task_name);
                $stml->execute();
                $_SESSION['message'] = "task added";
            } catch (PDOException $e) {
                $_SESSION['message'] = $e->getMessage();
            }
        } else {
            $_SESSION['message'] = "enter the task name";
        }
        // get data
        try {
            
        } catch (PDOException $e) {
            //throw $th;
        }
        header('Location: index.php');
        exit;
    }
?>