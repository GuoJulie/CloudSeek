<?php
/**
 * CloudSeek 后端搜索处理
 * 处理前端发送的搜索请求，实现搜索逻辑，并返回搜索结果
 */

// 设置响应头
header('Content-Type: application/json; charset=utf-8');

// 模拟资源数据库
$resources = [
    [
        'id' => 1,
        'title' => '复仇者联盟4：终局之战',
        'description' => '漫威电影宇宙的史诗级结局，复仇者们为了宇宙的命运而战',
        'url' => 'https://pan.baidu.com/s/1234567890',
        'source' => '百度网盘',
        'category' => 'movie'
    ],
    [
        'id' => 2,
        'title' => 'Microsoft Office 2021 专业版',
        'description' => '最新版办公软件套件，包含Word、Excel、PowerPoint等',
        'url' => 'https://pan.baidu.com/s/0987654321',
        'source' => '百度网盘',
        'category' => 'software'
    ],
    [
        'id' => 3,
        'title' => 'Python编程从入门到精通',
        'description' => 'Python编程语言的全面教程，适合初学者和进阶开发者',
        'url' => 'https://pan.baidu.com/s/abcdefghij',
        'source' => '百度网盘',
        'category' => 'document'
    ],
    [
        'id' => 4,
        'title' => '复仇者联盟3：无限战争',
        'description' => '复仇者们与灭霸的首次正面交锋',
        'url' => 'https://pan.baidu.com/s/klmnopqrst',
        'source' => '百度网盘',
        'category' => 'movie'
    ],
    [
        'id' => 5,
        'title' => 'Adobe Photoshop 2023',
        'description' => '专业图像处理软件，广泛用于设计和创意工作',
        'url' => 'https://pan.baidu.com/s/uvwxyz1234',
        'source' => '百度网盘',
        'category' => 'software'
    ],
    [
        'id' => 6,
        'title' => '数据分析入门与实践',
        'description' => '数据分析的基本概念和实践方法，包含案例分析',
        'url' => 'https://pan.baidu.com/s/567890abcd',
        'source' => '百度网盘',
        'category' => 'document'
    ],
    [
        'id' => 7,
        'title' => '流浪地球2',
        'description' => '中国科幻电影的里程碑之作，讲述人类在太阳危机面前的挣扎',
        'url' => 'https://pan.baidu.com/s/efghijklmn',
        'source' => '百度网盘',
        'category' => 'movie'
    ],
    [
        'id' => 8,
        'title' => 'Visual Studio Code 最新版',
        'description' => '轻量级代码编辑器，支持多种编程语言',
        'url' => 'https://pan.baidu.com/s/opqrstuvwx',
        'source' => '百度网盘',
        'category' => 'software'
    ],
    [
        'id' => 9,
        'title' => '机器学习实战',
        'description' => '机器学习算法的实践指南，包含Python代码实现',
        'url' => 'https://pan.baidu.com/s/yz12345678',
        'source' => '百度网盘',
        'category' => 'document'
    ],
    [
        'id' => 10,
        'title' => '云盘搜索工具使用教程',
        'description' => '详细介绍如何使用各种云盘搜索工具，提高资源获取效率',
        'url' => 'https://pan.baidu.com/s/90abcdefgh',
        'source' => '百度网盘',
        'category' => 'other'
    ],
    // 新增资源
    [
        'id' => 11,
        'title' => '法语零基础入门教程',
        'description' => '适合零基础学习者的法语入门教程，包含发音、语法和基础对话',
        'url' => 'https://pan.baidu.com/s/french123',
        'source' => '百度网盘',
        'category' => 'document'
    ],
    [
        'id' => 12,
        'title' => '法语中级听力训练',
        'description' => '提高法语听力水平的专业训练材料，包含各种场景的对话和听力练习',
        'url' => 'https://pan.baidu.com/s/french456',
        'source' => '百度网盘',
        'category' => 'document'
    ],
    [
        'id' => 13,
        'title' => '成龙电影合集',
        'description' => '成龙经典电影合集，包含警察故事、醉拳等代表作',
        'url' => 'https://pan.baidu.com/s/jackie123',
        'source' => '百度网盘',
        'category' => 'movie'
    ],
    [
        'id' => 14,
        'title' => '警察故事3超级警察',
        'description' => '成龙经典动作电影，讲述警察陈家驹的冒险故事',
        'url' => 'https://pan.baidu.com/s/police123',
        'source' => '百度网盘',
        'category' => 'movie'
    ],
    [
        'id' => 15,
        'title' => '法语商务会话',
        'description' => '商务场景下的法语会话教程，适合职场人士学习',
        'url' => 'https://pan.baidu.com/s/businessfrench',
        'source' => '百度网盘',
        'category' => 'document'
    ],
    [
        'id' => 16,
        'title' => '服务器运维教程',
        'description' => '服务器运维的全面教程，包含Linux系统管理、网络配置等内容',
        'url' => 'https://pan.baidu.com/s/server123',
        'source' => '百度网盘',
        'category' => 'document'
    ],
    [
        'id' => 17,
        'title' => 'Python数据分析教程',
        'description' => '使用Python进行数据分析的实战教程，包含pandas、numpy等库的使用',
        'url' => 'https://pan.baidu.com/s/pythondata',
        'source' => '百度网盘',
        'category' => 'document'
    ]
];

