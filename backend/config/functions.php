<?php
/**
 * 通用函数库
 * 包含文本处理和搜索逻辑
 */

require_once 'config.php';

/**
 * 计算文本相似度（使用简单的文本匹配算法
 * @param string $text1 文本1
 * @param string $text2 文本2
 * @return float 相似度分数
 */
function calculateSimilarity($text1, $text2) {
    $text1 = mb_strtolower($text1, 'UTF-8');
    $text2 = mb_strtolower($text2, 'UTF-8');
    
    $words1 = preg_split('/\s+/u', $text1, -1, PREG_SPLIT_NO_EMPTY);
    $words2 = preg_split('/\s+/u', $text2, -1, PREG_SPLIT_NO_EMPTY);
    
    if (empty($words1) || empty($words2)) {
        return 0.0;
    }
    
    $intersection = array_intersect($words1, $words2);
    $union = array_unique(array_merge($words1, $words2));
    
    if (count($union) == 0) {
        return 0.0;
    }
    
    return count($intersection) / count($union);
}

/**
 * 模糊匹配文本
 * @param string $text
 * @param array $resources 资源列表
 * @return array 匹配结果
 */
function fuzzySearch($query, $resources) {
    $results = [];
    
    foreach ($resources as $resource) {
        $title = $resource['title'];
        $description = $resource['description'];
        $keywords = $resource['keywords'] ?? '';
        
        $searchText = $title . ' ' . $description . ' ' . $keywords;
        
        $similarity = calculateSimilarity($query, $searchText);
        
        if ($similarity >= MIN_MATCH_THRESHOLD) {
            $resource['similarity'] = $similarity;
            $results[] = $resource;
        }
    }
    
    usort($results, function($a, $b) {
        if ($a['similarity'] == $b['similarity']) {
            return 0;
        }
        return ($a['similarity'] > $b['similarity']) ? -1 : 1;
    });
    
    return array_slice($results, 0, MAX_RESULTS);
}

/**
 * 去除重复资源
 * @param array $resources 资源列表
 * @return array 去重后的资源列表
 */
function deduplicateResources($resources) {
    $seen = [];
    $unique = [];
    
    foreach ($resources as $resource) {
        $key = $resource['title'] . '|' . $resource['link'];
        if (!isset($seen[$key])) {
            $seen[$key] = true;
            $unique[] = $resource;
        }
    }
    
    return $unique;
}

/**
 * 按类型分组排序
 * @param array $resources 资源列表
 * @return array 分组后的资源
 */
function groupAndSortResources($resources) {
    $groups = [];
    
    foreach ($resources as $resource) {
        $type = $resource['type'] ?? 'other';
        if (!isset($groups[$type])) {
            $groups[$type] = [];
        }
        $groups[$type][] = $resource;
    }
    
    ksort($groups);
    
    return $groups;
}

/**
 * 初始化数据库
 * @return array 资源列表
 */
