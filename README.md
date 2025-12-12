# 贪吃蛇游戏

一个功能丰富的贪吃蛇游戏，基于Laravel框架和原生JavaScript开发。

## 功能特性

### 核心玩法
- 🎮 经典贪吃蛇游戏玩法
- ⌨️ 键盘控制（方向键或WASD）
- 🎯 多种食物类型（不同颜色和分值）
- 🧱 随机障碍系统
- ⏱️ 游戏开始倒计时

### 游戏配置
- 🎚️ 可调整游戏速度（5-20级）
- 🎛️ 难度等级选择（简单/中等/困难）
- 🖼️ 画布大小设置（小/中/大）

### 特色功能
- 🎨 皮肤系统（5种颜色主题）
- 📊 游戏统计（最高分、游戏次数、平均得分）
- ⏸️ 暂停/继续功能
- 🎉 成就提示系统
- 🔄 实时统计更新

## 游戏操作

### 键盘控制
- **方向键**：控制蛇的移动方向
- **WASD**：替代方向键控制
- **P键**：暂停/继续游戏

### 游戏规则
1. 控制蛇吃掉食物来增加分数
2. 碰到墙壁或自己的身体游戏结束
3. 分值越高的食物越稀有
4. 随机出现的障碍物会增加游戏难度

## 安装和运行

### 环境要求
- PHP 8.1+
- Composer
- Node.js

### 安装步骤

1. 克隆项目
```bash
git clone <repository-url>
cd snake-game-php
```

2. 安装依赖
```bash
composer install
npm install
```

3. 配置环境
```bash
cp .env.example .env
php artisan key:generate
```

4. 启动服务器
```bash
php artisan serve
```

5. 访问游戏
在浏览器中打开：http://127.0.0.1:8000

## 项目结构

```
snake-game-php/
├── app/                    # Laravel应用核心代码
├── public/                 # 静态文件目录
├── resources/
│   ├── css/               # 样式文件
│   ├── js/                # JavaScript文件
│   └── views/             # 视图文件
│       └── snake.blade.php # 游戏主页面
├── routes/                 # 路由配置
└── tests/                  # 测试文件
```

## 开发说明

### 技术栈
- **后端**：Laravel 11
- **前端**：原生JavaScript、HTML5 Canvas、CSS3
- **数据存储**：localStorage（游戏统计）

### 核心文件

- `resources/views/snake.blade.php`：游戏主页面，包含所有游戏逻辑
- `routes/web.php`：路由配置

## 测试

### 功能测试

1. **游戏核心逻辑测试**
   - 蛇移动功能正常
   - 食物生成和碰撞检测正常
   - 游戏结束条件正确

2. **配置功能测试**
   - 难度调整生效
   - 速度调整生效
   - 画布大小调整生效

3. **特色功能测试**
   - 皮肤切换功能正常
   - 统计数据持久化
   - 成就提示系统

### 运行测试

```bash
php artisan test
```

## 许可证

MIT License

## 作者

Trae AI