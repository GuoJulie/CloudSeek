@echo off
echo ======================================
echo CloudSeek 网盘搜索工具 - 启动脚本
echo ======================================
echo.

:: 检查PHP是否安装
php -v >nul 2>&1
if %errorlevel% neq 0 (
    echo 错误: 未找到PHP，请先安装PHP并配置环境变量
    echo 可以从 https://www.php.net/downloads.php 下载PHP
    pause
    exit /b 1
)

echo PHP环境检查通过
echo.

:: 启动PHP内置服务器
echo 正在启动服务器...
echo 服务器地址: http://localhost:8000
echo 按 Ctrl+C 停止服务器
echo.

php -S localhost:8000

pause