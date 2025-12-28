<?php
require './config.php';
session_start();
try {
    $stmt = $conn->query('SELECT * FROM task Order by CREATED DESC');
    $tasklist = $stmt->fetchAll();
    // print_r($tasklist);
} catch (PDOException $e) {
    $_SESSION['message'] = $e;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./style.css">
    <title>ny todo</title>
</head>
<style>
    body{
        background: -webkit-linear-gradient(90deg, #8ca2f1,#b293db,#f396c9,#fac53f,#f23e42);
        background: linear-gradient(90deg, #8ca2f1,#b293db,#f396c9,#fac53f,#f23e42);
        min-height: 100vh;
    }
    .container{ 
        background: #000;
        opacity: 50%;
        max-width: 600px;
        padding: 25px;
        border-radius: 25px;
        margin: 0 auto;
        display: flex;
        flex-direction: column;
        align-items:center;
        font-family: Sans-serif;
    }
    .container>h1{
        font-size: 64px;
    }
    .todo-mess{
        padding: 5px;
        margin-bottom: 25px;
        background: #000;
    }
    .todo{
        margin-top: 10px;
        padding: 15px;
        border: 3px solid black;
        border-radius:10px;
    }
</style>
<body>
    <div class="container">
        <h1>to-do List</h1>

        <?php
        
        if (!empty($_SESSION['message'])) {
            echo '<div class="todo-mess">' . $_SESSION['message'] . '</div>';
        }
        ?>
        
        <form method="POST" action="./list.php">
            <input type="text" name="task_name" id="">
            <button name="add_task">add task</button>
        </form>
        <div class="tasks">
            <h2>Список дел: (<?= count($tasklist)?>)</h2>
            <?php
                if(count($tasklist) > 0){
                    foreach ($tasklist as $task) {
                        // print_r($task) . "</br>";
                        echo '<div class="todo">' . '<span>' . $task['ID'] . ' </span>' . $task['TASK_NAME'] . '<span> ' . $task['CREATED'] . '</span>' . ' </div>';
                    }
                    
                }
            ?>
        </div>
    </div>
</body>
</html>