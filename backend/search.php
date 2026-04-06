<?php
/**
 * CloudSeek 网盘资源搜索后端API
 * 功能：处理搜索请求、模糊匹配、去重、分类排序
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: Content-Type');

// 配置文件路径
$dataFile = __DIR__ . '/../data/resources.json';

/**
 * 加载资源数据
 */
function loadResources() {
    global $dataFile;
    if (file_exists($dataFile)) {
        $content = file_get_contents($dataFile);
        return json_decode($content, true) ?: [];
    }
    return [];
}

/**
 * 模糊匹配函数
 * 计算关键词与资源标题的匹配度
 */
function fuzzyMatch($keyword, $title) {
    $keyword = mb_strtolower(trim($keyword), 'UTF-8');
    $title = mb_strtolower(trim($title), 'UTF-8');
    
    if (empty($keyword) || empty($title)) {
        return 0;
    }
    
    // 完全匹配
    if ($keyword === $title) {
        return 100;
    }
    
    // 包含匹配
    if (strpos($title, $keyword) !== false) {
        return 80;
    }
    
    // 分词匹配
    $keywordWords = preg_split('/[\s]+/', $keyword);
    $matchCount = 0;
    foreach ($keywordWords as $word) {
        if (!empty($word) && strpos($title, $word) !== false) {
            $matchCount++;
        }
    }
    
    if ($matchCount > 0) {
        return 50 + ($matchCount / count($keywordWords)) * 30;
    }
    
    // 相似度计算
    $similarity = similar_text($keyword, $title, $percent);
    return $percent;
}

/**
 * 搜索资源
 */
function searchResources($keyword, $category = 'all', $sortBy = 'relevance') {
    $resources = loadResources();
    $results = [];
    
    foreach ($resources as $resource) {
        // 分类过滤
        if ($category !== 'all' && $resource['category'] !== $category) {
            continue;
        }
        
        // 计算匹配度
        $score = fuzzyMatch($keyword, $resource['title']);
        
        // 匹配度阈值
        if ($score >= 30) {
            $resource['match_score'] = $score;
            $results[] = $resource;
        }
    }
    
    // 去重（基于标题和链接）
    $uniqueResults = [];
    $seenTitles = [];
    $seenLinks = [];
    
    foreach ($results as $result) {
        $titleKey = md5($result['title']);
        $linkKey = md5($result['link']);
        
        if (!isset($seenTitles[$titleKey]) && !isset($seenLinks[$linkKey])) {
            $seenTitles[$titleKey] = true;
            $seenLinks[$linkKey] = true;
            $uniqueResults[] = $result;
        }
    }
    
    // 排序
    usort($uniqueResults, function($a, $b) use ($sortBy) {
        switch ($sortBy) {
            case 'date':
                return strtotime($b['date']) - strtotime($a['date']);
            case 'size':
                return $b['size_bytes'] - $a['size_bytes'];
            case 'relevance':
            default:
                return $b['match_score'] - $a['match_score'];
        }
    });
    
    return $uniqueResults;
}

/**
 * 获取所有分类
 */
function getCategories() {
    $resources = loadResources();
    $categories = [];
    
    foreach ($resources as $resource) {
        if (!in_array($resource['category'], $categories)) {
            $categories[] = $resource['category'];
        }
    }
    
    return $categories;
}

// 处理请求
$action = $_GET['action'] ?? 'search';
$keyword = $_GET['keyword'] ?? '';
$category = $_GET['category'] ?? 'all';
$sortBy = $_GET['sort'] ?? 'relevance';

try {
    switch ($action) {
        case 'categories':
            echo json_encode([
                'success' => true,
                'data' => getCategories()
            ], JSON_UNESCAPED_UNICODE);
            break;
            
        case 'search':
        default:
            if (empty($keyword)) {
                echo json_encode([
                    'success' => false,
                    'error' => '请输入搜索关键词'
                ], JSON_UNESCAPED_UNICODE);
                exit;
            }
            
            $results = searchResources($keyword, $category, $sortBy);
            
            echo json_encode([
                'success' => true,
                'keyword' => $keyword,
                'total' => count($results),
                'data' => $results
            ], JSON_UNESCAPED_UNICODE);
            break;
    }
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => '服务器错误: ' . $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
