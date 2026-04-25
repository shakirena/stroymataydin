<?php

use yii\helpers\Html;
//use yii\grid\GridView;
use yii\bootstrap\Modal;
use yii\helpers\Url;
use yii\widgets\Pjax;
use yii\helpers\ArrayHelper;
use kartik\date\DatePicker;
use kartik\dateRange\DateRangePicker;
use kartik\grid\GridView;
use app\models\Contractor;
use app\models\TypeProduct;
use app\models\Sell;
use app\models\Arrival;
use app\models\Transfer;
use app\models\Client;
use app\models\Product;
use app\models\Returnp;
/* @var $this yii\web\View */
/* @var $searchModel app\models\ArrivalSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Arrivals';
//$this->params['breadcrumbs'][] = $this->title;
?>
<div class="arrival-index">
    <table class="table-rena kv-grid-table table table-bordered  kv-table-wrap">
        <thead>
        <th>Tarix</th>

        <th>Borc</th>
        <th>Ödənilib</th>
        <th>Vozvrat</th>
        <th>Yekun qalıq</th>

		
        </thead>
        <tbody>
        <?php echo "<tr><td colspan='9' class='danger'>Müştəri: $client</td> </tr>"; ?>
        <?php
        $debt=round($current->debt,2);$sum_usd=round($current->usd,2);
							echo "<tr>
								<td>Текущий долг</td>
								<td></td>	
								<td></td>
								<td></td>
								<td>$debt</td>
													
							</tr>";
				foreach($model as $move) {
					if ($move['debt']>0 || $move['sum']>0) {
						foreach (Sell::find()->where(["number"=>$move[number]])->all() as $arrival)
						{
						
							$debt=round($debt+$move[debt],2);
						 echo "<tr>
								<td> $arrival->nameProduct( $move[datetime] tarixdən)</td>
								<td>$arrival[debt]</td>	
								<td>$arrival[sum]</td>
								<td></td>
								<td>$debt</td>
														
						 </tr>";
						
						}
					}
					else 
					{
						if ($move['number']>0) {
								if ($move['usd']<0)
								{
									$sum_usd=round($sum_usd+$move[usd],2);
									$return=Returnp::find()->where(['id'=>$move[number]])->one();
										$move[usd]=-$move[usd];
										echo "<tr>
										<td><a href='../returnp/report?number=$move[number]'> Vozvrat sənədi ($move[number]) $move[datetime] tarixdən ($return->nameProduct, say $return->quantity)</a></td>
										<td></td>	
										<td></td>
										<td></td>
										<td></td>
																	
									</tr>";
								}
								else 
								{
									$debt=round($debt+$move[debt],2);
									$return=Returnp::find()->where(['id'=>$move[number]])->one();
									$move[debt]=-$move[debt];
										echo "<tr>
										<td><a href='../returnp/report?number=$move[number]'> Vozvrat sənədi ($move[number]) $move[datetime] tarixdən ($return->nameProduct, say $return->quantity)</a></td>
										<td></td>	
										<td></td>
										<td>$move[debt]</td>
										<td>$debt</td>
																	
									</tr>";
								}
							
							
							
						}
						
						else 
						{
							if ($move['usd']<0)
							{
								$sum_usd=round($sum_usd+$move[usd],2);
								$move[usd]=-$move[usd];
								echo "<tr>
								<td> Ödənib $move[datetime] tarixdən</td>
								<td></td>	
								<td></td>
								<td></td>
								<td></td>
													
								</tr>";
								
							
							}	
						else 
							{
								$debt=round($debt+$move[debt],2);
								$move[debt]=-$move[debt];
								echo "<tr>
								<td>Ödənib  $move[datetime] tarixdən</td>
								<td></td>	
								<td>$move[debt]</td>
								<td></td>
								<td>$debt</td>
															
								</tr>";
							}
						
						}
						
					}
				}
				
					echo "<tr  class='danger'>
								<td>Итог</td>
								<td></td>	
								<td></td>
								<td></td>
								<td>$debt</td>
														
								</tr>";
		?>
        </tbody>
  </div>
