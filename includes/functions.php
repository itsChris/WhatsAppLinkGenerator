<?php
require_once __DIR__ . '/config.php';

function saveLink($data) {
    $db = getDB();
    $stmt = $db->prepare('
        INSERT INTO links (phone, message, full_link, ip_address, user_agent, referer, accept_language, screen_resolution, timezone, created_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, datetime("now"))
    ');
    return $stmt->execute([
        $data['phone'],
        $data['message'],
        $data['full_link'],
        $data['ip_address'],
        $data['user_agent'],
        $data['referer'],
        $data['accept_language'],
        $data['screen_resolution'],
        $data['timezone']
    ]);
}

function getLinks($page = 1, $perPage = 20, $search = '', $dateFrom = '', $dateTo = '') {
    $db = getDB();
    $offset = ($page - 1) * $perPage;

    $where = [];
    $params = [];

    if ($search) {
        $where[] = '(phone LIKE ? OR message LIKE ? OR ip_address LIKE ?)';
        $searchTerm = "%$search%";
        $params[] = $searchTerm;
        $params[] = $searchTerm;
        $params[] = $searchTerm;
    }

    if ($dateFrom) {
        $where[] = 'created_at >= ?';
        $params[] = $dateFrom . ' 00:00:00';
    }

    if ($dateTo) {
        $where[] = 'created_at <= ?';
        $params[] = $dateTo . ' 23:59:59';
    }

    $whereClause = $where ? 'WHERE ' . implode(' AND ', $where) : '';

    $countStmt = $db->prepare("SELECT COUNT(*) as total FROM links $whereClause");
    $countStmt->execute($params);
    $total = $countStmt->fetch()['total'];

    $params[] = $perPage;
    $params[] = $offset;

    $stmt = $db->prepare("SELECT * FROM links $whereClause ORDER BY created_at DESC LIMIT ? OFFSET ?");
    $stmt->execute($params);
    $links = $stmt->fetchAll();

    return [
        'data' => $links,
        'total' => $total,
        'pages' => ceil($total / $perPage),
        'current_page' => $page
    ];
}

function getStats() {
    $db = getDB();

    $total = $db->query('SELECT COUNT(*) as count FROM links')->fetch()['count'];
    $today = $db->query('SELECT COUNT(*) as count FROM links WHERE date(created_at) = date("now")')->fetch()['count'];
    $week = $db->query('SELECT COUNT(*) as count FROM links WHERE created_at >= datetime("now", "-7 days")')->fetch()['count'];
    $month = $db->query('SELECT COUNT(*) as count FROM links WHERE created_at >= datetime("now", "-30 days")')->fetch()['count'];

    return [
        'total' => $total,
        'today' => $today,
        'week' => $week,
        'month' => $month
    ];
}

function getAllLinksForExport($search = '', $dateFrom = '', $dateTo = '') {
    $db = getDB();

    $where = [];
    $params = [];

    if ($search) {
        $where[] = '(phone LIKE ? OR message LIKE ? OR ip_address LIKE ?)';
        $searchTerm = "%$search%";
        $params[] = $searchTerm;
        $params[] = $searchTerm;
        $params[] = $searchTerm;
    }

    if ($dateFrom) {
        $where[] = 'created_at >= ?';
        $params[] = $dateFrom . ' 00:00:00';
    }

    if ($dateTo) {
        $where[] = 'created_at <= ?';
        $params[] = $dateTo . ' 23:59:59';
    }

    $whereClause = $where ? 'WHERE ' . implode(' AND ', $where) : '';

    $stmt = $db->prepare("SELECT * FROM links $whereClause ORDER BY created_at DESC");
    $stmt->execute($params);
    return $stmt->fetchAll();
}
