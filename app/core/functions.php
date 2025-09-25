<?php 

function show($stuff) {
    echo "<pre>";
    print_r($stuff);
    echo "</pre>";
}

function skip($input) {
    $input = trim($input);
    $input = htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
    $input = strip_tags($input);
    $input = stripcslashes($input);
    return $input;
}