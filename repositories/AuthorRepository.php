<?php
namespace app\repositories;

use app\models\Author;
use yii\db\Query;

class AuthorRepository
{
    /**
     * Поиск одного автора по ID
     */
    public function findById(int $id): ?Author
    {
        return Author::findOne($id);
    }

    /**
     * Топ авторов за конкретный год (наш сложный SQL)
     */
    public function getTopByYear(int $year, int $limit = 10): array
    {
        return (new Query())
            ->select([
                'a.id', 'a.name', 'a.lastname', 'a.surname',
                'b.year',
                'count' => 'COUNT(a.id)'
            ])
            ->from(['a' => Author::tableName()])
            ->leftJoin('author_to_book ab', 'ab.author_id = a.id')
            ->leftJoin('book b', 'b.id = ab.book_id')
            ->where(['b.year' => $year])
            ->groupBy(['a.id', 'a.name', 'a.lastname', 'a.surname', 'b.year'])
            ->orderBy(['count' => SORT_DESC])
            ->limit($limit)
            ->all();
    }

    /**
     * Список авторов конкретной книги
     */
    public function getByBookId(int $bookId): array
    {
        return Author::find()
            ->alias('a')
            ->innerJoin('author_to_book ab', 'a.id = ab.author_id')
            ->where(['ab.book_id' => $bookId])
            ->all();
    }
}