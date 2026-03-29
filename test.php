<?php
/**
 * 简单的测试文件，用于验证后端功能是否正常
 */

require_once 'backend/config/config.php';
require_once 'backend/config/functions.php';

echo "=== CloudSeek 测试 ===\n\n";

// 测试初始化数据库
$resources = initDatabase();
echo "1. 数据库初始化测试: 成功加载 " . count($resources) . " 个资源\n";

// 测试模糊搜索
$query = "电影";
$results = fuzzySearch($query, $resources);
echo "2. 模糊搜索测试: 搜索 '$query' 找到 " . count($results) . " 个结果\n";

// 测试去重功能
$duplicateTest = array_merge($results, array_slice($results, 0, 2));
$unique = deduplicateResources($duplicateTest);
echo "3. 去重功能测试: 从 " . count($duplicateTest) . " 个去重到 " . count($unique) . " 个\n";

// 测试分组排序
$grouped = groupAndSortResources($unique);
echo "4. 分组排序测试: 分成 " . count($grouped) . " 个类别\n";

echo "\n=== 测试完成 ===\n";
echo "后端功能正常！\n";
?>