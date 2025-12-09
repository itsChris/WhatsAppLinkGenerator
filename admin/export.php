<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireLogin();

$search = $_GET['search'] ?? '';
$dateFrom = $_GET['date_from'] ?? '';
$dateTo = $_GET['date_to'] ?? '';

$links = getAllLinksForExport($search, $dateFrom, $dateTo);

$filename = 'whatsapp_links_' . date('Y-m-d_His') . '.csv';

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');

$output = fopen('php://output', 'w');

fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

fputcsv($output, [
    'ID',
    'Phone',
    'Message',
    'Full Link',
    'IP Address',
    'User Agent',
    'Referer',
    'Accept Language',
    'Screen Resolution',
    'Timezone',
    'Created At'
]);

foreach ($links as $link) {
    fputcsv($output, [
        $link['id'],
        $link['phone'],
        $link['message'],
        $link['full_link'],
        $link['ip_address'],
        $link['user_agent'],
        $link['referer'],
        $link['accept_language'],
        $link['screen_resolution'],
        $link['timezone'],
        $link['created_at']
    ]);
}

fclose($output);
exit;
