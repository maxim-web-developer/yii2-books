<?php
namespace app\repositories;

use app\models\Book;
use yii\db\Query;
use yii\db\Expression;

class BookRepository
{
    /**
     * Получить список книг с авторами (бывший getBookList)
     */
    public function getWithAuthors(int $limit = 12): array
    {
        return (new Query())
            ->select([
                'b.*',
                'fullName' => new Expression("GROUP_CONCAT(CONCAT_WS(' ', a.name, a.lastname, a.surname) SEPARATOR ', ')"),
            ])
            ->from(['b' => Book::tableName()])
            ->leftJoin('author_to_book ab', 'ab.book_id = b.id')
            ->leftJoin('author a', 'a.id = ab.author_id')
            ->groupBy('b.id')
            ->limit($limit)
            ->all();
    }

    public function getByAuthorId(int $authorId): array
    {
        return Book::find()
            ->innerJoin('author_to_book ab', 'book.id = ab.book_id')
            ->where(['ab.author_id' => $authorId])
            ->all();
    }

    public function getUniqueYears(): array
    {
        $years = Book::find()
            ->select(['year'])
            ->where(['is not', 'year', null])
            ->distinct()
            ->orderBy(['year' => SORT_ASC])
            ->column();

        return array_combine($years, $years);
    }

    public static function getYearList() : array
    {
        $years = Book::find()
            ->select(['year'])
            ->where(['is not', 'year', null])
            ->distinct()
            ->orderBy(['year' => SORT_ASC])
            ->column(); // Возвращает плоский массив значений колонки

        return array_combine($years, $years);
    }

    /**
     * Поиск одной книги по ID
     */
    public function findById(int $id): ?Book
    {
        return Book::findOne($id);
    }
}
