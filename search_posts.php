<?php
session_start();
if (!isset($_SESSION['nickname'])) {
    http_response_code(403);
    exit();
}

include('db_config.php');

$query = isset($_GET['q']) ? trim($_GET['q']) : '';

if (strlen($query) < 2) {
    echo json_encode([]);
    exit();
}

$safe_query = mysqli_real_escape_string($conn, $query);
$sql = "SELECT id, titolo, tag, img FROM post WHERE titolo LIKE '%$safe_query%' ORDER BY dataPubb DESC LIMIT 8";
$result = mysqli_query($conn, $sql);

$posts = [];
while ($row = mysqli_fetch_assoc($result)) {
    $posts[] = [
        'id'     => $row['id'],
        'titolo' => $row['titolo'],
        'tag'    => $row['tag'],
        'img'    => $row['img'],
    ];
}

header('Content-Type: application/json');
echo json_encode($posts);
?>