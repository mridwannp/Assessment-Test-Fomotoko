<?php
// koneksi database
header('Content-Type: application/json');

try {
    $pdo = new PDO(
        'mysql:host=localhost;dbname=fomotoko', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $err) {
    http_response_code(500);
    echo json_encode(["msg" => "Koneksi Database Error"]);
    exit();
}

// method post
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    http_response_code(405);
    echo json_encode(["error" => "Hanya Menerima Method POST"]);
    exit;
}

// get input json
$rawInput = file_get_contents('php://input');
$data = json_decode($rawInput, true);

$productId = isset($data['product_id']) ? $data['product_id'] : null;
$qty = isset($data['quantity']) ? $data['quantity'] : 1;

if ($productId == null) {
    http_response_code(400);
    echo json_encode(["error" => "product_id Wajib Diisi"]);
    exit();
}

// race condition
try {
    $pdo->beginTransaction();

    $q = $pdo->prepare("SELECT id, quantity FROM products WHERE id = ? FOR UPDATE");
    $q->execute([$productId]);
    $prod = $q->fetch(PDO::FETCH_ASSOC);

    if (!$prod) {
        throw new Exception("Product Tidak Ditemukan", 404);
    }

    if ($prod['quantity'] < $qty) {
        throw new Exception("Stock Habis", 400);
    }

    // mengurangi stok
    $sisa = $prod['quantity'] - $qty;
    $upd = $pdo->prepare("UPDATE products SET quantity = ? WHERE id = ?");
    $upd->execute([$sisa, $productId]);

    // insert order
    $insOrder = $pdo->prepare("INSERT INTO orders (customer_name) VALUES ('Ridwan')");
    $insOrder->execute();
    $orderId = $pdo->lastInsertId();

    $insItem = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity) VALUES (?, ?, ?)");
    $insItem->execute([$orderId, $productId, $qty]);

    $pdo->commit();

    http_response_code(201);
    echo json_encode([
        "Status" => "Pesanan Berhasil",
        "Sisa Stock" => $sisa
    ]);

} catch (Exception $e) {
    $pdo->rollBack();
    
    $errCode = $e->getCode();
    if ($errCode == 0) {
        $errCode = 500;
    }
    
    http_response_code($errCode);
    echo json_encode(["Pesanan Gagal" => $e->getMessage()]);
}
?>