<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Move;

/**
 * MoveSearch represents the model behind the search form about `app\models\Move`.
 */
class MoveSearch extends Move
{
    /**
     * @inheritdoc
     */
	public $date_start;
    public $date_end;
    public function rules()
    {
        return [
            [['id', 'id_product', 'number', 'id_user', 'id_type', 'id_store'], 'integer'],
            [['datetime','date_start','date_end'], 'safe'],
            [['quantity', 'price'], 'number'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params)
    {
        $query = Move::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }
		//if ( $this->date_start)  $this->date_start=$this->date_start." 00:00:00";
        //if ($this->date_end)  $this->date_end=$this->date_end." 23:59:59";
        // grid filtering conditions
        $query->andFilterWhere([
            'id' => $this->id,
            'id_product' => $this->id_product,
           
            'quantity' => $this->quantity,
            'price' => $this->price,
            'number' => $this->number,
            'id_user' => $this->id_user,
            'id_type' => $this->id_type,
            'id_store' => $this->id_store,
        ]);
	$query->andFilterWhere(['between','datetime',$this->date_start." 00:00:00",$this->date_end." 23:59:59"]);
        return $dataProvider;
    }
}
