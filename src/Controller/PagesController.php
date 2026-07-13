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

use Cake\Core\Configure;
use Cake\Http\Exception\ForbiddenException;
use Cake\Http\Exception\NotFoundException;
use Cake\Http\Response;
use Cake\View\Exception\MissingTemplateException;

/**
 * Static content controller
 *
 * This controller will render views from templates/Pages/
 *
 * @link https://book.cakephp.org/4/en/controllers/pages-controller.html
 */
class PagesController extends AppController
{
    private function internScopeConditions($currentUser, string $alias = 'Users'): array
    {
        $conditions = [
            $alias . '.role IN' => ['intern', 'student'],
        ];

        $role = (string)($currentUser->role ?? '');
        if ($role === 'lecturer') {
            $conditions[$alias . '.assigned_lecturer_id'] = (int)$currentUser->id;
        } elseif ($role === 'supervisor') {
            if (!empty($currentUser->company_id)) {
                $conditions[$alias . '.company_id'] = (int)$currentUser->company_id;
            } else {
                $conditions[$alias . '.assigned_supervisor_id'] = (int)$currentUser->id;
            }
        } elseif ($currentUser && $role !== 'admin') {
            $conditions[$alias . '.id'] = 0;
        }

        return $conditions;
    }

    /**
     * Allow guests to see the public landing page.
     *
     * @param \Cake\Event\EventInterface $event Event instance.
     * @return void
     */
    public function beforeFilter(\Cake\Event\EventInterface $event): void
    {
        parent::beforeFilter($event);
        $this->Authentication->addUnauthenticatedActions(['home', 'display', 'userAgreement', 'privacyPolicy']);
    }

    /**
     * Displays a view
     *
     * @param string ...$path Path segments.
     * @return \Cake\Http\Response|null
     * @throws \Cake\Http\Exception\ForbiddenException When a directory traversal attempt.
     * @throws \Cake\View\Exception\MissingTemplateException When the view file could not
     *   be found and in debug mode.
     * @throws \Cake\Http\Exception\NotFoundException When the view file could not
     *   be found and not in debug mode.
     * @throws \Cake\View\Exception\MissingTemplateException In debug mode.
     */

    public function home()
    {
        $result = $this->Authentication->getResult();
        if ($result && $result->isValid()) {
            $currentUser = $this->Authentication->getIdentity();
            if ($currentUser && in_array($currentUser->role, ['admin', 'supervisor', 'lecturer'], true)) {
                return $this->redirect($this->appUrl('/admin/dashboard'));
            }

            return $this->redirect($this->appUrl('/intern/dashboard'));
        }

        $this->set('title', 'Welcome to InternLog');
    }

    public function userAgreement()
    {
        $this->set('title', 'User Agreement');
    }

    public function privacyPolicy()
    {
        $this->set('title', 'Privacy Policy');
    }

    public function internDashboard()
    {
        $currentUser = $this->Authentication->getIdentity();
        if (!$currentUser || !in_array($currentUser->role, ['intern', 'student'], true)) {
            return $this->redirect($this->appUrl('/admin/dashboard'));
        }

        $dailyLogsTable = $this->fetchTable('DailyLogs');
        $usersTable = $this->fetchTable('Users');
        $profileUser = $usersTable->get($currentUser->id, [
            'contain' => ['Companies'],
        ]);
        $dailyLogs = $dailyLogsTable->find()
            ->contain(['Companies'])
            ->where(['DailyLogs.user_id' => $currentUser->id])
            ->order(['DailyLogs.log_date' => 'DESC', 'DailyLogs.id' => 'DESC'])
            ->all()
            ->toList();

        $totalHours = array_reduce($dailyLogs, function (float $carry, $dailyLog): float {
            return $carry + (float)$dailyLog->hours_worked;
        }, 0.0);

        $entriesThisMonth = array_values(array_filter($dailyLogs, function ($dailyLog): bool {
            return !empty($dailyLog->log_date) && $dailyLog->log_date->format('Y-m') === date('Y-m');
        }));

        $statusCounts = [
            'approved' => 0,
            'pending' => 0,
            'needs_revision' => 0,
        ];
        foreach ($dailyLogs as $dailyLog) {
            if ($dailyLog->supervisor_status === 'needs_revision' || $dailyLog->lecturer_status === 'needs_revision') {
                $statusCounts['needs_revision']++;
            } elseif ($dailyLog->supervisor_status === 'approved' && $dailyLog->lecturer_status === 'approved') {
                $statusCounts['approved']++;
            } else {
                $statusCounts['pending']++;
            }
        }

        $companyName = $profileUser->company->company_name ?? null;
        foreach ($dailyLogs as $dailyLog) {
            if ($companyName === null && !empty($dailyLog->company)) {
                $companyName = $dailyLog->company->company_name;
                break;
            }
        }

        $weeklyActivity = [];
        for ($i = 7; $i >= 0; $i--) {
            $weekStart = new \DateTimeImmutable('monday this week');
            $weekStart = $weekStart->modify('-' . $i . ' weeks')->setTime(0, 0, 0);
            $weekEnd = $weekStart->modify('+6 days')->setTime(23, 59, 59);
            $hours = 0.0;

            foreach ($dailyLogs as $dailyLog) {
                if (empty($dailyLog->log_date)) {
                    continue;
                }
                $logDate = new \DateTimeImmutable($dailyLog->log_date->format('Y-m-d'));
                if ($logDate >= $weekStart && $logDate <= $weekEnd) {
                    $hours += (float)$dailyLog->hours_worked;
                }
            }

            $weeklyActivity[] = [
                'label' => $weekStart->format('d M'),
                'hours' => $hours,
            ];
        }

        $recentLogs = array_slice($dailyLogs, 0, 5);
        $maxWeeklyHours = max(8, max(array_map(function (array $week): float {
            return $week['hours'];
        }, $weeklyActivity)));

        $this->set(compact(
            'currentUser',
            'dailyLogs',
            'totalHours',
            'entriesThisMonth',
            'statusCounts',
            'companyName',
            'weeklyActivity',
            'recentLogs',
            'maxWeeklyHours'
        ));
    }

