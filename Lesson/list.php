<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Product Table</title>
</head>
<body>
<?php

include 'connection.php';

/* INSERT DATA */
if(isset($_POST['btnsubmit']))
{
    $name    = $_POST['name'];
    $price   = $_POST['price'];
    $qty     = $_POST['qty'];
    $cat_id  = $_POST['cat'];
    $img     = $_POST['img'];
    $status  = $_POST['status'];
    $created = $_POST['created'];

    $insert = "INSERT INTO tbl_product(name,price,qty,cat_id,img,status,created)
               VALUES('$name','$price','$qty','$cat_id','$img','$status','$created')";

    mysqli_query($conn, $insert);
}

/* SELECT DATA */
$sql = "SELECT * FROM tbl_product ORDER BY id DESC";
$result = mysqli_query($conn, $sql);

?>
<div class="container py-5">
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-header bg-dark text-white py-3 rounded-top-4">
            <h3 class="mb-0 text-center fw-bold">
                Product Information
            </h3>
        </div>
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle text-center">
                    <thead class="table-primary">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Price</th>
                            <th>Qty</th>
                            <th>Category</th>
                            <th>Image</th>
                            <th>Status</th>
                            <th>Created</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                            if(mysqli_num_rows($result) > 0)
                                {
                            while($row = mysqli_fetch_assoc($result))
                            {
                        ?>
                        <tr>
                            <td>
                                <?php echo $row['id']; ?>
                            </td>
                            <td class="fw-semibold">
                                <?php echo $row['name']; ?>
                            </td>
                            <td>
                                $ <?php echo $row['price']; ?>
                            </td>
                            <td>
                                <?php echo $row['qty']; ?>
                            </td>
                            <td>
                                <?php echo $row['cat_id']; ?>
                            </td>
                            <td>
                                <img 
                                    src="<?php echo $row['img']; ?>" 
                                    class="rounded shadow-sm object-fit-cover"
                                >
                            </td>
                            <td>
                                <?php echo $row['status']; ?>
                            </td>
                            <td>
                                <?php echo $row['created']; ?>
                            </td>
                        </tr>
                        <?php
                            }
                            }else
                            {}
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</body>
</html>