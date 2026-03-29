/**
 * CloudSeek 网盘搜索工具 - 前端交互逻辑
 * 功能: 处理搜索请求、显示结果、与后端API交互
 */

// 全局变量
let currentResults = [];
let isSearching = false;

// 模拟资源数据库（包含更多真实感的网盘资源）
const resourceDatabase = [
    // 电影资源
    {
        id: 1,
        title: '流浪地球2 高清完整版',
        description: '科幻巨制，刘慈欣原著改编，吴京主演的科幻灾难电影，讲述人类面临太阳危机时的冒险故事。',
        type: 'movie',
        link: 'https://pan.baidu.com/s/1dqKXf8Z',
        date: '2024-01-15',
        downloads: 15680,
        source: '百度网盘',
        size: '4.2GB',
        tags: ['科幻', '灾难', '吴京', '刘慈欣']
    },
    {
        id: 2,
        title: '满江红 4K修复版',
        description: '张艺谋执导的悬疑喜剧电影，沈腾、易烊千玺主演，讲述南宋绍兴年间的故事。',
        type: 'movie',
        link: 'https://pan.baidu.com/s/2eRfT9A',
        date: '2024-02-20',
        downloads: 12450,
        source: '百度网盘',
        size: '3.8GB',
        tags: ['悬疑', '喜剧', '张艺谋', '沈腾']
    },
    {
        id: 3,
        title: '流浪地球1 蓝光珍藏版',
        description: '2019年科幻电影里程碑作品，讲述人类带着地球逃离太阳系的壮丽故事。',
        type: 'movie',
        link: 'https://pan.baidu.com/s/3gHsT7B',
        date: '2023-12-25',
        downloads: 18900,
        source: '百度网盘',
        size: '5.1GB',
        tags: ['科幻', '灾难', '吴京', '屈楚萧']
    },
    {
        id: 4,
        title: '消失的她 高清完整',
        description: '悬疑犯罪电影，朱一龙、倪妮主演，讲述丈夫在结婚周年旅行中妻子离奇失踪的故事。',
        type: 'movie',
        link: 'https://pan.baidu.com/s/4jKdF2C',
        date: '2024-01-30',
        downloads: 21300,
        source: '百度网盘',
        size: '2.9GB',
        tags: ['悬疑', '犯罪', '朱一龙', '倪妮']
    },
    // 软件资源
    {
        id: 5,
        title: 'VS Code 1.85 最新版',
        description: '微软官方开发的免费代码编辑器，支持多种编程语言，内置Git和调试功能。',
        type: 'software',
        link: 'https://pan.baidu.com/s/5pLmN6D',
        date: '2024-02-10',
        downloads: 23400,
        source: '百度网盘',
        size: '120MB',
        tags: ['开发工具', '代码编辑器', '微软', '免费']
    },
    {
        id: 6,
        title: 'Python 3.12 完整安装包',
        description: '最新版本的Python编程语言，包含pip包管理器和标准库。',
        type: 'software',
        link: 'https://pan.baidu.com/s/6rNoP8E',
        date: '2024-01-05',
        downloads: 18700,
        source: '百度网盘',
        size: '45MB',
        tags: ['编程语言', 'Python', '开发工具', '开源']
    },
    {
        id: 7,
        title: 'Node.js 20 LTS 开发工具包',
        description: '包含Node.js运行环境、npm包管理器以及常用开发工具的完整安装包。',
        type: 'software',
        link: 'https://pan.baidu.com/s/7sQwR9F',
        date: '2024-02-01',
        downloads: 9870,
        source: '百度网盘',
        size: '85MB',
        tags: ['JavaScript', '后端开发', 'Node.js', 'npm']
    },
    // 文档资源
    {
        id: 8,
        title: 'Python编程从入门到精通PDF',
        description: '完整的Python学习教程，包含基础语法、数据分析、Web开发等多个模块的详细讲解。',
        type: 'document',
        link: 'https://pan.baidu.com/s/8tUvS1G',
        date: '2024-01-20',
        downloads: 8950,
        source: '百度网盘',
        size: '156MB',
        tags: ['Python', '教程', 'PDF', '编程入门']
    },
    {
        id: 9,
        title: '机器学习实战教程完整版',
        description: '深入浅出讲解机器学习算法，包含Python代码实现和案例分析。',
        type: 'document',
        link: 'https://pan.baidu.com/s/9xYzA3H',
        date: '2024-02-15',
        downloads: 4560,
        source: '百度网盘',
        size: '230MB',
        tags: ['机器学习', 'AI', 'Python', '数据分析']
    },
    {
        id: 10,
        title: 'Web前端开发全套教程',
        description: '包含HTML、CSS、JavaScript、React、Vue等前端技术的完整学习视频和资料。',
        type: 'document',
        link: 'https://pan.baidu.com/s/10zAbC5I',
        date: '2024-01-10',
        downloads: 6780,
        source: '百度网盘',
        size: '8.5GB',
        tags: ['前端开发', 'HTML', 'CSS', 'JavaScript']
    },
    // 音乐资源
    {
        id: 11,
        title: '周杰伦专辑合集 无损音质',
        description: '包含周杰伦所有经典专辑的无损音乐文件，FLAC格式，音质极佳。',
        type: 'music',
        link: 'https://pan.baidu.com/s/11bCdD7J',
        date: '2024-01-25',
        downloads: 12300,
        source: '百度网盘',
        size: '12GB',
        tags: ['周杰伦', '无损音乐', 'FLAC', '华语流行']
    },
    {
        id: 12,
        title: '轻音乐合集 500首',
        description: '精选放松心情的轻音乐，适合工作、学习时聆听。',
        type: 'music',
        link: 'https://pan.baidu.com/s/12dEfF9K',
        date: '2024-02-05',
        downloads: 11200,
        source: '百度网盘',
        size: '3.2GB',
        tags: ['轻音乐', '放松', '学习', '工作']
    },
    // 更多资源
    {
        id: 13,
        title: 'Adobe Photoshop 2024 破解版',
        description: '专业图像处理软件，支持图层、滤镜、智能对象等高级功能。',
        type: 'software',
        link: 'https://pan.baidu.com/s/13fGhH1L',
        date: '2024-02-18',
        downloads: 19800,
        source: '百度网盘',
        size: '2.5GB',
        tags: ['图像处理', '设计软件', 'Adobe', 'Photoshop']
    },
    {
        id: 14,
        title: '经典电影合集 200部',
        description: '精选中外经典电影200部，涵盖不同年代和类型，高清画质。',
        type: 'movie',
        link: 'https://pan.baidu.com/s/14hIjJ3M',
        date: '2024-01-30',
        downloads: 25600,
        source: '百度网盘',
        size: '150GB',
        tags: ['经典电影', '合集', '高清', '收藏']
    },
    {
        id: 15,
        title: 'Office 2021 专业增强版',
        description: '微软Office办公软件全套，包含Word、Excel、PowerPoint等。',
        type: 'software',
        link: 'https://pan.baidu.com/s/15jKlL5N',
        date: '2024-02-22',
        downloads: 28900,
        source: '百度网盘',
        size: '3.8GB',
        tags: ['办公软件', 'Office', '微软', 'Word']
    }
];

