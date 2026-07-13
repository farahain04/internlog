<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

class Notification extends Entity
{
    protected $_accessible = [
        'user_id' => true,
        'title' => true,
        'message' => true,
        'link' => true,
        'is_read' => true,
        'created_at' => true,
        'modified_at' => true,
        'user' => true,
    ];
}
