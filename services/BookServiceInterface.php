<?php

namespace app\services;

use app\models\Book;

interface BookServiceInterface
{
    public function createBook(Book $model, array $postData): bool;
    public function updateBook(Book $model, array $postData): bool;
    public function getHomePageBooks(): array;
    public function getBooksByAuthor(int $authorId): array;
    public function getYearsForFilter(): array;
    public function deleteBookFile(string $imagePath): void;
}