#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""
CloudSeek - 网盘资源搜索工具Python后端
使用Python内置的HTTP服务器
"""

import json
import re
import math
from http.server import HTTPServer, BaseHTTPRequestHandler
from urllib.parse import urlparse, parse_qs
import os

# 配置
MAX_RESULTS = 50
MIN_MATCH_THRESHOLD = 0.3

# 资源类型
RESOURCE_TYPES = {
    'movie': '电影',
    'software': '软件',
    'document': '文档',
    'book': '书籍',
    'other': '其他'
}

# 网盘类型
CLOUD_TYPES = {
    'baidu': '百度网盘',
    'aliyun': '阿里云盘',
    'quark': '夸克网盘',
    'direct': '直接下载'
}

# 模拟资源数据库
def init_database():
    """初始化数据库，返回资源列表
    resources = [
        {
            'id': 1,
            'title': '复仇者联盟4：终局之战',
            'description': '漫威超级英雄电影，钢铁侠、美国队长等英雄对抗灭霸',
            'type': 'movie',
            'cloud_type': 'baidu',
            'link': 'https://pan.baidu.com/s/1abc123',
            'keywords': '漫威 复仇者联盟 钢铁侠 美国队长 灭霸 终局之战',
            'size': '4.2GB',
            'date': '2023-01-15'
        },
        {
            'id': 2,
            'title': 'Python编程从入门到实践',
            'description': 'Python编程入门书籍，适合初学者学习Python语言',
            'type': 'book',
            'cloud_type': 'direct',
            'link': 'https://example.com/python-book.pdf',
            'keywords': 'Python 编程 入门 实践 书籍',
            'size': '15MB',
            'date': '2023-03-20'
        },
        {
            'id': 3,
            'title': 'Visual Studio Code',
            'description': '微软开发的轻量级代码编辑器，支持多种编程语言',
            'type': 'software',
            'cloud_type': 'aliyun',
            'link': 'https://www.aliyun.com/s/2xyz789',
            'keywords': 'VS Code 编辑器 微软 开发工具',
            'size': '89MB',
            'date': '2023-05-10'
        },
        {
            'id': 4,
            'title': '人工智能基础教程',
            'description': '人工智能基础知识教程，包含机器学习、深度学习等内容',
            'type': 'document',
            'cloud_type': 'quark',
            'link': 'https://pan.quark.cn/s/3def456',
            'keywords': 'AI 人工智能 机器学习 深度学习 教程',
            'size': '2.1GB',
            'date': '2023-02-28'
        },
        {
            'id': 5,
            'title': '流浪地球2',
            'description': '国产科幻电影，讲述人类流浪地球的故事',
            'type': 'movie',
            'cloud_type': 'baidu',
            'link': 'https://pan.baidu.com/s/4ghi789',
            'keywords': '流浪地球 科幻 国产 电影',
            'size': '3.8GB',
            'date': '2023-04-05'
        },
        {
            'id': 6,
            'title': 'Java编程思想',
            'description': 'Java编程经典书籍，深入理解Java语言',
            'type': 'book',
            'cloud_type': 'direct',
            'link': 'https://example.com/java-book.pdf',
            'keywords': 'Java 编程 思想 书籍',
            'size': '25MB',
            'date': '2023-06-15'
        },
        {
            'id': 7,
            'title': 'Photoshop CC',
            'description': 'Adobe Photoshop图像编辑软件，专业图像处理工具',
            'type': 'software',
            'cloud_type': 'baidu',
            'link': 'https://pan.baidu.com/s/5jkl012',
            'keywords': 'PS 图像处理 Adobe 工具',
            'size': '1.2GB',
            'date': '2023-07-20'
        },
        {
            'id': 8,
            'title': '数据分析实战',
            'description': '数据分析实战教程，包含数据分析、数据可视化等内容',
            'type': 'document',
            'cloud_type': 'aliyun',
            'link': 'https://www.aliyun.com/s/6mno345',
            'keywords': '数据分析 数据可视化 实战 教程',
            'size': '1.8GB',
            'date': '2023-08-10'
        },
        {
            'id': 9,
            'title': '蜘蛛侠：纵横宇宙',
            'description': '蜘蛛侠动画电影，多元宇宙的故事',
            'type': 'movie',
            'cloud_type': 'quark',
            'link': 'https://pan.quark.cn/s/7pqr678',
            'keywords': '蜘蛛侠 动画 多元宇宙',
            'size': '2.9GB',
            'date': '2023-09-05'
        },
        {
            'id': 10,
            'title': '机器学习实战',
            'description': '机器学习实战书籍，包含机器学习算法实践',
            'type': 'book',
            'cloud_type': 'direct',
            'link': 'https://example.com/ml-book.pdf',
            'keywords': '机器学习 实战 书籍',
            'size': '30MB',
            'date': '2023-10-15'
        },
        {
            'id': 11,
            'title': 'Node.js',
            'description': 'Node.js运行环境，用于运行JavaScript',
            'type': 'software',
            'cloud_type': 'baidu',
            'link': 'https://pan.baidu.com/s/8stu901',
            'keywords': 'Node.js JavaScript 运行环境',
            'size': '25MB',
            'date': '2023-11-20'
        },
        {
            'id': 12,
            'title': 'Web前端开发教程',
            'description': 'Web前端开发教程，包含HTML、CSS、JavaScript等内容',
            'type': 'document',
            'cloud_type': 'aliyun',
            'link': 'https://www.aliyun.com/s/9vwx234',
            'keywords': 'Web前端 HTML CSS JavaScript',
            'size': '1.5GB',
            'date': '2023-12-10'
        },
        {
            'id': 13,
            'title': '阿凡达：水之道',
            'description': '阿凡达续集，潘多拉星球的故事',
            'type': 'movie',
            'cloud_type': 'baidu',
            'link': 'https://pan.baidu.com/s/0yzab12',
            'keywords': '阿凡达 潘多拉 续集',
            'size': '4.5GB',
            'date': '2023-01-25'
        },
        {
            'id': 14,
            'title': '深度学习入门',
            'description': '深度学习入门书籍，适合初学者',
            'type': 'book',
            'cloud_type': 'direct',
            'link': 'https://example.com/dl-book.pdf',
            'keywords': '深度学习 入门 书籍',
            'size': '20MB',
            'date': '2023-03-15'
        },
        {
            'id': 15,
            'title': 'Git',
            'description': 'Git版本控制工具，用于代码管理',
            'type': 'software',
            'cloud_type': 'quark',
            'link': 'https://pan.quark.cn/s/1cdef34',
            'keywords': 'Git 版本控制 代码管理',
            'size': '45MB',
            'date': '2023-05-20'
        },
        {
            'id': 16,
            'title': '数据库原理与应用',
            'description': '数据库原理与应用教程，包含SQL、MySQL等内容',
            'type': 'document',
            'cloud_type': 'baidu',
            'link': 'https://pan.baidu.com/s/2efgh56',
            'keywords': '数据库 SQL MySQL',
            'size': '1.2GB',
            'date': '2023-07-10'
        },
        {
            'id': 17,
            'title': '速度与激情10',
            'description': '速度与激情系列电影，赛车与动作',
            'type': 'movie',
            'cloud_type': 'aliyun',
            'link': 'https://www.aliyun.com/s/3ghij78',
            'keywords': '速度与激情 赛车 动作',
            'size': '3.2GB',
            'date': '2023-09-05'
        },
        {
            'id': 18,
            'title': 'C++ Primer Plus',
            'description': 'C++编程入门书籍，C++语言学习',
            'type': 'book',
            'cloud_type': 'direct',
            'link': 'https://example.com/cpp-book.pdf',
            'keywords': 'C++ 编程 入门 书籍',
            'size': '18MB',
            'date': '2023-11-15'
        },
        {
            'id': 19,
            'title': 'Docker',
            'description': 'Docker容器化工具，用于应用部署',
            'type': 'software',
            'cloud_type': 'baidu',
            'link': 'https://pan.baidu.com/s/4hijk90',
            'keywords': 'Docker 容器化 部署',
            'size': '60MB',
            'date': '2023-12-20'
        },
        {
            'id': 20,
            'title': '云计算基础教程',
            'description': '云计算基础教程，包含云计算、容器化等内容',
            'type': 'document',
            'cloud_type': 'quark',
            'link': 'https://pan.quark.cn/s/5klmn12',
            'keywords': '云计算 容器化 基础 教程',
            'size': '1.0GB',
            'date': '2023-01-10'
        }
    ]
    
    return resources

