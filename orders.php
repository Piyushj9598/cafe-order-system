<?php
require "db.php";

$stmt = $pdo->query("SELECT * FROM orders ORDER BY id DESC");
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Orders</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="wide">
    <h1>All Orders</h1>

    <?php if (empty($orders)) { ?>
        <p>No orders yet.</p>
    <?php } else { ?>
        <div class="table-wrap">
            <table>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Drink</th>
                    <th>Size</th>
                    <th>Extras</th>
                    <th>Instructions</th>
                    <th>Placed at</th>
                </tr>
                <?php foreach ($orders as $order) { ?>
                <tr>
                    <td><?php echo $order["id"]; ?></td>
                    <td><?php echo htmlspecialchars($order["name"]); ?></td>
                    <td><?php echo htmlspecialchars(ucwords(str_replace("-", " ", $order["drink"]))); ?></td>
                    <td><?php echo htmlspecialchars(ucfirst($order["size"])); ?></td>
                    <td><?php echo htmlspecialchars($order["extras"]); ?></td>
                    <td><?php echo htmlspecialchars($order["instructions"]); ?></td>
                    <td><?php echo $order["created_at"]; ?></td>
                </tr>
                <?php } ?>
            </table>
        </div>
    <?php } ?>
</body>
</html>