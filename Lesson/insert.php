<?php
    include'connection.php';
    $sql="insert into tbl_customer(name,img,gender,phone,email,address,status,created)
            value('Yuth','Yuth.jpg','Male','098677700','yuth52@gmail.com','KPC',1,'2026-04-25')";
    if(mysqli_query($conn,$sql))
        {
            echo"New record created successfully";
        }
    else
        {
            echo"Error SQL to insert date.";
        }
?>