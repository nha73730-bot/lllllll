<?php
header('Content-Type: application/json; charset=utf-8');

if (isset($_POST['method']) && !empty($_POST['method'])) {
    include_once('db.php');
    
    switch ($_POST['method']) {
        case 'login':
            login();
            break;
    }
}

function login() {
    global $conn;

    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $sql = "SELECT *  FROM users WHERE username = '$username' AND password = '$password' AND status = 'مفعل'";
    $data = getData($sql);

    if (!empty($data)) {
        echo json_encode([
            "state" => true,
        ]);
    } else {
        echo json_encode([
            "state"   => false,
            "message" => "بيانات الدخول خاطئة أو الحساب غير مفعل"
        ]);
    }
}
?>
