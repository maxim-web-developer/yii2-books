<?php
namespace app\services;

use app\repositories\AuthorRepository;

class AuthorService implements AuthorServiceInterface
{
    public function __construct(
        private AuthorRepository $repository
    ) {}

    public function getTopAuthors(int $year): array
    {
        return $this->repository->getTopByYear($year);
    }
}