    public function internLogbook()
    {
        $currentUser = $this->Authentication->getIdentity();
        if (!$currentUser || !in_array($currentUser->role, ['intern', 'student'], true)) {
            return $this->redirect($this->appUrl('/admin/dashboard'));
        }

        $dailyLogsTable = $this->fetchTable('DailyLogs');
        $companiesTable = $this->fetchTable('Companies');
        $usersTable = $this->fetchTable('Users');
        $profileUser = $usersTable->get($currentUser->id, [
            'contain' => ['Companies'],
        ]);
        $profileCompanyName = $profileUser->company->company_name ?? null;
        $search = trim((string)$this->request->getQuery('search', ''));
        $sort = (string)$this->request->getQuery('sort', 'newest');
        $dateFrom = (string)$this->request->getQuery('date_from', '');
        $dateTo = (string)$this->request->getQuery('date_to', '');
        $orderDirection = $sort === 'oldest' ? 'ASC' : 'DESC';

        $query = $dailyLogsTable->find()
            ->contain(['Companies'])
            ->where(['DailyLogs.user_id' => $currentUser->id])
            ->order([
                'DailyLogs.log_date' => $orderDirection,
                'DailyLogs.id' => $orderDirection,
            ]);

        if ($search !== '') {
            $query->where([
                'OR' => [
                    'DailyLogs.task_description LIKE' => '%' . $search . '%',
                    'Companies.company_name LIKE' => '%' . $search . '%',
                ],
            ]);
        }
        if ($dateFrom !== '') {
            $query->where(['DailyLogs.log_date >=' => $dateFrom]);
        }
        if ($dateTo !== '') {
            $query->where(['DailyLogs.log_date <=' => $dateTo]);
        }

        $dailyLogs = $query->all()->toList();
        $companies = $companiesTable->find('list')
            ->order(['company_name' => 'ASC'])
            ->all()
            ->toArray();
        $defaultCompanyId = !empty($profileUser->company_id) ? (int)$profileUser->company_id : null;
        if ($defaultCompanyId === null) {
            foreach ($dailyLogs as $dailyLog) {
                if (!empty($dailyLog->company_id)) {
                    $defaultCompanyId = $dailyLog->company_id;
                    break;
                }
            }
        }
        if ($defaultCompanyId === null && !empty($companies)) {
            $defaultCompanyId = (int)array_key_first($companies);
        }

        $totalHours = array_reduce($dailyLogs, function (float $carry, $dailyLog): float {
            return $carry + (float)$dailyLog->hours_worked;
        }, 0.0);
        $statusCounts = [
            'approved' => 0,
            'pending' => 0,
            'needs_revision' => 0,
        ];

        foreach ($dailyLogs as $dailyLog) {
            if ($dailyLog->supervisor_status === 'needs_revision' || $dailyLog->lecturer_status === 'needs_revision') {
                $statusCounts['needs_revision']++;
            } elseif ($dailyLog->supervisor_status === 'approved' && $dailyLog->lecturer_status === 'approved') {
                $statusCounts['approved']++;
            } else {
                $statusCounts['pending']++;
            }
        }

        $this->set(compact('currentUser', 'dailyLogs', 'companies', 'defaultCompanyId', 'profileCompanyName', 'search', 'sort', 'dateFrom', 'dateTo', 'totalHours', 'statusCounts'));
    }

    public function internEvaluation()
    {
        $currentUser = $this->Authentication->getIdentity();
        if (!$currentUser || !in_array($currentUser->role, ['intern', 'student'], true)) {
            return $this->redirect($this->appUrl('/admin/dashboard'));
        }

        $criteria = [
            ['key' => 'technical_skills', 'label' => 'Technical Skills'],
            ['key' => 'communication', 'label' => 'Communication'],
            ['key' => 'punctuality', 'label' => 'Punctuality'],
            ['key' => 'teamwork', 'label' => 'Teamwork'],
            ['key' => 'problem_solving', 'label' => 'Problem Solving'],
        ];
        $evaluation = null;
        $evaluationRecord = $this->fetchTable('Evaluations')->find()
            ->where(['intern_id' => $currentUser->id])
            ->order(['modified_at' => 'DESC', 'id' => 'DESC'])
            ->first();

        if ($evaluationRecord) {
            $evaluation = [
                'technical_skills' => (int)$evaluationRecord->technical_skills,
                'communication' => (int)$evaluationRecord->communication,
                'punctuality' => (int)$evaluationRecord->punctuality,
                'teamwork' => (int)$evaluationRecord->teamwork,
                'problem_solving' => (int)$evaluationRecord->problem_solving,
                'overall_rating' => (int)round((float)$evaluationRecord->overall_rating),
                'comments' => trim((string)($evaluationRecord->comments ?? '')),
                'updated_at' => $evaluationRecord->modified_at ? $evaluationRecord->modified_at->format('d M Y') : '-',
            ];
        }

        $this->set(compact('currentUser', 'evaluation', 'criteria'));
    }

