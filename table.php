<?php

include("../db/connection.php");

if(isset($_POST['submit'])){
    echo $_POST['tbl_name'];

    $sql = "
        CREATE TABLE IF NOT EXISTS " . $_POST['tbl_name'] . "(" 
        . $_POST['tbl_fld_1'] . " VARCHAR(20),"
        . $_POST['tbl_fld_2'] . " VARCHAR(20)
    )";

    if(mysqli_query($conn, $sql)){
        echo "<br>Table Created: ". $_POST['tbl_name'];
    }
    else{
        die('Error creating table: '. mysqli_error($conn));
    }
}

?>