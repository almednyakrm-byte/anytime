<?php
// استدعاء ملف API الخاص بالتسجيل
$auth = json_decode(file_get_contents('auth.php'), true);
if (isset($_SESSION['user'])) {
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الصفحة الرئيسية</title>
    <link href="https://cdn.tailwindcss.com" rel="stylesheet">
</head>
<body>
    <div class="container mx-auto p-4 pt-6 mt-10">
        <h1 class="text-3xl text-center">الصفحة الرئيسية</h1>
        <p class="text-lg text-center">مرحباً بك في الصفحة الرئيسية</p>
        <div class="flex justify-center">
            <a href="login.php" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">تسجيل الدخول</a>
            <a href="register.php" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">تسجيل</a>
        </div>
    </div>
    <script>
        // استدعاء وظيفة AJAX لجلب البيانات
        function getData(url) {
            fetch(url)
                .then(response => response.json())
                .then(data => console.log(data));
        }
        // استدعاء الوظيفة
        getData('auth.php');
    </script>
</body>
</html>