<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit User'), ['action' => 'edit', $user->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete User'), ['action' => 'delete', $user->id], ['confirm' => __('Are you sure you want to delete # {0}?', $user->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Users'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New User'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column-responsive column-80">
        <div class="users view content">
            <h3><?= h($user->name) ?></h3>
            <table>
                <tr>
                    <th><?= __('Name') ?></th>
                    <td><?= h($user->name) ?></td>
                </tr>
                <tr>
                    <th><?= __('Email') ?></th>
                    <td><?= h($user->email) ?></td>
                </tr>
                <tr>
                    <th><?= __('Role') ?></th>
                    <td><?= h($user->role) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($user->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Created At') ?></th>
                    <td><?= h($user->created_at) ?></td>
                </tr>
                <tr>
                    <th><?= __('Modified At') ?></th>
                    <td><?= h($user->modified_at) ?></td>
                </tr>
            </table>
            <div class="related">
                <h4><?= __('Related Daily Logs') ?></h4>
                <?php if (!empty($user->daily_logs)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('User Id') ?></th>
                            <th><?= __('Company Id') ?></th>
                            <th><?= __('Log Date') ?></th>
                            <th><?= __('Week Number') ?></th>
                            <th><?= __('Task Description') ?></th>
                            <th><?= __('Hours Worked') ?></th>
                            <th><?= __('Supervisor Status') ?></th>
                            <th><?= __('Lecturer Status') ?></th>
                            <th><?= __('Supervisor Comment') ?></th>
                            <th><?= __('Lecturer Comment') ?></th>
                            <th><?= __('Created At') ?></th>
                            <th><?= __('Modified At') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($user->daily_logs as $dailyLogs) : ?>
                        <tr>
                            <td><?= h($dailyLogs->id) ?></td>
                            <td><?= h($dailyLogs->user_id) ?></td>
                            <td><?= h($dailyLogs->company_id) ?></td>
                            <td><?= h($dailyLogs->log_date) ?></td>
                            <td><?= h($dailyLogs->week_number) ?></td>
                            <td><?= h($dailyLogs->task_description) ?></td>
                            <td><?= h($dailyLogs->hours_worked) ?></td>
                            <td><?= h($dailyLogs->supervisor_status) ?></td>
                            <td><?= h($dailyLogs->lecturer_status) ?></td>
                            <td><?= h($dailyLogs->supervisor_comment) ?></td>
                            <td><?= h($dailyLogs->lecturer_comment) ?></td>
                            <td><?= h($dailyLogs->created_at) ?></td>
                            <td><?= h($dailyLogs->modified_at) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'DailyLogs', 'action' => 'view', $dailyLogs->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'DailyLogs', 'action' => 'edit', $dailyLogs->id]) ?>
                                <?= $this->Form->postLink(__('Delete'), ['controller' => 'DailyLogs', 'action' => 'delete', $dailyLogs->id], ['confirm' => __('Are you sure you want to delete # {0}?', $dailyLogs->id)]) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
