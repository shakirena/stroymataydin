<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\bootstrap\Modal;
use yii\widgets\Pjax;
use yii\helpers\ArrayHelper;
use kartik\grid\GridView;
use kartik\select2\Select2;
?>
	
<?php 
		
					echo GridView::widget([
					'dataProvider' => $dataProvider,
					'filterModel' => $searchModel,
					'captionOptions'=>['encode' => false],
					'tableOptions' => [

						'class' => 'table-rena',

					],
					  'rowOptions' =>
					[
						'class' =>'myy'
					],
					'columns' => [
						['class' => 'kartik\grid\SerialColumn'],

					  //  'id',
					   // 'id_user',

						[
							'attribute' =>'id_product',
							'label' =>'Malın adı',
							'value' => 'idProduct.name',
							'width' => '250px',


						],
						[
							'attribute' => 'quantity',
							'label' =>'Miqdar',
							'format' => 'raw',
							'width' =>'35px',
							'value' => function ($model, $index, $widget)  use (&$i) {
								 $i++;
								return Html::input('text', 'quantity[]', $model->quantity, ['class' => 'form-control input-sm', 'size' => '3', 'onChange' => "editQuantity($model->id,this.value)"]);
							}
						],
						[
							'attribute' => 'price',
							'format' => 'raw',
							'label' =>'Gəliş ',
							'width' =>'75px',
							'encodeLabel' => false,

							'value' => function ($model, $index, $widget)  use (&$i) {
                               
					            return Html::input('text', 'price[]', $model->price, ['class' => 'form-control input-sm', 'size' => '3','id'=>"price".$i, 'onChange' => "editPrice($model->id,this.value)"]);
							}
						],
					
						[
							'attribute' => 'pricesell',
							'format' => 'raw',
							'encodeLabel' => false,
							'label' =>'Satış <br /> qiyməti ',
							'value' => function ($model, $index, $widget)  use (&$i) {

						        return Html::input('text', 'pricesell[]', $model->pricesell, ['class' => 'form-control input-sm', 'size' => '3','id'=>"pricesell".$i, 'onChange' => "editPricesell($model->id,this.value)"]);
							}
						],
						[   
							'attribute' =>    'trade_price',
							'encodeLabel' => false,
							'format' => 'raw',
							'value' => function ($model, $index, $widget)  use (&$i) {
								return Html::input('text', 'trade_price[]', $model->trade_price, ['class' => 'form-control input-sm', 'size' => '3', 'onChange' => "editTradePrice($model->id,this.value)",'id'=>'trade_price'.$i]);
							}
						],
						[
							'attribute' => 'pricesell_min',
							'format' => 'raw',
							'encodeLabel' => false,
							
							'value' => function ($model, $index, $widget)  use (&$i) {

						        return Html::input('text', 'pricesell_min[]', $model->pricesell_min, ['class' => 'form-control input-sm', 'size' => '3','id'=>"pricesell_min".$i, 'onChange' => "editPricesellMin($model->id,this.value)"]);
							}
						],
						/*
						[
							'attribute' => 'usdsell',
							'format' => 'raw',
							'encodeLabel' => false,
							'label' =>'Satış <br /> qiyməti (USD)',
							'value' => function ($model, $index, $widget) {
								return Html::input('text', 'usdsell[]', $model->usdsell, ['class' => 'form-control input-sm', 'size' => '3', 'onChange' => "editUsdsell($model->id,this.value)"]);
							}
						],
						*/
						[
							'attribute' => 'discount',
							'format' => 'raw',
							'encodeLabel' => false,
							'width' => '80px',
							'label' =>'Faiz',
							'value' => function ($model, $index, $widget) {
								return Html::input('text', 'proc[]', $model->discount, ['class' => 'form-control input-sm', 'size' => '3', 'onChange' => "editProcId($model->id,this.value)"]);
							}
						],
						[
							'attribute' =>  'sum',

							'label' => 'Cəmi <br>qiyməti ',
							'encodeLabel' => false,
							'contentOptions' =>  function ($model, $index, $widget)    {
								return  ['id' => 'sum'.$model->id];
							  },

						],
						[   'attribute' =>    'pack',
							'encodeLabel' => false,
							'format' => 'raw',
							'value' => function ($model, $index, $widget)  use (&$i) {
								return Html::input('text', 'pack[]', $model->pack, ['class' => 'form-control input-sm','id'=>"pack".$i, 'size' => '3', 'onChange' => "editPacka($model->id,this.value)"]);
							}
						],
						
			   
						[   'attribute' =>    'price_top',
							'encodeLabel' => false,
							'format' => 'raw',
							'value' => function ($model, $index, $widget)   use (&$i){
								return Html::input('text', 'price_top[]', $model->price_top, ['class' => 'form-control input-sm','id'=>"price_top".$i, 'size' => '3', 'onChange' => "editPriceTop($model->id,this.value)"]);
							}
						],
						
						
					/*	[   
							'attribute' =>    'boxing',
							'label'=>'Blok </br> sayı',
							'encodeLabel' => false,
							'format' => 'raw',
							'value' => function ($model, $index, $widget) {
								return Html::input('text', 'boxing[]', $model->boxing, ['class' => 'form-control input-sm', 'size' => '3', 'onChange' => "editBoxing($model->id,this.value)",'id'=>'boxing'.$model->id]);
							}
						],*/
			/*
						[
							'value' => function ($model, $index, $widget) {
								return $model->usd*$model->quantity;
							},

							'label' => 'Cəmi <br>qiyməti (USD)',
							'encodeLabel' => false,

						],
				*/		
						// 'id_store',
						// 'received',
						// 'datetime',
						// 'id_contr',
						// 'number',
						// 'discount',
						// 'returnp',
						// 'rest',
						['class' => 'kartik\grid\ActionColumn', 'template' => '{delete}',
						'buttons' => [
							'delete' =>function ($url, $model) {
								return Html::button('<i class="glyphicon glyphicon-delete"></i>Silmək',['onclick'=>" deleteArrival($model->id)"]);}
						],

						],

					],
				]); 

		
		
		?>
			