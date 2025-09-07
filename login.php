<?php
require_once "db.php";
// جرب الاتصال فقط
$response = [];

if ($conn->connect_error) {
    $response['success'] = false;
    $response['message'] = '❌ فشل الاتصال بقاعدة البيانات. تأكد من الإعدادات.';
} else {
    $response['success'] = true;
    $response['message'] = '✅ قاعدة البيانات مربوطة بنجاح.';
}
echo json_encode($response);
?>