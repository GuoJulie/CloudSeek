<?php
/**
 * CloudSeek 网盘搜索工具 - 配置文件
 * 包含数据库配置、搜索参数等设置
 */

// 数据库配置
define('DB_HOST', 'localhost');
define('DB_NAME', 'cloudseek');
define('DB_USER', 'root');
define('DB_PASS', '');

// 搜索配置
define('MAX_RESULTS', 50);       // 最大返回结果数
define('MIN_KEYWORD_LENGTH', 2); // 关键词最小长度
define('FUZZY_SEARCH_ENABLED', true); // 是否启用模糊搜索

// 资源类型
$resourceTypes = [
    'movie' => '电影',
    'software' => '软件',
    'document' => '文档',
    'music' => '音乐',
    'other' => '其他'
];

// 时间配置
date_default_timezone_set('Asia/Shanghai');
?>