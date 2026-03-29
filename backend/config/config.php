<?php
/**
 * 配置文件
 * 定义系统常量和全局配置
 */

// 数据库配置（这里使用SQLite模拟数据
define('DB_PATH', __DIR__ . '/../data/resources.db');

// 搜索配置
define('MAX_RESULTS', 50);  // 最大搜索结果数
define('MIN_MATCH_THRESHOLD', 0.3);  // 模糊匹��配阈值

// 资源类型
$RESOURCE_TYPES = [
    'movie' => '电影',
    'software' => '软件',
    'document' => '文档',
    'book' => '书籍',
    'other' => '其他'
];

// 网盘类型
$CLOUD_TYPES = [
    'baidu' => '百度网盘',
    'aliyun' => '阿里云盘',
    'quark' => '夸克网盘',
    'direct' => '直接下载'
];

// CORS设置
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
?>