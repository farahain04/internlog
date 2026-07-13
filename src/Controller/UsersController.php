<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Routing\Router;

/**
 * Users Controller
 *
 * @property \App\Model\Table\UsersTable $Users
 * @method \App\Model\Entity\User[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class UsersController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $users = $this->paginate($this->Users);

        $this->set(compact('users'));
    }

    /**
     * View method
     *
     * @param string|null $id User id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $user = $this->Users->get($id, [
            'contain' => ['DailyLogs'],
        ]);

        $this->set(compact('user'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $user = $this->Users->newEmptyEntity();
        if ($this->request->is('post')) {
            $data = $this->request->getData();
            $detectedRole = $this->detectRoleFromEmail((string)($data['email'] ?? ''));
            if ($detectedRole === null) {
                $user->setError('email', ['role' => 'Email format does not match an allowed InternLog account role.']);
                $this->Flash->error(__('Please use a valid UiTM student, UiTM lecturer, company supervisor, or approved admin email.'));
                $this->set(compact('user'));

                return;
            }

            $data['role'] = $detectedRole;
            if ($detectedRole === 'student' && preg_match('/^(\d+)@student\.uitm\.edu\.my$/', strtolower(trim((string)$data['email'])), $matches)) {
                $data['student_id'] = $data['student_id'] ?? $matches[1];
            }
            $data['created_at'] = \Cake\I18n\FrozenTime::now();
            $data['modified_at'] = \Cake\I18n\FrozenTime::now();
            $profilePicture = $this->storeUploadedImage($data['profile_picture_upload'] ?? null, 'profile_pictures');
            unset($data['profile_picture_upload']);
            if ($profilePicture !== null) {
                $data['profile_picture'] = $profilePicture;
            }

            if ((string)($data['password'] ?? '') !== (string)($data['confirm_password'] ?? '')) {
                $user->setError('confirm_password', ['match' => 'Passwords do not match.']);
                $this->Flash->error(__('Passwords do not match.'));
                $this->set(compact('user'));

                return;
            }

            $user = $this->Users->patchEntity($user, $data);
            if ($this->Users->save($user)) {
                $this->Flash->success(__('Account created successfully. Please login with your email and password.'));

                return $this->redirect(['action' => 'login']);
            }

            $errors = $user->getErrors();
            if (isset($errors['email'])) {
                $this->Flash->error(__('This email is already registered. Please use another email or login instead.'));
            } elseif (isset($errors['role'])) {
                $this->Flash->error(__('Please choose a valid account type.'));
            } else {
                $this->Flash->error(__('The user could not be saved. Please check the form and try again.'));
            }
        }
        $this->set(compact('user'));
    }

    private function detectRoleFromEmail(string $email): ?string
    {
        $email = strtolower(trim($email));
        if ($email === 'admin@gmail.com') {
            return 'admin';
        }
        if (preg_match('/^\d+@student\.uitm\.edu\.my$/', $email)) {
            return 'student';
        }
        if (preg_match('/^[a-z0-9._%+\-]+@uitm\.edu\.my$/', $email)) {
            return 'lecturer';
        }
        $domain = substr(strrchr($email, '@') ?: '', 1);
        if ($domain !== '' && !str_ends_with($domain, 'uitm.edu.my') && preg_match('/^[a-z0-9._%+\-]+@[a-z0-9.\-]+\.my$/', $email)) {
            return 'supervisor';
        }

        return null;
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

    /**
     * Edit method
     *
     * @param string|null $id User id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $user = $this->Users->get($id, [
            'contain' => [],
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $user = $this->Users->patchEntity($user, $this->request->getData());
            if ($this->Users->save($user)) {
                $this->Flash->success(__('The user has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The user could not be saved. Please, try again.'));
        }
        $this->set(compact('user'));
    }

    /**
     * Delete method
     *
     * @param string|null $id User id.
     * @return \Cake\Http\Response|null|void Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $user = $this->Users->get($id);
        if ($this->Users->delete($user)) {
            $this->Flash->success(__('The user has been deleted.'));
        } else {
            $this->Flash->error(__('The user could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    // 1. Tell CakePHP which actions do NOT require logging in
public function beforeFilter(\Cake\Event\EventInterface $event)
{
    parent::beforeFilter($event);
    // Allow login and register (add) actions without a session
    $this->Authentication->addUnauthenticatedActions(['login', 'add', 'forgotPassword', 'resetPassword']);
}

// 2. The Login Process
public function login()
{
    $this->request->allowMethod(['get', 'post']);
    $result = $this->Authentication->getResult();
    
    // If the user is successfully authenticated, send them to the right dashboard.
    if ($result && $result->isValid()) {
        $currentUser = $this->Authentication->getIdentity();
        if ($currentUser && in_array($currentUser->role, ['admin', 'supervisor', 'lecturer'], true)) {
            return $this->redirect(['controller' => 'Pages', 'action' => 'adminDashboard']);
        }

        return $this->redirect(['controller' => 'Pages', 'action' => 'internDashboard']);
    }
    
    // If they clicked submit but failed authentication
    if ($this->request->is('post') && !$result->isValid()) {
        $this->Flash->error(__('Invalid email or password. Please try again.'));
    }
}

public function forgotPassword()
{
    $resetLink = null;

    if ($this->request->is('post')) {
        $email = strtolower(trim((string)$this->request->getData('email')));
        $user = $this->Users->find()
            ->where(['LOWER(email)' => $email])
            ->first();

        if ($user) {
            $passwordResetsTable = $this->fetchTable('PasswordResets');
            $now = \Cake\I18n\FrozenTime::now();
            $token = bin2hex(random_bytes(32));

            $passwordResetsTable->updateAll(
                [
                    'used_at' => $now,
                    'modified_at' => $now,
                ],
                [
                    'user_id' => (int)$user->id,
                    'used_at IS' => null,
                ]
            );

            $reset = $passwordResetsTable->newEntity([
                'user_id' => (int)$user->id,
                'email' => (string)$user->email,
                'token' => $token,
                'expires_at' => $now->addHours(1),
                'created_at' => $now,
                'modified_at' => $now,
            ]);

            if ($passwordResetsTable->save($reset)) {
                $resetLink = Router::url(['controller' => 'Users', 'action' => 'resetPassword', $token], true);
            }
        }

        $this->Flash->success(__('If that email exists, a password reset link has been prepared.'));
    }

    $this->set(compact('resetLink'));
}

public function resetPassword($token = null)
{
    $passwordResetsTable = $this->fetchTable('PasswordResets');
    $reset = $passwordResetsTable->find()
        ->contain(['Users'])
        ->where([
            'PasswordResets.token' => (string)$token,
            'PasswordResets.used_at IS' => null,
            'PasswordResets.expires_at >=' => \Cake\I18n\FrozenTime::now(),
        ])
        ->first();

    if (!$reset) {
        $this->Flash->error(__('This password reset link is invalid or expired.'));

        return $this->redirect(['action' => 'forgotPassword']);
    }

    if ($this->request->is(['post', 'put', 'patch'])) {
        $password = (string)$this->request->getData('password');
        $confirmPassword = (string)$this->request->getData('confirm_password');

        if ($password === '' || strlen($password) < 8) {
            $this->Flash->error(__('Password must be at least 8 characters.'));
        } elseif ($password !== $confirmPassword) {
            $this->Flash->error(__('Passwords do not match.'));
        } else {
            $user = $reset->user;
            $user = $this->Users->patchEntity($user, [
                'password' => $password,
                'modified_at' => \Cake\I18n\FrozenTime::now(),
            ]);

            if ($this->Users->save($user)) {
                $reset->used_at = \Cake\I18n\FrozenTime::now();
                $reset->modified_at = \Cake\I18n\FrozenTime::now();
                $passwordResetsTable->save($reset);
                $this->Flash->success(__('Password updated successfully. Please login.'));

                return $this->redirect(['action' => 'login']);
            }

            $this->Flash->error(__('Password could not be updated. Please try again.'));
        }
    }

    $this->set(compact('reset'));
}

public function uploadAvatar()
{
    $this->request->allowMethod(['post']);
    $this->viewBuilder()->setClassName('Json');
    $currentUser = $this->Authentication->getIdentity();
    if (!$currentUser) {
        $this->response = $this->response->withStatus(401);
        $this->set(['success' => false, 'message' => 'Authentication required']);
        $this->viewBuilder()->setOption('serialize', ['success', 'message']);

        return;
    }

    $file = $this->request->getData('file');
    if (!$file || !method_exists($file, 'getError') || $file->getError() !== UPLOAD_ERR_OK) {
        $this->response = $this->response->withStatus(400);
        $this->set(['success' => false, 'message' => 'No image uploaded']);
        $this->viewBuilder()->setOption('serialize', ['success', 'message']);

        return;
    }

    $allowedTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif', 'image/avif', 'application/octet-stream'];
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'avif'];
    $mediaType = strtolower((string)$file->getClientMediaType());
    $extension = strtolower(pathinfo((string)$file->getClientFilename(), PATHINFO_EXTENSION));
    if (!in_array($mediaType, $allowedTypes, true) && !in_array($extension, $allowedExtensions, true)) {
        $this->response = $this->response->withStatus(422);
        $this->set(['success' => false, 'message' => 'Invalid image type: ' . ($mediaType ?: 'unknown')]);
        $this->viewBuilder()->setOption('serialize', ['success', 'message']);

        return;
    }

    if ((int)$file->getSize() > (5 * 1024 * 1024)) {
        $this->response = $this->response->withStatus(422);
        $this->set(['success' => false, 'message' => 'Image must be 5 MB or smaller']);
        $this->viewBuilder()->setOption('serialize', ['success', 'message']);

        return;
    }

    $targetDir = WWW_ROOT . 'uploads' . DS . 'profile_pictures' . DS;
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0775, true);
    }

    $filename = 'avatar_' . (int)$currentUser->id . '_' . time() . '.webp';
    $file->moveTo($targetDir . $filename);
    $avatarPath = 'uploads/profile_pictures/' . $filename;

    $user = $this->Users->get((int)$currentUser->id);
    $user = $this->Users->patchEntity($user, [
        'profile_picture' => $avatarPath,
        'profile_picture_zoom' => 1,
        'profile_picture_x' => 50,
        'profile_picture_y' => 50,
        'modified_at' => \Cake\I18n\FrozenTime::now(),
    ]);

    if (!$this->Users->save($user)) {
        $this->response = $this->response->withStatus(500);
        $this->set(['success' => false, 'message' => 'Unable to save profile picture']);
        $this->viewBuilder()->setOption('serialize', ['success', 'message']);

        return;
    }

    $avatarUrl = $this->request->getAttribute('webroot') . $avatarPath . '?t=' . time();
    $this->set([
        'success' => true,
        'avatar_url' => $avatarUrl,
        'final_size' => (int)$file->getSize(),
    ]);
    $this->viewBuilder()->setOption('serialize', ['success', 'avatar_url', 'final_size']);
}

public function report()
{
    $currentUser = $this->Authentication->getIdentity();
    
    // Query data exactly like your lecturer's query structure
    $query = $this->UserLogs->find()
        ->contain(['Users', 'Companies'])
        ->where(['UserLogs.user_id' => $currentUser->id])
        ->order(['UserLogs.log_date' => 'ASC']);

    $userLogs = $query->all();
    
    $this->set(compact('userLogs', 'currentUser'));
    
    // Explicitly target your lecturer's subfolder layout template structure: templates/UserLogs/pdf/report.php
    $this->render('pdf/report');

    // FORCE AUTO-DOWNLOAD HEADERS
    $response = $this->response;
    $response = $response->withType('application/pdf') // Informs the browser to prepare a PDF container stream
        ->withHeader('Content-Disposition', 'attachment; filename="UiTM_Internship_Report_' . $currentUser->id . '.pdf"')
        ->withHeader('Cache-Control', 'no-cache, no-store, must-revalidate');
        
    return $response;
}

// 3. The Logout Process
public function logout()
{
    $result = $this->Authentication->getResult();
    if ($result && $result->isValid()) {
        $this->Authentication->logout();
        $this->Flash->success(__('You have successfully logged out.'));
        return $this->redirect(['controller' => 'Users', 'action' => 'login']);
    }
}

}
