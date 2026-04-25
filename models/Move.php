<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "move".
 *
 * @property integer $id
 * @property integer $id_product
 * @property string $datetime
 * @property double $quantity
 * @property double $price
 * @property integer $number
 * @property integer $id_user
 * @property integer $id_type
 * @property integer $id_store
 *
 * @property TypeMove $idType
 * @property Users $idUser
 * @property Product $idProduct
 * @property Store $idStore
 */
class Move extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'move';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id_product', 'datetime', 'quantity', 'id_user', 'id_type'], 'required'],
            [['id_product', 'number', 'id_user', 'id_type', 'id_store'], 'integer'],
            [['datetime'], 'safe'],
            [['quantity', 'price'], 'number'],
            [['id_type'], 'exist', 'skipOnError' => true, 'targetClass' => TypeMove::className(), 'targetAttribute' => ['id_type' => 'id']],
            [['id_user'], 'exist', 'skipOnError' => true, 'targetClass' => Users::className(), 'targetAttribute' => ['id_user' => 'id_user']],
            [['id_product'], 'exist', 'skipOnError' => true, 'targetClass' => Product::className(), 'targetAttribute' => ['id_product' => 'id']],
            [['id_store'], 'exist', 'skipOnError' => true, 'targetClass' => Store::className(), 'targetAttribute' => ['id_store' => 'id']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'id_product' => 'Id Product',
            'datetime' => 'Datetime',
            'quantity' => 'Quantity',
            'price' => 'Price',
            'number' => 'Number',
            'id_user' => 'Id User',
            'id_type' => 'Id Type',
            'id_store' => 'Id Store',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getIdType()
    {
        return $this->hasOne(TypeMove::className(), ['id' => 'id_type']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getIdUser()
    {
        return $this->hasOne(Users::className(), ['id_user' => 'id_user']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getIdProduct()
    {
        return $this->hasOne(Product::className(), ['id' => 'id_product']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getIdStore()
    {
        return $this->hasOne(Store::className(), ['id' => 'id_store']);
    }
	
	public function getRest($id, $datetime)
    {
       $move= Move::find()->where("id_product = $id and datetime<'$datetime'")->orderBy('id DESC')->one();
	   if ($move->id_type==5) { return $move->quantity;}
		$start = Move::find()->where("id_product = $id and datetime<'$datetime' and id_type=5")->orderBy('id DESC')->one();
		if ($start->id) 
		 return round($start->quantity + Move::find()->select("sum(quantity) as quantity")->joinWith(['idType'])->where("move.id>$start->id  and datetime<'$datetime' and type_move.type=1")->one()->quantity - Move::find()->select("sum(quantity) as quantity")->joinWith(['idType'])->where("move.id>$start->id and datetime<'$datetime' and type_move.type=0")->one()->quantity,2);
		 else 
		 return round(Move::find()->select("sum(quantity) as quantity")->joinWith(['idType'])->where("id_product = $id and datetime<'$datetime' and type_move.type=1")->one()->quantity - Move::find()->select("sum(quantity) as quantity")->joinWith(['idType'])->where("id_product = $id and datetime<'$datetime' and type_move.type=0")->one()->quantity,2);
    }
}
