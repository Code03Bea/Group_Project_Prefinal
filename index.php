<?php

$products = [
    'usb-c-cable' => ['name' => 'USB-C Cable', 'price' => 250],
    'wireless-mouse' => ['name' => 'Wireless Mouse', 'price' => 750],
    'mechanical-keyboard' => ['name' => 'Mechanical Keyboard', 'price' => 2500],
    'laptop-stand' => ['name' => 'Laptop Stand', 'price' => 950],
    'flash-drive' => ['name' => '64GB Flash Drive', 'price' => 400],
    'mousepad' => ['name' => 'Mousepad', 'price' => 300],
    'bluetooth-speaker' => ['name' => 'Bluetooth Speaker', 'price' => 1200],
    'web-cam' => ['name' => 'Web Cam', 'price' => 1500],
    'phone-tripod' => ['name' => 'Phone Tripod', 'price' => 450],
    'earbuds' => ['name' => 'Earbuds', 'price' => 1800]
];

$delivery_options = [
    'pickup' => ['name' => 'Pick-up', 'fee' => 0],
    'standard' => ['name' => 'Standard', 'fee' => 50],
    'express' => ['name' => 'Express', 'fee' => 150]
];

$errors = [];
$order_summary = null;
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $first_name = trim(stripslashes(htmlspecialchars($_POST['first_name'] ?? '')));
    $last_name = trim(stripslashes(htmlspecialchars($_POST['last_name'] ?? '')));
    $address = trim(stripslashes(htmlspecialchars($_POST['address'] ?? '')));
    $contact = trim(stripslashes(htmlspecialchars($_POST['contact'] ?? '')));
    $email = trim(stripslashes(htmlspecialchars($_POST['email'] ?? '')));
    $product = trim(stripslashes(htmlspecialchars($_POST['product'] ?? '')));
    $quantity = trim(stripslashes(htmlspecialchars($_POST['quantity'] ?? '')));
    $payment = trim(stripslashes(htmlspecialchars($_POST['payment'] ?? '')));
    $delivery = trim(stripslashes(htmlspecialchars($_POST['delivery'] ?? '')));
    $notes = trim(stripslashes(htmlspecialchars($_POST['notes'] ?? '')));

    if (empty($first_name)) $errors[] = "First Name is required.";
    if (empty($last_name)) $errors[] = "Last Name is required.";
    if (empty($address)) $errors[] = "Address is required.";
    if (empty($contact)) $errors[] = "Contact Number is required.";
    if (empty($email)) $errors[] = "Email is required.";
    else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email format.";
    if (empty($product) || !isset($products[$product])) $errors[] = "Please select a valid product.";
    if (empty($quantity) || !is_numeric($quantity) || $quantity < 1 || $quantity > 100) $errors[] = "Quantity must be between 1-100.";
    if (empty($payment)) $errors[] = "Please select payment method.";
    if (empty($delivery) || !isset($delivery_options[$delivery])) $errors[] = "Please select delivery option.";

    if (empty($errors)) {
        $product_info = $products[$product];
        $delivery_info = $delivery_options[$delivery];
        
        $subtotal = $product_info['price'] * $quantity;
        $delivery_fee = $delivery_info['fee'];
        $total = $subtotal + $delivery_fee;

        $order_summary = [
            'first_name' => $first_name,
            'last_name' => $last_name,
            'address' => $address,
            'contact' => $contact,
            'email' => $email,
            'product_name' => $product_info['name'],
            'product_price' => $product_info['price'],
            'quantity' => $quantity,
            'subtotal' => $subtotal,
            'payment' => $payment,
            'delivery' => $delivery_info['name'],
            'delivery_fee' => $delivery_fee,
            'total' => $total,
            'notes' => $notes
        ];
        
        $success = true;
    }
}

