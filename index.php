<?php
declare(strict_types=1);

// 1. Підключення необхідних файлів
require_once 'Category.php';
require_once 'ArticlePost.php';
require_once 'VideoPost.php';

?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>ООП Блог: Демонстрація</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f3f4f6; padding: 40px; color: #1f2937; }
        .container { max-width: 800px; margin: 0 auto; }
        .alert-danger { background-color: #fee2e2; border: 1px solid #fca5a5; color: #991b1b; padding: 12px; border-radius: 6px; margin-bottom: 15px; }
        h1 { text-align: center; color: #111827; }
        .tech-info { background: #e0f2fe; border-left: 4px solid #0284c7; padding: 10px 15px; margin-bottom: 25px; border-radius: 0 6px 6px 0; }
    </style>
</head>
<body>

<div class="container">
    <h1>🚀 Архітектура Блогу (Реалізація ООП)</h1>

    <div class="tech-info">
        <strong>⚡ Специфічний метод бізнес-логіки:</strong> Дочірні класи реалізують унікальні властивості (<code>readingTime</code> для статей та <code>videoUrl</code> з повною валідацією посилань).
    </div>

    <?php
    // 2. Створення екземпляра категорії
    $category = new Category("Програмування та ІТ");

    echo "<h3>🛠️ Крок 3: Створення об'єктів та обробка валідації (Try-Catch)</h3>";

    // Спроба 1: Валідна стаття
    try {
        $post1 = new ArticlePost(
            "Вступ до PHP 8",
            "PHP 8 додає багато крутих штук, таких як JIT, match вирази та строгу типізацію типів властивостей.",
            "Саша",
            5
        );
        $category->addPost($post1);
        echo "<p style='color: green;'>✅ Успішно створено статтю: 'Вступ до PHP 8'</p>";
    } catch (Exception $e) {
        echo "<div class='alert-danger'>" . $e->getMessage() . "</div>";
    }


    try {
       $post2 = new VideoPost(
    "Огляд Git та GitHub",
    "У цьому відео ми розбираємося, як синхронізувати PyCharm з хмарою.",
    "Адмін",
    "https://www.youtube.com/watch?v=dQw4w9WgXcQ" // ✅ чисте посилання
);
        $category->addPost($post2);
        echo "<p style='color: green;'>✅ Успішно створено відео-допис: 'Огляд Git та GitHub'</p>";
    } catch (Exception $e) {
        echo "<div class='alert-danger'>" . $e->getMessage() . "</div>";
    }

    try {
        echo "<p style='color: gray;'>⏳ Пробуємо створити невалідний допис (короткий заголовок)...</p>";
        $post3 = new ArticlePost(
            "Hi", // Менше 3 символів! Має викинути Exception.
            "Якийсь текст",
            "Автор",
            10
        );
        $category->addPost($post3);
    } catch (Exception $e) {
        echo "<div class='alert-danger'>❌ Перехоплено виняток: " . htmlspecialchars($e->getMessage()) . "</div>";
    }

    try {
        $post4 = new VideoPost(
            "Уроки ООП на практиці",
            "Класний гайд про інтерфейси та поліморфізм.",
            "Програміст A",
            "https://youtube.com"
        );
        $category->addPost($post4);
    } catch (Exception $e) {
        echo "<div class='alert-danger'>" . $e->getMessage() . "</div>";
    }


    echo "<hr style='margin: 40px 0;'>";
    echo "<h2>📂 Категорія: " . htmlspecialchars($category->getName()) . "</h2>";
    echo "<h3>🔮 Демонстрація Поліморфізму (foreach без перевірки класів)</h3>";

    $allPosts = $category->getPosts();

    foreach ($allPosts as $post) {

        echo $post->publish();
    }
    ?>

</div>

</body>
</html>