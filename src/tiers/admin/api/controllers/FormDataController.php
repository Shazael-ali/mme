<?php
namespace app\tiers\admin\api\controllers;
use app\components\inherits\rest\ActiveController;
use app\models\FormData;
use yii\base\DynamicModel;
use yii\data\ActiveDataFilter;
use app\components\inherits\db\ActiveDataProvider;
class FormDataController extends ActiveController
{
    public $modelClass = FormData::class;
public function actions()
{
    $actions = parent::actions();
    $actions['index']['dataFilter'] = [
        'class' => ActiveDataFilter::class,
        'searchModel' => function () {
            return (new DynamicModel(['id' => null,
                'target' => null,
                'status' => null,
                'date' => null,
                'attrs' => null,
                'email' => null,
                'fname' => null,
                'phone' => null,
                'letter' => null,
                'jobname' => null,
                'jobReference' => null]))
                ->addRule(['id', 'status'], 'integer')
                ->addRule(['target', 'date', 'attrs', 'jobname', 'fname', 'email', 'phone', 'pdf'], 'trim')
                ->addRule(['target', 'date', 'attrs', 'jobname', 'fname'], 'string');
        },
        'attributeMap' => [
            'fname' => 'JSON_UNQUOTE(JSON_EXTRACT(attrs,"$.fname"))',
            'email' => 'JSON_UNQUOTE(JSON_EXTRACT(attrs,"$.email"))',
            'phone' => 'JSON_UNQUOTE(JSON_EXTRACT(attrs,"$.phone"))',
            'pdf' => 'JSON_UNQUOTE(JSON_EXTRACT(attrs,"$.pdf"))',
            'letter' => 'JSON_UNQUOTE(JSON_EXTRACT(attrs,"$.letter"))',
            'jobname' => 'JSON_UNQUOTE(JSON_EXTRACT(attrs,"$.jobname"))',
        ]
    ];
    $actions['index']['prepareDataProvider'] = function ($action, $filter) {
        $query = $this->modelClass::find();

        if (!empty($filter)) {
            $query->andWhere($filter);
        }

        $requestParams = request()->getBodyParams();
        if (empty($requestParams)) {
            $requestParams = request()->getQueryParams();
        }

        return createObject([
            'class' => ActiveDataProvider::class,
            'query' => $query,
            'pagination' => [
                'params' => $requestParams,
            ],
            'json'=>[
                'fname','phone','email','jobname','letter'
            ],
            'sort' => [
                'params' => $requestParams,
            ],
        ]);
    };

    return $actions;
}
    public function actionUpdateStatus($id)
    {
        return FormData::updateAll(['read' => 1], ['id' => $id]);
    }
}