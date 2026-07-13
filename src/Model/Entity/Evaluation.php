<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

class Evaluation extends Entity
{
    protected $_accessible = [
        'intern_id' => true,
        'evaluator_id' => true,
        'technical_skills' => true,
        'communication' => true,
        'punctuality' => true,
        'teamwork' => true,
        'problem_solving' => true,
        'overall_rating' => true,
        'comments' => true,
        'created_at' => true,
        'modified_at' => true,
        'intern' => true,
        'evaluator' => true,
    ];
}
