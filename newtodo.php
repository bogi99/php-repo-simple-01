<?php

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <?php
    // echo "<pre>";
    // var_dump($_POST);
    // echo "</pre>";


    $todoname = $_POST['todo_name']  ?? '';
    $todoname = trim($todoname);

    if ($todoname) {

        if (file_exists('todo.json')) {
            $json = file_get_contents('todo.json');
            $json_array = json_decode($json, true);
        } else {
            $json_array = [];
        }


        $json_array[$todoname] = ["cpmpleted" => false];
        file_put_contents('todo.json', json_encode($json_array, JSON_PRETTY_PRINT));
    }

    header('Location: index.php');

    ?>

</body>

</html>