<?php
    try{
        $conn= mysqli_connect("localhost","root","","it011a01");
    }
    catch(Exception $e)
    {
        echo 'connection failed:'.$e->getMessage();
    }
?>