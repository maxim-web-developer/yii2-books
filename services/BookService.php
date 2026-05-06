<?php
namespace app\services;

use app\repositories\BookRepository;
use Yii;
use app\models\Book;
use app\models\AuthorToBook;
use yii\web\UploadedFile;
use Exception;

class BookService implements BookServiceInterface
{
    public function __construct(
        private BookRepository $repository
    ) {}

    public function getHomePageBooks(): array
    {
        return $this->repository->getWithAuthors(12);
    }

    public function getBooksByAuthor(int $authorId): array
    {
        return $this->repository->getByAuthorId($authorId);
    }

    public function getYearsForFilter(): array
    {
        return $this->repository->getUniqueYears();
    }

    /**
     * Создание книги с авторами и изображением
     */
    public function createBook(Book $model, array $postData): bool
    {
        if (!$model->load($postData)) {
            return false;
        }

        $model->image = UploadedFile::getInstance($model, 'image');
        $authorsIds = $model->author;

        $transaction = Yii::$app->db->beginTransaction();
        try {
            $model->user_id = Yii::$app->user->id ?? null;

            if ($model->image && $model->validate(['image'])) {
                $fileName = 'uploads/' . time() . '_' . $model->image->baseName . '.' . $model->image->extension;
                if ($model->image->saveAs(Yii::getAlias('@webroot/') . $fileName)) {
                    $model->image = $fileName;
                }
            }

            if (!$model->save()) {
                throw new Exception('Ошибка при сохранении книги: ' . implode(', ', $model->getFirstErrors()));
            }

            $this->updateAuthors($model->id, $authorsIds);

            $transaction->commit();
            return true;

        } catch (Exception $e) {
            $transaction->rollBack();
            Yii::error($e->getMessage());
            $model->addError('name', $e->getMessage());
            return false;
        }
    }

    /**
     * Обновление книги
     */
    public function updateBook(Book $model, array $postData): bool
    {
        $oldImage = $model->image;

        if (!$model->load($postData)) {
            return false;
        }

        $authorsIds = $model->author;
        $model->image = UploadedFile::getInstance($model, 'image');

        $transaction = Yii::$app->db->beginTransaction();
        try {
            if ($model->image && $model->validate(['image'])) {
                $fileName = 'uploads/' . time() . '_' . $model->image->baseName . '.' . $model->image->extension;
                if ($model->image->saveAs(Yii::getAlias('@webroot/') . $fileName)) {
                    $model->image = $fileName;
                    $this->deletePhysicalFile($oldImage);
                }
            } else {
                $model->image = $oldImage;
            }

            if (!$model->save()) {
                throw new Exception('Ошибка при обновлении книги.');
            }

            $this->updateAuthors($model->id, $authorsIds);

            $transaction->commit();
            return true;

        } catch (Exception $e) {
            $transaction->rollBack();
            Yii::error($e->getMessage());
            return false;
        }
    }

    public function deleteBookFile(string $imagePath): void
    {
        $this->deletePhysicalFile($imagePath);
    }

    private function deletePhysicalFile(?string $filePath): void
    {
        if ($filePath) {
            $absolutePath = Yii::getAlias('@webroot/') . $filePath;
            if (is_file($absolutePath)) {
                @unlink($absolutePath);
            }
        }
    }

    private function updateAuthors(int $bookId, mixed $authorsIds): void
    {
        if (is_array($authorsIds)) {
            AuthorToBook::deleteAll(['book_id' => $bookId]);
            foreach ($authorsIds as $authorId) {
                $link = new AuthorToBook();
                $link->author_id = (int)$authorId;
                $link->book_id = $bookId;
                if (!$link->save()) {
                    throw new Exception("Не удалось привязать автора ID: $authorId");
                }
            }
        }
    }
}