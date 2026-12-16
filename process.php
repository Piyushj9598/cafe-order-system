<?php

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo "Please submit the order form first.";
    exit;
}

require "db.php";

$name         = trim($_POST["name"]);
$email        = trim($_POST["email"]);
$drink        = trim($_POST["drink"]);
$size         = trim($_POST["size"]);
$instructions = trim($_POST["instructions"]);

$extras = $_POST["extras"] ?? [];
// print_r($extras);

if (empty($extras)) {
    $extrasText = "None";
} else {
$extrasText = ucwords(str_replace("-", " ", implode(", ", $extras)));
// $extrasText = htmlspecialchars(str_replace("-", " ", ucwords(implode(", ", $extras))));
}


$sql = "INSERT INTO orders (name, email, drink, size, extras, instructions)
        VALUES (?, ?, ?, ?, ?, ?)";
$stmt = $pdo->prepare($sql);
$stmt->execute([$name, $email, $drink, $size, $extrasText, $instructions]);



// echo "<h1>Thanks for the order $name!</h1>";

// echo "Email: $email<br>";

// echo "Drink: " . ucfirst($drink) . "<br>";

// echo "Size: " . ucfirst($size) . "<br>";

// echo "Instructions: $instructions<br>";

// echo "Extras: $extrasText<br>";

echo "<h1>Thanks for the order, " . htmlspecialchars($name) . "!</h1>";
echo "Email: " . htmlspecialchars($email) . "<br>";
echo "Drink: " . htmlspecialchars(ucwords(str_replace("-", " ", $drink))) . "<br>";
echo "Size: " . htmlspecialchars(ucfirst($size)) . "<br>";
echo "Extras: " . htmlspecialchars($extrasText) . "<br>";
echo "Instructions: " . htmlspecialchars($instructions) . "<br>";

?>