    public function internProfile()
    {
        $currentUser = $this->Authentication->getIdentity();
        if (!$currentUser || !in_array($currentUser->role, ['intern', 'student'], true)) {
            return $this->redirect($this->appUrl('/admin/dashboard'));
        }

        $usersTable = $this->fetchTable('Users');
        $dailyLogsTable = $this->fetchTable('DailyLogs');
        $companiesTable = $this->fetchTable('Companies');
        $user = $usersTable->get($currentUser->id, [
            'contain' => ['Companies'],
        ]);
        $assignedLecturer = !empty($user->assigned_lecturer_id) ? $usersTable->find()
            ->where(['Users.id' => (int)$user->assigned_lecturer_id, 'Users.role' => 'lecturer'])
            ->first() : null;
        $assignedSupervisor = !empty($user->assigned_supervisor_id) ? $usersTable->find()
            ->where(['Users.id' => (int)$user->assigned_supervisor_id, 'Users.role' => 'supervisor'])
            ->first() : null;
        $assignedLecturerName = (string)($assignedLecturer->name ?? $assignedLecturer->email ?? '');
        $assignedSupervisorName = (string)($assignedSupervisor->name ?? $assignedSupervisor->email ?? '');

        if ($this->request->is(['patch', 'post', 'put'])) {
            $companyName = trim((string)$this->request->getData('company_name'));
            $companyAddress = trim((string)$this->request->getData('company_address'));
            $companyId = $user->company_id ?: null;
            if ($companyName !== '') {
                $company = $companyId ? $companiesTable->get($companyId) : $companiesTable->newEmptyEntity();
                $company = $companiesTable->patchEntity($company, [
                    'company_name' => $companyName,
                    'company_address' => $companyAddress !== '' ? $companyAddress : 'Not provided',
                    'modified_at' => \Cake\I18n\FrozenTime::now(),
                ]);
                if ($company->isNew()) {
                    $company->created_at = \Cake\I18n\FrozenTime::now();
                }
                if ($companiesTable->save($company)) {
                    $companyId = (int)$company->id;
                }
            }

            $removeProfilePicture = (string)$this->request->getData('remove_profile_picture') === '1';
            $profilePicture = $removeProfilePicture
                ? null
                : $this->storeUploadedImage($this->request->getData('profile_picture_upload'), 'profile_pictures');
            $profileData = [
                'name' => trim((string)$this->request->getData('name')),
                'student_id' => trim((string)$this->request->getData('student_id')),
                'company_id' => $companyId,
                'degree_programme' => trim((string)$this->request->getData('degree_programme')),
                'semester_session' => trim((string)$this->request->getData('semester_session')),
                'faculty_advisor_name' => $assignedLecturerName,
                'department_name' => trim((string)$this->request->getData('department_name')),
                'supervisor_name' => $assignedSupervisorName,
                'supervisor_phone' => trim((string)$this->request->getData('supervisor_phone')),
                'internship_start_date' => $this->request->getData('internship_start_date') ?: null,
                'internship_end_date' => $this->request->getData('internship_end_date') ?: null,
                'profile_picture_zoom' => $this->clampFloat($this->request->getData('profile_picture_zoom'), 1.0, 2.5, 1.0),
                'profile_picture_x' => $this->clampInt($this->request->getData('profile_picture_x'), 0, 100, 50),
                'profile_picture_y' => $this->clampInt($this->request->getData('profile_picture_y'), 0, 100, 35),
            ];
            if ($removeProfilePicture) {
                $profileData['profile_picture'] = '';
                $profileData['profile_picture_zoom'] = 1.0;
                $profileData['profile_picture_x'] = 50;
                $profileData['profile_picture_y'] = 35;
            } elseif ($profilePicture !== null) {
                $profileData['profile_picture'] = $profilePicture;
            }

            $user = $usersTable->patchEntity($user, $profileData);

            if ($usersTable->save($user)) {
                if ($companyId) {
                    $dailyLogsTable->updateAll(
                        ['company_id' => $companyId],
                        ['user_id' => $user->id]
                    );
                }
                $this->Flash->success(__('Profile updated successfully.'));

                return $this->redirect($this->appUrl('/intern/profile'));
            }

            $this->Flash->error(__('Profile could not be updated. Please try again.'));
        }

        $latestLog = $dailyLogsTable->find()
            ->contain(['Companies'])
            ->where(['DailyLogs.user_id' => $currentUser->id])
            ->order(['DailyLogs.log_date' => 'DESC', 'DailyLogs.id' => 'DESC'])
            ->first();
        $companyName = $user->company->company_name ?? $latestLog->company->company_name ?? '';
        $companyAddress = $user->company->company_address ?? $latestLog->company->company_address ?? '';

        $this->set(compact('user', 'companyName', 'companyAddress', 'assignedLecturerName', 'assignedSupervisorName'));
    }