function initDatabase() {
    global $CLOUD_TYPES, $RESOURCE_TYPES;
    
    $resources = [
        [
            'id' => 1,
            'title' => '复仇者联盟4：终局之战',
            'description' => '漫威超级英雄电影，钢铁侠、美国队长等英雄对抗灭霸',
            'type' => 'movie',
            'cloud_type' => 'baidu',
            'link' => 'https://pan.baidu.com/s/1abc123',
            'keywords' => '漫威 复仇者联盟 钢铁侠 美国队长 灭霸 终局之战',
            'size' => '4.2GB',
            'date' => '2023-01-15'
        ],
        [
            'id' => 2,
            'title' => 'Python编程从入门到实践',
            'description' => 'Python编程入门书籍，适合初学者学习Python语言',
            'type' => 'book',
            'cloud_type' => 'direct',
            'link' => 'https://example.com/python-book.pdf',
            'keywords' => 'Python 编程 入门 实践 书籍',
            'size' => '15MB',
            'date' => '2023-03-20'
        ],
        [
            'id' => 3,
            'title' => 'Visual Studio Code',
            'description' => '微软开发的轻量级代码编辑器，支持多种编程语言',
            'type' => 'software',
            'cloud_type' => 'aliyun',
            'link' => 'https://www.aliyun.com/s/2xyz789',
            'keywords' => 'VS Code 编辑器 微软 开发工具',
            'size' => '89MB',
            'date' => '2023-05-10'
        ],
        [
            'id' => 4,
            'title' => '人工智能基础教程',
            'description' => '人工智能基础知识教程，包含机器学习、深度学习等内容',
            'type' => 'document',
            'cloud_type' => 'quark',
            'link' => 'https://pan.quark.cn/s/3def456',
            'keywords' => 'AI 人工智能 机器学习 深度学习 教程',
            'size' => '2.1GB',
            'date' => '2023-02-28'
        ],
        [
            'id' => 5,
            'title' => '流浪地球2',
            'description' => '国产科幻电影，讲述人类流浪地球的故事',
            'type' => 'movie',
            'cloud_type' => 'baidu',
            'link' => 'https://pan.baidu.com/s/4ghi789',
            'keywords' => '流浪地球 科幻 国产 电影',
            'size' => '3.8GB',
            'date' => '2023-04-05'
        ],
        [
            'id' => 6,
            'title' => 'Java编程思想',
            'description' => 'Java编程经典书籍，深入理解Java语言',
            'type' => 'book',
            'cloud_type' => 'direct',
            'link' => 'https://example.com/java-book.pdf',
            'keywords' => 'Java 编程 思想 书籍',
            'size' => '25MB',
            'date' => '2023-06-15'
        ],
        [
            'id' => 7,
            'title' => 'Photoshop CC',
            'description' => 'Adobe Photoshop图像编辑软件，专业图像处理工具',
            'type' => 'software',
            'cloud_type' => 'baidu',
            'link' => 'https://pan.baidu.com/s/5jkl012',
            'keywords' => 'PS 图像处理 Adobe 工具',
            'size' => '1.2GB',
            'date' => '2023-07-20'
        ],
        [
            'id' => 8,
            'title' => '数据分析实战',
            'description' => '数据分析实战教程，包含数据分析、数据可视化等内容',
            'type' => 'document',
            'cloud_type' => 'aliyun',
            'link' => 'https://www.aliyun.com/s/6mno345',
            'keywords' => '数据分析 数据可视化 实战 教程',
            'size' => '1.8GB',
            'date' => '2023-08-10'
        ],
        [
            'id' => 9,
            'title' => '蜘蛛侠：纵横宇宙',
            'description' => '蜘蛛侠动画电影，多元宇宙的故事',
            'type' => 'movie',
            'cloud_type' => 'quark',
            'link' => 'https://pan.quark.cn/s/7pqr678',
            'keywords' => '蜘蛛侠 动画 多元宇宙',
            'size' => '2.9GB',
            'date' => '2023-09-05'
        ],
        [
            'id' => 10,
            'title' => '机器学习实战',
            'description' => '机器学习实战书籍，包含机器学习算法实践',
            'type' => 'book',
            'cloud_type' => 'direct',
            'link' => 'https://example.com/ml-book.pdf',
            'keywords' => '机器学习 实战 书籍',
            'size' => '30MB',
            'date' => '2023-10-15'
        ],
        [
            'id' => 11,
            'title' => 'Node.js',
            'description' => 'Node.js运行环境，用于运行JavaScript',
            'type' => 'software',
            'cloud_type' => 'baidu',
            'link' => 'https://pan.baidu.com/s/8stu901',
            'keywords' => 'Node.js JavaScript 运行环境',
            'size' => '25MB',
            'date' => '2023-11-20'
        ],
        [
            'id' => 12,
            'title' => 'Web前端开发教程',
            'description' => 'Web前端开发教程，包含HTML、CSS、JavaScript等内容',
            'type' => 'document',
            'cloud_type' => 'aliyun',
            'link' => 'https://www.aliyun.com/s/9vwx234',
            'keywords' => 'Web前端 HTML CSS JavaScript',
            'size' => '1.5GB',
            'date' => '2023-12-10'
        ],
        [
            'id' => 13,
            'title' => '阿凡达：水之道',
            'description' => '阿凡达续集，潘多拉星球的故事',
            'type' => 'movie',
            'cloud_type' => 'baidu',
            'link' => 'https://pan.baidu.com/s/0yzab12',
            'keywords' => '阿凡达 潘多拉 续集',
            'size' => '4.5GB',
            'date' => '2023-01-25'
        ],
        [
            'id' => 14,
            'title' => '深度学习入门',
            'description' => '深度学习入门书籍，适合初学者',
            'type' => 'book',
            'cloud_type' => 'direct',
            'link' => 'https://example.com/dl-book.pdf',
            'keywords' => '深度学习 入门 书籍',
            'size' => '20MB',
            'date' => '2023-03-15'
        ],
        [
            'id' => 15,
            'title' => 'Git',
            'description' => 'Git版本控制工具，用于代码管理',
            'type' => 'software',
            'cloud_type' => 'quark',
            'link' => 'https://pan.quark.cn/s/1cdef34',
            'keywords' => 'Git 版本控制 代码管理',
            'size' => '45MB',
            'date' => '2023-05-20'
        ],
        [
            'id' => 16,
            'title' => '数据库原理与应用',
            'description' => '数据库原理与应用教程，包含SQL、MySQL等内容',
            'type' => 'document',
            'cloud_type' => 'baidu',
            'link' => 'https://pan.baidu.com/s/2efgh56',
            'keywords' => '数据库 SQL MySQL',
            'size' => '1.2GB',
            'date' => '2023-07-10'
        ],
        [
            'id' => 17,
            'title' => '速度与激情10',
            'description' => '速度与激情系列电影，赛车与动作',
            'type' => 'movie',
            'cloud_type' => 'aliyun',
            'link' => 'https://www.aliyun.com/s/3ghij78',
            'keywords' => '速度与激情 赛车 动作',
            'size' => '3.2GB',
            'date' => '2023-09-05'
        ],
        [
            'id' => 18,
            'title' => 'C++ Primer Plus',
            'description' => 'C++编程入门书籍，C++语言学习',
            'type' => 'book',
            'cloud_type' => 'direct',
            'link' => 'https://example.com/cpp-book.pdf',
            'keywords' => 'C++ 编程 入门 书籍',
            'size' => '18MB',
            'date' => '2023-11-15'
        ],
        [
            'id' => 19,
            'title' => 'Docker',
            'description' => 'Docker容器化工具，用于应用部署',
            'type' => 'software',
            'cloud_type' => 'baidu',
            'link' => 'https://pan.baidu.com/s/4hijk90',
            'keywords' => 'Docker 容器化 部署',
            'size' => '60MB',
            'date' => '2023-12-20'
        ],
        [
            'id' => 20,
            'title' => '云计算基础教程',
            'description' => '云计算基础教程，包含云计算、容器化等内容',
            'type' => 'document',
            'cloud_type' => 'quark',
            'link' => 'https://pan.quark.cn/s/5klmn12',
            'keywords' => '云计算 容器化 基础 教程',
            'size' => '1.0GB',
            'date' => '2023-01-10'
        ]
    ];
    
    return $resources;
}
?>