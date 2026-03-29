<?php
/**
 * CloudSeek 网盘搜索工具 - 搜索引擎类
 * 实现模糊搜索、结果去重、分类排序等核心功能
 */

class SearchEngine {
    private $db;
    private $stopWords = ['的', '了', '在', '是', '我', '有', '和', '就', '不', '人', '都', '一', '一个', '上', '也', '很', '到', '说', '要', '去', '你', '会', '着', '没有', '看', '好', '自己', '这'];
    
    /**
     * 构造函数
     */
    public function __construct($database) {
        $this->db = $database;
    }
    
    /**
     * 执行搜索
     * @param string $keyword 搜索关键词
     * @return array 搜索结果
     */
    public function search($keyword) {
        // 获取所有资源
        $allResources = $this->db->getAllResources();
        
        // 预处理关键词
        $processedKeyword = $this->preprocessKeyword($keyword);
        
        if (empty($processedKeyword)) {
            return [];
        }
        
        // 执行搜索
        $results = [];
        foreach ($allResources as $resource) {
            $relevance = $this->calculateRelevance($resource, $processedKeyword);
            
            if ($relevance > 0) {
                $resource['relevance'] = $relevance;
                $results[] = $resource;
            }
        }
        
        // 按相关性排序
        usort($results, function($a, $b) {
            return $b['relevance'] - $a['relevance'];
        });
        
        // 去重
        $results = $this->deduplicateResults($results);
        
        // 限制结果数量
        return array_slice($results, 0, MAX_RESULTS);
    }
    
    /**
     * 预处理关键词
     * @param string $keyword 原始关键词
     * @return array 处理后的关键词数组
     */
    private function preprocessKeyword($keyword) {
        // 转换为小写
        $keyword = mb_strtolower($keyword, 'UTF-8');
        
        // 移除特殊字符
        $keyword = preg_replace('/[^\p{L}\p{N}\s]/u', '', $keyword);
        
        // 分割成词语
        $words = preg_split('/\s+/', $keyword, -1, PREG_SPLIT_NO_EMPTY);
        
        // 移除停用词
        $words = array_diff($words, $this->stopWords);
        
        return array_filter($words);
    }
    
    /**
     * 计算资源与关键词的相关性
     * @param array $resource 资源数据
     * @param array $keywords 关键词数组
     * @return int 相关性分数
     */
    private function calculateRelevance($resource, $keywords) {
        $score = 0;
        
        foreach ($keywords as $keyword) {
            // 标题匹配 (权重最高)
            if (stripos($resource['title'], $keyword) !== false) {
                $score += 50;
                
                // 完全匹配加分
                if (strtolower($resource['title']) === $keyword) {
                    $score += 30;
                }
                
                // 开头匹配加分
                if (stripos($resource['title'], $keyword) === 0) {
                    $score += 20;
                }
            }
            
            // 描述匹配 (权重中等)
            if (stripos($resource['description'], $keyword) !== false) {
                $score += 20;
            }
            
            // 模糊匹配 (编辑距离)
            if (function_exists('levenshtein')) {
                $titleDistance = levenshtein($keyword, strtolower($resource['title']));
                if ($titleDistance <= 2) {
                    $score += 10;
                }
            }
        }
        
        return $score;
    }
    
    /**
     * 结果去重
     * @param array $results 搜索结果
     * @return array 去重后的结果
     */
    private function deduplicateResults($results) {
        $seenTitles = [];
        $uniqueResults = [];
        
        foreach ($results as $result) {
            $normalizedTitle = $this->normalizeString($result['title']);
            
            // 检查是否已经存在相似标题
            $isDuplicate = false;
            foreach ($seenTitles as $seenTitle) {
                similar_text($normalizedTitle, $seenTitle, $percent);
                if ($percent > 80) { // 相似度超过80%视为重复
                    $isDuplicate = true;
                    break;
                }
            }
            
            if (!$isDuplicate) {
                $seenTitles[] = $normalizedTitle;
                $uniqueResults[] = $result;
            }
        }
        
        return $uniqueResults;
    }
    
    /**
     * 标准化字符串用于比较
     * @param string $str 输入字符串
     * @return string 标准化后的字符串
     */
    private function normalizeString($str) {
        $str = mb_strtolower($str, 'UTF-8');
        $str = preg_replace('/[^\p{L}\p{N}]/u', '', $str);
        return $str;
    }
    
    /**
     * 分类搜索
     * @param string $keyword 搜索关键词
     * @param string $category 分类
     * @return array 搜索结果
     */
    public function searchByCategory($keyword, $category) {
        $results = $this->search($keyword);
        
        if ($category === 'all') {
            return $results;
        }
        
        return array_filter($results, function($result) use ($category) {
            return $result['type'] === $category;
        });
    }
    
    /**
     * 获取搜索建议
     * @param string $partialKeyword 部分关键词
     * @return array 搜索建议
     */
    public function getSuggestions($partialKeyword) {
        if (strlen($partialKeyword) < 2) {
            return [];
        }
        
        $allResources = $this->db->getAllResources();
        $suggestions = [];
        
        foreach ($allResources as $resource) {
            if (stripos($resource['title'], $partialKeyword) !== false) {
                $suggestions[] = $resource['title'];
            }
        }
        
        return array_unique(array_slice($suggestions, 0, 10));
    }
}
?>