    public function adminDashboard()
    {
        $currentUser = $this->Authentication->getIdentity();
        if (!$currentUser || !in_array($currentUser->role, ['admin', 'supervisor', 'lecturer'], true)) {
            return $this->redirect(['controller' => 'DailyLogs', 'action' => 'index']);
        }

        $usersTable = $this->fetchTable('Users');
        $dailyLogsTable = $this->fetchTable('DailyLogs');
        $internScope = $this->internScopeConditions($currentUser, 'Users');

        $interns = $usersTable->find()
            ->where($internScope)
            ->order(['Users.name' => 'ASC'])
            ->all()
            ->toList();

        $dailyLogs = $dailyLogsTable->find()
            ->contain(['Users'])
            ->where($internScope)
            ->order(['DailyLogs.log_date' => 'DESC'])
            ->all()
            ->toList();

        $totalHours = array_reduce($dailyLogs, function (float $carry, $dailyLog): float {
            return $carry + (float)$dailyLog->hours_worked;
        }, 0.0);
        $entriesThisMonth = array_values(array_filter($dailyLogs, function ($dailyLog): bool {
            if (empty($dailyLog->log_date)) {
                return false;
            }

            return $dailyLog->log_date->format('Y-m') === date('Y-m');
        }));

        $activeInterns = [];
        foreach ($dailyLogs as $dailyLog) {
            $userId = $dailyLog->user_id;
            if (!isset($activeInterns[$userId])) {
                $activeInterns[$userId] = [
                    'name' => $dailyLog->user->name ?? 'Unknown',
                    'hours' => 0.0,
                    'entries' => 0,
                ];
            }
            $activeInterns[$userId]['hours'] += (float)$dailyLog->hours_worked;
            $activeInterns[$userId]['entries']++;
        }

        usort($activeInterns, function (array $a, array $b): int {
            return $b['hours'] <=> $a['hours'];
        });
        $activeInterns = array_slice($activeInterns, 0, 5);

        $this->set(compact('interns', 'dailyLogs', 'totalHours', 'entriesThisMonth', 'activeInterns'));
    }

    public function adminLogbook()
    {
        $currentUser = $this->Authentication->getIdentity();
        if (!$currentUser || !in_array($currentUser->role, ['admin', 'supervisor', 'lecturer'], true)) {
            return $this->redirect(['controller' => 'DailyLogs', 'action' => 'index']);
        }

        $usersTable = $this->fetchTable('Users');
        $dailyLogsTable = $this->fetchTable('DailyLogs');
        $internScope = $this->internScopeConditions($currentUser, 'Users');

        $interns = $usersTable->find()
            ->where($internScope)
            ->order(['Users.name' => 'ASC'])
            ->all()
            ->toList();

        $query = $dailyLogsTable->find()
            ->contain(['Users', 'Companies'])
            ->where($internScope)
            ->order(['DailyLogs.log_date' => 'DESC', 'DailyLogs.id' => 'DESC']);

        $search = trim((string)$this->request->getQuery('search', ''));
        $internId = (string)$this->request->getQuery('intern_id', 'all');
        $status = (string)$this->request->getQuery('status', 'all');
        $dateFrom = (string)$this->request->getQuery('date_from', '');
        $dateTo = (string)$this->request->getQuery('date_to', '');

        if ($search !== '') {
            $query->where([
                'OR' => [
                    'DailyLogs.task_description LIKE' => '%' . $search . '%',
                    'Users.name LIKE' => '%' . $search . '%',
                    'Users.email LIKE' => '%' . $search . '%',
                ],
            ]);
        }
        if ($internId !== '' && $internId !== 'all') {
            $query->where(['DailyLogs.user_id' => (int)$internId]);
        }
        if ($dateFrom !== '') {
            $query->where(['DailyLogs.log_date >=' => $dateFrom]);
        }
        if ($dateTo !== '') {
            $query->where(['DailyLogs.log_date <=' => $dateTo]);
        }
        if ($status !== '' && $status !== 'all') {
            if ($status === 'pending') {
                $query->where([
                    'OR' => [
                        'DailyLogs.supervisor_status' => 'pending',
                        'DailyLogs.lecturer_status' => 'pending',
                    ],
                ]);
            } elseif ($status === 'approved') {
                $query->where([
                    'DailyLogs.supervisor_status' => 'approved',
                    'DailyLogs.lecturer_status' => 'approved',
                ]);
            } elseif ($status === 'needs_revision') {
                $query->where([
                    'OR' => [
                        'DailyLogs.supervisor_status' => 'needs_revision',
                        'DailyLogs.lecturer_status' => 'needs_revision',
                    ],
                ]);
            }
        }

        $dailyLogs = $query->all()->toList();
        $pendingCount = 0;
        foreach ($dailyLogs as $dailyLog) {
            if ($dailyLog->supervisor_status === 'pending' || $dailyLog->lecturer_status === 'pending') {
                $pendingCount++;
            }
        }

        $filters = compact('search', 'internId', 'status', 'dateFrom', 'dateTo');
        $this->set(compact('interns', 'dailyLogs', 'pendingCount', 'filters'));
    }

