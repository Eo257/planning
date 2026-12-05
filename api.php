<?php
// 점심 투표 API: 결과 읽기(GET), 메뉴 추가, 투표, 리셋(POST)만 처리한다.
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function respond($status, $data)
{
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];
if ($method !== 'GET' && $method !== 'POST') {
    respond(405, array('error' => 'method not allowed'));
}

try {
    $config = require __DIR__ . '/config.php';
    $db = new PDO(
        'mysql:host=' . $config['host'] . ';dbname=' . $config['name'] . ';charset=utf8mb4',
        $config['user'],
        $config['password'],
        array(
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_EMULATE_PREPARES => false,
        )
    );

    if ($method === 'POST') {
        // JSON 요청만 받는다 (다른 사이트의 폼 전송을 막는다).
        $type = isset($_SERVER['CONTENT_TYPE']) ? $_SERVER['CONTENT_TYPE'] : '';
        if (stripos($type, 'application/json') !== 0) {
            respond(415, array('error' => 'json only'));
        }
        $body = json_decode(file_get_contents('php://input'), true);
        $action = is_array($body) && isset($body['action']) ? $body['action'] : '';
        $menu = is_array($body) && isset($body['menu']) && is_string($body['menu']) ? $body['menu'] : '';
        // 앞뒤 공백(전각 공백 포함)을 없애고 1~20자만 받는다.
        $menu = (string) preg_replace('/^[\s\p{Z}\x{FEFF}]+|[\s\p{Z}\x{FEFF}]+$/u', '', $menu);
        if ($action !== 'reset' && preg_match('/^.{1,20}$/us', $menu) !== 1) {
            respond(400, array('error' => 'bad menu'));
        }

        if ($action === 'reset') {
            // 표만 모두 지운다. 메뉴 목록은 남긴다.
            $db->exec('DELETE FROM votes');
        } elseif ($action === 'add') {
            // 이미 있는 메뉴면 새로 만들지 않는다.
            $statement = $db->prepare('INSERT IGNORE INTO lunch_menus (name) VALUES (?)');
            $statement->execute(array($menu));
        } elseif ($action === 'vote') {
            // 목록에 있는 메뉴에만 한 표를 넣는다.
            $statement = $db->prepare('INSERT INTO votes (menu) SELECT name FROM lunch_menus WHERE name = ?');
            $statement->execute(array($menu));
            if ($statement->rowCount() !== 1) {
                respond(400, array('error' => 'unknown menu'));
            }
        } else {
            respond(400, array('error' => 'bad request'));
        }
    }

    // 읽기, 추가, 투표 모두 최신 결과를 돌려준다.
    $rows = $db->query(
        'SELECT m.name AS menu, COUNT(v.id) AS total FROM lunch_menus m
         LEFT JOIN votes v ON v.menu = m.name GROUP BY m.id, m.name ORDER BY m.id'
    )->fetchAll(PDO::FETCH_ASSOC);
    foreach ($rows as &$row) {
        $row['total'] = (int) $row['total'];
    }
    unset($row);
    respond(200, $rows);
} catch (Exception $error) {
    // 접속 정보가 드러나지 않게 자세한 내용은 서버 로그에만 남긴다.
    error_log($error->getMessage());
    respond(500, array('error' => 'server error'));
}
