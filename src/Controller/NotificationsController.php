<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\I18n\FrozenTime;

class NotificationsController extends AppController
{
    public function markRead($id = null)
    {
        $this->request->allowMethod(['post']);

        $currentUser = $this->Authentication->getIdentity();
        if (!$currentUser) {
            return $this->redirect($this->appUrl('/users/login'));
        }

        $notification = $this->Notifications->find()
            ->where([
                'Notifications.id' => (int)$id,
                'Notifications.user_id' => (int)$currentUser->id,
            ])
            ->first();

        if (!$notification) {
            $this->Flash->error(__('Notification not found.'));

            return $this->redirect($this->referer('/', true));
        }

        $notification->is_read = true;
        $notification->modified_at = FrozenTime::now();
        $this->Notifications->save($notification);

        $link = trim((string)($notification->link ?? ''));
        if ($link !== '' && str_starts_with($link, '/')) {
            return $this->redirect($this->appUrl($link));
        }

        return $this->redirect($this->referer($this->appUrl('/'), true));
    }

    public function markAllRead()
    {
        $this->request->allowMethod(['post']);

        $currentUser = $this->Authentication->getIdentity();
        if (!$currentUser) {
            return $this->redirect($this->appUrl('/users/login'));
        }

        $this->Notifications->updateAll(
            [
                'is_read' => true,
                'modified_at' => FrozenTime::now(),
            ],
            [
                'user_id' => (int)$currentUser->id,
                'is_read' => false,
            ]
        );

        return $this->redirect($this->referer($this->appUrl('/'), true));
    }
}