    public function adminInterns()
    {
        $currentUser = $this->Authentication->getIdentity();
        if (!$currentUser || !in_array($currentUser->role, ['admin', 'supervisor', 'lecturer'], true)) {
            return $this->redirect(['controller' => 'DailyLogs', 'action' => 'index']);
        }

        $usersTable = $this->fetchTable('Users');
        $dailyLogsTable = $this->fetchTable('DailyLogs');
        $internScope = $this->internScopeConditions($currentUser, 'Users');

        if ($this->request->is(['post', 'put', 'patch'])) {
            $action = (string)$this->request->getData('assignment_action');
            $internId = (int)$this->request->getData('intern_id');
            $intern = $usersTable->find()
                ->where([
                    'Users.id' => $internId,
                    'Users.role IN' => ['intern', 'student'],
                ])
                ->first();

            if (!$intern) {
                $this->Flash->error(__('Intern not found.'));

                return $this->redirect($this->appUrl('/admin/interns'));
            }
            if ($currentUser->role !== 'admin') {
                $this->Flash->error(__('Only admin can assign lecturers and supervisors.'));

                return $this->redirect($this->appUrl('/admin/interns'));
            }

            if ($action === 'assign_staff') {
                $lecturerId = (int)$this->request->getData('assigned_lecturer_id');
                $supervisorId = (int)$this->request->getData('assigned_supervisor_id');
                $lecturer = $lecturerId > 0 ? $usersTable->find()
                    ->where(['Users.id' => $lecturerId, 'Users.role' => 'lecturer'])
                    ->first() : null;
                $supervisor = $supervisorId > 0 ? $usersTable->find()
                    ->where(['Users.id' => $supervisorId, 'Users.role' => 'supervisor'])
                    ->first() : null;
                if ($supervisor && !empty($intern->company_id)) {
                    if (!empty($supervisor->company_id) && (int)$supervisor->company_id !== (int)$intern->company_id) {
                        $this->Flash->error(__('This supervisor is assigned to another company and cannot manage this intern.'));

                        return $this->redirect($this->appUrl('/admin/interns'));
                    }
                    if (empty($supervisor->company_id)) {
                        $supervisor->company_id = (int)$intern->company_id;
                        $supervisor->modified_at = \Cake\I18n\FrozenTime::now();
                        $usersTable->save($supervisor);
                    }
                }

                $intern->assigned_lecturer_id = $lecturer ? (int)$lecturer->id : null;
                $intern->assigned_supervisor_id = $supervisor ? (int)$supervisor->id : null;
                $intern->faculty_advisor_name = $lecturer ? (string)($lecturer->name ?? $lecturer->email) : null;
                $intern->supervisor_name = $supervisor ? (string)($supervisor->name ?? $supervisor->email) : null;
                $message = __('Intern assignment updated successfully.');
            } else {
                $this->Flash->error(__('Invalid assignment action.'));

                return $this->redirect($this->appUrl('/admin/interns'));
            }

            $intern->modified_at = \Cake\I18n\FrozenTime::now();
            if ($usersTable->save($intern)) {
                $internName = (string)($intern->name ?? 'An intern');
                if (!empty($intern->assigned_lecturer_id)) {
                    $this->createInternStaffNotification(
                        (int)$intern->assigned_lecturer_id,
                        (int)$intern->id,
                        'Intern assigned',
                        $internName . ' has been assigned to you as lecturer.',
                        '/admin/interns'
                    );
                }
                if (!empty($intern->assigned_supervisor_id)) {
                    $this->createInternStaffNotification(
                        (int)$intern->assigned_supervisor_id,
                        (int)$intern->id,
                        'Intern assigned',
                        $internName . ' has been assigned to you as supervisor.',
                        '/admin/interns'
                    );
                }
                $this->createNotification(
                    (int)$intern->id,
                    'Internship staff assigned',
                    'Your lecturer and supervisor assignment has been updated.',
                    '/intern/profile'
                );
                $this->Flash->success($message);
            } else {
                $this->Flash->error(__('Unable to update intern assignment.'));
            }

            return $this->redirect($this->appUrl('/admin/interns'));
        }

        $internUsers = $usersTable->find()
            ->contain(['Companies'])
            ->where($internScope)
            ->order(['Users.name' => 'ASC'])
            ->all()
            ->toList();
        $internUsers = array_values(array_filter($internUsers, function ($user) use ($currentUser): bool {
            $role = strtolower(trim((string)$user->role));

            return in_array($role, ['intern', 'student'], true)
                && (int)$user->id !== (int)$currentUser->id;
        }));
        $dailyLogs = $dailyLogsTable->find()
            ->contain(['Companies', 'Users'])
            ->where($internScope)
            ->all()
            ->toList();

        $summary = [];
        foreach ($dailyLogs as $dailyLog) {
            $userId = $dailyLog->user_id;
            if (!isset($summary[$userId])) {
                $summary[$userId] = [
                    'entries' => 0,
                    'hours' => 0.0,
                    'company' => null,
                ];
            }
            $summary[$userId]['entries']++;
            $summary[$userId]['hours'] += (float)$dailyLog->hours_worked;
            if (!$summary[$userId]['company'] && !empty($dailyLog->company)) {
                $summary[$userId]['company'] = $dailyLog->company->company_name;
            }
        }

        $formatInternshipDate = function ($value): string {
            if (empty($value)) {
                return '';
            }
            if (is_object($value) && method_exists($value, 'format')) {
                return $value->format('d M Y');
            }
            $timestamp = strtotime((string)$value);

            return $timestamp ? date('d M Y', $timestamp) : '';
        };

        $interns = array_map(function ($user) use ($summary, $currentUser, $formatInternshipDate): array {
            $userSummary = $summary[$user->id] ?? ['entries' => 0, 'hours' => 0.0, 'company' => null];
            $assignedToMe = ((int)($user->assigned_lecturer_id ?? 0) === (int)$currentUser->id)
                || ((int)($user->assigned_supervisor_id ?? 0) === (int)$currentUser->id);
            $assignedToStaff = !empty($user->assigned_lecturer_id) || !empty($user->assigned_supervisor_id);
            $startDate = $formatInternshipDate($user->internship_start_date ?? null);
            $endDate = $formatInternshipDate($user->internship_end_date ?? null);
            if ($startDate !== '' && $endDate !== '') {
                $dateLabel = $startDate . ' - ' . $endDate;
            } elseif ($startDate !== '') {
                $dateLabel = 'Starts ' . $startDate;
            } elseif ($endDate !== '') {
                $dateLabel = 'Ends ' . $endDate;
            } else {
                $dateLabel = 'No dates set';
            }

            return [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => strtolower(trim((string)$user->role)),
                'company' => $userSummary['company'] ?? $user->company->company_name ?? null,
                'entries' => $userSummary['entries'],
                'hours' => $userSummary['hours'],
                'dateLabel' => $dateLabel,
                'assigned_lecturer_id' => $user->assigned_lecturer_id,
                'assigned_supervisor_id' => $user->assigned_supervisor_id,
                'assigned' => $assignedToMe,
                'assignedToOther' => $assignedToStaff && !$assignedToMe,
            ];
        }, $internUsers);
        $assignedInterns = array_values(array_filter($interns, function (array $intern): bool {
            return $intern['assigned'];
        }));

        $lecturers = $usersTable->find('list', [
            'keyField' => 'id',
            'valueField' => 'name',
        ])
            ->where(['Users.role' => 'lecturer'])
            ->order(['Users.name' => 'ASC'])
            ->all();
        $supervisors = $usersTable->find('list', [
            'keyField' => 'id',
            'valueField' => 'name',
        ])
            ->where(['Users.role' => 'supervisor'])
            ->order(['Users.name' => 'ASC'])
            ->all();

        $this->set(compact('interns', 'assignedInterns', 'lecturers', 'supervisors'));
    }

