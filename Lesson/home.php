<?php

include 'connection.php';

$sql = "SELECT * FROM tbl_product ORDER BY id DESC";
$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>Coffee Shop</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background: #f5f5f5;
        }

        .hero{
            background: linear-gradient(rgba(0,0,0,0.5),
                        rgba(0,0,0,0.5)),
                        url('https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?q=80&w=1400');
            background-size: cover;
            background-position: center;
            height: 400px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-align: center;
        }

        .hero h1{
            font-size: 60px;
            font-weight: bold;
        }

        .product-card{
            transition: 0.3s;
            border: none;
            border-radius: 20px;
            overflow: hidden;
        }

        .product-card:hover{
            transform: translateY(-8px);
            box-shadow: 0px 10px 25px rgba(0,0,0,0.15);
        }

        .product-img{
            height: 250px;
            object-fit: cover;
        }

        .price{
            color: #0d6efd;
            font-weight: bold;
            font-size: 22px;
        }

        .navbar-brand{
            font-size: 28px;
            font-weight: bold;
        }

    </style>

</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">

        <a class="navbar-brand" href="#">
            Coffee Shop
        </a>

        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#menu">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="menu">

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a href="#" class="nav-link active">
                        Home
                    </a>
                </li>

                <li class="nav-item">
                    <a href="#" class="nav-link">
                        Products
                    </a>
                </li>

                <li class="nav-item">
                    <a href="#" class="nav-link">
                        Contact
                    </a>
                </li>

            </ul>

        </div>

    </div>
</nav>

<!-- Hero -->
<section class="hero">

    <div>

        <h1>Fresh Coffee Everyday</h1>

        <p class="lead">
            Discover our delicious drinks and premium coffee
        </p>

        <a href="#products" class="btn btn-primary btn-lg mt-3 px-5 rounded-pill">
            Explore Products
        </a>

    </div>

</section>

<!-- Products -->
<section class="py-5" id="products">

    <div class="container">

        <div class="text-center mb-5">

            <h2 class="fw-bold">
                Our Products
            </h2>

            <p class="text-muted">
                Best coffee drinks for your day
            </p>

        </div>

        <div class="row g-4">

            <?php
                if(mysqli_num_rows($result) > 0)
                {
                    while($row = mysqli_fetch_assoc($result))
                    {
            ?>

            <div class="col-md-4">

                <div class="card product-card shadow-sm h-100">

                    <img src="<?php echo $row['img']; ?>"
                         class="card-img-top product-img">

                    <div class="card-body text-center">

                        <h4 class="fw-bold">
                            <?php echo $row['name']; ?>
                        </h4>

                        <p class="text-muted mb-2">
                            Category ID:
                            <?php echo $row['cat_id']; ?>
                        </p>

                        <p class="price">
                            $ <?php echo $row['price']; ?>
                        </p>

                        <p class="mb-2">
                            Qty:
                            <?php echo $row['qty']; ?>
                        </p>

                        <span class="badge bg-success px-3 py-2">
                            <?php echo $row['status']; ?>
                        </span>

                    </div>

                    <div class="card-footer bg-white border-0 text-center pb-4">

                        <button class="btn btn-dark rounded-pill px-4">
                            Order Now
                        </button>

                    </div>

                </div>

            </div>

            <?php
                    }
                }
                else
                {
                    echo "<h4 class='text-center'>No Product Found</h4>";
                }
            ?>

        </div>

    </div>

</section>

<!-- Footer -->
<!-- Footer -->
<footer class="bg-dark text-white pt-5 pb-3 mt-5">

    <div class="container">

        <div class="row g-4">

            <!-- About -->
            <div class="col-lg-4 col-md-6">

                <h4 class="fw-bold mb-3">
                    Coffee Shop
                </h4>

                <p class="text-light">
                    We provide premium quality coffee, fresh drinks,
                    and delicious beverages made with love for every customer.
                </p>

                <p class="mb-1">
                    📍 Phnom Penh, Cambodia
                </p>

                <p class="mb-1">
                    📞 +855 12 345 678
                </p>

                <p>
                    ✉ coffeeshop@gmail.com
                </p>

            </div>

            <!-- Quick Links -->
            <div class="col-lg-2 col-md-6">

                <h5 class="fw-bold mb-3">
                    Quick Links
                </h5>

                <ul class="list-unstyled">

                    <li class="mb-2">
                        <a href="#" class="text-decoration-none text-light">
                            Home
                        </a>
                    </li>

                    <li class="mb-2">
                        <a href="#" class="text-decoration-none text-light">
                            Products
                        </a>
                    </li>

                    <li class="mb-2">
                        <a href="#" class="text-decoration-none text-light">
                            About
                        </a>
                    </li>

                    <li class="mb-2">
                        <a href="#" class="text-decoration-none text-light">
                            Contact
                        </a>
                    </li>

                </ul>

            </div>

            <!-- Categories -->
            <div class="col-lg-3 col-md-6">

                <h5 class="fw-bold mb-3">
                    Categories
                </h5>

                <ul class="list-unstyled">

                    <li class="mb-2">☕ Hot Coffee</li>
                    <li class="mb-2">🧊 Ice Coffee</li>
                    <li class="mb-2">🥤 Frappe</li>
                    <li class="mb-2">🍓 Smoothie</li>
                    <li class="mb-2">💧 Water</li>

                </ul>

            </div>

            <!-- Newsletter -->
            <div class="col-lg-3 col-md-6">

                <h5 class="fw-bold mb-3">
                    Newsletter
                </h5>

                <p>
                    Subscribe to get latest offers and updates.
                </p>

                <form>

                    <div class="input-group">

                        <input type="email"
                               class="form-control"
                               placeholder="Enter your email">

                        <button class="btn btn-primary">
                            Subscribe
                        </button>

                    </div>

                </form>

                <!-- Social Media -->
                <div class="mt-4">

                    <a href="#"
                       class="btn btn-outline-light btn-sm rounded-circle me-2">
                        F
                    </a>

                    <a href="#"
                       class="btn btn-outline-light btn-sm rounded-circle me-2">
                        I
                    </a>

                    <a href="#"
                       class="btn btn-outline-light btn-sm rounded-circle me-2">
                        T
                    </a>

                    <a href="#"
                       class="btn btn-outline-light btn-sm rounded-circle">
                        Y
                    </a>

                </div>

            </div>

        </div>

        <!-- Bottom -->
        <hr class="border-secondary my-4">

        <div class="text-center">

            <p class="mb-0">
                © 2026 Coffee Shop. All Rights Reserved.
            </p>

        </div>

    </div>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>