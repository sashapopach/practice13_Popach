<?php
declare(strict_types=1);

require_once 'Publishable.php';

abstract class AbstractPost implements Publishable {
    private string $title;
    private string $content;
    private string $author;

    public function __construct(string $title, string $content, string $author) {
        $this->setTitle($title);
        $this->setContent($content);
        $this->setAuthor($author);
    }

    // Геттер та сеттер для Title з валідацією
    public function getTitle(): string {
        return $this->title;
    }

    public function setTitle(string $title): void {
        if (mb_strlen($title) < 3) {
            throw new Exception("Помилка валідації: Заголовок '" . $title . "' має бути не коротшим за 3 символи!");
        }
        $this->title = $title;
    }

    // Геттер та сеттер для Content
    public function getContent(): string {
        return $this->content;
    }

    public function setContent(string $content): void {
        $this->content = $content;
    }

    // Геттер та сеттер для Author
    public function getAuthor(): string {
        return $this->author;
    }

    public function setAuthor(string $author): void {
        $this->author = $author;
    }
}