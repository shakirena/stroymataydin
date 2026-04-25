<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\bootstrap\Modal;
use yii\widgets\Pjax;
use yii\helpers\ArrayHelper;
use kartik\grid\GridView;
use kartik\date\DatePicker;
use app\models\Store;
use app\models\Contractor;
use app\models\Product;
use kartik\select2\Select2;

use app\models\TypeProduct;
/* @var $this yii\web\View */
/* @var $searchModel app\models\SellSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

//$this->params['breadcrumbs'][] = $this->title;
?>
<div >

    

    <div class="btn-group">
        <?= DatePicker::widget([
            'name' => 'check_issue_date',
            'id' => 'date1',
            'value' => date('Y-m-d'),
            'options' => ['placeholder' => 'Select issue date ...'],
            'type' => DatePicker::TYPE_INPUT,
            'pluginOptions' => [
                'format' => 'yyyy-mm-dd',
                'todayHighlight' => false
            ]
        ]); ?>
    </div>
    <div class="btn-group">
        <?= DatePicker::widget([
            'name' => 'check_issue_date',
            'id' => 'date2',
            'value' => date('Y-m-d'),
            'options' => ['placeholder' => 'Select issue date ...'],
            'type' => DatePicker::TYPE_INPUT,
            'pluginOptions' => [
                'format' => 'yyyy-mm-dd',
                'todayHighlight' => false
            ]
        ]); ?>
    </div>

        <div class="btn-group">
            <?= Html::button('<i class="glyphicon glyphicon-ok"></i>  OK', ['class' => 'btn btn-success','onclick' =>"document.location.href='move-report?id='+$('#contractor').val()+'&date1='+$('#date1').val()+'&date2='+$('#date2').val()+'&type='+$('#type').val()"]); //?>

        </div>
<br><br>


<div id="contentAjax">

	<?= GridView::widget([
        'dataProvider' => $dataProvider1,
        'filterModel' => $searchModel1,
		 'pjax' =>true,
        'hover'=>true,
        'striped' =>true,
        'columns' => [
            ['class' => 'kartik\grid\SerialColumn'],

           
            'datetime',
            'quantity',
            'price',
            // 'number',
            // 'id_user',
             'id_type',
				'id_store',

            ['class' => 'kartik\grid\ActionColumn'],
        ],
    ]); ?>

 </div>


</div>