    public function adminCompanies()
    {
        $currentUser = $this->Authentication->getIdentity();
        if (!$currentUser || !in_array($currentUser->role, ['admin', 'supervisor', 'lecturer'], true)) {
            return $this->redirect(['controller' => 'DailyLogs', 'action' => 'index']);
        }

        $usersTable = $this->fetchTable('Users');
        $dailyLogsTable = $this->fetchTable('DailyLogs');
        $internScope = $this->internScopeConditions($currentUser, 'Users');

        $internUsers = $usersTable->find()
            ->contain(['Companies'])
            ->where($internScope)
            ->order(['Users.name' => 'ASC'])
            ->all()
            ->toList();

        $dailyLogs = $dailyLogsTable->find()
            ->contain(['Companies', 'Users'])
            ->where($internScope)
            ->order(['DailyLogs.log_date' => 'DESC', 'DailyLogs.id' => 'DESC'])
            ->all()
            ->toList();

        $companySummary = [];
        foreach ($dailyLogs as $dailyLog) {
            $userId = $dailyLog->user_id;
            if (!isset($companySummary[$userId])) {
                $company = $dailyLog->company ?? null;
                $companySummary[$userId] = [
                    'company_id' => $company->id ?? null,
                    'company' => $company->company_name ?? null,
                    'company_address' => $company->company_address ?? null,
                ];
            }
        }

        $internUsers = array_values(array_filter($internUsers, function ($user) use ($companySummary): bool {
            return !empty($user->company_id) || isset($companySummary[$user->id]);
        }));

        $companies = array_map(function ($user) use ($companySummary): array {
            $summary = $companySummary[$user->id] ?? [
                'company_id' => $user->company_id ?? null,
                'company' => $user->company->company_name ?? null,
                'company_address' => $user->company->company_address ?? null,
            ];

            return [
                'intern_id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'company_id' => $summary['company_id'],
                'company' => $summary['company'],
                'company_address' => $summary['company_address'],
            ];
        }, $internUsers);

        $search = trim((string)$this->request->getQuery('search', ''));
        if ($search !== '') {
            $needle = strtolower($search);
            $companies = array_values(array_filter($companies, function (array $company) use ($needle): bool {
                return strpos(strtolower((string)$company['name']), $needle) !== false
                    || strpos(strtolower((string)$company['email']), $needle) !== false
                    || strpos(strtolower((string)$company['company']), $needle) !== false
                    || strpos(strtolower((string)$company['company_address']), $needle) !== false;
            }));
        }

        $this->set(compact('companies', 'search'));
    }

