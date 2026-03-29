# CloudSeek - 网盘资源搜索AI应用

## 项目简介

CloudSeek 是一个网盘资源在线搜索的AI应用，提供智能的网盘资源搜索功能。用户可以输入关键词（如电影、软件、资料名称），快速找到对应的公开网盘资源和可下载资源。

## 功能特点

- 🔍 **模糊搜索**: 支持模糊匹配，即使用户记不全名字也能搜到
- 📂 **资源分类**: 按电影、软件、文档、书籍等分类展示
- 🔄 **结果去重**: 自动去除重复的搜索结果
- 📊 **智能排序**: 按匹配度排序，最相关的结果优先显示
- 📱 **响应式界面**: 前端界面简洁美观，支持各种屏幕尺寸

## 技术架构

### 后端
- **语言**: PHP
- **功能**: 处理搜索逻辑、模糊匹配、结果去重、分类排序
- **文件结构**:
  - `backend/config/config.php` - 配置文件
  - `backend/config/functions.php` - 通用函数库
  - `backend/api/search.php` - 搜索API接口

### 前端
- **技术**: HTML + CSS + JavaScript
- **功能**: 用户界面、搜索输入、结果展示
- **文件结构**:
  - `frontend/index.html` - 主页面
  - `frontend/styles.css` - 样式文件
  - `frontend/app.js` - 前端逻辑

## 安装与运行

### 环境要求
- PHP 7.0 或更高版本
- Web服务器（如Apache、Nginx）或使用PHP内置服务器

### 运行步骤

#### 1. 使用PHP内置服务器（推荐用于开发测试）

```bash
# 进入项目目录
cd CloudSeek

# 启动PHP内置服务器
php -S localhost:8000 -t frontend
```

然后在浏览器访问: `http://localhost:8000`

#### 2. 配置Web服务器

将项目部署到Web服务器的网站根目录，确保：
- 后端PHP文件可以被访问
- 前端文件可以通过HTTP访问

### 访问地址

- 前端页面: `http://your-domain/frontend/index.html`
- API接口: `http://your-domain/backend/api/search.php`

## 使用说明

1. 在搜索框中输入关键词（如"电影"、"Python"、"教程"等）
2. 可以选择资源类型进行筛选（全部、电影、软件、文档、书籍、其他）
3. 点击搜索按钮或按回车键开始搜索
4. 搜索结果会按分类展示，包含资源标题、描述、网盘类型、大小等信息
5. 点击"访问链接"可以跳转到资源页面

## 项目结构

```
CloudSeek/
├── backend/
│   ├── api/
│   │   └── search.php          # 搜索API接口
│   ├── config/
│   │   ├── config.php          # 配置文件
│   │   └── functions.php       # 通用函数库
│   └── data/                   # 数据目录
├── frontend/
│   ├── index.html              # 主页面
│   ├── styles.css              # 样式文件
│   └── app.js                  # 前端逻辑
└── README.md                   # 项目说明
```

## 核心功能说明

### 模糊搜索算法
使用基于词频的相似度计算，支持中文和英文关键词的模糊匹配。

### 结果去重
基于标题和链接的组合键进行去重，确保搜索结果的唯一性。

### 分类排序
按资源类型自动分组，方便用户快速找到所需资源。

## 扩展开发

### 添加真实数据源
目前使用模拟数据，如需对接真实数据源，可以：
1. 修改 `backend/config/functions.php` 中的 `initDatabase()` 函数
2. 对接真实的数据库或API接口
3. 保持返回数据格式一致

### 自定义配置
可以在 `backend/config/config.php` 中修改：
- `MAX_RESULTS` - 最大搜索结果数
- `MIN_MATCH_THRESHOLD` - 模糊匹配阈值
- 资源类型和网盘类型的定义

## 许可证

本项目仅供学习和研究使用。
