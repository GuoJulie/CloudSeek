/**
 * CloudSeek - 网盘资源搜索工具前端逻辑
 */

class CloudSeek {
    constructor() {
        this.apiUrl = '../backend/api/search.php';
        this.currentPage = 1;
        this.currentQuery = '';
        this.currentType = 'all';
        
        this.initElements();
        this.bindEvents();
    }
    
    initElements() {
        this.searchInput = document.getElementById('search-input');
        this.searchButton = document.getElementById('search-button');
        this.typeFilter = document.getElementById('type-filter');
        this.resultsList = document.getElementById('results-list');
        this.resultsStats = document.getElementById('results-stats');
    }
    
    bindEvents() {
        this.searchButton.addEventListener('click', () => this.handleSearch());
        this.searchInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                this.handleSearch();
            }
        });
        this.typeFilter.addEventListener('change', () => this.handleSearch());
    }
    
    async handleSearch() {
        const query = this.searchInput.value.trim();
        if (!query) {
            this.showError('请输入搜索关键词');
            return;
        }
        
        this.currentQuery = query;
        this.currentType = this.typeFilter.value;
        this.currentPage = 1;
        
        await this.search();
    }
    
    async search() {
        this.showLoading();
        
        try {
            const params = new URLSearchParams({
                query: this.currentQuery,
                type: this.currentType,
                page: this.currentPage,
                pageSize: 20
            });
            
            const response = await fetch(`${this.apiUrl}?${params}`);
            const data = await response.json();
            
            if (data.success) {
                this.displayResults(data.data);
            } else {
                this.showError(data.error);
            }
        } catch (error) {
            console.error('搜索请求失败:', error);
            this.showError('搜索请求失败，请检查网络连接');
        }
    }
    
    showLoading() {
        this.resultsList.innerHTML = '<div class="loading">搜索中...</div>';
        this.resultsStats.textContent = '';
    }
    
    showError(message) {
        this.resultsList.innerHTML = `<div class="no-results">${message}</div>`;
        this.resultsStats.textContent = '';
    }
    
    displayResults(data) {
        const { results, total, page, pageSize, totalPages } = data;
        
        if (total === 0) {
            this.resultsList.innerHTML = '<div class="no-results">未找到相关资源</div>';
            this.resultsStats.textContent = '';
            return;
        }
        
        this.resultsStats.textContent = `找到 ${total} 个结果`;
        
        let html = '';
        
        for (const [type, items] of Object.entries(results)) {
            const typeName = this.getTypeName(type);
            html += `
                <div class="result-group">
                    <div class="result-group-title">${typeName}</div>
            `;
            
            items.forEach(item => {
                html += this.createResultItem(item);
            });
            
            html += '</div>';
        }
        
        this.resultsList.innerHTML = html;
    }
    
    createResultItem(item) {
        const cloudTypeName = this.getCloudTypeName(item.cloud_type);
        const similarityPercent = Math.round(item.similarity * 100);
        
        return `
            <div class="result-item">
                <div class="result-title">${this.escapeHtml(item.title)}</div>
                <div class="result-description">${this.escapeHtml(item.description)}</div>
                <div class="result-meta">
                    <div class="result-meta-item">网盘: ${cloudTypeName}</div>
                    <div class="result-meta-item">大小: ${item.size}</div>
                    <div class="result-meta-item">日期: ${item.date}</div>
                    <div class="result-meta-item">匹配度: ${similarityPercent}%</div>
                </div>
                <div class="result-link">
                    <a href="${this.escapeHtml(item.link)}" target="_blank">访问链接</a>
                </div>
            </div>
        `;
    }
    
    getTypeName(type) {
        const typeMap = {
            'movie': '🎬 电影',
            'software': '💻 软件',
            'document': '📄 文档',
            'book': '📚 书籍',
            'other': '📌 其他'
        };
        return typeMap[type] || typeMap['other'];
    }
    
    getCloudTypeName(cloudType) {
        const cloudTypeMap = {
            'baidu': '百度网盘',
            'aliyun': '阿里云盘',
            'quark': '夸克网盘',
            'direct': '直接下载'
        };
        return cloudTypeMap[cloudType] || cloudType;
    }
    
    escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
}

document.addEventListener('DOMContentLoaded', () => {
    new CloudSeek();
});
