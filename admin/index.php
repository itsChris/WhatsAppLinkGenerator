<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireLogin();

$page = max(1, intval($_GET['page'] ?? 1));
$search = $_GET['search'] ?? '';
$dateFrom = $_GET['date_from'] ?? '';
$dateTo = $_GET['date_to'] ?? '';

$linksData = getLinks($page, 20, $search, $dateFrom, $dateTo);
$stats = getStats();
$user = getCurrentUser();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - <?= APP_NAME ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900">
    <!-- Sidebar -->
    <div class="fixed inset-y-0 left-0 w-64 bg-black/30 backdrop-blur-xl border-r border-white/10 hidden lg:block">
        <div class="p-6">
            <div class="flex items-center space-x-3 mb-8">
                <div class="w-10 h-10 bg-green-500 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                    </svg>
                </div>
                <span class="text-white font-bold">Admin Panel</span>
            </div>

            <nav class="space-y-2">
                <a href="index.php" class="flex items-center space-x-3 px-4 py-3 bg-white/10 text-white rounded-xl">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                    <span>Dashboard</span>
                </a>
                <a href="users.php" class="flex items-center space-x-3 px-4 py-3 text-white/60 hover:bg-white/10 hover:text-white rounded-xl transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                    <span>Users</span>
                </a>
            </nav>
        </div>

        <div class="absolute bottom-0 left-0 right-0 p-6 border-t border-white/10">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 bg-green-500/20 rounded-full flex items-center justify-center">
                        <span class="text-green-400 text-sm font-bold"><?= strtoupper(substr($user['username'], 0, 1)) ?></span>
                    </div>
                    <span class="text-white/80 text-sm"><?= sanitize($user['username']) ?></span>
                </div>
                <a href="logout.php" class="text-white/40 hover:text-red-400 transition" title="Logout">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                    </svg>
                </a>
            </div>
        </div>
    </div>

    <!-- Mobile Header -->
    <div class="lg:hidden bg-black/30 backdrop-blur-xl border-b border-white/10 p-4">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-8 h-8 bg-green-500 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                    </svg>
                </div>
                <span class="text-white font-bold">Admin</span>
            </div>
            <div class="flex items-center space-x-4">
                <a href="users.php" class="text-white/60 hover:text-white">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                </a>
                <a href="logout.php" class="text-white/60 hover:text-red-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                    </svg>
                </a>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="lg:ml-64 p-4 lg:p-8">
        <!-- Stats Cards -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            <div class="bg-white/10 backdrop-blur-xl rounded-2xl border border-white/20 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-white/60 text-sm">Today</p>
                        <p class="text-3xl font-bold text-white mt-1"><?= number_format($stats['today']) ?></p>
                    </div>
                    <div class="w-12 h-12 bg-blue-500/20 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                </div>
            </div>
            <div class="bg-white/10 backdrop-blur-xl rounded-2xl border border-white/20 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-white/60 text-sm">This Week</p>
                        <p class="text-3xl font-bold text-white mt-1"><?= number_format($stats['week']) ?></p>
                    </div>
                    <div class="w-12 h-12 bg-green-500/20 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                        </svg>
                    </div>
                </div>
            </div>
            <div class="bg-white/10 backdrop-blur-xl rounded-2xl border border-white/20 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-white/60 text-sm">This Month</p>
                        <p class="text-3xl font-bold text-white mt-1"><?= number_format($stats['month']) ?></p>
                    </div>
                    <div class="w-12 h-12 bg-purple-500/20 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                </div>
            </div>
            <div class="bg-white/10 backdrop-blur-xl rounded-2xl border border-white/20 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-white/60 text-sm">All Time</p>
                        <p class="text-3xl font-bold text-white mt-1"><?= number_format($stats['total']) ?></p>
                    </div>
                    <div class="w-12 h-12 bg-orange-500/20 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters & Search -->
        <div class="bg-white/10 backdrop-blur-xl rounded-2xl border border-white/20 p-6 mb-6">
            <form method="GET" class="flex flex-wrap gap-4">
                <div class="flex-1 min-w-[200px]">
                    <input type="text" name="search" value="<?= sanitize($search) ?>"
                        class="w-full bg-white/10 border border-white/20 rounded-xl px-4 py-3 text-white placeholder-white/30 focus:outline-none focus:ring-2 focus:ring-green-500"
                        placeholder="Search phone, message, IP...">
                </div>
                <div>
                    <input type="date" name="date_from" value="<?= sanitize($dateFrom) ?>"
                        class="bg-white/10 border border-white/20 rounded-xl px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-green-500">
                </div>
                <div>
                    <input type="date" name="date_to" value="<?= sanitize($dateTo) ?>"
                        class="bg-white/10 border border-white/20 rounded-xl px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-green-500">
                </div>
                <button type="submit"
                    class="px-6 py-3 bg-green-500 hover:bg-green-600 text-white font-semibold rounded-xl transition">
                    Search
                </button>
                <?php if ($search || $dateFrom || $dateTo): ?>
                    <a href="index.php" class="px-6 py-3 bg-white/10 hover:bg-white/20 text-white font-semibold rounded-xl transition">
                        Clear
                    </a>
                <?php endif; ?>
                <a href="export.php?<?= http_build_query(['search' => $search, 'date_from' => $dateFrom, 'date_to' => $dateTo]) ?>"
                    class="px-6 py-3 bg-blue-500 hover:bg-blue-600 text-white font-semibold rounded-xl transition flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                    </svg>
                    Export CSV
                </a>
            </form>
        </div>

        <!-- Data Table -->
        <div class="bg-white/10 backdrop-blur-xl rounded-2xl border border-white/20 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-white/10">
                            <th class="text-left text-white/60 text-sm font-medium px-6 py-4">Phone</th>
                            <th class="text-left text-white/60 text-sm font-medium px-6 py-4">Message</th>
                            <th class="text-left text-white/60 text-sm font-medium px-6 py-4">IP Address</th>
                            <th class="text-left text-white/60 text-sm font-medium px-6 py-4">User Agent</th>
                            <th class="text-left text-white/60 text-sm font-medium px-6 py-4">Timezone</th>
                            <th class="text-left text-white/60 text-sm font-medium px-6 py-4">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($linksData['data'])): ?>
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-white/40">
                                    No data found
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($linksData['data'] as $link): ?>
                                <tr class="border-b border-white/5 hover:bg-white/5 transition">
                                    <td class="px-6 py-4 text-white font-mono text-sm"><?= sanitize($link['phone']) ?></td>
                                    <td class="px-6 py-4 text-white/80 text-sm max-w-xs truncate" title="<?= sanitize($link['message']) ?>">
                                        <?= sanitize(substr($link['message'], 0, 50)) ?><?= strlen($link['message']) > 50 ? '...' : '' ?>
                                    </td>
                                    <td class="px-6 py-4 text-white/60 text-sm font-mono"><?= sanitize($link['ip_address']) ?></td>
                                    <td class="px-6 py-4 text-white/60 text-xs max-w-xs truncate" title="<?= sanitize($link['user_agent']) ?>">
                                        <?= sanitize(substr($link['user_agent'], 0, 40)) ?>...
                                    </td>
                                    <td class="px-6 py-4 text-white/60 text-sm"><?= sanitize($link['timezone']) ?></td>
                                    <td class="px-6 py-4 text-white/60 text-sm"><?= date('M j, Y H:i', strtotime($link['created_at'])) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <?php if ($linksData['pages'] > 1): ?>
                <div class="px-6 py-4 border-t border-white/10 flex items-center justify-between">
                    <p class="text-white/60 text-sm">
                        Page <?= $linksData['current_page'] ?> of <?= $linksData['pages'] ?> (<?= number_format($linksData['total']) ?> total)
                    </p>
                    <div class="flex gap-2">
                        <?php if ($page > 1): ?>
                            <a href="?<?= http_build_query(array_merge($_GET, ['page' => $page - 1])) ?>"
                                class="px-4 py-2 bg-white/10 hover:bg-white/20 text-white rounded-lg transition">
                                Previous
                            </a>
                        <?php endif; ?>
                        <?php if ($page < $linksData['pages']): ?>
                            <a href="?<?= http_build_query(array_merge($_GET, ['page' => $page + 1])) ?>"
                                class="px-4 py-2 bg-white/10 hover:bg-white/20 text-white rounded-lg transition">
                                Next
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Back to Generator -->
        <div class="mt-6 text-center">
            <a href="../" class="text-white/50 hover:text-white text-sm transition">
                &larr; Back to Generator
            </a>
        </div>
    </div>
</body>
</html>
