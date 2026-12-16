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
</head>
<body>
    <h1>All Orders</h1>

    <?php foreach ($orders as $order) { ?>
    <p>
        <strong>#<?php echo $order["id"]; ?></strong>
        <?php echo htmlspecialchars($order["name"]); ?>
        <?php echo htmlspecialchars($order["email"]); ?><br>
        Drink: <?php echo htmlspecialchars(ucwords(str_replace("-", " ", $order["drink"]))); ?>,
        Size: <?php echo htmlspecialchars(ucfirst($order["size"])); ?><br>
        Extras: <?php echo htmlspecialchars($order["extras"]); ?><br>
        Instructions: <?php echo htmlspecialchars($order["instructions"]); ?><br>
        Placed at: <?php echo $order["created_at"]; ?>
    </p>
<?php } ?>
   
</body>
</html>