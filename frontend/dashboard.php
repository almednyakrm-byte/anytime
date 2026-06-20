<?php
// استدعاء ملف API الخاص بالتسجيل
$tasks = json_decode(file_get_contents('tasks.php'), true);
$reminders = json_decode(file_get_contents('reminders.php'), true);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم</title>
    <link href="https://cdn.tailwindcss.com" rel="stylesheet">
</head>
<body>
    <div class="container mx-auto p-4 pt-6 mt-10">
        <h1 class="text-3xl text-center">لوحة التحكم</h1>
        <div class="flex justify-center">
            <div class="w-1/2">
                <h2 class="text-2xl text-center">المهام</h2>
                <ul>
                    <?php foreach ($tasks as $task) { ?>
                    <li><?= $task['name'] ?></li>
                    <?php } ?>
                </ul>
            </div>
            <div class="w-1/2">
                <h2 class="text-2xl text-center">التذكيرات</h2>
                <ul>
                    <?php foreach ($reminders as $reminder) { ?>
                    <li><?= $reminder['name'] ?></li>
                    <?php } ?>
                </ul>
            </div>
        </div>
    </div>
    <script>
        // استدعاء وظيفة AJAX لجلب البيانات
        function getDashboardData(url) {
            fetch(url)
                .then(response => response.json())
                .then(data => console.log(data));
        }
        // استدعاء الوظيفة
        getDashboardData('tasks.php');
        getDashboardData('reminders.php');
    </script>
</body>
</html>