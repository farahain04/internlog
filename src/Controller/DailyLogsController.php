<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * DailyLogs Controller
 *
 * @property \App\Model\Table\DailyLogsTable $DailyLogs
 * @method \App\Model\Entity\DailyLog[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class DailyLogsController extends AppController
{
    private function calculateHoursFromTimes($startTime, $endTime): ?float
    {
        $start = $this->timeToMinutes($startTime);
        $end = $this->timeToMinutes($endTime);
        if ($start === null || $end === null) {
            return null;
        }

        if ($end <= $start) {
            $end += 24 * 60;
        }

        return round(($end - $start) / 60, 2);
    }

    private function timeToMinutes($value): ?int
    {
        if (empty($value)) {
            return null;
        }
        if (is_object($value) && method_exists($value, 'format')) {
            $value = $value->format('H:i');
        }

        $parts = explode(':', (string)$value);
        if (count($parts) < 2 || !is_numeric($parts[0]) || !is_numeric($parts[1])) {
            return null;
        }

        return ((int)$parts[0] * 60) + (int)$parts[1];
    }

    private function applyCalculatedHours(array $data): array
    {
        $hours = $this->calculateHoursFromTimes($data['start_time'] ?? null, $data['end_time'] ?? null);
        if ($hours !== null) {
            $data['hours_worked'] = $hours;
        }

        return $data;
    }

    private function internLogbookReportData(): ?array
    {
        $currentUser = $this->Authentication->getIdentity();
        if (!$currentUser || !in_array($currentUser->role, ['intern', 'student'], true)) {
            return null;
        }

        $currentUser = $this->DailyLogs->Users->get($currentUser->id, [
            'contain' => ['Companies'],
        ]);

        $dailyLogs = $this->DailyLogs->find()
            ->contain(['Users', 'Companies'])
            ->where(['DailyLogs.user_id' => $currentUser->id])
            ->order(['DailyLogs.log_date' => 'ASC', 'DailyLogs.id' => 'ASC'])
            ->all();

        return [$currentUser, $dailyLogs];
    }

    private function ensureCompanyId(?int $companyId): ?int
    {
        if (!empty($companyId)) {
            return $companyId;
        }

        $unassignedCompany = $this->DailyLogs->Companies->find()
            ->select(['id'])
            ->where(['company_name' => 'Unassigned Company'])
            ->first();
        if ($unassignedCompany) {
            return (int)$unassignedCompany->id;
        }

        $now = \Cake\I18n\FrozenTime::now();
        $company = $this->DailyLogs->Companies->newEntity([
            'company_name' => 'Unassigned Company',
            'company_address' => 'Not assigned',
            'created_at' => $now,
            'modified_at' => $now,
        ]);

        if ($this->DailyLogs->Companies->save($company)) {
            return (int)$company->id;
        }

        return null;
    }

    private function internScopeConditions($currentUser, string $alias = 'Users'): array
    {
        if (!$currentUser) {
            return [$alias . '.id' => 0];
        }

        $conditions = [
            $alias . '.role IN' => ['intern', 'student'],
        ];
        $role = (string)($currentUser->role ?? '');

        if (in_array($role, ['intern', 'student'], true)) {
            $conditions[$alias . '.id'] = (int)$currentUser->id;
        } elseif ($role === 'lecturer') {
            $conditions[$alias . '.assigned_lecturer_id'] = (int)$currentUser->id;
        } elseif ($role === 'supervisor') {
            if (!empty($currentUser->company_id)) {
                $conditions[$alias . '.company_id'] = (int)$currentUser->company_id;
            } else {
                $conditions[$alias . '.assigned_supervisor_id'] = (int)$currentUser->id;
            }
        } elseif ($role !== 'admin') {
            $conditions[$alias . '.id'] = 0;
        }

        return $conditions;
    }

    private function canAccessIntern(int $internId, $currentUser): bool
    {
        if (!$currentUser) {
            return false;
        }

        $role = (string)($currentUser->role ?? '');
        if (in_array($role, ['intern', 'student'], true)) {
            return $internId === (int)$currentUser->id;
        }

        if ($role === 'admin') {
            return true;
        }

        $conditions = array_merge(
            ['Users.id' => $internId],
            $this->internScopeConditions($currentUser, 'Users')
        );

        return (bool)$this->DailyLogs->Users->find()
            ->where($conditions)
            ->first();
    }

    private function reportWeeklySummary(array $dailyLogs): array
    {
        $summary = [];
        foreach ($dailyLogs as $dailyLog) {
            $weekNumber = !empty($dailyLog->week_number) ? (int)$dailyLog->week_number : null;
            if ($weekNumber === null && !empty($dailyLog->log_date) && is_object($dailyLog->log_date) && method_exists($dailyLog->log_date, 'format')) {
                $weekNumber = (int)$dailyLog->log_date->format('W');
            }
            $weekNumber = $weekNumber ?: 0;
            if (!isset($summary[$weekNumber])) {
                $summary[$weekNumber] = 0.0;
            }
            $summary[$weekNumber] += (float)($dailyLog->hours_worked ?? 0);
        }

        ksort($summary, SORT_NUMERIC);
        $maxHours = !empty($summary) ? max($summary) : 0;
        $weeklySummary = [];
        foreach ($summary as $weekNumber => $hours) {
            $weeklySummary[] = [
                'label' => $weekNumber > 0 ? 'Week ' . $weekNumber : 'No Week',
                'hours' => $hours,
                'percent' => $maxHours > 0 ? max(8, round(($hours / $maxHours) * 100, 1)) : 0,
            ];
        }

        return $weeklySummary;
    }

    private function reportSemesterSession($currentUser): string
    {
        $semesterSession = trim((string)($currentUser->semester_session ?? ''));

        return $semesterSession !== '' ? $semesterSession : '-';
    }

    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
public function index()
{
    // Get current logged-in user session data
    $currentUser = $this->Authentication->getIdentity();
    if (!$currentUser) {
        return $this->redirect($this->appUrl('/users/login'));
    }

    // Start a query including the associated User and Company tables
    $query = $this->DailyLogs->find()->contain(['Users', 'Companies']);

    // SEARCH FILTER MODULE (Fulfills assignment requirement!)
    $search = $this->request->getQuery('search');
    if (!empty($search)) {
        $query->where(['DailyLogs.task_description LIKE' => '%' . $search . '%']);
    }

    // ROLE-BASED ACCESS CONTROL (RBAC)
    // If the logged-in user is an intern, restrict them to ONLY see their own logs
    if (in_array($currentUser->role, ['intern', 'student'], true)) {
        $query->where(['DailyLogs.user_id' => $currentUser->id]);
    } elseif (in_array($currentUser->role, ['supervisor', 'lecturer'], true)) {
        $query->where($this->internScopeConditions($currentUser, 'Users'));
    }
    // Supervisors or lecturers will bypass this and see all incoming records for review

    $dailyLogs = $this->paginate($query);
    $this->set(compact('dailyLogs', 'search', 'currentUser'));
}

    /**
     * View method
     *
     * @param string|null $id Daily Log id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $dailyLog = $this->DailyLogs->get($id, [
            'contain' => ['Users', 'Companies'],
        ]);
        $currentUser = $this->Authentication->getIdentity();
        if (!$this->canAccessIntern((int)$dailyLog->user_id, $currentUser)) {
            throw new \Cake\Http\Exception\ForbiddenException('You are not allowed to view this logbook entry.');
        }

        $this->set(compact('dailyLog'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
{
    $dailyLog = $this->DailyLogs->newEmptyEntity();
    $currentUser = $this->Authentication->getIdentity();
    $defaultCompanyId = null;
    if ($currentUser && in_array($currentUser->role, ['intern', 'student'], true)) {
        $profileUser = $this->DailyLogs->Users->get($currentUser->id);
        $defaultCompanyId = !empty($profileUser->company_id) ? (int)$profileUser->company_id : null;
    }
    
    if ($this->request->is('post')) {
        $data = $this->request->getData();
        $data = $this->applyCalculatedHours($data);
        $submittedCompanyId = !empty($data['company_id']) ? (int)$data['company_id'] : $defaultCompanyId;
        $data['company_id'] = $this->ensureCompanyId($submittedCompanyId);
        $data['week_number'] = !empty($data['week_number']) ? (int)$data['week_number'] : 1;
        $now = \Cake\I18n\FrozenTime::now();
        $data['created_at'] = $now;
        $data['modified_at'] = $now;
        $attachmentPath = $this->storeUploadedImage($data['attachment_upload'] ?? null, 'logbook_attachments');
        unset($data['attachment_upload']);
        if ($attachmentPath !== null) {
            $data['attachment_path'] = $attachmentPath;
        }

        $dailyLog = $this->DailyLogs->patchEntity($dailyLog, $data);
        
        // AUTOMATICALLY ASSIGN LOGGED-IN USER ID
        $currentUser = $this->Authentication->getIdentity();
        $dailyLog->user_id = $currentUser->id; 

        // Set default status markers to 'pending' upon submission
        $dailyLog->supervisor_status = 'pending';
        $dailyLog->lecturer_status = 'pending';

        if ($this->DailyLogs->save($dailyLog)) {
            if ($currentUser && in_array($currentUser->role, ['intern', 'student'], true)) {
                $intern = $this->DailyLogs->Users->get($currentUser->id);
                $internName = (string)($intern->name ?? 'An intern');
                foreach (['assigned_supervisor_id', 'assigned_lecturer_id'] as $staffField) {
                    if (!empty($intern->{$staffField})) {
                        $this->createInternStaffNotification(
                            (int)$intern->{$staffField},
                            (int)$intern->id,
                            'New logbook entry',
                            $internName . ' submitted a new logbook entry for review.',
                            '/admin/logbook'
                        );
                    }
                }
            }
            $this->Flash->success(__('Your daily internship log has been submitted successfully.'));
            if ($currentUser && in_array($currentUser->role, ['intern', 'student'], true)) {
                return $this->redirect($this->appUrl('/intern/logbook'));
            }

            return $this->redirect(['action' => 'index']);
        }
        $this->log('Daily log add failed: ' . json_encode($dailyLog->getErrors()), 'error');
        $this->Flash->error(__('Unable to add your log entry. Please check validation errors.'));
    }
    
    // Fetch only the company listing for the dropdown choice
    $companies = $this->DailyLogs->Companies->find('list', ['limit' => 200]);
    $this->set(compact('dailyLog', 'companies', 'defaultCompanyId'));
}

    public function preview()
    {
        $reportData = $this->internLogbookReportData();
        if ($reportData === null) {
            return $this->redirect($this->appUrl('/admin/logbook'));
        }

        [$currentUser, $dailyLogs] = $reportData;
        $dailyLogs = $dailyLogs->toList();
        $companyName = $this->reportCompanyName($dailyLogs, $currentUser);
        $totalHours = $this->reportTotalHours($dailyLogs);
        $weeklySummary = $this->reportWeeklySummary($dailyLogs);
        $semesterSession = $this->reportSemesterSession($currentUser);
        $isPdf = false;

        $this->viewBuilder()->disableAutoLayout();
        $this->set(compact('currentUser', 'dailyLogs', 'companyName', 'totalHours', 'weeklySummary', 'semesterSession', 'isPdf'));

        return $this->render('pdf/report');
    }

    public function report()
    {
        $reportData = $this->internLogbookReportData();
        if ($reportData === null) {
            return $this->redirect($this->appUrl('/admin/logbook'));
        }

        [$currentUser, $dailyLogs] = $reportData;
        $dailyLogs = $dailyLogs->toList();
        $companyName = $this->reportCompanyName($dailyLogs, $currentUser);
        $totalHours = $this->reportTotalHours($dailyLogs);
        $weeklySummary = $this->reportWeeklySummary($dailyLogs);
        $semesterSession = $this->reportSemesterSession($currentUser);
        $isPdf = true;

        $this->viewBuilder()->disableAutoLayout();
        $this->viewBuilder()->setClassName('CakePdf.Pdf');
        $this->viewBuilder()->setOption('pdfConfig', [
            'orientation' => 'portrait',
            'download' => true,
            'filename' => 'UiTM_Logbook_Report_' . $currentUser->id . '_' . date('Ymd_His') . '.pdf',
        ]);
        $this->set(compact('currentUser', 'dailyLogs', 'companyName', 'totalHours', 'weeklySummary', 'semesterSession', 'isPdf'));

        return $this->render('report');
    }

    public function staffReport($internId = null)
    {
        $currentStaff = $this->Authentication->getIdentity();
        if (!$currentStaff || !in_array($currentStaff->role, ['admin', 'supervisor', 'lecturer'], true)) {
            return $this->redirect($this->appUrl('/users/login'));
        }
        $internId = (int)$internId;
        if (!$internId || !$this->canAccessIntern($internId, $currentStaff)) {
            throw new \Cake\Http\Exception\ForbiddenException('You are not allowed to export this intern report.');
        }

        $currentUser = $this->DailyLogs->Users->find()
            ->contain(['Companies'])
            ->where([
                'Users.id' => $internId,
                'Users.role IN' => ['intern', 'student'],
            ])
            ->first();
        if (!$currentUser) {
            throw new \Cake\Http\Exception\NotFoundException('Intern not found.');
        }

        $dailyLogs = $this->DailyLogs->find()
            ->contain(['Users', 'Companies'])
            ->where(['DailyLogs.user_id' => $internId])
            ->order(['DailyLogs.log_date' => 'ASC', 'DailyLogs.id' => 'ASC'])
            ->all()
            ->toList();
        $companyName = $this->reportCompanyName($dailyLogs, $currentUser);
        $totalHours = $this->reportTotalHours($dailyLogs);
        $weeklySummary = $this->reportWeeklySummary($dailyLogs);
        $semesterSession = $this->reportSemesterSession($currentUser);
        $isPdf = true;

        $this->viewBuilder()->disableAutoLayout();
        $this->viewBuilder()->setClassName('CakePdf.Pdf');
        $this->viewBuilder()->setOption('pdfConfig', [
            'orientation' => 'portrait',
            'download' => true,
            'filename' => 'InternLog_Report_' . $currentUser->id . '_' . date('Ymd_His') . '.pdf',
        ]);
        $this->set(compact('currentUser', 'dailyLogs', 'companyName', 'totalHours', 'weeklySummary', 'semesterSession', 'isPdf'));

        return $this->render('report');
    }


    private function staffSummaryReportData(): ?array
    {
        $currentStaff = $this->Authentication->getIdentity();
        if (!$currentStaff || !in_array($currentStaff->role, ['admin', 'supervisor', 'lecturer'], true)) {
            return null;
        }

        $internScope = $this->internScopeConditions($currentStaff, 'Users');
        $interns = $this->DailyLogs->Users->find()
            ->contain(['Companies'])
            ->where($internScope)
            ->order(['Users.name' => 'ASC'])
            ->all()
            ->toList();
        $internIds = array_map(function ($intern): int {
            return (int)$intern->id;
        }, $interns);

        $evaluationsByIntern = [];
        if (!empty($internIds)) {
            foreach ($this->fetchTable('Evaluations')->find()->where(['intern_id IN' => $internIds])->all() as $evaluation) {
                $evaluationsByIntern[(int)$evaluation->intern_id] = $evaluation;
            }
        }

        $dailyLogs = [];
        if (!empty($internIds)) {
            $dailyLogs = $this->DailyLogs->find()
                ->contain(['Users', 'Companies'])
                ->where(['DailyLogs.user_id IN' => $internIds])
                ->order(['DailyLogs.log_date' => 'ASC', 'DailyLogs.id' => 'ASC'])
                ->all()
                ->toList();
        }

        $reports = [];
        foreach ($interns as $intern) {
            $reports[(int)$intern->id] = [
                'id' => (int)$intern->id,
                'name' => (string)($intern->name ?? '-'),
                'email' => (string)($intern->email ?? '-'),
                'student_id' => (string)($intern->student_id ?? '-'),
                'company' => (string)($intern->company->company_name ?? 'Unassigned Company'),
                'semester_session' => $this->reportSemesterSession($intern),
                'entries' => 0,
                'hours' => 0.0,
                'approved' => 0,
                'pending' => 0,
                'revision' => 0,
                'last_submitted' => null,
                'weekly' => [],
                'logs' => [],
                'evaluation' => null,
            ];

            $evaluation = $evaluationsByIntern[(int)$intern->id] ?? null;
            if ($evaluation) {
                $reports[(int)$intern->id]['evaluation'] = [
                    'technical_skills' => (int)$evaluation->technical_skills,
                    'communication' => (int)$evaluation->communication,
                    'punctuality' => (int)$evaluation->punctuality,
                    'teamwork' => (int)$evaluation->teamwork,
                    'problem_solving' => (int)$evaluation->problem_solving,
                    'overall_rating' => (float)$evaluation->overall_rating,
                    'comments' => (string)($evaluation->comments ?? ''),
                    'modified_at' => $evaluation->modified_at ?? $evaluation->created_at ?? null,
                ];
            }
        }

        foreach ($dailyLogs as $dailyLog) {
            $userId = (int)$dailyLog->user_id;
            if (!isset($reports[$userId])) {
                continue;
            }

            $hours = (float)($dailyLog->hours_worked ?? 0);
            $reports[$userId]['entries']++;
            $reports[$userId]['hours'] += $hours;
            $reports[$userId]['logs'][] = $dailyLog;

            if (($dailyLog->supervisor_status ?? '') === 'needs_revision' || ($dailyLog->lecturer_status ?? '') === 'needs_revision') {
                $reports[$userId]['revision']++;
            } elseif (($dailyLog->supervisor_status ?? '') === 'approved' && ($dailyLog->lecturer_status ?? '') === 'approved') {
                $reports[$userId]['approved']++;
            } else {
                $reports[$userId]['pending']++;
            }

            if (!empty($dailyLog->log_date)) {
                $reports[$userId]['last_submitted'] = $dailyLog->log_date;
            }

            $weekNumber = !empty($dailyLog->week_number) ? (int)$dailyLog->week_number : null;
            if ($weekNumber === null && !empty($dailyLog->log_date) && is_object($dailyLog->log_date) && method_exists($dailyLog->log_date, 'format')) {
                $weekNumber = (int)$dailyLog->log_date->format('W');
            }
            $weekNumber = $weekNumber ?: 0;
            if (!isset($reports[$userId]['weekly'][$weekNumber])) {
                $reports[$userId]['weekly'][$weekNumber] = 0.0;
            }
            $reports[$userId]['weekly'][$weekNumber] += $hours;
        }

        foreach ($reports as &$report) {
            ksort($report['weekly'], SORT_NUMERIC);
        }
        unset($report);

        $reports = array_values($reports);
        $totalInterns = count($reports);
        $totalEntries = array_sum(array_column($reports, 'entries'));
        $totalHours = array_sum(array_column($reports, 'hours'));
        $approvedEntries = array_sum(array_column($reports, 'approved'));
        $pendingEntries = array_sum(array_column($reports, 'pending'));
        $revisionEntries = array_sum(array_column($reports, 'revision'));
        $maxInternHours = max(1, max(array_map(function (array $report): float {
            return (float)$report['hours'];
        }, $reports ?: [['hours' => 0]])));
        $maxInternEntries = max(1, max(array_map(function (array $report): int {
            return (int)$report['entries'];
        }, $reports ?: [['entries' => 0]])));

        $weeklyTotals = [];
        foreach ($reports as $report) {
            foreach ($report['weekly'] as $weekNumber => $hours) {
                if (!isset($weeklyTotals[$weekNumber])) {
                    $weeklyTotals[$weekNumber] = 0.0;
                }
                $weeklyTotals[$weekNumber] += (float)$hours;
            }
        }
        ksort($weeklyTotals, SORT_NUMERIC);

        $roleLabel = match ((string)$currentStaff->role) {
            'lecturer' => 'Lecturer',
            'supervisor' => 'Supervisor',
            default => 'Admin',
        };
        $semesterSession = '-';
        foreach ($reports as $report) {
            if (!empty($report['semester_session']) && $report['semester_session'] !== '-') {
                $semesterSession = $report['semester_session'];
                break;
            }
        }

        return compact(
            'currentStaff',
            'roleLabel',
            'reports',
            'totalInterns',
            'totalEntries',
            'totalHours',
            'approvedEntries',
            'pendingEntries',
            'revisionEntries',
            'maxInternHours',
            'maxInternEntries',
            'weeklyTotals',
            'semesterSession'
        );
    }

    public function staffSummaryPreview()
    {
        $reportData = $this->staffSummaryReportData();
        if ($reportData === null) {
            return $this->redirect($this->appUrl('/users/login'));
        }

        $isPdf = false;
        $this->viewBuilder()->disableAutoLayout();
        $this->set($reportData + compact('isPdf'));

        return $this->render('pdf/staff_summary_report');
    }

    public function staffSummaryReport()
    {
        $reportData = $this->staffSummaryReportData();
        if ($reportData === null) {
            return $this->redirect($this->appUrl('/users/login'));
        }

        $isPdf = true;
        $this->viewBuilder()->disableAutoLayout();
        $this->viewBuilder()->setClassName('CakePdf.Pdf');
        $this->viewBuilder()->setOption('pdfConfig', [
            'orientation' => 'portrait',
            'download' => true,
            'filename' => 'InternLog_Staff_Summary_' . date('Ymd_His') . '.pdf',
        ]);
        $this->set($reportData + compact('isPdf'));

        return $this->render('staff_summary_report');
    }
    public function review($id = null)
    {
        $this->request->allowMethod(['post']);

        $currentUser = $this->Authentication->getIdentity();
        if (!$currentUser || !in_array($currentUser->role, ['admin', 'supervisor', 'lecturer'], true)) {
            return $this->redirect($this->appUrl('/users/login'));
        }

        $dailyLog = $this->DailyLogs->get($id);
        if (!$this->canAccessIntern((int)$dailyLog->user_id, $currentUser)) {
            throw new \Cake\Http\Exception\ForbiddenException('You are not allowed to review this logbook entry.');
        }
        $reviewer = (string)$this->request->getData('reviewer');
        $decision = (string)$this->request->getData('decision');
        $comment = trim((string)$this->request->getData('comment'));

        if (!in_array($reviewer, ['supervisor', 'lecturer'], true)) {
            $this->Flash->error(__('Invalid reviewer type.'));

            return $this->redirect($this->appUrl('/admin/logbook'));
        }
        if ($currentUser->role !== 'admin' && $currentUser->role !== $reviewer) {
            $this->Flash->error(__('You are not allowed to review this column.'));

            return $this->redirect($this->appUrl('/admin/logbook'));
        }
        if (!in_array($decision, ['approved', 'needs_revision'], true)) {
            $this->Flash->error(__('Invalid review decision.'));

            return $this->redirect($this->appUrl('/admin/logbook'));
        }
        if ($decision === 'needs_revision' && $comment === '') {
            $this->Flash->error(__('Revision note is required.'));

            return $this->redirect($this->appUrl('/admin/logbook'));
        }

        $statusField = $reviewer . '_status';
        $commentField = $reviewer . '_comment';
        $dailyLog->{$statusField} = $decision;
        if ($comment !== '') {
            $dailyLog->{$commentField} = $comment;
        } elseif ($decision === 'approved') {
            $dailyLog->{$commentField} = null;
        }
        $dailyLog->modified_at = \Cake\I18n\FrozenTime::now();

        if ($this->DailyLogs->save($dailyLog)) {
            $message = $decision === 'approved' ? __('Logbook entry approved.') : __('Revision requested.');
            $this->Flash->success($message);
            $reviewerLabel = $reviewer === 'supervisor' ? 'supervisor' : 'lecturer';
            $notificationTitle = $decision === 'approved' ? 'Logbook entry approved' : 'Revision requested';
            $taskTitle = trim((string)($dailyLog->task_description ?? 'your logbook entry'));
            $notificationMessage = $decision === 'approved'
                ? 'Your ' . $reviewerLabel . ' approved "' . $taskTitle . '".'
                : 'Your ' . $reviewerLabel . ' requested revision for "' . $taskTitle . '".';
            $this->createNotification(
                (int)$dailyLog->user_id,
                $notificationTitle,
                $notificationMessage,
                '/intern/logbook'
            );
        } else {
            $this->Flash->error(__('Unable to save review. Please try again.'));
        }

        return $this->redirect($this->appUrl('/admin/logbook'));
    }

    private function reportCompanyName(array $dailyLogs, $currentUser = null): string
    {
        if ($currentUser && !empty($currentUser->company->company_name)) {
            return (string)$currentUser->company->company_name;
        }

        foreach ($dailyLogs as $dailyLog) {
            if (!empty($dailyLog->company)) {
                return (string)$dailyLog->company->company_name;
            }
        }

        return '-';
    }

    private function reportTotalHours(array $dailyLogs): float
    {
        return array_reduce($dailyLogs, function (float $carry, $dailyLog): float {
            return $carry + (float)($dailyLog->hours_worked ?? 0);
        }, 0.0);
    }
    /**
     * Edit method
     *
     * @param string|null $id Daily Log id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $dailyLog = $this->DailyLogs->get($id, [
            'contain' => ['Users', 'Companies'],
        ]);
        $currentUser = $this->Authentication->getIdentity();
        if (!$this->canAccessIntern((int)$dailyLog->user_id, $currentUser)) {
            throw new \Cake\Http\Exception\ForbiddenException('You are not allowed to edit this logbook entry.');
        }
        if ($currentUser && in_array($currentUser->role, ['intern', 'student'], true)
            && $dailyLog->supervisor_status === 'approved'
            && $dailyLog->lecturer_status === 'approved'
        ) {
            throw new \Cake\Http\Exception\ForbiddenException('Approved entries cannot be edited.');
        }

        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();
            $data = $this->applyCalculatedHours($data);
            $data['company_id'] = $this->ensureCompanyId(!empty($data['company_id']) ? (int)$data['company_id'] : null);
            $data['week_number'] = !empty($data['week_number']) ? (int)$data['week_number'] : 1;
            $data['modified_at'] = \Cake\I18n\FrozenTime::now();
            $attachmentPath = $this->storeUploadedImage($data['attachment_upload'] ?? null, 'logbook_attachments');
            unset($data['attachment_upload']);
            if ($attachmentPath !== null) {
                $data['attachment_path'] = $attachmentPath;
            }
            if ($currentUser && in_array($currentUser->role, ['intern', 'student'], true)) {
                $data['user_id'] = $currentUser->id;
            }

            $dailyLog = $this->DailyLogs->patchEntity($dailyLog, $data);
            if ($this->DailyLogs->save($dailyLog)) {
                $this->Flash->success(__('The daily log has been saved.'));

                if ($currentUser && in_array($currentUser->role, ['intern', 'student'], true)) {
                    return $this->redirect($this->appUrl('/intern/logbook'));
                }

                return $this->redirect($this->appUrl('/admin/logbook'));
            }
            $this->log('Daily log edit failed: ' . json_encode($dailyLog->getErrors()), 'error');
            $this->Flash->error(__('The daily log could not be saved. Please, try again.'));
        }
        $users = $this->DailyLogs->Users->find('list', [
            'keyField' => 'id',
            'valueField' => 'name',
            'limit' => 200,
        ])
            ->where($this->internScopeConditions($currentUser, 'Users'))
            ->order(['name' => 'ASC'])
            ->all();
        $companies = $this->DailyLogs->Companies->find('list', [
            'keyField' => 'id',
            'valueField' => 'company_name',
            'limit' => 200,
        ])
            ->order(['company_name' => 'ASC'])
            ->all();
        $this->set(compact('dailyLog', 'users', 'companies'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Daily Log id.
     * @return \Cake\Http\Response|null|void Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $dailyLog = $this->DailyLogs->get($id);
        $currentUser = $this->Authentication->getIdentity();
        if (!$this->canAccessIntern((int)$dailyLog->user_id, $currentUser)) {
            throw new \Cake\Http\Exception\ForbiddenException('You are not allowed to delete this logbook entry.');
        }
        if ($currentUser && in_array($currentUser->role, ['intern', 'student'], true)
            && $dailyLog->supervisor_status === 'approved'
            && $dailyLog->lecturer_status === 'approved'
        ) {
            throw new \Cake\Http\Exception\ForbiddenException('Approved entries cannot be deleted.');
        }
        if ($this->DailyLogs->delete($dailyLog)) {
            $this->Flash->success(__('The daily log has been deleted.'));
        } else {
            $this->Flash->error(__('The daily log could not be deleted. Please, try again.'));
        }

        if ($currentUser && in_array($currentUser->role, ['intern', 'student'], true)) {
            return $this->redirect($this->appUrl('/intern/logbook'));
        }

        return $this->redirect($this->appUrl('/admin/logbook'));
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

    
}
