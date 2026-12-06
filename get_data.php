<?php
require_once __DIR__ . '/db.php';

header('Content-Type: application/json');

$conn = getDbConnection();
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $sql = "SELECT id, X, Y, Nama_Tempa, Alamat, kecamatan, tingkat_rawan, Foto FROM kecelakaan ORDER BY id DESC";
    $result = $conn->query($sql);

    $features = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $features[] = [
                "type" => "Feature",
                "geometry" => [
                    "type" => "Point",
                    "coordinates" => [(float)$row["X"], (float)$row["Y"]],
                ],
                "properties" => [
                    "id" => (int)$row["id"],
                    "Nama_Tempa" => $row["Nama_Tempa"],
                    "Alamat" => $row["Alamat"],
                    "kecamatan" => $row["kecamatan"] ?? "-",
                    "tingkat_rawan" => $row["tingkat_rawan"] ?? "Sedang",
                    "Foto" => $row["Foto"] ?? "",
                ],
            ];
        }
    }

    echo json_encode([
        "type" => "FeatureCollection",
        "features" => $features,
    ]);
    $conn->close();
    exit;
}

if ($method === 'POST') {
    requireAdmin();
    requireCsrf();

    $allowedLevels = ["Tinggi", "Sedang", "Rendah"];
    $tingkatRawan = $_POST['tingkat_rawan'] ?? "Sedang";
    if (!in_array($tingkatRawan, $allowedLevels, true)) {
        $tingkatRawan = "Sedang";
    }

    if (isset($_GET['id'])) {
        $id = (int)$_GET['id'];
        $nama = trim((string)($_POST['Nama_Tempa'] ?? ''));
        $x = (float)($_POST['X'] ?? 0);
        $y = (float)($_POST['Y'] ?? 0);
        $alamat = trim((string)($_POST['Alamat'] ?? $_POST['alamat'] ?? ''));
        $kecamatan = trim((string)($_POST['kecamatan'] ?? '-'));
        if ($kecamatan === '') $kecamatan = '-';

        if ($nama === '' || $alamat === '' || !$x || !$y) {
            http_response_code(400);
            echo json_encode(["error" => "Data update tidak lengkap."]);
            exit;
        }

        $upload = saveUploadedImage($_FILES['foto'] ?? null);
        if (!$upload['ok']) {
            http_response_code(400);
            echo json_encode(["error" => $upload['error']]);
            exit;
        }

        if ($upload['path'] !== '') {
            $stmt = $conn->prepare("UPDATE kecelakaan SET Nama_Tempa = ?, X = ?, Y = ?, Alamat = ?, kecamatan = ?, tingkat_rawan = ?, Foto = ? WHERE id = ?");
            $stmt->bind_param("sddssssi", $nama, $x, $y, $alamat, $kecamatan, $tingkatRawan, $upload['path'], $id);
        } else {
            $stmt = $conn->prepare("UPDATE kecelakaan SET Nama_Tempa = ?, X = ?, Y = ?, Alamat = ?, kecamatan = ?, tingkat_rawan = ? WHERE id = ?");
            $stmt->bind_param("sddsssi", $nama, $x, $y, $alamat, $kecamatan, $tingkatRawan, $id);
        }

        if ($stmt->execute()) {
            echo json_encode(["success" => "Data berhasil diperbarui"]);
        } else {
            http_response_code(500);
            echo json_encode(["error" => "Gagal memperbarui data: " . $stmt->error]);
        }
        $stmt->close();
    } else {
        $nama = trim((string)($_POST['Nama_Tempa'] ?? ''));
        $x = (float)($_POST['X'] ?? 0);
        $y = (float)($_POST['Y'] ?? 0);
        $alamat = trim((string)($_POST['alamat'] ?? $_POST['Alamat'] ?? ''));
        $kecamatan = trim((string)($_POST['kecamatan'] ?? '-'));
        if ($kecamatan === '') $kecamatan = '-';

        if ($nama === '' || $alamat === '' || !$x || !$y) {
            http_response_code(400);
            echo json_encode(["error" => "Nama tempat, koordinat, dan alamat wajib diisi."]);
            exit;
        }

        $upload = saveUploadedImage($_FILES['foto'] ?? null);
        if (!$upload['ok']) {
            http_response_code(400);
            echo json_encode(["error" => $upload['error']]);
            exit;
        }

        $fotoPath = $upload['path'];
        $stmt = $conn->prepare("INSERT INTO kecelakaan (Nama_Tempa, X, Y, Alamat, kecamatan, tingkat_rawan, Foto) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sddssss", $nama, $x, $y, $alamat, $kecamatan, $tingkatRawan, $fotoPath);

        if ($stmt->execute()) {
            echo json_encode(["success" => "Data berhasil ditambahkan", "id" => $conn->insert_id]);
        } else {
            http_response_code(500);
            echo json_encode(["error" => "Gagal menyimpan data: " . $stmt->error]);
        }
        $stmt->close();
    }

    $conn->close();
    exit;
}

if ($method === 'DELETE') {
    requireAdmin();
    requireCsrf();

    if (!isset($_GET['id'])) {
        http_response_code(400);
        echo json_encode(["error" => "Parameter id tidak ditemukan."]);
        exit;
    }

    $id = (int)$_GET['id'];
    $stmt = $conn->prepare("SELECT Foto FROM kecelakaan WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows === 0) {
        http_response_code(404);
        echo json_encode(["error" => "Data tidak ditemukan."]);
        $stmt->close();
        $conn->close();
        exit;
    }

    $row = $res->fetch_assoc();
    $stmt->close();

    $del = $conn->prepare("DELETE FROM kecelakaan WHERE id = ?");
    $del->bind_param("i", $id);
    if ($del->execute()) {
        if (!empty($row['Foto']) && file_exists($row['Foto'])) {
            @unlink($row['Foto']);
        }
        echo json_encode(["success" => "Data berhasil dihapus"]);
    } else {
        http_response_code(500);
        echo json_encode(["error" => "Gagal menghapus data."]);
    }
    $del->close();
    $conn->close();
    exit;
}

http_response_code(405);
echo json_encode(["error" => "Method not allowed"]);
