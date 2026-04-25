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

use app\models\TypeMove;
/* @var $this yii\web\View */
/* @var $searchModel app\models\SellSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

//$this->params['breadcrumbs'][] = $this->title;
?>
<div >


 <?php $typeList = ArrayHelper::map(TypeMove::find()->all(), 'id', 'name'); ?>
  <?php $storeList = ArrayHelper::map(Store::find()->all(), 'id', 'name'); ?>


	<?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
		 'pjax' =>true,
        'hover'=>true,
        'striped' =>true,
        'columns' => [
            ['class' => 'kartik\grid\SerialColumn'],

           
               [
                'attribute' => 'datetime',
                'format'=>'raw',
                'label' => 'Gəbul tarixi',
                'value' => 'datetime','width' => '250px',

                'filter' =>DatePicker::widget([
                    //,

                    'model' => $searchModel,
                    'attribute' => 'date_start',
                    'value' => date('Y-m-d'),
                    //'options' => ['placeholder' => 'Select issue date ...'],
                    'type' => DatePicker::TYPE_RANGE,
                    'attribute2' => 'date_end',
                    'value2' => date('Y-m-d'),
                    'pluginOptions' => [
                        'format' => 'yyyy-mm-dd',
                        'autoClose' => true
                        // 'todayHighlight' => false
                    ]
                ]),

                // 'group'=>true,

            ],
            'quantity',
            'price',
            // 'number',
            // 'id_user',
			[
				'attribute' =>  'id_type',
				'value' =>  'idType.name',
				'filter' => $typeList,
                'filterWidgetOptions' =>[
                    'pluginOptions'=>['allowClear'=>true]
                ],
                'filterType' =>GridView::FILTER_SELECT2,
                'width' => '400px',
                'filterInputOptions' =>['placeholder'=>'Any type']
			
			],
            
			[  
				'attribute' => 'id_store',
				'label' => 'Anbar',
                'value' => 'idStore.name',
                'filter' => $storeList,
                'filterWidgetOptions' =>[
                    'pluginOptions'=>['allowClear'=>true]
                ],
                'filterType' =>GridView::FILTER_SELECT2,
                'width' => '200px',
                'filterInputOptions' =>['placeholder'=>'Any ']
            ],
			[
				'label' => 'Anbarda <br> sayı',
				 
				'value' => function ($model, $index, $widget) {
					return $model->getRest($model->id_product,$model->datetime);
					
					},
				'format'=>'raw',
				'encodeLabel' => false,
			],

            ['class' => 'kartik\grid\ActionColumn'],
        ],
    ]); ?>




</div>


