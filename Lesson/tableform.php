<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Document</title>
</head>
<body>
    <div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="bg-primary text-white text-center p-4">
                    <h2 class="fw-bold mb-1">Product Form</h2>
                    <p class="mb-0">Add new product information</p>
                </div>
                <div class="card-body p-5 bg-light">
                    <form action="list.php" method="POST">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Product ID</label>
                                <input type="number"
                                       name="id"
                                       class="form-control rounded-3 shadow-sm"
                                       placeholder="Enter Product ID">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Product Name</label>
                                <input type="text"
                                       name="name"
                                       class="form-control rounded-3 shadow-sm"
                                       placeholder="Enter Product Name">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Price ($)</label>
                                <input type="number"
                                       name="price"
                                       class="form-control rounded-3 shadow-sm"
                                       placeholder="Enter Price">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Quantity</label>
                                <input type="number"
                                       name="qty"
                                       class="form-control rounded-3 shadow-sm"
                                       placeholder="Enter Quantity">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Category ID</label>
                                <select name="cat"
                                        class="form-select rounded-3 shadow-sm">
                                    <option value="">Select Category</option>
                                    <option value="1">Hot</option>
                                    <option value="2">Ice</option>
                                    <option value="3">Frappe</option>
                                    <option value="4">Smoothie</option>
                                    <option value="5">Water</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Image URL</label>
                                <input type="text"
                                       name="img"
                                       class="form-control rounded-3 shadow-sm"
                                       placeholder="Enter Image URL">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Status</label>
                                 <input type="number"
                                       name="status"
                                       class="form-control rounded-3 shadow-sm"
                                       placeholder="Enter Image URL">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Created Date</label>
                                <input type="date"
                                       name="created"
                                       class="form-control rounded-3 shadow-sm">
                            </div>
                        </div>
                        <div class="d-grid mt-5">
                            <button type="submit"
                                    name="btnsubmit"
                                    class="btn btn-primary btn-lg rounded-3 shadow">
                                Submit Product
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    </div>
</body>
</html>