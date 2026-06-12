<?php
declare(strict_types=1);

require_once 'AbstractPost.php';

class ArticlePost extends AbstractPost {
    private int $readingTime; // Специфічна властивість: час читання у хвилинах

    public function __construct(string $title, string $content, string $author, int $readingTime) {
        parent::__construct($title, $content, $author);
        $this->setReadingTime($readingTime);
    }

    public function getReadingTime(): int {
        return $this->readingTime;
    }

    public function setReadingTime(int $readingTime): void {
        if ($readingTime <= 0) {
            throw new Exception("Помилка валідації: Час читання повинен бути більшим за 0!");
        }
        $this->readingTime = $readingTime;
    }

    // Перевизначення методу publish() — Поліморфізм у дії
    public function publish(): string {
        return "
        <article style='background: white; padding: 20px; border-radius: 8px; margin-bottom: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);'>
            <h2 style='color: #2563eb;'>📰 " . htmlspecialchars($this->getTitle()) . "</h2>
            <p style='color: #4b5563;'>" . nl2br(htmlspecialchars($this->getContent())) . "</p>
            <hr style='border: 0; border-top: 1px solid #e5e7eb; margin: 15px 0;'>
            <small style='color: #9ca3af;'>Автор: <strong>" . htmlspecialchars($this->getAuthor()) . "</strong> | ⏱ Час читання: " . $this->readingTime . " хв.</small>
        </article>
        ";
    }
}