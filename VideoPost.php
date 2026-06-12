<?php
declare(strict_types=1);

require_once 'AbstractPost.php';

class VideoPost extends AbstractPost {
    private string $videoUrl; // Специфічна властивість: посилання на відео

    public function __construct(string $title, string $content, string $author, string $videoUrl) {
        parent::__construct($title, $content, $author);
        $this->setVideoUrl($videoUrl);
    }

    public function getVideoUrl(): string {
        return $this->videoUrl;
    }

    public function setVideoUrl(string $videoUrl): void {
        // Базова перевірка, чи це дійсно посилання
        if (!filter_var($videoUrl, FILTER_VALIDATE_URL)) {
            throw new Exception("Помилка валідації: Надано невалідний URL для відео!");
        }
        $this->videoUrl = $videoUrl;
    }

    // Перевизначення методу publish() — Поліморфізм у дії
    public function publish(): string {
        return "
        <div style='background: #fef2f2; padding: 20px; border-radius: 8px; border-left: 5px solid #ef4444; margin-bottom: 20px;'>
            <h2 style='color: #dc2626; margin-top: 0;'>🎥 " . htmlspecialchars($this->getTitle()) . "</h2>
            <p style='color: #4b5563;'>" . htmlspecialchars($this->getContent()) . "</p>
            <div style='background: #e5e7eb; padding: 10px; border-radius: 4px; margin: 10px 0;'>
                ▶️ <a href='" . htmlspecialchars($this->videoUrl) . "' target='_blank' style='color: #3b82f6; text-decoration: none; font-weight: bold;'>Дивитися відеоматеріал</a>
            </div>
            <small style='color: #9ca3af;'>Опублікував відео: <strong>" . htmlspecialchars($this->getAuthor()) . "</strong></small>
        </div>
        ";
    }
}