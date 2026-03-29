<?php
/**
 * CloudSeek 网盘搜索工具 - 搜索API
 * 功能: 处理搜索请求，执行模糊搜索，返回格式化的搜索结果
 * 作者: CloudSeek团队
 * 日期: 2024
 */

// 允许跨域请求
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json; charset=utf-8');

// 引入数据存储和核心功能
require_once '../includes/config.php';
require_once '../includes/Database.php';
require_once '../includes/SearchEngine.php';

// 处理请求
try {
    // 检查请求方法
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        throw new Exception('只支持GET请求');
    }
    
    // 获取搜索关键词
    $keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';
    
    if (empty($keyword)) {
        throw new Exception('搜索关键词不能为空');
    }
    
    // 初始化搜索引擎
    $db = new Database();
    $searchEngine = new SearchEngine($db);
    
    // 执行搜索
    $results = $searchEngine->search($keyword);
    
    // 返回结果
    echo json_encode([
        'success' => true,
        'message' => '搜索完成',
        'count' => count($results),
        'results' => $results
    ]);
    
} catch (Exception $e) {
    // 返回错误信息
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>