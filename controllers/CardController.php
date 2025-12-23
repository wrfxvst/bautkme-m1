<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\filters\AccessControl;
use yii\data\ActiveDataProvider;
use app\models\BookCard;
use app\models\BookCondition;

class CardController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                        'matchCallback' => function ($rule, $action) {
                            return !Yii::$app->user->identity->isAdmin();
                        }
                    ],
                ],
                'denyCallback' => function ($rule, $action) {
                    if (Yii::$app->user->isGuest) {
                        return $this->redirect(['site/login']);
                    }
                    return $this->redirect(['site/index']);
                },
            ],
        ];
    }

    public function actionIndex()
    {
        $query = BookCard::find()
            ->where(['user_id' => Yii::$app->user->id])
            ->andWhere(['is_active' => 1])
            ->orderBy(['created_at' => SORT_DESC]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 10,
            ],
        ]);

        // Архивные карточки
        $archivedQuery = BookCard::find()
            ->where(['user_id' => Yii::$app->user->id])
            ->andWhere(['is_active' => 0])
            ->orderBy(['updated_at' => SORT_DESC]);

        $archivedProvider = new ActiveDataProvider([
            'query' => $archivedQuery,
            'pagination' => [
                'pageSize' => 10,
            ],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
            'archivedProvider' => $archivedProvider,
        ]);
    }

    public function actionCreate()
    {
        $model = new BookCard();

        if ($model->load(Yii::$app->request->post())) {
            if ($model->validate()) {
                $model->status_id = 1; // На рассмотрении
                if ($model->save(false)) {
                    Yii::$app->session->setFlash('success', 'Карточка успешно создана и отправлена на рассмотрение администратору.');
                    return $this->redirect(['index']);
                }
            } else {
                Yii::$app->session->setFlash('error', 'Пожалуйста, исправьте ошибки в форме.');
            }
        }

        return $this->render('create', [
            'model' => $model,
            'conditions' => BookCondition::getConditions(),
        ]);
    }

    public function actionDelete($id)
    {
        $model = BookCard::findOne($id);
        
        if (!$model || $model->user_id != Yii::$app->user->id) {
            throw new \yii\web\NotFoundHttpException('Карточка не найдена.');
        }

        if ($model->canDelete()) {
            if ($model->delete()) {
                Yii::$app->session->setFlash('success', 'Карточка успешно удалена.');
            } else {
                Yii::$app->session->setFlash('error', 'Не удалось удалить карточку.');
            }
        } else {
            Yii::$app->session->setFlash('error', 'Нельзя удалить отклоненную карточку.');
        }

        return $this->redirect(['index']);
    }

    public function actionMarkUnrelevant($id)
    {
        $model = BookCard::findOne($id);
        
        if (!$model || $model->user_id != Yii::$app->user->id) {
            throw new \yii\web\NotFoundHttpException('Карточка не найдена.');
        }

        if ($model->canMarkUnrelevant()) {
            $model->is_active = 0;
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Карточка помечена как неактуальная.');
            } else {
                Yii::$app->session->setFlash('error', 'Не удалось обновить карточку.');
            }
        } else {
            Yii::$app->session->setFlash('error', 'Эта карточка уже неактивна.');
        }

        return $this->redirect(['index']);
    }
}