def calculate_similarity(text1, text2):
    """计算文本相似度
    text1 = text1.lower()
    text2 = text2.lower()
    
    words1 = re.split(r'\s+', text1)
    words1 = [w for w in words1 if w]
    words2 = re.split(r'\s+', text2)
    words2 = [w for w in words2 if w]
    
    if not words1 or not words2:
        return 0.0
    
    intersection = len(set(words1) & set(words2)
    union = len(set(words1) | set(words2)
    
    if union == 0:
        return 0.0
    
    return intersection / union

def fuzzy_search(query, resources):
    """模糊搜索
    results = []
    
    for resource in resources:
        title = resource['title']
        description = resource['description']
        keywords = resource.get('keywords', '')
        
        search_text = f"{title} {description} {keywords}"
        
        similarity = calculate_similarity(query, search_text)
        
        if similarity >= MIN_MATCH_THRESHOLD:
            resource['similarity'] = similarity
            results.append(resource)
    
    results.sort(key=lambda x: x['similarity'], reverse=True)
    
    return results[:MAX_RESULTS]

def deduplicate_resources(resources):
    """去除重复资源
    seen = set()
    unique = []
    
    for resource in resources:
        key = f"{resource['title']}|{resource['link']}"
        if key not in seen:
            seen.add(key)
            unique.append(resource)
    
    return unique

def group_and_sort_resources(resources):
    """按类型分组排序
    groups = {}
    
    for resource in resources:
        resource_type = resource.get('type', 'other')
        if resource_type not in groups:
            groups[resource_type] = []
        groups[resource_type].append(resource)
    
    return groups

