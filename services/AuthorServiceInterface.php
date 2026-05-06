<?php
namespace app\services;

interface AuthorServiceInterface
{
    public function getTopAuthors(int $year): array;
}