    public function adminEvaluation()
    {
        $currentUser = $this->Authentication->getIdentity();
        if (!$currentUser || !in_array($currentUser->role, ['admin', 'supervisor', 'lecturer'], true)) {
            return $this->redirect(['controller' => 'DailyLogs', 'action' => 'index']);
        }

        $usersTable = $this->fetchTable('Users');
        $dailyLogsTable = $this->fetchTable('DailyLogs');
        $evaluationsTable = $this->fetchTable('Evaluations');
        $internScope = $this->internScopeConditions($currentUser, 'Users');
        $canEvaluate = in_array((string)$currentUser->role, ['admin', 'supervisor'], true);
        $isLecturerView = (string)$currentUser->role === 'lecturer';

        if ($this->request->is(['post', 'put', 'patch'])) {
            if (!$canEvaluate) {
                $this->Flash->error(__('Only supervisors can submit evaluations.'));

                return $this->redirect($this->appUrl('/admin/evaluation'));
            }

            $criteriaFields = ['technical_skills', 'communication', 'punctuality', 'teamwork', 'problem_solving'];
            $internId = (int)$this->request->getData('intern_id');

            $intern = $usersTable->find()
                ->select(['id'])
                ->where(array_merge(['Users.id' => $internId], $internScope))
                ->first();
            if (!$intern) {
                $this->Flash->error(__('Unable to save evaluation because the intern was not found.'));

                return $this->redirect($this->appUrl('/admin/evaluation'));
            }

            $evaluator = $usersTable->find()
                ->select(['id'])
                ->where([
                    'id' => (int)$currentUser->id,
                    'role IN' => ['admin', 'supervisor'],
                ])
                ->first();
            if (!$evaluator && !empty($currentUser->email)) {
                $evaluator = $usersTable->find()
                    ->select(['id'])
                    ->where([
                        'email' => (string)$currentUser->email,
                        'role IN' => ['admin', 'supervisor'],
                    ])
                    ->first();
            }
            if (!$evaluator) {
                $this->Flash->error(__('Unable to save evaluation because no supervisor account exists.'));

                return $this->redirect($this->appUrl('/admin/evaluation'));
            }

            $scores = [];
            foreach ($criteriaFields as $field) {
                $scores[$field] = max(1, min(10, (int)$this->request->getData($field, 5)));
            }
            $overallRating = round(array_sum($scores) / count($scores), 2);
            $evaluation = $evaluationsTable->find()
                ->where(['intern_id' => $internId])
                ->first() ?? $evaluationsTable->newEmptyEntity();

            $now = \Cake\I18n\FrozenTime::now();
            $evaluation->intern_id = $internId;
            $evaluation->evaluator_id = (int)$evaluator->id;
            foreach ($scores as $field => $score) {
                $evaluation->{$field} = $score;
            }
            $evaluation->overall_rating = $overallRating;
            $evaluation->comments = trim((string)$this->request->getData('comments', ''));
            $evaluation->modified_at = $now;
            if ($evaluation->isNew()) {
                $evaluation->created_at = $now;
            }

            if ($evaluationsTable->save($evaluation)) {
                $evaluatedIntern = $usersTable->get($internId);
                $this->createNotification(
                    $internId,
                    'Evaluation saved',
                    'Your internship evaluation is now available.',
                    '/intern/evaluation'
                );
                if (!empty($evaluatedIntern->assigned_lecturer_id)) {
                    $this->createInternStaffNotification(
                        (int)$evaluatedIntern->assigned_lecturer_id,
                        (int)$evaluatedIntern->id,
                        'Evaluation available',
                        (string)($evaluatedIntern->name ?? 'An intern') . '\'s supervisor evaluation is now available.',
                        '/admin/evaluation'
                    );
                }
                $this->Flash->success(__('Evaluation saved successfully.'));
            } else {
                $errors = $evaluation->getErrors();
                $errorText = [];
                foreach ($errors as $field => $fieldErrors) {
                    foreach ((array)$fieldErrors as $message) {
                        $errorText[] = $field . ': ' . $message;
                    }
                }
                $this->Flash->error(__('Evaluation could not be saved.') . (!empty($errorText) ? ' ' . implode(' ', $errorText) : ''));
            }

            return $this->redirect($this->appUrl('/admin/evaluation'));
        }

        $internUsers = $usersTable->find()
            ->contain(['Companies'])
            ->where($internScope)
            ->order(['Users.name' => 'ASC'])
            ->all()
            ->toList();

        $dailyLogs = $dailyLogsTable->find()
            ->contain(['Companies', 'Users'])
            ->where($internScope)
            ->all()
            ->toList();

        $summary = [];
        foreach ($dailyLogs as $dailyLog) {
            $userId = $dailyLog->user_id;
            if (!isset($summary[$userId])) {
                $summary[$userId] = [
                    'company' => null,
                    'entries' => 0,
                    'hours' => 0.0,
                ];
            }
            $summary[$userId]['entries']++;
            $summary[$userId]['hours'] += (float)$dailyLog->hours_worked;
            if (!$summary[$userId]['company'] && !empty($dailyLog->company)) {
                $summary[$userId]['company'] = $dailyLog->company->company_name;
            }
        }

        $internIds = array_map(function ($user): int {
            return (int)$user->id;
        }, $internUsers);
        $evaluations = [];
        if (!empty($internIds)) {
            foreach ($evaluationsTable->find()->where(['intern_id IN' => $internIds])->all() as $evaluation) {
                $evaluations[(int)$evaluation->intern_id] = $evaluation;
            }
        }

        $pendingInterns = [];
        $evaluatedInterns = [];
        $totalRating = 0.0;
        foreach ($internUsers as $user) {
            $userSummary = $summary[$user->id] ?? ['company' => null, 'entries' => 0, 'hours' => 0.0];
            $intern = [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'company' => $userSummary['company'] ?? $user->company->company_name ?? null,
                'entries' => $userSummary['entries'],
                'hours' => $userSummary['hours'],
            ];
            $evaluation = $evaluations[(int)$user->id] ?? null;
            if ($evaluation) {
                $scores = [
                    'technical_skills' => (int)$evaluation->technical_skills,
                    'communication' => (int)$evaluation->communication,
                    'punctuality' => (int)$evaluation->punctuality,
                    'teamwork' => (int)$evaluation->teamwork,
                    'problem_solving' => (int)$evaluation->problem_solving,
                ];
                $intern['evaluation_id'] = $evaluation->id;
                $intern['scores'] = $scores;
                $intern['overall_rating'] = (float)$evaluation->overall_rating;
                $intern['comments'] = $evaluation->comments ?? '';
                $intern['updated'] = $evaluation->modified_at ? $evaluation->modified_at->format('d M Y') : '-';
                $evaluatedInterns[] = $intern;
                $totalRating += (float)$evaluation->overall_rating;
            } elseif (!$isLecturerView) {
                $pendingInterns[] = $intern;
            }
        }
        $averageRating = count($evaluatedInterns) > 0 ? round($totalRating / count($evaluatedInterns), 1) : null;

        $this->set(compact('pendingInterns', 'evaluatedInterns', 'averageRating', 'canEvaluate', 'isLecturerView'));
    }