// 处理搜索请求
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 获取搜索关键词
    $data = json_decode(file_get_contents('php://input'), true);
    $keyword = isset($data['keyword']) ? $data['keyword'] : '';
    
    if (empty($keyword)) {
        echo json_encode([
            'success' => false,
            'message' => '请输入搜索关键词'
        ]);
        exit;
    }
    
    // 执行搜索
    $results = searchResources($keyword, $resources);
    
    // 返回搜索结果
    echo json_encode([
        'success' => true,
        'results' => $results
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => '无效的请求方法'
    ]);
}

/**
 * 搜索资源
 * @param string $keyword 搜索关键词
 * @param array $resources 资源数据库
 * @return array 搜索结果
 */
function searchResources($keyword, $resources) {
    $results = [];
    
    // 遍历资源数据库
    foreach ($resources as $resource) {
        // 检查关键词是否匹配
        if (containsKeyword($resource, $keyword)) {
            $results[] = $resource;
        }
    }
    
    // 去重
    $results = deduplicateResults($results);
    
    // 排序（根据匹配度）
    $results = sortResults($results, $keyword);
    
    return $results;
}

/**
 * 检查资源是否包含关键词
 * @param array $resource 资源信息
 * @param string $keyword 搜索关键词
 * @return bool 是否匹配
 */
function containsKeyword($resource, $keyword) {
    // 检查标题、描述是否包含关键词
    $title = strtolower($resource['title']);
    $description = strtolower($resource['description']);
    $keyword = strtolower($keyword);
    
    // 简单的模糊匹配
    if (strpos($title, $keyword) !== false || strpos($description, $keyword) !== false) {
        return true;
    }
    
    // 多关键词匹配：确保所有关键词都能被匹配到
    $keywordParts = explode(' ', $keyword);
    $matchedParts = 0;
    $totalParts = count($keywordParts);
    
    foreach ($keywordParts as $part) {
        if (strlen($part) > 1) {
            if (strpos($title, $part) !== false || strpos($description, $part) !== false) {
                $matchedParts++;
            }
        }
    }
    
    // 如果匹配了大部分关键词，则认为匹配成功
    if ($totalParts > 0 && $matchedParts / $totalParts >= 0.7) {
        return true;
    }
    
    // 相似度匹配
    if (calculateSimilarity($title, $keyword) > 0.5 || calculateSimilarity($description, $keyword) > 0.3) {
        return true;
    }
    
    // 语义相似度匹配
    if (calculateSemanticSimilarity($title, $keyword) > 0.6 || calculateSemanticSimilarity($description, $keyword) > 0.4) {
        return true;
    }
    
    return false;
}

/**
 * 计算两个字符串的相似度
 * @param string $str1 字符串1
 * @param string $str2 字符串2
 * @return float 相似度（0-1）
 */
function calculateSimilarity($str1, $str2) {
    $length1 = strlen($str1);
    $length2 = strlen($str2);
    $maxLength = max($length1, $length2);
    
    if ($maxLength == 0) {
        return 1.0;
    }
    
    // 计算编辑距离
    $distance = levenshtein($str1, $str2);
    
    // 转换为相似度
    return 1 - ($distance / $maxLength);
}

/**
 * 简单的词向量模型
 * 为常见词汇预定义向量
 */
function getWordVector($word) {
    // 简单的词向量映射
    $wordVectors = [
        '法语' => [0.9, 0.1, 0.1, 0.1, 0.1],
        '教程' => [0.1, 0.9, 0.1, 0.1, 0.1],
        '电影' => [0.1, 0.1, 0.9, 0.1, 0.1],
        '成龙' => [0.1, 0.1, 0.9, 0.1, 0.1],
        '软件' => [0.1, 0.1, 0.1, 0.9, 0.1],
        '编程' => [0.1, 0.1, 0.1, 0.9, 0.1],
        '数据分析' => [0.1, 0.1, 0.1, 0.9, 0.1],
        '服务器' => [0.1, 0.1, 0.1, 0.9, 0.1],
        '运维' => [0.1, 0.1, 0.1, 0.9, 0.1],
        'Python' => [0.1, 0.1, 0.1, 0.9, 0.1],
    ];
    
    return isset($wordVectors[$word]) ? $wordVectors[$word] : [0.2, 0.2, 0.2, 0.2, 0.2];
}

