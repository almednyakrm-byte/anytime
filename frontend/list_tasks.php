<?php
// استدعاء ملف API الخاص بالتسجيل
$tasks = json_decode(file_get_contents('tasks.php'), true);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>قائمة المهام</title>
    <link href="https://cdn.tailwindcss.com" rel="stylesheet">
</head>
<body>
    <div class="container mx-auto p-4 pt-6 mt-10">
        <h1 class="text-3xl text-center">قائمة المهام</h1>
        <table class="table-auto w-full">
            <thead>
                <tr>
                    <th class="px-4 py-2">الاسم</th>
                    <th class="px-4 py-2">الوصف</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tasks as $task) { ?>
                <tr>
                    <td class="px-4 py-2"><?= $task['name'] ?></td>
                    <td class="px-4 py-2"><?= $task['description'] ?></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
    <script>
        // استدعاء وظيفة AJAX لجلب البيانات
        function getTasks(url) {
            fetch(url)
                .then(response => response.json())
                .then(data => console.log(data));
        }
        // استدعاء الوظيفة
        getTasks('tasks.php');
    </script>
</body>
</html>