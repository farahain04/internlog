<?php
$avatarUser = $avatarUser ?? $topbarCurrentUser ?? $this->getRequest()->getAttribute('identity');
$avatarName = (string)($avatarName ?? $avatarUser->name ?? $avatarUser->email ?? 'User');
$avatarInitial = strtoupper(substr($avatarName, 0, 1));
$profilePicture = (string)($avatarUser->profile_picture ?? '');
$profileZoom = (float)($avatarUser->profile_picture_zoom ?? 1);
$profileX = (int)($avatarUser->profile_picture_x ?? 50);
$profileY = (int)($avatarUser->profile_picture_y ?? 35);
$avatarStyle = sprintf('--avatar-scale: %.2f; --avatar-x: %d%%; --avatar-y: %d%%;', $profileZoom, $profileX, $profileY);
?>
<button class="avatar <?= $profilePicture !== '' ? 'avatar-has-image' : '' ?>" type="button" data-menu-toggle="profile" aria-label="Profile menu" aria-expanded="false">
    <?php if ($profilePicture !== ''): ?>
        <img src="<?= h($this->Url->build('/' . ltrim($profilePicture, '/'))) ?>" alt="<?= h($avatarName) ?>" style="<?= h($avatarStyle) ?>">
    <?php else: ?>
        <?= h($avatarInitial) ?>
    <?php endif; ?>
</button>
