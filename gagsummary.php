<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Grow a Garden POS - Sale Summary</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0 text-center">Grow a Garden Summary</h4>
        </div>
        <div class="card-body">
            <?php
            if ($_SERVER['REQUEST_METHOD'] == "POST") {
                $product = $_POST['product_name'] ?? '';
                $brand = $_POST['brand'] ?? '';
                $quantity = (int)($_POST['quantity'] ?? 0);
                $payment = (float)($_POST['payment'] ?? 0);

                if (!$product || !$brand || $quantity <= 0) {
                    echo "<div class='alert alert-danger'>Invalid input values. Please go back and fill the form correctly.</div>";
                    exit;
                }
                $prices = [
                    'Rose' => 10.00,
                    'Cactus' => 7.50,
                    'Fern' => 5.00,
                    'Dog' => 150.00,
                    'Cat' => 120.00,
                    'Bird' => 60.00,
                    'Leather Shackle' => 25.00,
                    'Metal Shackle' => 35.00,
                    'Nylon Shackle' => 15.00,
                ];
                if (!array_key_exists($brand, $prices)) {
                    echo "<div class='alert alert-danger'>Invalid brand/type selected.</div>";
                    exit;
                }

                $price_per_unit = $prices[$brand];
                $total_price = $quantity * $price_per_unit;
                if ($payment < $total_price) {
                    echo "<div class='alert alert-danger'>
                            Payment not sufficient. <br>
                            Total price is <strong>$" . number_format($total_price, 2) . "</strong>, 
                            but you only entered <strong>$" . number_format($payment, 2) . "</strong>.
                          </div>";
                    echo "<div class='mt-4'>
                            <a href='growagardenpointofsale.php' class='btn btn-primary'>Back to POS</a>
                          </div>";
                    exit;
                }
                $change = $payment - $total_price;
            ?>
            <ul class="list-group">
                <li class="list-group-item" style="border:0;"><strong>Product Category:</strong> <?= htmlspecialchars($product) ?></li>
                <li class="list-group-item" style="border:0;"><strong>Selected Type/Brand:</strong> <?= htmlspecialchars($brand) ?></li>
                <li class="list-group-item" style="border:0;"><strong>Quantity:</strong> <?= $quantity ?></li>
                <hr>
                <li class="list-group-item" style="border:0;"><strong>Price per Unit:</strong> $<?= number_format($price_per_unit, 2) ?></li>
                <li class="list-group-item" style="border:0;"><strong>Payment Amount:</strong> $<?= number_format($payment, 2) ?></li>
                <li class="list-group-item" style="border:0; font-weight: 600; font-size: 1.25rem; color: #228B22;">
                <strong>Total Price:</strong> $<?= number_format($total_price, 2) ?></li>
                <li class="list-group-item" style="border:0;"><strong>Change:</strong> $<?= number_format($change, 2) ?></li>
            </ul>
            <div class="mt-4">
                <a href="growagardenpointofsale.php" class="btn btn-primary">Back to POS</a>
            </div>
            <?php
            } else {
                echo "<div class='alert alert-danger'>No data received. Please submit the form.</div>";
                exit;
            }
            ?>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
