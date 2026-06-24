<?php

namespace app\controllers;

use Yii;
use app\components\FinancialHelper;
use yii\filters\AccessControl;
use yii\web\ForbiddenHttpException;

class AdminController extends \yii\web\Controller
{
    public $layout = 'admin';

    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::className(),
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        return $this->render('index');
    }

    public function actionSettings()
    {
        $this->requireSuperadmin();
        $coefficient = FinancialHelper::getCoefficient();
        return $this->render('settings', ['coefficient' => $coefficient]);
    }

    public function actionSaveCoefficient()
    {
        $this->requireSuperadmin();
        $value = Yii::$app->request->post('coefficient');
        $value = (float)$value;
        if ($value < 0.01 || $value > 1.00) {
            Yii::$app->session->setFlash('error', 'Koeffitsient 0.01 ile 1.00 arasında olmalıdır');
            return $this->redirect(['settings']);
        }
        FinancialHelper::saveCoefficient($value);
        Yii::$app->session->setFlash('success', 'Koeffitsient uğurla yeniləndi');
        return $this->redirect(['settings']);
    }

    private function requireSuperadmin()
    {
        $user = Yii::$app->user->identity;
        if (!$user || !$user->is_superadmin) {
            throw new ForbiddenHttpException('Bu səhifəyə giriş yalnız superadmin üçündür.');
        }
    }
}

