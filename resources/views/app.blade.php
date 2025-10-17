<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Экстрим Бронирование</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Tailwind CDN как fallback -->
    <script src="https://cdn.tailwindcss.com"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @inertiaHead
</head>
<body class="font-sans antialiased">
@inertia

<!-- Fallback для старых браузеров -->
<script>
    if (typeof window !== 'undefined') {
        // Принудительно применяем стили если Vite не загрузился
        setTimeout(() => {
            const styles = document.querySelectorAll('[class*="neumorphic"], [class*="glass"], [class*="modern"]');
            styles.forEach(el => {
                el.style.cssText += '; transform: translateZ(0);';
            });
        }, 100);
    }
</script>
</body>
</html>
