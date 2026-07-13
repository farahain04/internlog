<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * DailyLog Entity
 *
 * @property int $id
 * @property int $user_id
 * @property int $company_id
 * @property \Cake\I18n\FrozenDate $log_date
 * @property \Cake\I18n\FrozenTime|null $start_time
 * @property \Cake\I18n\FrozenTime|null $end_time
 * @property int $week_number
 * @property string $task_description
 * @property string|null $activity_details
 * @property string|null $attachment_path
 * @property int $hours_worked
 * @property string|null $supervisor_status
 * @property string|null $lecturer_status
 * @property string|null $supervisor_comment
 * @property string|null $lecturer_comment
 * @property \Cake\I18n\FrozenTime $created_at
 * @property \Cake\I18n\FrozenTime $modified_at
 *
 * @property \App\Model\Entity\User $user
 * @property \App\Model\Entity\Company $company
 */
class DailyLog extends Entity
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
        'user_id' => true,
        'company_id' => true,
        'log_date' => true,
        'start_time' => true,
        'end_time' => true,
        'week_number' => true,
        'task_description' => true,
        'activity_details' => true,
        'attachment_path' => true,
        'hours_worked' => true,
        'supervisor_status' => true,
        'lecturer_status' => true,
        'supervisor_comment' => true,
        'lecturer_comment' => true,
        'created_at' => true,
        'modified_at' => true,
        'user' => true,
        'company' => true,
    ];
}
