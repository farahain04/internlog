<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

class PasswordReset extends Entity
{
    protected $_accessible = [
        'user_id' => true,
        'email' => true,
        'token' => true,
        'expires_at' => true,
        'used_at' => true,
        'created_at' => true,
        'modified_at' => true,
        'user' => true,
    ];
}
