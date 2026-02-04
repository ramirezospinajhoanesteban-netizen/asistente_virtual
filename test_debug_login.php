<?php
require_once 'conexion.php';

header('Content-Type: text/plain');

echo "--- DEBUG START ---\n";

// 1. Test connection
if ($conn->ping()) {
    echo "DB Connection: OK\n";
}
else {
    echo "DB Connection: FAILED\n";
    exit;
}

// 2. Test Fetch Admin
$usuario = 'admin';
$stmt = $conn->prepare("SELECT id, usuario, contrasena FROM users WHERE usuario = ?");
$stmt->bind_param("s", $usuario);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo "User found: " . $row['usuario'] . "\n";
    echo "Hash from DB: [" . $row['contrasena'] . "]\n";
    echo "Hash Length: " . strlen($row['contrasena']) . "\n";

    // 3. Test Verify
    $input_pass = '123456';
    $verify = password_verify($input_pass, $row['contrasena']);
    echo "Verifying '123456' against DB hash: " . ($verify ? "SUCCESS" : "FAILURE") . "\n";

    // 4. Test Known Hash
    $known_hash = '$2y$10$LXdABqoEerERiZvP3.s7M.Z.8EPrLDTX4/GmHcTZkTmShgJ5C03D2';
    $verify_known = password_verify($input_pass, $known_hash);
    echo "Verifying '123456' against HARDCODED hash: " . ($verify_known ? "SUCCESS" : "FAILURE") . "\n";
}
else {
    echo "User 'admin' not found in DB.\n";
}

echo "--- DEBUG END ---\n";
?>
