<?php
require_once __DIR__ . '/db.php';

header('Content-Type: application/json');

$conn = getDbConnection();
$method = $_SERVER['REQUEST_METHOD'];

// Public: submit new hazard proposal
if ($method === 'POST' && !isset($_POST['action']) && !isset($_GET['action'])) {
    $nama = trim((string)($_POST['Nama_Tempa'] ?? ''));
    $x = (float)($_POST['X'] ?? 0);
    $y = (float)($_POST['Y'] ?? 0);
    $alamat = trim((string)($_POST['Alamat'] ?? $_POST['alamat'] ?? ''));
    $kecamatan = trim((string)($_POST['kecamatan'] ?? '-'));
    if ($kecamatan === '') $kecamatan = '-';

    $allowedLevels = ["Tinggi", "Sedang", "Rendah"];
    $tingkatRawan = $_POST['tingkat_rawan'] ?? "Sedang";
    if (!in_array($tingkatRawan, $allowedLevels, true)) {
        $tingkatRawan = "Sedang";
    }

    $pengusul = trim((string)($_POST['nama_pengusul'] ?? 'Masyarakat'));
    if ($pengusul === '') $pengusul = 'Masyarakat';
    $keterangan = trim((string)($_POST['keterangan'] ?? ''));

    if ($nama === '' || $alamat === '' || !$x || !$y) {
        http_response_code(400);
        echo json_encode(["error" => "Nama tempat, koordinat peta, dan alamat wajib diisi."]);
        exit;
    }

    $upload = saveUploadedImage($_FILES['foto'] ?? null);
    if (!$upload['ok']) {
        http_response_code(400);
        echo json_encode(["error" => $upload['error']]);
        exit;
    }

    $fotoPath = $upload['path'];
    $stmt = $conn->prepare("INSERT INTO usulan_rawan (Nama_Tempa, X, Y, Alamat, kecamatan, tingkat_rawan, Foto, nama_pengusul, keterangan) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sddssssss", $nama, $x, $y, $alamat, $kecamatan, $tingkatRawan, $fotoPath, $pengusul, $keterangan);

    if ($stmt->execute()) {
        echo json_encode([
            "success" => true,
            "message" => "Usulan berhasil dikirim dan menunggu persetujuan admin.",
            "id" => $conn->insert_id,
        ]);
    } else {
        http_response_code(500);
        echo json_encode(["error" => "Gagal menyimpan usulan: " . $stmt->error]);
    }
    $stmt->close();
    $conn->close();
    exit;
}

// Admin-only endpoints below
requireAdmin();

if ($method === 'GET') {
    $res = $conn->query("SELECT * FROM usulan_rawan ORDER BY FIELD(status, 'pending', 'approved', 'rejected'), created_at DESC");
    $items = [];
    while ($row = $res->fetch_assoc()) {
        $items[] = [
            "id" => (int)$row["id"],
            "Nama_Tempa" => $row["Nama_Tempa"],
            "X" => (float)$row["X"],
            "Y" => (float)$row["Y"],
            "Alamat" => $row["Alamat"],
            "kecamatan" => $row["kecamatan"],
            "tingkat_rawan" => $row["tingkat_rawan"],
            "Foto" => $row["Foto"],
            "nama_pengusul" => $row["nama_pengusul"],
            "keterangan" => $row["keterangan"],
            "status" => $row["status"],
            "created_at" => $row["created_at"],
        ];
    }
    echo json_encode(["items" => $items]);
    $conn->close();
    exit;
}

if ($method === 'POST') {
    requireCsrf();
    $input = json_decode(file_get_contents('php://input'), true);
    if (!is_array($input)) $input = $_POST;

    $action = $input['action'] ?? ($_GET['action'] ?? '');
    $id = (int)($input['id'] ?? ($_GET['id'] ?? 0));

    if (!$id || !in_array($action, ['approve', 'reject'], true)) {
        http_response_code(400);
        echo json_encode(["error" => "Parameter id atau action tidak valid."]);
        exit;
    }

    $stmt = $conn->prepare("SELECT * FROM usulan_rawan WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $proposal = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$proposal) {
        http_response_code(404);
        echo json_encode(["error" => "Usulan tidak ditemukan."]);
        exit;
    }

    if ($action === 'approve') {
        if ($proposal['status'] === 'approved') {
            echo json_encode(["success" => true, "message" => "Usulan sudah disetujui sebelumnya."]);
            exit;
        }

        $ins = $conn->prepare("INSERT INTO kecelakaan (Nama_Tempa, X, Y, Alamat, kecamatan, tingkat_rawan, Foto) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $x = (float)$proposal['X'];
        $y = (float)$proposal['Y'];
        $ins->bind_param(
            "sddssss",
            $proposal['Nama_Tempa'],
            $x,
            $y,
            $proposal['Alamat'],
            $proposal['kecamatan'],
            $proposal['tingkat_rawan'],
            $proposal['Foto']
        );

        if (!$ins->execute()) {
            http_response_code(500);
            echo json_encode(["error" => "Gagal memindahkan data ke peta."]);
            exit;
        }
        $ins->close();

        $upd = $conn->prepare("UPDATE usulan_rawan SET status = 'approved' WHERE id = ?");
        $upd->bind_param("i", $id);
        $upd->execute();
        $upd->close();

        echo json_encode(["success" => true, "message" => "Usulan disetujui dan ditambahkan ke peta!"]);
    } else {
        $upd = $conn->prepare("UPDATE usulan_rawan SET status = 'rejected' WHERE id = ?");
        $upd->bind_param("i", $id);
        $upd->execute();
        $upd->close();

        echo json_encode(["success" => true, "message" => "Usulan ditolak."]);
    }

    $conn->close();
    exit;
}

if ($method === 'DELETE') {
    requireCsrf();
    $id = (int)($_GET['id'] ?? 0);
    if (!$id) {
        http_response_code(400);
        echo json_encode(["error" => "ID tidak valid."]);
        exit;
    }

    $del = $conn->prepare("DELETE FROM usulan_rawan WHERE id = ?");
    $del->bind_param("i", $id);
    $del->execute();
    $del->close();

    echo json_encode(["success" => true, "message" => "Usulan dihapus."]);
    $conn->close();
    exit;
}

http_response_code(405);
echo json_encode(["error" => "Method not allowed"]);