/**
 * 计算两个文本的语义相似度
 * @param string $text1 文本1
 * @param string $text2 文本2
 * @return float 语义相似度（0-1）
 */
function calculateSemanticSimilarity($text1, $text2) {
    // 简单分词
    $words1 = explode(' ', strtolower($text1));
    $words2 = explode(' ', strtolower($text2));
    
    // 计算词向量平均值
    $vector1 = [0, 0, 0, 0, 0];
    foreach ($words1 as $word) {
        $wordVector = getWordVector($word);
        for ($i = 0; $i < 5; $i++) {
            $vector1[$i] += $wordVector[$i];
        }
    }
    if (count($words1) > 0) {
        for ($i = 0; $i < 5; $i++) {
            $vector1[$i] /= count($words1);
        }
    }
    
    $vector2 = [0, 0, 0, 0, 0];
    foreach ($words2 as $word) {
        $wordVector = getWordVector($word);
        for ($i = 0; $i < 5; $i++) {
            $vector2[$i] += $wordVector[$i];
        }
    }
    if (count($words2) > 0) {
        for ($i = 0; $i < 5; $i++) {
            $vector2[$i] /= count($words2);
        }
    }
    
    // 计算余弦相似度
    $dotProduct = 0;
    $magnitude1 = 0;
    $magnitude2 = 0;
    
    for ($i = 0; $i < 5; $i++) {
        $dotProduct += $vector1[$i] * $vector2[$i];
        $magnitude1 += $vector1[$i] * $vector1[$i];
        $magnitude2 += $vector2[$i] * $vector2[$i];
    }
    
    $magnitude1 = sqrt($magnitude1);
    $magnitude2 = sqrt($magnitude2);
    
    if ($magnitude1 == 0 || $magnitude2 == 0) {
        return 0;
    }
    
    return $dotProduct / ($magnitude1 * $magnitude2);
}

/**
 * 去重搜索结果
 * @param array $results 搜索结果
 * @return array 去重后的结果
 */
function deduplicateResults($results) {
    $seen = [];
    $uniqueResults = [];
    
    foreach ($results as $result) {
        // 使用URL作为去重的依据
        $url = $result['url'];
        if (!in_array($url, $seen)) {
            $seen[] = $url;
            $uniqueResults[] = $result;
        }
    }
    
    return $uniqueResults;
}

/**
 * 排序搜索结果
 * @param array $results 搜索结果
 * @param string $keyword 搜索关键词
 * @return array 排序后的结果
 */
function sortResults($results, $keyword) {
    // 根据综合匹配度排序
    usort($results, function($a, $b) use ($keyword) {
        $aScore = getMatchScore($a, $keyword);
        $bScore = getMatchScore($b, $keyword);
        return $bScore - $aScore;
    });
    
    return $results;
}

/**
 * 计算匹配分数
 * @param array $resource 资源信息
 * @param string $keyword 关键词
 * @return int 匹配分数
 */
function getMatchScore($resource, $keyword) {
    $score = 0;
    $title = strtolower($resource['title']);
    $description = strtolower($resource['description']);
    $keyword = strtolower($keyword);
    
    // 完全匹配得高分
    if ($title === $keyword) {
        $score += 100;
    }
    // 开头匹配得中高分
    elseif (strpos($title, $keyword) === 0) {
        $score += 80;
    }
    // 包含关键词得基本分
    elseif (strpos($title, $keyword) !== false) {
        $score += 50;
    }
    // 描述中包含关键词
    if (strpos($description, $keyword) !== false) {
        $score += 30;
    }
    
    // 多关键词匹配加分
    $keywordParts = explode(' ', $keyword);
    $matchedParts = 0;
    $totalParts = count($keywordParts);
    
    foreach ($keywordParts as $part) {
        if (strlen($part) > 1) {
            if (strpos($title, $part) !== false) {
                $score += 20;
                $matchedParts++;
            }
            if (strpos($description, $part) !== false) {
                $score += 10;
                $matchedParts++;
            }
        }
    }
    
    // 关键词匹配率加分
    if ($totalParts > 0) {
        $matchRate = $matchedParts / ($totalParts * 2); // 每个关键词可以在标题和描述中各匹配一次
        $score += $matchRate * 50;
    }
    
    // 相似度加分
    $titleSimilarity = calculateSimilarity($title, $keyword);
    $descriptionSimilarity = calculateSimilarity($description, $keyword);
    $score += ($titleSimilarity * 30) + ($descriptionSimilarity * 10);
    
    // 语义相似度加分
    $titleSemanticSimilarity = calculateSemanticSimilarity($title, $keyword);
    $descriptionSemanticSimilarity = calculateSemanticSimilarity($description, $keyword);
    $score += ($titleSemanticSimilarity * 40) + ($descriptionSemanticSimilarity * 20);
    
    return $score;
}
?>