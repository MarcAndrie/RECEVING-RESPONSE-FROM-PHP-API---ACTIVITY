<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["success" => false, "message" => "Invalid request method. Use POST."]);
    exit;
}

$input = file_get_contents("php://input");
if (empty($input)) {
    echo json_encode(["success" => false, "message" => "No input received."]);
    exit;
}

$data = json_decode($input, true);

if (!isset($data['cash'], $data['quantity'], $data['price'])) {
    echo json_encode(["success" => false, "message" => "Missing fields."]);
    exit;
}

$cash = floatval($data['cash']);
$quantity = intval($data['quantity']);
$price = floatval($data['price']);

if ($cash <= 0 || $quantity <= 0) {
    echo json_encode(["success" => false, "message" => "Invalid cash or quantity."]);
    exit;
}

$total = $price * $quantity;

if ($cash < $total) {
    echo json_encode(["success" => false, "message" => "Not enough cash. Total is ₱$total."]);
} else {
    $change = $cash - $total;
    echo json_encode([
        "success" => true,
        "message" => "You bought $quantity {$data['snack']} for ₱$total. Change: ₱$change."
    ]);
}
?>
