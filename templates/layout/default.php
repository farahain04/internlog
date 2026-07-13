<?php
/**
 * @var \App\View\AppView $this
 */
$currentUser = $this->getRequest()->getAttribute('identity');
$currentController = $this->getRequest()->getParam('controller');
$currentAction = $this->getRequest()->getParam('action');
?>
<!DOCTYPE html>
<html lang="en" class="light">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $this->fetch('title') ?> - InternLog</title>
    <?= $this->Html->meta('icon') ?>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] }
                }
            }
        }
        if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('light');
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#f3f4f6] dark:bg-[#0f172a] text-slate-900 dark:text-slate-100 min-h-screen flex transition-colors duration-200">

    <?php if ($currentUser): ?>
        <aside class="w-64 bg-[#111827] text-slate-300 flex flex-col fixed h-full z-20 border-r border-slate-800">
            <div class="h-16 px-6 flex items-center space-x-3 bg-[#1f2937] border-b border-slate-800">
                <i class="fa-solid fa-graduation-cap text-indigo-500 text-xl"></i>
                <span class="font-bold text-sm tracking-wider text-white uppercase">InternLog</span>
            </div>
            
            <nav class="flex-1 px-3 py-4 space-y-1">
                <?php 
                $isDashboard = ($currentController === 'DailyLogs' && $currentAction === 'index');
                $isCompanies = ($currentController === 'Companies');
                $isProfile = ($currentController === 'Users' && $currentAction === 'view');
                ?>

                <?= $this->Html->link(
                    __('<i class="fa-solid fa-chart-pie text-sm w-5"></i><span>Dashboard</span>'), 
                    ['controller' => 'DailyLogs', 'action' => 'index'], 
                    ['escape' => false, 'class' => 'flex items-center space-x-3 px-4 py-2.5 text-xs font-semibold rounded-lg transition-all ' . ($isDashboard ? 'bg-[#1f2937] text-white border-l-4 border-indigo-500 pl-3' : 'text-slate-400 hover:bg-[#1f2937] hover:text-white')]
                ) ?>

                <?= $this->Html->link(
                    __('<i class="fa-solid fa-building text-sm w-5"></i><span>Companies</span>'), 
                    ['controller' => 'Companies', 'action' => 'index'], 
                    ['escape' => false, 'class' => 'flex items-center space-x-3 px-4 py-2.5 text-xs font-semibold rounded-lg transition-all ' . ($isCompanies ? 'bg-[#1f2937] text-white border-l-4 border-indigo-500 pl-3' : 'text-slate-400 hover:bg-[#1f2937] hover:text-white')]
                ) ?>

                <?= $this->Html->link(
                    __('<i class="fa-solid fa-user text-sm w-5"></i><span>My Profile</span>'), 
                    ['controller' => 'Users', 'action' => 'view', $currentUser->id], 
                    ['escape' => false, 'class' => 'flex items-center space-x-3 px-4 py-2.5 text-xs font-semibold rounded-lg transition-all ' . ($isProfile ? 'bg-[#1f2937] text-white border-l-4 border-indigo-500 pl-3' : 'text-slate-400 hover:bg-[#1f2937] hover:text-white')]
                ) ?>
            </nav>

            <div class="p-4 border-t border-slate-800 bg-[#1f2937]/50 flex items-center justify-between">
                <div class="flex items-center space-x-2 truncate">
                    <div class="w-7 h-7 rounded-full bg-indigo-600 flex items-center justify-center text-white font-bold text-xs uppercase">
                        <?= substr($currentUser->email, 0, 1) ?>
                    </div>
                    <span class="text-xs font-medium text-slate-300 truncate max-w-[120px]"><?= h($currentUser->email) ?></span>
                </div>
                <?= $this->Html->link(__('<i class="fa-solid fa-arrow-right-from-bracket text-slate-400 hover:text-red-400 text-xs"></i>'), ['controller' => 'Users', 'action' => 'logout'], ['escape' => false, 'title' => 'Sign Out']) ?>
            </div>
        </aside>
    <?php endif; ?>

    <div class="flex-1 flex flex-col <?= $currentUser ? 'pl-64' : '' ?>">
        
        <header class="h-16 bg-white dark:bg-[#1e293b] shadow-sm border-b border-slate-200 dark:border-slate-800 px-8 flex items-center justify-between sticky top-0 z-10">
            <div class="text-xs font-bold text-slate-400 uppercase tracking-wider">
                Sistem Pengurusan Latihan Industri
            </div>

            <div class="flex items-center space-x-4">
                <button onclick="toggleDarkMode()" class="w-8 h-8 rounded-lg text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center justify-center transition-all focus:outline-none border border-transparent hover:border-slate-200 dark:hover:border-slate-700">
                    <i id="theme-icon" class="fa-solid fa-moon text-sm dark:hidden"></i>
                    <i class="fa-solid fa-sun text-sm hidden dark:block text-amber-400"></i>
                </button>
                <div class="h-4 w-[1px] bg-slate-200 dark:bg-slate-700"></div>
                <span class="text-xs font-semibold bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 px-2.5 py-1 rounded-md border border-indigo-100 dark:border-indigo-900/50">
                    Pelajar Tarikh Aktif
                </span>
            </div>
        </header>

        <main class="flex-1 p-6 lg:p-8">
            <div class="max-w-7xl mx-auto">
                <?= $this->Flash->render() ?>
                <?= $this->fetch('content') ?>
            </div>
        </main>
    </div>

    <script>
        function toggleDarkMode() {
            const html = document.documentElement;
            if (html.classList.contains('dark')) {
                html.classList.remove('dark');
                localStorage.setItem('theme', 'light');
            } else {
                html.classList.add('dark');
                localStorage.setItem('theme', 'dark');
            }
        }
    </script>
</body>
</html>
