<?php
declare(strict_types=1);

require_once 'Publishable.php';

class Category {
    private string $name;
    private array $posts = []; // Масив об'єктів типу Publishable

    public function __construct(string $name) {
        $this->name = $name;
    }

    public function getName(): string {
        return $this->name;
    }

    // Додає об'єкт, який реалізує інтерфейс Publishable
    public function addPost(Publishable $post): void {
        $this->posts[] = $post;
    }

    // Повертає масив постів
    public function getPosts(): array {
        return $this->posts;
    }
}