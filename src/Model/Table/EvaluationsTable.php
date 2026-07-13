<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

class EvaluationsTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('evaluations');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->belongsTo('Interns', [
            'className' => 'Users',
            'foreignKey' => 'intern_id',
        ]);
        $this->belongsTo('Evaluators', [
            'className' => 'Users',
            'foreignKey' => 'evaluator_id',
        ]);
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->integer('intern_id')
            ->notEmptyString('intern_id');

        $validator
            ->integer('evaluator_id')
            ->notEmptyString('evaluator_id');

        foreach (['technical_skills', 'communication', 'punctuality', 'teamwork', 'problem_solving'] as $field) {
            $validator
                ->integer($field)
                ->range($field, [1, 10])
                ->notEmptyString($field);
        }

        $validator
            ->numeric('overall_rating')
            ->notEmptyString('overall_rating');

        $validator
            ->scalar('comments')
            ->allowEmptyString('comments');

        return $validator;
    }

    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn('intern_id', 'Interns'), ['errorField' => 'intern_id']);
        $rules->add($rules->existsIn('evaluator_id', 'Evaluators'), ['errorField' => 'evaluator_id']);

        return $rules;
    }
}