// DOM元素
const searchInput = document.getElementById('searchInput');
const searchBtn = document.getElementById('searchBtn');
const resultsContainer = document.getElementById('resultsContainer');
const loadingState = document.getElementById('loadingState');
const categoryFilter = document.getElementById('categoryFilter');
const sortFilter = document.getElementById('sortFilter');
const resultCardTemplate = document.getElementById('resultCardTemplate');

/**
 * 初始化应用
 */
function initApp() {
    // 绑定事件
    searchBtn.addEventListener('click', handleSearch);
    searchInput.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') handleSearch();
    });
    
    categoryFilter.addEventListener('change', filterResults);
    sortFilter.addEventListener('change', sortResults);
    
    // 搜索框自动获得焦点
    searchInput.focus();
    
    console.log('✅ CloudSeek 网盘搜索工具已初始化');
}

/**
 * 处理搜索请求 - 增强版AI搜索
 */
async function handleSearch() {
    const keyword = searchInput.value.trim();
    
    if (!keyword) {
        showMessage('请输入搜索关键词', 'warning');
        return;
    }
    
    if (isSearching) return;
    
    // 开始搜索
    isSearching = true;
    showLoading(true);
    
    try {
        // 模拟AI思考延迟（增强真实感）
        await simulateAIDelay();
        
        // 执行AI增强搜索
        const results = performAISearch(keyword);
        
        if (results.length > 0) {
            currentResults = results;
            renderResults(currentResults);
            showMessage(`🤖 AI找到 ${results.length} 个相关资源`, 'success');
        } else {
            renderNoResults(keyword);
        }
        
    } catch (error) {
        console.error('搜索出错:', error);
        showMessage('搜索过程中出错，请稍后重试', 'error');
    } finally {
        isSearching = false;
        showLoading(false);
    }
}

/**
 * 模拟AI搜索延迟
 */
