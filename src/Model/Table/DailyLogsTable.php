<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * DailyLogs Model
 *
 * @property \App\Model\Table\UsersTable&\Cake\ORM\Association\BelongsTo $Users
 * @property \App\Model\Table\CompaniesTable&\Cake\ORM\Association\BelongsTo $Companies
 *
 * @method \App\Model\Entity\DailyLog newEmptyEntity()
 * @method \App\Model\Entity\DailyLog newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\DailyLog[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\DailyLog get($primaryKey, $options = [])
 * @method \App\Model\Entity\DailyLog findOrCreate($search, ?callable $callback = null, $options = [])
 * @method \App\Model\Entity\DailyLog patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\DailyLog[] patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\DailyLog|false save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\DailyLog saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\DailyLog[]|\Cake\Datasource\ResultSetInterface|false saveMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\DailyLog[]|\Cake\Datasource\ResultSetInterface saveManyOrFail(iterable $entities, $options = [])
 * @method \App\Model\Entity\DailyLog[]|\Cake\Datasource\ResultSetInterface|false deleteMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\DailyLog[]|\Cake\Datasource\ResultSetInterface deleteManyOrFail(iterable $entities, $options = [])
 */
class DailyLogsTable extends Table
{
    /**
     * Initialize method
     *
     * @param array $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('daily_logs');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->belongsTo('Users', [
            'foreignKey' => 'user_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Companies', [
            'foreignKey' => 'company_id',
            'joinType' => 'INNER',
        ]);
    }

    /**
     * Default validation rules.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->integer('user_id')
            ->notEmptyString('user_id');

        $validator
            ->integer('company_id')
            ->notEmptyString('company_id');

        $validator
            ->date('log_date')
            ->requirePresence('log_date', 'create')
            ->notEmptyDate('log_date');

        $validator
            ->time('start_time')
            ->allowEmptyTime('start_time');

        $validator
            ->time('end_time')
            ->allowEmptyTime('end_time');

        $validator
            ->integer('week_number')
            ->requirePresence('week_number', 'create')
            ->notEmptyString('week_number');

        $validator
            ->scalar('task_description')
            ->requirePresence('task_description', 'create')
            ->notEmptyString('task_description');

        $validator
            ->scalar('activity_details')
            ->allowEmptyString('activity_details');

        $validator
            ->scalar('attachment_path')
            ->maxLength('attachment_path', 255)
            ->allowEmptyString('attachment_path');

        $validator
            ->decimal('hours_worked')
            ->requirePresence('hours_worked', 'create')
            ->notEmptyString('hours_worked');

        $validator
            ->scalar('supervisor_status')
            ->maxLength('supervisor_status', 50)
            ->allowEmptyString('supervisor_status');

        $validator
            ->scalar('lecturer_status')
            ->maxLength('lecturer_status', 50)
            ->allowEmptyString('lecturer_status');

        $validator
            ->scalar('supervisor_comment')
            ->allowEmptyString('supervisor_comment');

        $validator
            ->scalar('lecturer_comment')
            ->allowEmptyString('lecturer_comment');

        $validator
            ->dateTime('created_at')
            ->notEmptyDateTime('created_at');

        $validator
            ->dateTime('modified_at')
            ->notEmptyDateTime('modified_at');

        return $validator;
    }

    /**
     * Returns a rules checker object that will be used for validating
     * application integrity.
     *
     * @param \Cake\ORM\RulesChecker $rules The rules object to be modified.
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn('user_id', 'Users'), ['errorField' => 'user_id']);
        $rules->add($rules->existsIn('company_id', 'Companies'), ['errorField' => 'company_id']);

        return $rules;
    }
}
