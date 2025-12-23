<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\filters\AccessControl;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;
use app\models\BookCard;
use app\models\CardStatus;
use app\models\BookCondition;

class AdminController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'matchCallback' => function ($rule, $action) {
                            return !Yii::$app->user->isGuest && Yii::$app->user->identity->isAdmin();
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
        $searchModel = new BookCard();
        $query = BookCard::find()
            ->joinWith(['user', 'status', 'condition'])
            ->where(['book_cards.is_active' => 1])
            ->orderBy(['book_cards.created_at' => SORT_DESC]);

        // Фильтрация по статусу
        $statusId = Yii::$app->request->get('status_id');
        if ($statusId) {
            $query->andWhere(['book_cards.status_id' => $statusId]);
        }

        // Фильтрация по типу карточки
        $cardType = Yii::$app->request->get('card_type');
        if ($cardType) {
            $query->andWhere(['book_cards.card_type' => $cardType]);
        }

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 10,
                'pageParam' => 'page',
                'params' => Yii::$app->request->get(),
            ],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
            'searchModel' => $searchModel,
            'statuses' => CardStatus::getStatuses(),
            'cardTypes' => $searchModel->getCardTypeOptions(),
        ]);
    }

    public function actionUpdate($id)
    {
        $model = BookCard::findOne($id);
        
        if (!$model) {
            throw new NotFoundHttpException('Карточка не найдена.');
        }

        if ($model->load(Yii::$app->request->post())) {
            if ($model->validate()) {
                if ($model->save()) {
                    Yii::$app->session->setFlash('success', 'Карточка успешно обновлена.');
                    return $this->redirect(['index']);
                }
            } else {
                Yii::$app->session->setFlash('error', 'Пожалуйста, исправьте ошибки в форме.');
            }
        }

        return $this->render('update', [
            'model' => $model,
            'statuses' => CardStatus::getStatuses(),
            'conditions' => BookCondition::getConditions(),
        ]);
    }

    public function actionPublish($id)
    {
        $model = BookCard::findOne($id);
        
        if (!$model) {
            throw new NotFoundHttpException('Карточка не найдена.');
        }

        $model->status_id = 2; // Опубликовано
        $model->admin_comment = null;
        
        if ($model->save()) {
            Yii::$app->session->setFlash('success', 'Карточка успешно опубликована.');
        } else {
            Yii::$app->session->setFlash('error', 'Не удалось опубликовать карточку.');
        }

        return $this->redirect(['index']);
    }

    public function actionReject($id)
    {
        $model = BookCard::findOne($id);
        
        if (!$model) {
            throw new NotFoundHttpException('Карточка не найдена.');
        }

        $comment = Yii::$app->request->post('admin_comment');
        
        if (!$comment) {
            Yii::$app->session->setFlash('error', 'Необходимо указать причину отклонения.');
            return $this->redirect(['index']);
        }

        $model->status_id = 3; // Отклонено
        $model->admin_comment = $comment;
        
        // Пропускаем валидацию при сохранении
        if ($model->save(false)) {
            Yii::$app->session->setFlash('success', 'Карточка отклонена.');
        } else {
            Yii::$app->session->setFlash('error', 'Не удалось отклонить карточку.');
        }

        return $this->redirect(['index']);
    }
}