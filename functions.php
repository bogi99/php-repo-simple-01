<?php

function dd($data, $exit = false)
{

    echo '<pre>' . PHP_EOL;
    var_dump($data);
    echo '</pre>' . PHP_EOL;
    if ($exit === true)
        exit;
}

function ddd($data, $exit = true)
{
    dd($data, true);
}
