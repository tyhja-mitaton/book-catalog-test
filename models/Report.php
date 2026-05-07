<?php

namespace app\models;

use yii\data\ArrayDataProvider;

class Report extends Author
{
    public $year;
    public $books_count;

    const AUTHOR_LIMIT = 10;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'created_at'], 'integer'],
            [['full_name', 'books_count'], 'safe'],
            ['year', 'integer', 'max' => (int)date('Y')],
        ];
    }

    public function attributeLabels(): array
    {
        return array_merge(parent::attributeLabels(), [
            'year'        => 'Год издания',
            'books_count' => 'Количество книг'
        ]);
    }

    public function attributes()
    {
        return array_merge(parent::attributes(), [
            'books_count',
        ]);
    }

    public function generate($params)
    {
        $this->load($params);

        if (!$this->validate()) {
            return new ArrayDataProvider([
                'allModels' => [],
            ]);
        }

        $query = (new \yii\db\Query())
            ->select([
                'authors.id',
                'authors.full_name',
                'COUNT(DISTINCT book_author.book_id) AS books_count',
                'authors.created_at',
            ])
            ->from('authors')
            ->innerJoin('book_author', 'book_author.author_id = authors.id')
            ->innerJoin('books', 'book_author.book_id = books.id')
            ->andFilterWhere(['books.publish_year' => $this->year])
            ->groupBy(['authors.id', 'authors.full_name', 'authors.created_at'])
            ->limit(self::AUTHOR_LIMIT);

        return new ArrayDataProvider([
            'allModels' => $query->all(),
            'pagination' => false,
        ]);
    }
}