$show_alert = isset($_GET['status']) && $_GET['status'] === 'success';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechGear Albay - Online Order Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #0d6efd;
            --dark-bg: #1a1a2e;
            --card-bg: #16213e;
            --accent: #00d4ff;
        }
        body {
            background: linear-gradient(135deg, var(--dark-bg) 0%, #0f3460 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .tech-header {
            background: linear-gradient(45deg, var(--primary-color), var(--accent));
            color: white;
            padding: 2rem 0;
        }
        .order-card {
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
            border: 1px solid rgba(255,255,255,0.2);
        }
        .form-control, .form-select {
            border-radius: 10px;
            border: 2px solid #e9ecef;
            transition: all 0.3s ease;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 0.2rem rgba(0,212,255,0.25);
        }
        .btn-primary {
            background: linear-gradient(45deg, var(--primary-color), var(--accent));
            border: none;
            border-radius: 10px;
            padding: 12px 30px;
            font-weight: 600;
        }
        .receipt-card {
            background: linear-gradient(135deg, #8accf3 0%, #2347bc 100%);
            color: white;
            border-radius: 20px;
            padding: 2rem;
        }
        .price-highlight {
            font-size: 1.5rem;
            font-weight: bold;
            color: #ffd700;
        }
    </style>
</head>
<body>

    <header class="tech-header text-center">
        <div class="container">
            <i class="fas fa-laptop-code fa-3x mb-3"></i>
            <h1 class="display-4 fw-bold">TechGear Albay</h1>
            <p class="lead">Premium Tech Accessories | Fast Delivery | Secure Payment</p>
        </div>
    </header>

    <div class="container my-5">

        <?php if ($show_alert): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            <strong>Order Successful!</strong> Thank you for your order. You'll receive a confirmation soon.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>

        <?php if ($success): ?>
        <script>
            alert('Order placed successfully! Thank you for choosing TechGear Albay.');
        </script>
        <?php endif; ?>

        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="order-card p-4 p-lg-5">
                    <?php if ($success): ?>

                        <div class="text-center mb-5">
                            <i class="fas fa-receipt fa-4x text-success mb-3"></i>
                            <h2 class="text-success">Order Confirmed!</h2>
                            <p class="lead">Order #<?= date('YmdHis') ?></p>
                        </div>

                        <div class="receipt-card mb-4">
                            <div class="row">
                                <div class="col-md-6">
                                    <h5><i class="fas fa-user me-2"></i>Customer Details</h5>
                                    <p><strong><?= $order_summary['first_name'] ?> <?= $order_summary['last_name'] ?></strong></p>
                                    <p><i class="fas fa-envelope me-2"></i><?= $order_summary['email'] ?></p>
                                    <p><i class="fas fa-phone me-2"></i><?= $order_summary['contact'] ?></p>
                                    <p><i class="fas fa-map-marker-alt me-2"></i><?= $order_summary['address'] ?></p>
                                </div>
                                <div class="col-md-6">
                                    <h5><i class="fas fa-shopping-cart me-2"></i>Order Details</h5>
                                    <p><strong>Product:</strong> <?= $order_summary['product_name'] ?></p>
                                    <p><strong>Quantity:</strong> <?= $order_summary['quantity'] ?> × ₱<?= number_format($order_summary['product_price']) ?></p>
                                    <p class="price-highlight">Subtotal: ₱<?= number_format($order_summary['subtotal']) ?></p>
                                    <hr>
                                    <p><strong>Delivery:</strong> <?= $order_summary['delivery'] ?></p>
                                    <p>Delivery Fee: ₱<?= number_format($order_summary['delivery_fee']) ?></p>
                                    <hr>
                                    <div class="price-highlight">
                                        <strong>TOTAL: ₱<?= number_format($order_summary['total']) ?></strong>
                                    </div>
                                    <p class="mt-2"><strong>Payment:</strong> <?= ucfirst(str_replace('-', ' ', $order_summary['payment'])) ?></p>
                                    <?php if (!empty($order_summary['notes'])): ?>
                                    <p class="mt-3"><strong>Notes:</strong> <?= $order_summary['notes'] ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <div class="text-center">
                            <a href="?status=success" class="btn btn-success btn-lg">
                                <i class="fas fa-plus-circle me-2"></i>New Order
                            </a>
                        </div>

                    <?php else: ?>

                        <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <h6><i class="fas fa-exclamation-triangle me-2"></i>Please fix the following errors:</h6>
                            <ul class="mb-0">
                                <?php foreach ($errors as $error): ?>
                                <li><?= $error ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <?php endif; ?>

                        <h2 class="text-center mb-4">
                            <i class="fas fa-shopping-bag me-2"></i>Place Your Order
                        </h2>

                        <form method="POST" novalidate>

                            <h5 class="mb-3 border-start border-4 border-primary ps-3">
                                <i class="fas fa-user-circle me-2"></i>Customer Information
                            </h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">First Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="first_name" value="<?= $_POST['first_name'] ?? '' ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Last Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="last_name" value="<?= $_POST['last_name'] ?? '' ?>" required>
                                </div>
                                <div class="col-12 mb-3">
                                    <label class="form-label">Address <span class="text-danger">*</span></label>
                                    <textarea class="form-control" name="address" rows="2" required><?= $_POST['address'] ?? '' ?></textarea>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Contact Number <span class="text-danger">*</span></label>
                                    <input type="tel" class="form-control" name="contact" value="<?= $_POST['contact'] ?? '' ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email Address <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control" name="email" value="<?= $_POST['email'] ?? '' ?>" required>
                                </div>
                            </div>

                            <h5 class="mb-3 border-start border-4 border-success ps-3 mt-4">
                                <i class="fas fa-box me-2"></i>Order Details
                            </h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Select Product <span class="text-danger">*</span></label>
                                    <select class="form-select" name="product" required>
                                        <option value="">Choose a product...</option>
                                        <?php foreach ($products as $key => $product): ?>
                                        <option value="<?= $key ?>" <?= (($_POST['product'] ?? '') === $key ? 'selected' : '') ?>>
                                            <?= $product['name'] ?> - ₱<?= number_format($product['price']) ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Quantity <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" name="quantity" min="1" max="100" value="<?= $_POST['quantity'] ?? '1' ?>" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Mode of Payment <span class="text-danger">*</span></label>
                                    <div class="mt-2">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="payment" value="gcash" id="gcash" <?= (($_POST['payment'] ?? '') === 'gcash' ? 'checked' : '') ?> required>
                                            <label class="form-check-label" for="gcash">
                                                <i class="fab fa-gcash text-success me-1"></i> GCash
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="payment" value="maya" id="maya" <?= (($_POST['payment'] ?? '') === 'maya' ? 'checked' : '') ?> required>
                                            <label class="form-check-label" for="maya">
                                                <i class="fas fa-wallet text-warning me-1"></i> Maya
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="payment" value="bank-transfer" id="bank" <?= (($_POST['payment'] ?? '') === 'bank-transfer' ? 'checked' : '') ?> required>
                                            <label class="form-check-label" for="bank">
                                                <i class="fas fa-university text-info me-1"></i> Bank Transfer
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Delivery Option <span class="text-danger">*</span></label>
                                    <select class="form-select" name="delivery" required>
                                        <option value="">Choose delivery...</option>
                                        <?php foreach ($delivery_options as $key => $option): ?>
                                        <option value="<?= $key ?>" <?= (($_POST['delivery'] ?? '') === $key ? 'selected' : '') ?>>
                                            <?= $option['name'] ?> (₱<?= number_format($option['fee']) ?>)
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Additional Notes (Optional)</label>
                                <textarea class="form-control" name="notes" rows="3"><?= $_POST['notes'] ?? '' ?></textarea>
                            </div>

                            <div class="text-center">
                                <button type="submit" class="btn btn-primary btn-lg px-5">
                                    <i class="fas fa-paper-plane me-2"></i>
                                    Place Order
                                </button>
                            </div>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-dark text-light text-center py-4 mt-5">
        <div class="container">
            <p>&copy; 2026 TechGear Albay. All rights reserved. | Developed for Prefinal Group Project</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>+