    public function adminProfile()
    {
        $currentUser = $this->Authentication->getIdentity();
        if (!$currentUser || !in_array($currentUser->role, ['admin', 'supervisor', 'lecturer'], true)) {
            return $this->redirect(['controller' => 'DailyLogs', 'action' => 'index']);
        }

        $usersTable = $this->fetchTable('Users');
        $companiesTable = $this->fetchTable('Companies');
        $user = $usersTable->get($currentUser->id, [
            'contain' => ['Companies'],
        ]);

        if ($this->request->is(['patch', 'post', 'put'])) {
            $companyName = trim((string)$this->request->getData('company_name'));
            if ($currentUser->role === 'supervisor' && $companyName !== '') {
                $company = !empty($user->company_id)
                    ? $companiesTable->get((int)$user->company_id)
                    : $companiesTable->newEmptyEntity();
                $company = $companiesTable->patchEntity($company, [
                    'company_name' => $companyName,
                    'company_address' => $company->company_address ?: 'Not provided',
                    'modified_at' => \Cake\I18n\FrozenTime::now(),
                ]);
                if ($company->isNew()) {
                    $company->created_at = \Cake\I18n\FrozenTime::now();
                }
                if ($companiesTable->save($company)) {
                    $user->company_id = (int)$company->id;
                }
            }

            $removeProfilePicture = (string)$this->request->getData('remove_profile_picture') === '1';
            $profileData = [
                'name' => trim((string)$this->request->getData('name')),
                'department_name' => trim((string)$this->request->getData('department_name')),
                'profile_picture_zoom' => $this->clampFloat($this->request->getData('profile_picture_zoom'), 1.0, 2.5, 1.0),
                'profile_picture_x' => $this->clampInt($this->request->getData('profile_picture_x'), 0, 100, 50),
                'profile_picture_y' => $this->clampInt($this->request->getData('profile_picture_y'), 0, 100, 35),
            ];
            $profilePicture = $removeProfilePicture
                ? null
                : $this->storeUploadedImage($this->request->getData('profile_picture_upload'), 'profile_pictures');
            if ($removeProfilePicture) {
                $profileData['profile_picture'] = '';
                $profileData['profile_picture_zoom'] = 1.0;
                $profileData['profile_picture_x'] = 50;
                $profileData['profile_picture_y'] = 35;
            } elseif ($profilePicture !== null) {
                $profileData['profile_picture'] = $profilePicture;
            }

            $user = $usersTable->patchEntity($user, $profileData);

            if ($usersTable->save($user)) {
                $this->Flash->success(__('Profile updated successfully.'));

                return $this->redirect($this->appUrl('/admin/profile'));
            }

            $this->Flash->error(__('Profile could not be updated. Please try again.'));
        }

        $this->set(compact('user'));
    }

    private function storeUploadedImage($file, string $folder): ?string
    {
        if (!$file || !method_exists($file, 'getError') || $file->getError() !== UPLOAD_ERR_OK) {
            return null;
        }

        $extension = strtolower(pathinfo((string)$file->getClientFilename(), PATHINFO_EXTENSION));
        if (!in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true)) {
            $this->Flash->error(__('Only JPG, PNG, GIF, and WEBP images are allowed.'));

            return null;
        }

        $targetDir = WWW_ROOT . 'uploads' . DS . $folder . DS;
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0775, true);
        }

        $filename = bin2hex(random_bytes(12)) . '.' . $extension;
        $file->moveTo($targetDir . $filename);

        return 'uploads/' . $folder . '/' . $filename;
    }

    private function clampFloat($value, float $min, float $max, float $default): float
    {
        if ($value === null || $value === '') {
            return $default;
        }

        return max($min, min($max, (float)$value));
    }

    private function clampInt($value, int $min, int $max, int $default): int
    {
        if ($value === null || $value === '') {
            return $default;
        }

        return max($min, min($max, (int)$value));
    }

    public function display(string ...$path): ?Response
    {
        if (!$path) {
            return $this->redirect($this->appUrl('/'));
        }
        if (in_array('..', $path, true) || in_array('.', $path, true)) {
            throw new ForbiddenException();
        }
        $page = $subpage = null;

        if (!empty($path[0])) {
            $page = $path[0];
        }
        if (!empty($path[1])) {
            $subpage = $path[1];
        }
        $this->set(compact('page', 'subpage'));

        try {
            return $this->render(implode('/', $path));
        } catch (MissingTemplateException $exception) {
            if (Configure::read('debug')) {
                throw $exception;
            }
            throw new NotFoundException();
        }
    }
    
}