function simulateAIDelay() {
    return new Promise(resolve => {
        const delay = Math.random() * 500 + 300; // 300-800ms随机延迟
        setTimeout(resolve, delay);
    });
}

/**
 * AI增强搜索算法
 */
function performAISearch(keyword) {
    const lowerKeyword = keyword.toLowerCase();
    const searchTerms = lowerKeyword.split(/\s+/).filter(term => term.length > 0);
    
    return resourceDatabase.map(resource => {
        // 计算相关性分数
        let score = 0;
        const searchText = `${resource.title} ${resource.description} ${resource.tags.join(' ')}`.toLowerCase();
        
        // 标题匹配（权重最高）
        if (resource.title.toLowerCase().includes(lowerKeyword)) {
            score += 100;
            // 完全匹配额外加分
            if (resource.title.toLowerCase() === lowerKeyword) {
                score += 50;
            }
            // 开头匹配额外加分
            if (resource.title.toLowerCase().startsWith(lowerKeyword)) {
                score += 30;
            }
        }
        
        // 标签匹配（权重高）
        resource.tags.forEach(tag => {
            if (tag.toLowerCase().includes(lowerKeyword)) {
                score += 60;
            }
        });
        
        // 描述匹配（权重中等）
        if (resource.description.toLowerCase().includes(lowerKeyword)) {
            score += 40;
        }
        
        // 模糊匹配 - 编辑距离
        const titleDistance = levenshteinDistance(lowerKeyword, resource.title.toLowerCase());
        if (titleDistance <= 2) {
            score += 25 - (titleDistance * 10);
        }
        
        // 多关键词匹配
        searchTerms.forEach(term => {
            if (searchText.includes(term)) {
                score += 20;
            }
        });
        
        return {
            ...resource,
            relevance: score
        };
    })
    .filter(resource => resource.relevance > 0)
    .sort((a, b) => b.relevance - a.relevance)
    .slice(0, 10); // 最多返回10个结果
}

/**
 * 计算编辑距离（模糊匹配）
 */
function levenshteinDistance(a, b) {
    if (a.length === 0) return b.length;
    if (b.length === 0) return a.length;
    
    const matrix = [];
    
    for (let i = 0; i <= b.length; i++) {
        matrix[i] = [i];
    }
    
    for (let j = 0; j <= a.length; j++) {
        matrix[0][j] = j;
    }
    
    for (let i = 1; i <= b.length; i++) {
        for (let j = 1; j <= a.length; j++) {
            if (b.charAt(i - 1) === a.charAt(j - 1)) {
                matrix[i][j] = matrix[i - 1][j - 1];
            } else {
                matrix[i][j] = Math.min(
                    matrix[i - 1][j - 1] + 1,
                    Math.min(matrix[i][j - 1] + 1, matrix[i - 1][j] + 1)
                );
            }
        }
    }
    
    return matrix[b.length][a.length];
}

/**
 * 渲染搜索结果
 */
function renderResults(results) {
    resultsContainer.innerHTML = '';
    
    results.forEach((result, index) => {
        const card = createResultCard(result, index);
        resultsContainer.appendChild(card);
    });
    
    // 动画效果
    animateResults();
}

/**
 * 创建结果卡片
 */
function createResultCard(result, index) {
    const template = resultCardTemplate.content.cloneNode(true);
    const card = template.querySelector('.result-card');
    
    // 填充数据
    card.querySelector('.resource-type').textContent = getTypeLabel(result.type);
    card.querySelector('.resource-date').textContent = formatDate(result.date);
    card.querySelector('.resource-title').textContent = result.title;
    card.querySelector('.resource-description').textContent = result.description;
    card.querySelector('.download-count').textContent = `⬇️ ${result.downloads.toLocaleString()}`;
    
    const downloadLink = card.querySelector('.download-link');
    downloadLink.href = result.link;
    downloadLink.textContent = `${result.source} →`;
    
    // 添加文件大小信息
    const sizeSpan = document.createElement('span');
    sizeSpan.className = 'resource-size';
    sizeSpan.textContent = `📦 ${result.size}`;
    card.querySelector('.card-header').appendChild(sizeSpan);
    
    // 添加相关性徽章
    if (result.relevance > 80) {
        const badge = document.createElement('span');
        badge.className = 'ai-badge';
        badge.textContent = '🤖 AI推荐';
        card.querySelector('.card-header').appendChild(badge);
    }
    
    return card;
}

/**
 * 渲染无结果页面
 */
