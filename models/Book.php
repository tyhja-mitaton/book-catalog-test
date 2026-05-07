<?php

namespace app\models;

use app\services\SmsNotificationService;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use Yii;
use yii\web\UploadedFile;

/**
 * @property string $description
 * @property string $title
 * @property string $isbn
 * @property int $publish_year
 * @property string $cover_image
 */
class Book extends ActiveRecord
{
    /** @var UploadedFile */
    public $coverFile;

    public $authorIds = [];

    public static function tableName()
    {
        return 'books';
    }

    public function behaviors()
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'createdAtAttribute' => 'created_at',
                'updatedAtAttribute' => false,
            ],
        ];
    }

    public function rules()
    {
        return [
            [['title', 'publish_year', 'isbn'], 'required'],
            [['description'], 'string'],
            [['publish_year'], 'integer'],
            [['title', 'isbn'], 'string', 'max' => 255],
            [['isbn'], 'unique'],
            ['isbn', 'match', 'pattern' => '/^[\d\-X]+$/i', 'message' => 'ISBN может содержать только цифры, дефисы и букву X'],
            ['cover_image', 'string', 'max' => 255],
            ['coverFile', 'file', 'skipOnEmpty' => true, 'extensions' => 'png, jpg, jpeg, gif, webp', 'maxSize' => 2 * 1024 * 1024],
            ['authorIds', 'each', 'rule' => ['integer']],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id'          => 'ID',
            'title'       => 'Название',
            'publish_year'        => 'Год издания',
            'description' => 'Описание',
            'isbn'        => 'ISBN',
            'cover_image' => 'Обложка',
            'coverFile'   => 'Файл обложки',
            'created_at'  => 'Создана',
            'authorIds'   => 'Авторы',
        ];
    }


    public function getAuthors()
    {
        return $this->hasMany(Author::class, ['id' => 'author_id'])
            ->viaTable('book_author', ['book_id' => 'id']);
    }

    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);

        Yii::$app->db->createCommand()
            ->delete('book_author', ['book_id' => $this->id])
            ->execute();

        if ($this->authorIds) {
            foreach ($this->authorIds as $authorId) {
                Yii::$app->db->createCommand()->insert('book_author', [
                    'book_id' => $this->id,
                    'author_id' => $authorId,
                ])->execute();
            }
        }

        if ($insert) {
            SmsNotificationService::sendAboutNewBook($this);
        }
    }

    public function uploadCover(): bool
    {
        if ($this->coverFile) {
            $uploadPath = \Yii::getAlias('@webroot/uploads/covers/');
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }
            $fileName = uniqid('cover_', true) . '.' . $this->coverFile->extension;
            if ($this->coverFile->saveAs($uploadPath . $fileName)) {
                if ($this->cover_image) {
                    $oldFile = $uploadPath . $this->cover_image;
                    if (file_exists($oldFile)) {
                        unlink($oldFile);
                    }
                }
                $this->cover_image = $fileName;
                return true;
            }
        }
        return false;
    }

    public function getCoverUrl(): ?string
    {
        if ($this->cover_image) {
            return \Yii::$app->request->baseUrl . '/uploads/covers/' . $this->cover_image;
        }
        return null;
    }


}