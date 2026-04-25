<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\bootstrap\Modal;
use yii\widgets\Pjax;
use yii\helpers\ArrayHelper;
use kartik\grid\GridView;
use kartik\select2\Select2;
?>
	
<?= GridView::widget([
        'dataProvider' => $dataProvider,
       // 'filterModel' => $searchModel,
        'tableOptions' => [
            'style'=>'font-size:10pt',
            'class' => 'table-rena table-rena2',
			'id' => 'gridview-container'

        ],


        'columns' => [
            ['class' => 'kartik\grid\SerialColumn'],

            [

                'label' =>'Malın adı',

                'value' => 'nameProduct',
                'filterWidgetOptions' => [
                    'pluginOptions' => ['allowClear' => true]
                ],
                'filterType' => GridView::FILTER_SELECT2,
                'width' => '550px',
				 'format' => 'raw',
                'filterInputOptions' => ['placeholder' => 'Any type']
            ],
            [
                'attribute' => 'quantity',
                'label' =>'Say',
                'width' => '60px',
                'format' => 'raw',
                'value' => function ($model, $index, $widget){
                          
                    return Html::input('text', 'quantity[]', $model->quantity, ['class' => 'form-control input-sm','style' => 'width:60px !important', 'size' => '2', 'onChange' => "editQuantity($model->id,this.value)"]);
                }
            ],

      
          [
                'attribute' => 'price',
                'label' => 'Qiymeti <br>  (AZN)',
				'encodeLabel' => false,
                'width' => '40px',
                'format' => 'raw',
                'value' => function ($model, $index, $widget)  use (&$i)  {
					   $i++;
                    return Html::input('text', 'price[]', $model->price, ['class' => 'form-control', 'style' => 'width:60px !important','size' => '2','id'=>"price".$i, 'onChange' => "editPrice($model->id,this.value)"]);
                }
            ],
			[
                'attribute' => 'sum',
                'width' => '80px',
                'contentOptions' =>  function ($model, $index, $widget)    {
                  return  ['id' => 'sum'.$model->id];
                },
            ] ,
		 [
               
                'label' => 'Topdan<br>satiş',
                'width' => '60px',
				'encodeLabel' => false,
                'format' => 'raw',
				'value' => 'priceOpt'
            ],
			 [

                'label' => 'Gəliş <br> qiyməti <br> AZN',
                'width' => '60px',
                'format' => 'raw',
                'encodeLabel' => false,
				
				'value'=> function ($model,$index,$widget)
				{
					return "<span id=$model->id>"."</span>".Html::button('Show',['id'=>"show_$model->id",'onclick'=>"showPrice($model->valuePriceAr,$model->id)"]).Html::button('Hide',['id'=>"hid_$model->id",'style'=>'visibility:hidden','onclick'=>"hidePrice($model->valuePriceAr,$model->id)"]);
					
				}
                //'value' => 'valuePriceAr',
				
            ],

              [
                'label'=> 'Ədədin <br>qyiməti',
                'encodeLabel' => false,
                'value' => 'priceTop'
            ],

            [
                'label'=> 'Qutuda <br>ədəd sayi',
                'encodeLabel' => false,
                'value' => 'pack'
            ],

       
			
            [
                'label' => 'Anbarda <br> sayı',
                'value' => 'sumCount',
                'encodeLabel' => false,
            ],
			[
				'label'=>'Blok <br>  say',
				'value'=>'boxing',
				'width' => '40px',
				 'encodeLabel' => false,
			],

           

            ['class' => 'kartik\grid\ActionColumn', 'template' => '{delete}'],
        ],
            // 'debt',

    ]); ?>
