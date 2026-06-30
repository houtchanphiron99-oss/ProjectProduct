<?php
    include 'connection.php';
    global $conn;
    if(isset($_GET['id']))
    {
        $id = $_GET['id'];
        $delete = "DELETE FROM tbl_product WHERE id=$id";
        $ex = mysqli_query($conn, $delete);
        if($ex)
        {
            echo '<script>window.location.href="list_products.php"</script>';
        }
    }
?>  