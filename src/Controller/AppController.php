<?php
declare(strict_types=1);

/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link      https://cakephp.org CakePHP(tm) Project
 * @since     0.2.9
 * @license   https://opensource.org/licenses/mit-license.php MIT License
 */
namespace App\Controller;

use Cake\Controller\Controller;
use Cake\Event\EventInterface;
use Cake\I18n\FrozenTime;

/**
 * Application Controller
 *
 * Add your application-wide methods in the class below, your controllers
 * will inherit them.
 *
 * @link https://book.cakephp.org/4/en/controllers.html#the-app-controller
 */
class AppController extends Controller
{
    /**
     * Initialization hook method.
     *
     * Use this method to add common initialization code like loading components.
     *
     * e.g. `$this->loadComponent('FormProtection');`
     *
     * @return void
     */
    public function initialize(): void
    {
        parent::initialize();

        $this->loadComponent('RequestHandler');
        $this->loadComponent('Flash');

        /*
         * Enable the following component for recommended CakePHP form protection settings.
         * see https://book.cakephp.org/4/en/controllers/components/form-protection.html
         */
        //$this->loadComponent('FormProtection');
        $this->loadComponent('Authentication.Authentication');
    }

    public function beforeRender(EventInterface $event)
    {
        parent::beforeRender($event);

        $currentUser = isset($this->Authentication) ? $this->Authentication->getIdentity() : null;
        $topbarCurrentUser = $currentUser;
        $topbarNotifications = [];
        $unreadNotificationCount = 0;

        if ($currentUser) {
            try {
                $topbarCurrentUser = $this->fetchTable('Users')->get((int)$currentUser->id);
                $notificationsTable = $this->fetchTable('Notifications');
                $unreadNotificationCount = (int)$notificationsTable->find()
                    ->where([
                        'user_id' => (int)$currentUser->id,
                        'is_read' => 0,
                    ])
                    ->count();
                $topbarNotifications = $notificationsTable->find()
                    ->where([
                        'user_id' => (int)$currentUser->id,
                        'is_read' => 0,
                    ])
                    ->order(['created_at' => 'DESC', 'id' => 'DESC'])
                    ->limit(6)
                    ->all()
                    ->toList();
            } catch (\Throwable $exception) {
                $this->log('Notifications could not be loaded: ' . $exception->getMessage(), 'warning');
            }
        }

        $this->set(compact('topbarNotifications', 'unreadNotificationCount', 'topbarCurrentUser'));
    }

    protected function createNotification(int $userId, string $title, string $message, ?string $link = null): void
    {
        if ($userId <= 0) {
            return;
        }

        try {
            $notificationsTable = $this->fetchTable('Notifications');
            $now = FrozenTime::now();
            $notification = $notificationsTable->newEntity([
                'user_id' => $userId,
                'title' => $title,
                'message' => $message,
                'link' => $link,
                'is_read' => false,
                'created_at' => $now,
                'modified_at' => $now,
            ]);
            $notificationsTable->save($notification);
        } catch (\Throwable $exception) {
            $this->log('Notification could not be created: ' . $exception->getMessage(), 'warning');
        }
    }

    protected function createInternStaffNotification(int $staffId, int $internId, string $title, string $message, ?string $link = null): void
    {
        if ($staffId <= 0 || $internId <= 0) {
            return;
        }

        try {
            $usersTable = $this->fetchTable('Users');
            $staff = $usersTable->get($staffId);
            $intern = $usersTable->get($internId);
            $staffRole = strtolower((string)($staff->role ?? ''));
            $allowed = false;

            if ($staffRole === 'admin') {
                $allowed = true;
            } elseif ($staffRole === 'lecturer') {
                $allowed = (int)($intern->assigned_lecturer_id ?? 0) === $staffId;
            } elseif ($staffRole === 'supervisor') {
                $sameCompany = !empty($staff->company_id)
                    && !empty($intern->company_id)
                    && (int)$staff->company_id === (int)$intern->company_id;
                $directlyAssigned = (int)($intern->assigned_supervisor_id ?? 0) === $staffId;
                $allowed = $sameCompany || $directlyAssigned;
            }

            if (!$allowed) {
                return;
            }

            $this->createNotification($staffId, $title, $message, $link);
        } catch (\Throwable $exception) {
            $this->log('Staff notification scope check failed: ' . $exception->getMessage(), 'warning');
        }
    }

    protected function appUrl(string $path): string
    {
        $base = (string)$this->request->getAttribute('base', '');

        return $base . '/' . ltrim($path, '/');
    }
}
