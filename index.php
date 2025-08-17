<?php

$todos = [];

if (file_exists('todo.json')) {
    $jason = file_get_contents('todo.json');
    $todos = json_decode($jason, true);
}


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <form action="newtodo.php" method="post">

        <input type="text" name="todo_name" placeholder="enter your todo item" required>
        <button type="submit">New Todo</button>

    </form>
    <br>
    <?php foreach ($todos as $todoname => $todo): ?>

        <div style="margin-bottom: 20px;">



            <form style="display: inline-block;" action="change_status.php" method="post">
                <input type="hidden" name="todo_name" value="<?php echo $todoname ?>">
                <input type="checkbox" <?php echo $todo['cpmpleted'] ? 'checked' : ''; ?>>

            </form>

            <?php echo $todoname; ?>

            <form style="display: inline-block;" action="delete.php" method="post">
                <input type="hidden" name="todo_name" value="<?php echo $todoname ?>">
                <button>Delete</button>
            </form>

        </div>

    <?php endforeach; ?>

    <script>
        const checkboxes = document.querySelectorAll('input[type=checkbox]');
        checkboxes.forEach(ch => {
            ch.onclick = function() {
                this.parentNode.submit();
            };
        })
    </script>
</body>

</html>