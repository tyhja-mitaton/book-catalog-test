<?php

use app\models\Report;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Report $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Top '.Report::AUTHOR_LIMIT.' authors';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="author-report">

    <h1><?= Html::encode($this->title) ?></h1>

    <div class="report-filter">

        <?php $form = ActiveForm::begin([
            'method' => 'get',
            'action' => Url::to(['author/report']),
        ]); ?>

        <?= $form->field($searchModel, 'year')
            ->textInput([
                'type' => 'number',
                'max' => date('Y'),
            ])
            ->label('Год издания') ?>

        <div class="form-group">
            <?= Html::submitButton('Показать', [
                'class' => 'btn btn-primary'
            ]) ?>
        </div>

        <?php ActiveForm::end(); ?>

    </div>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => null,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'full_name',
            'books_count',
            'created_at:date',
            [
                'class' => ActionColumn::class,
                'urlCreator' => function ($action, $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model['id']]);
                }
            ],
        ],
    ]); ?>


</div>