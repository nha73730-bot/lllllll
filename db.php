<?php
$host = "localhost";
$db   = "academy_nassaime";
$user = "root";
$pass = "";

// الاتصال بقاعدة البيانات
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
}
mysqli_set_charset($conn, "utf8mb4");

/**
 * جلب البيانات (SELECT) من قاعدة البيانات
 * @param string $sql
 * @return array
 */
function getData($sql) {
    global $conn;
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        return $result->fetch_all(MYSQLI_ASSOC);
    } else {
        return [];
    }
}

/**
 * تنفيذ استعلام عام (INSERT, UPDATE, DELETE)
 * @param string $sql
 * @return bool
 */
function executeQuery($sql) {
    global $conn;
    return $conn->query($sql);
}
?>
