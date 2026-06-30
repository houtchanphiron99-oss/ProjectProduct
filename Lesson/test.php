<?php
    include'connection.php';
    $sql="CREATE TABLE tbl_staff(
            id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            firstname VARCHAR(150) NOT NULL,
            lastname VARCHAR(150) NOT NULL,
            email VARCHAR(100))";
    if(mysqli_query($conn,$sql))
        {
            echo"Table tbl_staff create successfully";
        }
    else
        {
            echo"Table ". mysqli_error($conn)." create failed";
        }
?>