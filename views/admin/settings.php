<?php
use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $coefficient float */

$this->title = 'Maliyyə Koeffisienti';
?>
<div class="container" style="max-width:500px;margin-top:40px;">
    <div class="panel panel-primary">
        <div class="panel-heading">
            <h3 class="panel-title">Maliyyə Koeffisienti Tənzimləməsi</h3>
        </div>
        <div class="panel-body">

            <?php if (Yii::$app->session->hasFlash('success')): ?>
                <div class="alert alert-success">
                    <?= Html::encode(Yii::$app->session->getFlash('success')) ?>
                </div>
            <?php endif; ?>

            <?php if (Yii::$app->session->hasFlash('error')): ?>
                <div class="alert alert-danger">
                    <?= Html::encode(Yii::$app->session->getFlash('error')) ?>
                </div>
            <?php endif; ?>

            <p class="text-muted">
                Superadmin həmişə real rəqəmləri görür.<br>
                Digər istifadəçilər bu koeffisientlə çarpılmış məbləğlər görür.<br>
                <strong>Məsələn: 0.70 = real məbləğin 70%-i</strong>
            </p>

            <?= Html::beginForm(Url::to(['admin/save-coefficient']), 'post', ['class' => 'form-horizontal']) ?>

            <div class="form-group">
                <label class="col-sm-5 control-label">Cari koeffisient:</label>
                <div class="col-sm-7">
                    <strong><?= Html::encode($coefficient) ?></strong>
                </div>
            </div>

            <div class="form-group">
                <label class="col-sm-5 control-label" for="coefficient">Yeni koeffisient:</label>
                <div class="col-sm-7">
                    <?= Html::input('number', 'coefficient', $coefficient, [
                        'id'    => 'coefficient',
                        'class' => 'form-control',
                        'min'   => '0.01',
                        'max'   => '1.00',
                        'step'  => '0.01',
                    ]) ?>
                    <span class="help-block">0.01 — 1.00</span>
                </div>
            </div>

            <div class="form-group">
                <div class="col-sm-offset-5 col-sm-7">
                    <?= Html::submitButton('Yadda saxla', ['class' => 'btn btn-primary']) ?>
                </div>
            </div>

            <?= Html::endForm() ?>
        </div>
    </div>
</div>
