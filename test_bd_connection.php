<?php
// ملف اختبار الاتصال بقاعدة البيانات

// استيراد بيانات الاتصال
require_once 'db.php';

// استعلام بسيط لاختبار الاتصال
$sql = "SELECT 1";
$result = $conn->query($sql);

if ($result) {
    echo "تم الاتصال بقاعدة البيانات بنجاح ✅";
} else {
    echo "فشل في تنفيذ الاستعلام: " . $conn->error;
}

$conn->close();
?>