class RequestHandler(BaseHTTPRequestHandler):
    """HTTP请求处理器
    
    def do_GET(self):
        """处理GET请求
        parsed_path = urlparse(self.path)
        path = parsed_path.path
        
        if path == '/api/search':
            self.handle_search()
        elif path == '/' or path == '/index.html':
            self.serve_file('../frontend/index.html')
        elif path == '/styles.css':
            self.serve_file('../frontend/styles.css')
        elif path == '/app.js':
            self.serve_file('../frontend/app.js')
        else:
            self.send_error(404, 'Not Found')
    
    def do_OPTIONS(self):
        """处理OPTIONS请求
        self.send_response(200)
        self.send_header('Access-Control-Allow-Origin', '*')
        self.send_header('Access-Control-Allow-Methods', 'GET, POST, OPTIONS')
        self.send_header('Access-Control-Allow-Headers', 'Content-Type')
        self.end_headers()
    
    def handle_search(self):
        """处理搜索请求
        parsed_path = urlparse(self.path)
        query_params = parse_qs(parsed_path.query)
        
        query = query_params.get('query', [''])[0]
        resource_type = query_params.get('type', ['all'])[0]
        page = int(query_params.get('page', [1])[0]
        page_size = int(query_params.get('pageSize', [20])[0]
        
        if not query:
            self.send_json_response({
                'success': False,
                'error': '搜索关键词不能为空'
            })
            return
        
        resources = init_database()
        
        results = fuzzy_search(query, resources)
        
        results = deduplicate_resources(results)
        
        if resource_type != 'all':
            results = [r for r in results if r.get('type') == resource_type]
        
        total = len(results)
        
        start = (page - 1) * page_size
        paginated_results = results[start:start + page_size]
        
        grouped_results = group_and_sort_resources(paginated_results)
        
        self.send_json_response({
            'success': True,
            'data': {
                'results': grouped_results,
                'total': total,
                'page': page,
                'pageSize': page_size,
                'totalPages': math.ceil(total / page_size)
            }
        })
    
    def serve_file(self, filename):
        """提供静态文件
        try:
            with open(filename, 'r', encoding='utf-8') as f:
                content = f.read()
            
            content_type = 'text/html'
            if filename.endswith('.css'):
                content_type = 'text/css'
            elif filename.endswith('.js'):
                content_type = 'text/javascript'
            
            self.send_response(200)
            self.send_header('Content-type', content_type)
            self.send_header('Content-length', str(len(content.encode('utf-8')))
            self.send_header('Access-Control-Allow-Origin', '*')
            self.end_headers()
            self.wfile.write(content.encode('utf-8'))
        except FileNotFoundError:
            self.send_error(404, 'File Not Found')
    
    def send_json_response(self, data):
        """发送JSON响应
        response = json.dumps(data, ensure_ascii=False)
        self.send_response(200)
        self.send_header('Content-type', 'application/json')
        self.send_header('Content-length', str(len(response.encode('utf-8')))
        self.send_header('Access-Control-Allow-Origin', '*')
        self.end_headers()
        self.wfile.write(response.encode('utf-8'))

def run_server(port=8000):
    """运行HTTP服务器
    server_address = ('', port)
    httpd = HTTPServer(server_address, RequestHandler)
    print(f"服务器启动在 http://localhost:{port}")
    print("按 Ctrl+C 停止服务器")
    try:
        httpd.serve_forever()
    except KeyboardInterrupt:
        print("\n服务器已停止")
        httpd.server_close()

if __name__ == '__main__':
    run_server()
