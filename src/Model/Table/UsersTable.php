<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Users Model
 *
 * @property \App\Model\Table\DailyLogsTable&\Cake\ORM\Association\HasMany $DailyLogs
 *
 * @method \App\Model\Entity\User newEmptyEntity()
 * @method \App\Model\Entity\User newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\User[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\User get($primaryKey, $options = [])
 * @method \App\Model\Entity\User findOrCreate($search, ?callable $callback = null, $options = [])
 * @method \App\Model\Entity\User patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\User[] patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\User|false save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\User saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\User[]|\Cake\Datasource\ResultSetInterface|false saveMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\User[]|\Cake\Datasource\ResultSetInterface saveManyOrFail(iterable $entities, $options = [])
 * @method \App\Model\Entity\User[]|\Cake\Datasource\ResultSetInterface|false deleteMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\User[]|\Cake\Datasource\ResultSetInterface deleteManyOrFail(iterable $entities, $options = [])
 */
class UsersTable extends Table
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

        $this->setTable('users');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->hasMany('DailyLogs', [
            'foreignKey' => 'user_id',
        ]);
        $this->belongsTo('Companies', [
            'foreignKey' => 'company_id',
            'joinType' => 'LEFT',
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
            ->scalar('name')
            ->maxLength('name', 255)
            ->requirePresence('name', 'create')
            ->notEmptyString('name')
            ->add('name', 'uppercaseOnly', [
                'rule' => function ($value, array $context): bool {
                    $name = trim((string)$value);

                    return $name !== '' && $name === mb_strtoupper($name, 'UTF-8');
                },
                'message' => 'Full name must be written in CAPITAL LETTERS only.',
            ]);

        $validator
            ->email('email')
            ->requirePresence('email', 'create')
            ->notEmptyString('email')
            ->add('email', 'unique', ['rule' => 'validateUnique', 'provider' => 'table']);

        $validator
            ->scalar('profile_picture')
            ->maxLength('profile_picture', 255)
            ->allowEmptyString('profile_picture');

        $validator
            ->decimal('profile_picture_zoom')
            ->allowEmptyString('profile_picture_zoom');

        $validator
            ->integer('profile_picture_x')
            ->allowEmptyString('profile_picture_x');

        $validator
            ->integer('profile_picture_y')
            ->allowEmptyString('profile_picture_y');

        $validator
            ->scalar('password')
            ->maxLength('password', 255)
            ->requirePresence('password', 'create')
            ->notEmptyString('password');

        $validator
            ->scalar('role')
            ->maxLength('role', 50)
            ->requirePresence('role', 'create')
            ->notEmptyString('role')
            ->inList('role', ['student', 'intern', 'supervisor', 'lecturer', 'admin'], 'Please choose a valid account type.');

        $validator
            ->scalar('student_id')
            ->maxLength('student_id', 50)
            ->allowEmptyString('student_id');

        $validator
            ->integer('company_id')
            ->allowEmptyString('company_id');

        $validator
            ->integer('assigned_admin_id')
            ->allowEmptyString('assigned_admin_id');

        $validator
            ->integer('assigned_lecturer_id')
            ->allowEmptyString('assigned_lecturer_id');

        $validator
            ->integer('assigned_supervisor_id')
            ->allowEmptyString('assigned_supervisor_id');

        $validator
            ->scalar('degree_programme')
            ->maxLength('degree_programme', 255)
            ->allowEmptyString('degree_programme');

        $validator
            ->scalar('semester_session')
            ->maxLength('semester_session', 20)
            ->allowEmptyString('semester_session');

        $validator
            ->scalar('faculty_advisor_name')
            ->maxLength('faculty_advisor_name', 255)
            ->allowEmptyString('faculty_advisor_name');

        $validator
            ->scalar('department_name')
            ->maxLength('department_name', 255)
            ->allowEmptyString('department_name');

        $validator
            ->scalar('supervisor_name')
            ->maxLength('supervisor_name', 255)
            ->allowEmptyString('supervisor_name');

        $validator
            ->scalar('supervisor_phone')
            ->maxLength('supervisor_phone', 50)
            ->allowEmptyString('supervisor_phone');

        $validator
            ->date('internship_start_date')
            ->allowEmptyDate('internship_start_date');

        $validator
            ->date('internship_end_date')
            ->allowEmptyDate('internship_end_date');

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
        $rules->add($rules->isUnique(['email']), ['errorField' => 'email']);
        $rules->add($rules->existsIn('company_id', 'Companies'), ['errorField' => 'company_id']);

        return $rules;
    }
}
