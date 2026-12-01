<?php
if (!isset($_POST["name"]) || !isset($_POST["email"])) {
    echo"please submit the form first.";
    exit();

}
$name = $_POST["name"];
$email = $_POST["email"];

if($name == "" || $email == "" ||isset($POST["term"])){
    echo"ERROR!<br>";

    if ($name == "")
        echo"name i required.<br>";

    if ($email == "")
        echo"email i required.<br>";

    if(!isset($_POST["term"]))
        echo"please accept the terms and condition.<br>";

}
    else{
        echo"<table border='1'>";
        echo"<tr><th>field</th><td>value</th><tr>";
        echo"<tr><td>name</td><td>$name</td></tr>";
        echo"<tr><td>email</td><td>$email</td></tr>";
        echo"<tr><td>course</td><td>{$_POST['course']}</td></tr>";
        echo"<tr><td>rating</td><td>{$_POST['rating']}</td></tr>";
        echo"<tr><td>comments</td><td>{$_POST['comments']}</td></tr>";
        echo"</table>";

    }
    ?>
    