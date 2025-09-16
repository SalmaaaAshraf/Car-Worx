<?php
require "../vendor/autoload.php";
$db = new \App\database();
$db::connect();



// Check if provider is logged in
if (!isset($_SESSION['memid'])) {
    header("Location: login2.php");
    exit();
}

$provider_id = $_SESSION['memid'];

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update'])) {
        // Update service price
        $service_id = $_POST['service_id'];
        $new_price = $_POST['new_price'];
        
        $update_stmtt = ("UPDATE services SET price = ? WHERE sid = ? AND provider_id = ?");
        $update_stmt=$db::$con->prepare($update_stmtt);
        $update_stmt->bind_param("iii", $new_price, $service_id, $provider_id);
        $update_stmt->execute();
        
    } elseif (isset($_POST['delete'])) {
        // Delete service
        $service_id = $_POST['service_id'];
         $delete_stmtt2 = ("DELETE FROM providerservices WHERE sid = ? AND mem_id = ?");
        $delete_stmt2=$db::$con->prepare($delete_stmtt2);
        $delete_stmt2->bind_param("ii", $service_id, $provider_id);
        $delete_stmt2->execute();
        
        $delete_stmtt = ("DELETE FROM services WHERE sid = ? AND provider_id = ?");
        $delete_stmt=$db::$con->prepare($delete_stmtt);
        $delete_stmt->bind_param("ii", $service_id, $provider_id);
        $delete_stmt->execute();
       
    }
    
    // Refresh the page after update/delete
    header("Location: ".$_SERVER['PHP_SELF']);
    exit();
}

// Fetch provider's services
$stmtt = ("SELECT * FROM services WHERE provider_id = ?");
$stmt=$db::$con->prepare($stmtt);
$stmt->bind_param("i", $provider_id);
$stmt->execute();
$services = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Services</title>
    <style>
        :root {
            --gold: #d4af37;
            --black: #000;
            --dark-gray: #1a1a1a;
            --light-gray: #9e9898;
            --gold-light: #f1d27e;
            --danger: #e74c3c;
            --success: #2ecc71;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
        }

        body {
            background-color: var(--black);
            color: white;
            padding: 20px;
            background-image: radial-gradient(circle at 10% 20%, rgba(212, 175, 55, 0.1) 0%, rgba(0, 0, 0, 1) 90%);
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            position: relative;
        }

        .header h1 {
            font-family: 'Times New Roman', Times, serif;
            font-size: 2.5rem;
            color: var(--gold);
            margin-bottom: 15px;
            display: inline-block;
        }

        .services-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: rgba(20, 20, 20, 0.8);
            border: 1px solid var(--gold);
        }

        .services-table th, .services-table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid rgba(212, 175, 55, 0.3);
        }

        .services-table th {
            background-color: rgba(212, 175, 55, 0.2);
            color: var(--gold);
            font-weight: bold;
        }

        .services-table tr:hover {
            background-color: rgba(212, 175, 55, 0.05);
        }

        .action-form {
            display: flex;
            gap: 10px;
        }

        .form-control {
            padding: 8px 12px;
            background-color: rgba(30, 30, 30, 0.8);
            border: 1px solid var(--gold);
            border-radius: 5px;
            color: white;
            font-size: 14px;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--gold-light);
            box-shadow: 0 0 5px rgba(212, 175, 55, 0.5);
        }

        .btn {
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            transition: all 0.3s;
        }

        .btn-update {
            background-color: var(--gold);
            color: var(--black);
        }

        .btn-update:hover {
            background-color: var(--gold-light);
        }

        .btn-delete {
            background-color: var(--danger);
            color: white;
        }

        .btn-delete:hover {
            background-color: #c0392b;
        }

        .no-services {
            text-align: center;
            padding: 30px;
            color: var(--light-gray);
            font-size: 1.2rem;
        }

        .add-service-btn {
            background-color: var(--success);
            color: white;
            padding: 12px 25px;
            font-size: 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 20px;
            display: inline-block;
            text-decoration: none;
        }

        .add-service-btn:hover {
            background-color: #27ae60;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-tools"></i> Manage Your Services</h1>
        </div>

        <?php if (empty($services)): ?>
            <div class="no-services">
                <p>You haven't added any services yet.</p>
                <a href="add_service.php" class="add-service-btn">Add New Service</a>
            </div>
        <?php else: ?>
            <table class="services-table">
                <thead>
                    <tr>
                        <th>Service Name</th>
                        <th>Service Type</th>
                        <th>Current Price</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($services as $service): ?>
                        <tr>
                            <td><?= htmlspecialchars($service['service_name']) ?></td>
                            <td><?= htmlspecialchars($service['service_type']) ?></td>
                            <td>EGP <?= number_format($service['price'], 2) ?></td>
                            <td>
                                <form method="POST" class="action-form">
                                    <input type="hidden" name="service_id" value="<?= $service['sid'] ?>">
                                    <input type="number" name="new_price" class="form-control" placeholder="New Price" min="0" step="0.01" >
                                    <button type="submit" name="update" class="btn btn-update">Update</button>
                                    <button type="submit" name="delete" class="btn btn-delete">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <a href="add_service.php" class="add-service-btn">Add New Service</a>
        <?php endif; ?>
    </div>
</body>
</html>