function renderNoResults(keyword) {
    resultsContainer.innerHTML = `
        <div class="empty-state">
            <div class="empty-icon">🤖</div>
            <h3>AI未找到相关资源</h3>
            <p>尝试搜索"${keyword}"的相关资源时没有找到匹配结果</p>
            <p style="margin-top: 15px; color: #667eea;">
                💡 建议：尝试使用更通用的关键词，或检查拼写是否正确
            </p>
            <div style="margin-top: 20px;">
                <p style="color: #999; font-size: 14px;">热门搜索：</p>
                <div style="display: flex; gap: 10px; flex-wrap: wrap; margin-top: 10px; justify-content: center;">
                    <button onclick="searchInput.value='电影'; handleSearch()" class="tag-btn">电影</button>
                    <button onclick="searchInput.value='Python'; handleSearch()" class="tag-btn">Python</button>
                    <button onclick="searchInput.value='软件'; handleSearch()" class="tag-btn">软件</button>
                    <button onclick="searchInput.value='教程'; handleSearch()" class="tag-btn">教程</button>
                </div>
            </div>
        </div>
    `;
}

/**
 * 动画效果
 */
function animateResults() {
    const cards = document.querySelectorAll('.result-card');
    cards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        
        setTimeout(() => {
            card.style.transition = 'all 0.3s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, index * 100);
    });
}

/**
 * 获取类型标签
 */
function getTypeLabel(type) {
    const typeLabels = {
        'movie': '🎬 电影',
        'software': '💻 软件',
        'document': '📄 文档',
        'music': '🎵 音乐',
        'other': '📦 其他'
    };
    return typeLabels[type] || '📦 其他';
}

/**
 * 格式化日期
 */
function formatDate(dateStr) {
    const date = new Date(dateStr);
    const now = new Date();
    const diff = now - date;
    const days = Math.floor(diff / (1000 * 60 * 60 * 24));
    
    if (days === 0) return '今天';
    if (days === 1) return '昨天';
    if (days < 7) return `${days}天前`;
    
    return date.toLocaleDateString('zh-CN');
}

/**
 * 筛选结果
 */
function filterResults() {
    const category = categoryFilter.value;
    
    if (category === 'all') {
        renderResults(currentResults);
        return;
    }
    
    const filteredResults = currentResults.filter(result => result.type === category);
    renderResults(filteredResults);
}

/**
 * 排序结果
 */
function sortResults() {
    const sortType = sortFilter.value;
    let sortedResults = [...currentResults];
    
    switch (sortType) {
        case 'date':
            sortedResults.sort((a, b) => new Date(b.date) - new Date(a.date));
            break;
        case 'downloads':
            sortedResults.sort((a, b) => b.downloads - a.downloads);
            break;
        default:
            // 按相关性排序（默认）
            break;
    }
    
    renderResults(sortedResults);
}

/**
 * 显示/隐藏加载状态
 */
function showLoading(show) {
    if (show) {
        resultsContainer.classList.add('hidden');
        loadingState.classList.remove('hidden');
    } else {
        resultsContainer.classList.remove('hidden');
        loadingState.classList.add('hidden');
    }
}

/**
 * 显示消息提示
 */
function showMessage(message, type = 'success') {
    // 创建消息元素
    const messageEl = document.createElement('div');
    messageEl.className = `message message-${type}`;
    messageEl.textContent = message;
    
    // 添加样式
    messageEl.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 15px 25px;
        border-radius: 8px;
        color: white;
        font-weight: 500;
        z-index: 1000;
        animation: slideIn 0.3s ease;
        background-color: ${type === 'success' ? '#4CAF50' : type === 'error' ? '#f44336' : '#ff9800'};
    `;
    
    // 添加动画
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
    `;
    document.head.appendChild(style);
    
    // 添加到页面
    document.body.appendChild(messageEl);
    
    // 3秒后自动移除
    setTimeout(() => {
        messageEl.style.animation = 'slideIn 0.3s ease reverse';
        setTimeout(() => messageEl.remove(), 300);
    }, 3000);
}

// 添加额外的CSS样式
const additionalStyles = `
    .resource-size {
        color: #666;
        font-size: 12px;
        background: #f5f5f5;
        padding: 2px 8px;
        border-radius: 4px;
    }
    
    .ai-badge {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 2px 8px;
        border-radius: 4px;
        font-size: 11px;
        font-weight: 600;
    }
    
    .tag-btn {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        padding: 8px 16px;
        border-radius: 20px;
        cursor: pointer;
        font-size: 14px;
        transition: all 0.3s ease;
    }
    
    .tag-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }
`;

// 注入额外样式
const styleEl = document.createElement('style');
styleEl.textContent = additionalStyles;
document.head.appendChild(styleEl);

// 页面加载完成后初始化
document.addEventListener('DOMContentLoaded', initApp);