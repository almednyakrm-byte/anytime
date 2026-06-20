<?php
// استدعاء ملف API الخاص بالتسجيل
$users = json_decode(file_get_contents('users.php'), true);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>قائمة المستخدمين</title>
    <link href="https://cdn.tailwindcss.com" rel="stylesheet">
</head>
<body>
    <div class="container mx-auto p-4 pt-6 mt-10">
        <h1 class="text-3xl text-center">قائمة المستخدمين</h1>
        <table class="table-auto w-full">
            <thead>
                <tr>
                    <th class="px-4 py-2">الاسم</th>
                    <th class="px-4 py-2">البريد الإلكتروني</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user) { ?>
                <tr>
                    <td class="px-4 py-2"><?= $user['name'] ?></td>
                    <td class="px-4 py-2"><?= $user['email'] ?></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
    <script>
        // استدعاء وظيفة AJAX لجلب البيانات
        function getUsers(url) {
            fetch(url)
                .then(response => response.json())
                .then(data => console.log(data));
        }
        // استدعاء الوظيفة
        getUsers('users.php');
    </script>
</body>
</html>