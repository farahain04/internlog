<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\DailyLog> $dailyLogs
 */
?>
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-slate-900 dark:text-white tracking-tight">Ringkasan Logbook Harian</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5 font-medium">Sila kemaskini log aktiviti harian anda untuk pengesahan pensyarah.</p>
        </div>
        <div class="flex items-center gap-2.5">
            <?= $this->Html->link(__('<i class="fa-solid fa-plus text-xs mr-2"></i> Tambah Log Baru'), ['action' => 'add'], ['escape' => false, 'class' => 'inline-flex items-center justify-center bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-3.5 rounded-lg shadow-sm text-xs transition-colors']) ?>
            <?= $this->Html->link(__('<i class="fa-solid fa-file-pdf text-xs mr-2"></i> Muat Turun PDF'), ['action' => 'report', '_ext' => 'pdf'], ['escape' => false, 'class' => 'inline-flex items-center justify-center bg-white dark:bg-slate-800 hover:bg-slate-50 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 font-semibold py-2 px-3.5 rounded-lg shadow-sm border border-slate-200 dark:border-slate-700 text-xs transition-colors']) ?>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div class="bg-white dark:bg-[#1e293b] rounded-lg border border-slate-200 dark:border-slate-800 shadow-sm flex items-center p-5 border-l-4 border-l-blue-500">
            <div class="w-10 h-10 rounded-lg bg-blue-50 dark:bg-blue-900/20 text-blue-500 flex items-center justify-center text-base mr-4"><i class="fa-solid fa-clock"></i></div>
            <div>
                <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider">Jumlah Jam Log</p>
                <h3 class="text-xl font-bold text-slate-900 dark:text-white mt-0.5 font-mono">180 Jam</h3>
            </div>
        </div>
        <div class="bg-white dark:bg-[#1e293b] rounded-lg border border-slate-200 dark:border-slate-800 shadow-sm flex items-center p-5 border-l-4 border-l-emerald-500">
            <div class="w-10 h-10 rounded-lg bg-emerald-50 dark:bg-emerald-900/20 text-emerald-500 flex items-center justify-center text-base mr-4"><i class="fa-solid fa-circle-check"></i></div>
            <div>
                <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider">Log Disahkan</p>
                <h3 class="text-xl font-bold text-slate-900 dark:text-white mt-0.5 font-mono">24 Entri</h3>
            </div>
        </div>
        <div class="bg-white dark:bg-[#1e293b] rounded-lg border border-slate-200 dark:border-slate-800 shadow-sm flex items-center p-5 border-l-4 border-l-amber-500">
            <div class="w-10 h-10 rounded-lg bg-amber-50 dark:bg-amber-900/20 text-amber-500 flex items-center justify-center text-base mr-4"><i class="fa-solid fa-hourglass-half"></i></div>
            <div>
                <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider">Menunggu Semakan</p>
                <h3 class="text-xl font-bold text-slate-900 dark:text-white mt-0.5 font-mono">2 Entri</h3>
            </div>
        </div>
    </div>

    <div class="bg-white dark:bg-[#1e293b] p-4 rounded-lg border border-slate-200 dark:border-slate-800 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-3">
        <div class="relative w-full sm:w-72">
            <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-slate-400"><i class="fa-solid fa-magnifying-glass text-xs"></i></span>
            <input type="text" placeholder="Cari deskripsi tugasan..." class="w-full pl-9 pr-4 py-1.5 text-xs bg-slate-50 dark:bg-[#0f172a] border border-slate-200 dark:border-slate-800 rounded-lg focus:outline-none focus:border-indigo-500 transition-colors">
        </div>
        <div class="flex items-center space-x-2 w-full sm:w-auto justify-end">
            <span class="text-xs text-slate-400 font-medium whitespace-nowrap">Susun mengikut:</span>
            <select class="bg-slate-50 dark:bg-[#0f172a] border border-slate-200 dark:border-slate-800 py-1.5 px-3 rounded-lg text-xs font-semibold focus:outline-none text-slate-600 dark:text-slate-300">
                <option>Tarikh Terkini</option>
                <option>Tarikh Terlama</option>
            </select>
        </div>
    </div>

    <div class="bg-white dark:bg-[#1e293b] border border-slate-200 dark:border-slate-800 rounded-lg shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-[#111827]/50 text-slate-400 dark:text-slate-500 text-[10px] font-bold tracking-wider uppercase">
                        <th class="px-5 py-3">Tarikh Tugasan</th>
                        <th class="px-5 py-3">Ringkasan Pelaksanaan Aktiviti</th>
                        <th class="px-5 py-3">Tempoh (Jam)</th>
                        <th class="px-5 py-3 text-center">Status Semakan</th>
                        <th class="px-5 py-3 text-right">Tindakan Kelola</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800 text-xs">
                    <?php foreach ($dailyLogs as $dailyLog): ?>
                    <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/30 transition-colors">
                        <td class="px-5 py-3.5 font-bold text-slate-900 dark:text-white whitespace-nowrap">
                            <i class="fa-regular fa-calendar text-slate-400 mr-2"></i><?= h($dailyLog->log_date ? $dailyLog->log_date->format('Y-m-d') : 'N/A') ?>
                        </td>
                        <td class="px-5 py-3.5 max-w-sm truncate text-slate-600 dark:text-slate-400 font-medium">
                            <?= h($dailyLog->task_description) ?>
                        </td>
                        <td class="px-5 py-3.5 whitespace-nowrap text-slate-600 dark:text-slate-300 font-mono font-semibold">
                            <?= h($dailyLog->hours_worked) ?> .00
                        </td>
                        <td class="px-5 py-3.5 text-center whitespace-nowrap">
                            <span class="inline-flex items-center rounded-full bg-emerald-500/10 px-2.5 py-0.5 text-[10px] font-bold text-emerald-600 dark:text-emerald-400 border border-emerald-500/10 uppercase tracking-wide">
                                Disahkan
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-right whitespace-nowrap font-medium space-x-3 text-slate-400">
                            <?= $this->Html->link(__('Lihat'), ['action' => 'view', $dailyLog->id], ['class' => 'text-indigo-600 dark:text-indigo-400 hover:underline']) ?>
                            <span>|</span>
                            <?= $this->Html->link(__('Kemaskini'), ['action' => 'edit', $dailyLog->id], ['class' => 'text-slate-500 dark:text-slate-400 hover:underline']) ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>