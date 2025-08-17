<?php

include_once('functions.php');

// dd($_POST);
$json = file_get_contents('todo.json');
$jsonArray = json_decode($json, true);

$todoName = $_POST['todo_name'];

$jsonArray[$todoName]['cpmpleted'] = !$jsonArray[$todoName]['cpmpleted'];

file_put_contents('todo.json', json_encode($jsonArray, JSON_PRETTY_PRINT));

header('Location: index.php');
