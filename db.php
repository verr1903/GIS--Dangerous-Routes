<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function getDbConfig(): array
{
    $configFile = __DIR__ . '/config.php';
    if (file_exists($configFile)) {
        return require $configFile;
    }
    return [
        'db_host' => 'localhost',
        'db_user' => 'root',
        'db_pass' => '',
        'db_name' => 'dangerous_routes',
    ];
}

function getDbConnection(): mysqli
{
    $cfg = getDbConfig();
    $conn = new mysqli($cfg['db_host'], $cfg['db_user'], $cfg['db_pass'], $cfg['db_name']);
    if ($conn->connect_error) {
        http_response_code(500);
        header('Content-Type: application/json');
        die(json_encode(["error" => "Database connection failed"]));
    }
    $conn->set_charset("utf8mb4");
    return $conn;
}

function getCsrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function requireAdmin(): void
{
    if (empty($_SESSION['admin_id'])) {
        http_response_code(401);
        header('Content-Type: application/json');
        echo json_encode(["error" => "Unauthorized. Silakan login sebagai admin terlebih dahulu."]);
        exit;
    }
}

function requireCsrf(): void
{
    $headerToken = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ($_POST['csrf_token'] ?? '');
    $sessionToken = $_SESSION['csrf_token'] ?? '';
    if (!$sessionToken || !$headerToken || !hash_equals($sessionToken, $headerToken)) {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(["error" => "Invalid CSRF token. Silakan refresh halaman."]);
        exit;
    }
}

function saveUploadedImage(?array $file): array
{
    if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return ["ok" => true, "path" => ""];
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ["ok" => false, "error" => "Gagal mengunggah file gambar."];
    }
    if (!@getimagesize($file['tmp_name'])) {
        return ["ok" => false, "error" => "File yang diunggah bukan gambar yang valid."];
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed = ["jpg", "jpeg", "png", "webp", "gif"];
    if (!in_array($ext, $allowed, true)) {
        return ["ok" => false, "error" => "Format gambar harus JPG, PNG, WEBP, atau GIF."];
    }

    $uploadDir = "image/";
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0775, true);
    }

    $filename = uniqid("loc_", true) . "." . $ext;
    $targetPath = $uploadDir . $filename;
    if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
        return ["ok" => false, "error" => "Gagal menyimpan gambar ke server."];
    }

    return ["ok" => true, "path" => $targetPath];
}
