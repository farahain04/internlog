<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * User Entity
 *
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string|null $profile_picture
 * @property string|float|null $profile_picture_zoom
 * @property int|null $profile_picture_x
 * @property int|null $profile_picture_y
 * @property string $password
 * @property string $role
 * @property string|null $student_id
 * @property int|null $company_id
 * @property int|null $assigned_admin_id
 * @property int|null $assigned_lecturer_id
 * @property int|null $assigned_supervisor_id
 * @property string|null $degree_programme
 * @property string|null $semester_session
 * @property string|null $faculty_advisor_name
 * @property string|null $department_name
 * @property string|null $supervisor_name
 * @property string|null $supervisor_phone
 * @property \Cake\I18n\FrozenDate|null $internship_start_date
 * @property \Cake\I18n\FrozenDate|null $internship_end_date
 * @property \Cake\I18n\FrozenTime $created_at
 * @property \Cake\I18n\FrozenTime $modified_at
 *
 * @property \App\Model\Entity\DailyLog[] $daily_logs
 * @property \App\Model\Entity\Company|null $company
 */
class User extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected $_accessible = [
        'name' => true,
        'email' => true,
        'profile_picture' => true,
        'profile_picture_zoom' => true,
        'profile_picture_x' => true,
        'profile_picture_y' => true,
        'password' => true,
        'role' => true,
        'student_id' => true,
        'company_id' => true,
        'assigned_admin_id' => true,
        'assigned_lecturer_id' => true,
        'assigned_supervisor_id' => true,
        'degree_programme' => true,
        'semester_session' => true,
        'faculty_advisor_name' => true,
        'department_name' => true,
        'supervisor_name' => true,
        'supervisor_phone' => true,
        'internship_start_date' => true,
        'internship_end_date' => true,
        'created_at' => true,
        'modified_at' => true,
        'daily_logs' => true,
        'company' => true,
    ];

    /**
     * Fields that are excluded from JSON versions of the entity.
     *
     * @var array<string>
     */
    protected $_hidden = [
        'password',
    ];

    protected function _setPassword(string $password) : ?string
{
    if (strlen($password) > 0) {
        // Added a leading backslash \ here to point to the global root namespace
        return (new \Authentication\PasswordHasher\DefaultPasswordHasher())->hash($password);
    }
}
}
