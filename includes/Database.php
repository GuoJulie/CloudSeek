<?php
/**
 * CloudSeek 网盘搜索工具 - 数据库操作类
 * 处理与数据存储的交互
 */

class Database {
    private $dataFile;
    private $resources;
    
    /**
     * 构造函数 - 初始化数据
     */
    public function __construct() {
        $this->dataFile = dirname(__DIR__) . '/data/resources.json';
        $this->loadResources();
    }
    
    /**
     * 加载资源数据
     */
    private function loadResources() {
        if (file_exists($this->dataFile)) {
            $jsonContent = file_get_contents($this->dataFile);
            $this->resources = json_decode($jsonContent, true) ?: [];
        } else {
            // 如果数据文件不存在，创建初始数据
            $this->resources = $this->getInitialData();
            $this->saveResources();
        }
    }
    
    /**
     * 保存资源数据
     */
    private function saveResources() {
        $jsonContent = json_encode($this->resources, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        file_put_contents($this->dataFile, $jsonContent);
    }
    
    /**
     * 获取初始测试数据
     */
    private function getInitialData() {
        return [
            [
                'id' => 1,
                'title' => '流浪地球2 高清完整版',
                'description' => '科幻巨制，刘慈欣原著改编，吴京主演的科幻灾难电影，讲述人类面临太阳危机时的冒险故事。',
                'type' => 'movie',
                'link' => 'https://pan.baidu.com/s/1example1',
                'date' => '2023-05-15',
                'downloads' => 15680,
                'source' => '百度网盘'
            ],
            [
                'id' => 2,
                'title' => 'Python编程从入门到精通PDF',
                'description' => '完整的Python学习教程，包含基础语法、数据分析、Web开发等多个模块的详细讲解。',
                'type' => 'document',
                'link' => 'https://pan.baidu.com/s/1example2',
                'date' => '2023-08-20',
                'downloads' => 8950,
                'source' => '百度网盘'
            ],
            [
                'id' => 3,
                'title' => 'VS Code 最新版安装包',
                'description' => '微软官方开发的免费代码编辑器，支持多种编程语言，内置Git和调试功能。',
                'type' => 'software',
                'link' => 'https://pan.baidu.com/s/1example3',
                'date' => '2023-10-05',
                'downloads' => 23400,
                'source' => '百度网盘'
            ],
            [
                'id' => 4,
                'title' => '周杰伦专辑合集 无损音质',
                'description' => '包含周杰伦所有经典专辑的无损音乐文件，FLAC格式，音质极佳。',
                'type' => 'music',
                'link' => 'https://pan.baidu.com/s/1example4',
                'date' => '2023-07-10',
                'downloads' => 12300,
                'source' => '百度网盘'
            ],
            [
                'id' => 5,
                'title' => '流浪地球1 4K修复版',
                'description' => '2019年科幻电影里程碑作品，讲述人类带着地球逃离太阳系的壮丽故事。',
                'type' => 'movie',
                'link' => 'https://pan.baidu.com/s/1example5',
                'date' => '2023-03-25',
                'downloads' => 18900,
                'source' => '百度网盘'
            ],
            [
                'id' => 6,
                'title' => 'Web前端开发全套教程',
                'description' => '包含HTML、CSS、JavaScript、React、Vue等前端技术的完整学习视频和资料。',
                'type' => 'document',
                'link' => 'https://pan.baidu.com/s/1example6',
                'date' => '2023-09-15',
                'downloads' => 6780,
                'source' => '百度网盘'
            ],
            [
                'id' => 7,
                'title' => 'Node.js 开发工具包',
                'description' => '包含Node.js运行环境、npm包管理器以及常用开发工具的完整安装包。',
                'type' => 'software',
                'link' => 'https://pan.baidu.com/s/1example7',
                'date' => '2023-11-01',
                'downloads' => 9870,
                'source' => '百度网盘'
            ],
            [
                'id' => 8,
                'title' => '经典电影合集 100部',
                'description' => '精选中外经典电影100部，涵盖不同年代和类型，高清画质。',
                'type' => 'movie',
                'link' => 'https://pan.baidu.com/s/1example8',
                'date' => '2023-06-30',
                'downloads' => 25600,
                'source' => '百度网盘'
            ],
            [
                'id' => 9,
                'title' => '机器学习实战教程',
                'description' => '深入浅出讲解机器学习算法，包含Python代码实现和案例分析。',
                'type' => 'document',
                'link' => 'https://pan.baidu.com/s/1example9',
                'date' => '2023-10-20',
                'downloads' => 4560,
                'source' => '百度网盘'
            ],
            [
                'id' => 10,
                'title' => 'Adobe Photoshop 2023',
                'description' => '专业图像处理软件，支持图层、滤镜、智能对象等高级功能。',
                'type' => 'software',
                'link' => 'https://pan.baidu.com/s/1example10',
                'date' => '2023-12-01',
                'downloads' => 19800,
                'source' => '百度网盘'
            ],
            [
                'id' => 11,
                'title' => '轻音乐合集 500首',
                'description' => '精选放松心情的轻音乐，适合工作、学习时聆听。',
                'type' => 'music',
                'link' => 'https://pan.baidu.com/s/1example11',
                'date' => '2023-08-05',
                'downloads' => 11200,
                'source' => '百度网盘'
            ],
            [
                'id' => 12,
                'title' => 'Python数据分析实战',
                'description' => '详细讲解Pandas、NumPy、Matplotlib等数据分析库的使用。',
                'type' => 'document',
                'link' => 'https://pan.baidu.com/s/1example12',
                'date' => '2023-11-15',
                'downloads' => 7890,
                'source' => '百度网盘'
            ]
        ];
    }
    
    /**
     * 获取所有资源
     */
    public function getAllResources() {
        return $this->resources;
    }
    
    /**
     * 添加新资源
     */
    public function addResource($resource) {
        $resource['id'] = max(array_column($this->resources, 'id')) + 1;
        $this->resources[] = $resource;
        $this->saveResources();
        return $resource['id'];
    }
    
    /**
     * 根据ID获取资源
     */
    public function getResourceById($id) {
        foreach ($this->resources as $resource) {
            if ($resource['id'] == $id) {
                return $resource;
            }
        }
        return null;
    }
}
?>