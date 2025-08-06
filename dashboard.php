<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

// Fetch records from d_1 table
$result = $conn->query("SELECT * FROM d_1 ORDER BY NAME ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>WBMS Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body class="bg-light">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">WBMS</a>
            <div class="d-flex">
                <span class="navbar-text me-3 text-white">Welcome, <?= $_SESSION['user']; ?></span>
                <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container py-4 animated fadeIn">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="mb-0">Client Billing Records</h4>
            <a href="add_customer.php" class="btn btn-success">+ Add Customer</a>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover shadow-sm">
                <thead class="table-primary text-center">
                    <tr>
                        <th>CLIENT</th>
                        <th>NAME</th>
                        <th>ADDRESS</th>
                        <th>TYPE</th>
                        <th>Reading</th>
                        <th>Rate</th>
                        <th>Current Billing</th>
                        <th>Surcharge</th>
                        <th>Total Amount</th>
                        <th>Payment</th>
                        <th>Arrears (Previous)</th>
                        <th>O.R. No.</th>
                        <th>Payment Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr class="text-center">
                                <td><?= $row['CLIENT'] ?></td>
                                <td><?= $row['NAME'] ?></td>
                                <td><?= $row['ADDRESS'] ?></td>
                                <td><?= $row['TYPE'] ?></td>
                                <td><?= $row['Reading'] ?></td>
                                <td><?= $row['Rate'] ?></td>
                                <td><?= $row['Current Billing'] ?></td>
                                <td><?= $row['Surcharge'] ?></td>
                                <td><?= $row['Total Amount'] ?></td>
                                <td><?= $row['Payment'] ?></td>
                                <td><?= $row['Arrears (Previous)'] ?></td>
                                <td><?= $row['O.R. No.'] ?></td>
                                <td><?= $row['Payment Date'] ?></td>
                                <td><a href="#" class="btn btn-sm btn-outline-primary disabled">View</a></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="14" class="text-center text-muted">No records found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
