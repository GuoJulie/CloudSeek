<?php
/**
 * 搜索API接口
 * 处理前端搜索请求，返回搜索结果
 */

require_once '../config/config.php';
require_once '../config/functions.php';

header('Content-Type: application/json');

// 获取请求参数
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $query = $_GET['query'] ?? '';
    $type = $_GET['type'] ?? 'all';
    $page = isset($_GET['page']) ?? 1;
    $pageSize = isset($_GET['pageSize']) ?? 20;
    
    if (empty($query)) {
        echo json_encode([
            'success' => false,
            'error' => '搜索关键词不能为空'
        ]);
        exit;
    }
    
    $resources = initDatabase();
    
    $results = fuzzySearch($query, $resources);
    
    $results = deduplicateResources($results);
    
    if ($type !== 'all') {
        $results = array_filter($results, function($resource) use ($type) {
            return $resource['type'] === $type;
        });
    }
    
    $total = count($results);
    
    $start = ($page - 1) * $pageSize;
    $paginatedResults = array_slice($results, $start, $pageSize);
    
    $groupedResults = groupAndSortResources($paginatedResults);
    
    echo json_encode([
        'success' => true,
        'data' => [
            'results' => $groupedResults,
            'total' => $total,
            'page' => $page,
            'pageSize' => $pageSize,
            'totalPages' => ceil($total / $pageSize)
        ]
    ]);
} else {
    echo json_encode([
        'success' => false,
        'error' => '不支持的请求方法'
    ]);
}
?>