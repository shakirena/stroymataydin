<?php

namespace app\components;

use Yii;

class FinancialHelper
{
    const SESSION_KEY = 'financial_coefficient';

    public static function applyCoefficient($amount)
    {
        $user = Yii::$app->user->identity;
        if (!$user || $user->is_superadmin) {
            return $amount;
        }
        $coefficient = Yii::$app->session->get(self::SESSION_KEY);
        if ($coefficient === null) {
            $value = Yii::$app->db->createCommand(
                "SELECT `value` FROM `settings` WHERE `key`='financial_coefficient'"
            )->queryScalar();
            $coefficient = ($value !== false && $value !== null) ? (float)$value : 1.0;
            Yii::$app->session->set(self::SESSION_KEY, $coefficient);
        }
        return round($amount * $coefficient, 2);
    }

    public static function resetCache()
    {
        Yii::$app->session->remove(self::SESSION_KEY);
    }

    public static function getCoefficient()
    {
        $value = Yii::$app->db->createCommand(
            "SELECT `value` FROM `settings` WHERE `key`='financial_coefficient'"
        )->queryScalar();
        return ($value !== false && $value !== null) ? (float)$value : 1.0;
    }

    public static function saveCoefficient($coefficient)
    {
        $coefficient = (float)$coefficient;
        Yii::$app->db->createCommand()->update(
            'settings',
            ['value' => (string)$coefficient],
            ['key' => 'financial_coefficient']
        )->execute();
        self::resetCache();
    }
}
