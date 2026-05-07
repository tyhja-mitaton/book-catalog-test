<?php

use app\models\Author;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\AuthorSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Authors';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="author-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <?php if(!Yii::$app->user->isGuest): ?>
    <p>
        <?= Html::a('Create Author', ['create'], ['class' => 'btn btn-success']) ?>
    </p>
    <?php endif;?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'full_name',
            'created_at:date',
            [
                'label' => 'Подписка',
                'format' => 'raw',
                'value' => function ($model) {

                    return Html::button(
                        'Подписаться',
                        [
                            'class' => 'btn btn-success btn-sm subscribe-btn',
                            'data-id' => $model->id,
                        ]
                    );
                }
            ],
            [
                'class' => ActionColumn::class,
                'urlCreator' => function ($action, Author $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
        ],
    ]); ?>


</div>

<div class="modal fade" id="subscribeModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Подписка на автора</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <?php $form = ActiveForm::begin([
                    'id' => 'subscribe-form',
                    'action' => ['/author/subscribe'],
                    'method' => 'post',
                ]); ?>

                <?= Html::hiddenInput('id', '', ['id' => 'author-id']) ?>

                <?= $form->field(new \app\models\Subscription(), 'phone')
                    ->textInput([
                        'placeholder' => '+79991234567'
                    ]) ?>
                <?= Html::hiddenInput('Subscription[author_id]', '', [
                    'id' => 'subscription-author-id'
                ]) ?>

                <div class="form-group">
                    <?= Html::submitButton('Подписаться', [
                        'class' => 'btn btn-primary'
                    ]) ?>
                </div>

                <?php ActiveForm::end(); ?>

            </div>

        </div>
    </div>
</div>
<?php $this->registerJs("
    $('.subscribe-btn').on('click', function() {

        let id = $(this).data('id');

        $('#subscription-author-id').val(id);

        $('#subscribeModal').modal('show');
    });
");