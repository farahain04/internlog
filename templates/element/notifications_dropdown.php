<?php
$notificationCount = (int)($unreadNotificationCount ?? 0);
$notifications = $topbarNotifications ?? [];
?>
<button class="icon-button <?= $notificationCount > 0 ? 'has-notifications' : '' ?>" type="button" data-menu-toggle="notifications" aria-label="Notifications" aria-expanded="false">
    <i class="fa-regular fa-bell"></i>
    <?php if ($notificationCount > 0): ?>
        <span class="notification-dot"><?= h((string)min($notificationCount, 99)) ?></span>
    <?php endif; ?>
</button>
<div class="dropdown" data-menu="notifications">
    <div class="dropdown-head">
        <strong>Notifications</strong>
        <span><?= $notificationCount > 0 ? h($notificationCount . ' unread') : 'No new notifications' ?></span>
    </div>
    <?php if (empty($notifications)): ?>
        <span class="dropdown-empty">Updates will appear here.</span>
    <?php else: ?>
        <div class="notification-list">
            <?php foreach ($notifications as $notification): ?>
                <?php
                $title = strtolower((string)$notification->title);
                $icon = 'fa-regular fa-bell';
                $tone = 'default';
                if (str_contains($title, 'approved')) {
                    $icon = 'fa-solid fa-check';
                    $tone = 'success';
                } elseif (str_contains($title, 'revision')) {
                    $icon = 'fa-solid fa-triangle-exclamation';
                    $tone = 'warning';
                } elseif (str_contains($title, 'evaluation')) {
                    $icon = 'fa-regular fa-clipboard';
                    $tone = 'primary';
                } elseif (str_contains($title, 'assigned')) {
                    $icon = 'fa-solid fa-user-check';
                    $tone = 'primary';
                } elseif (str_contains($title, 'logbook')) {
                    $icon = 'fa-regular fa-bookmark';
                    $tone = 'primary';
                }
                ?>
                <?= $this->Form->postLink(
                    '<span class="notification-icon notification-icon-' . h($tone) . '"><i class="' . h($icon) . '"></i></span><span class="notification-copy"><strong>' . h($notification->title) . '</strong><span>' . h($notification->message) . '</span></span>',
                    ['controller' => 'Notifications', 'action' => 'markRead', $notification->id],
                    ['escape' => false, 'class' => 'notification-item']
                ) ?>
            <?php endforeach; ?>
        </div>
        <?= $this->Form->postLink('Mark all as read', ['controller' => 'Notifications', 'action' => 'markAllRead'], ['class' => 'dropdown-link']) ?>
    <?php endif; ?>
</div>
