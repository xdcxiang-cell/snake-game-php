<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>贪吃蛇游戏使用说明</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            max-width: 1000px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
        }
        h2 {
            color: #667eea;
            margin-top: 30px;
            margin-bottom: 15px;
        }
        h3 {
            color: #4a5568;
            margin-top: 20px;
            margin-bottom: 10px;
        }
        .section {
            background-color: white;
            padding: 25px;
            margin: 20px 0;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .feature-list {
            list-style-type: disc;
            padding-left: 20px;
        }
        .feature-list li {
            margin: 10px 0;
        }
        .key-control {
            background-color: #f0f4f8;
            padding: 15px;
            border-radius: 8px;
            margin: 10px 0;
        }
        .control-item {
            margin: 8px 0;
        }
        .control-key {
            background-color: #667eea;
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
            font-family: monospace;
            font-weight: bold;
        }
        .screenshot {
            width: 100%;
            max-width: 600px;
            margin: 15px 0;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .important {
            background-color: #fff3cd;
            color: #856404;
            padding: 15px;
            border-radius: 8px;
            margin: 15px 0;
        }
    </style>
</head>
<body>
    <h1>贪吃蛇游戏 - 使用说明</h1>

    <div class="section">
        <h2>游戏简介</h2>
        <p>这是一款基于HTML5 Canvas和JavaScript开发的经典贪吃蛇游戏，具有现代化的界面和丰富的功能特性。游戏支持多种难度等级、自定义皮肤、食物多样化、障碍物、成就系统等高级功能。</p>
    </div>

    <div class="section">
        <h2>游戏功能特性</h2>
        <ul class="feature-list">
            <li><strong>多难度等级</strong>: 简单、中等、困难三种难度，自动调整游戏速度</li>
            <li><strong>可调整画布尺寸</strong>: 支持800x800、600x600、400x400三种画布大小</li>
            <li><strong>自动数据持久化</strong>: 自动保存最高分、最近10次游戏记录和游戏统计信息</li>
            <li><strong>游戏状态控制</strong>: 支持暂停/继续游戏、游戏结束提醒、3秒倒计时开始</li>
            <li><strong>多样化游戏元素</strong>: 普通食物、金色食物（20分）、银色食物（15分）、障碍物</li>
            <li><strong>里程碑成就</strong>: 达到100分、200分、300分时显示成就提醒</li>
            <li><strong>皮肤选择</strong>: 提供5种不同颜色的蛇皮肤（蓝色、绿色、紫色、红色、橙色）</li>
            <li><strong>音效和动画</strong>: 吃到食物和游戏结束时的音效，以及各种动画效果</li>
            <li><strong>游戏统计</strong>: 显示总游戏次数、总得分、平均得分等统计信息</li>
        </ul>
    </div>

    <div class="section">
        <h2>操作指南</h2>
        <div class="key-control">
            <h3>键盘控制</h3>
            <div class="control-item">
                <span class="control-key">↑</span> 或 <span class="control-key">W</span> - 向上移动
            </div>
            <div class="control-item">
                <span class="control-key">↓</span> 或 <span class="control-key">S</span> - 向下移动
            </div>
            <div class="control-item">
                <span class="control-key">←</span> 或 <span class="control-key">A</span> - 向左移动
            </div>
            <div class="control-item">
                <span class="control-key">→</span> 或 <span class="control-key">D</span> - 向右移动
            </div>
            <div class="control-item">
                <span class="control-key">空格键</span> - 暂停/继续游戏
            </div>
        </div>
    </div>

    <div class="section">
        <h2>游戏规则</h2>
        <ol>
            <li>游戏开始后，控制蛇移动方向，吃到食物即可得分</li>
            <li>吃到不同类型的食物获得不同分数:
                <ul>
                    <li>蓝色食物: +10分（普通食物）</li>
                    <li>金色食物: +20分（稀有食物）</li>
                    <li>银色食物: +15分（高级食物）</li>
                </ul>
            </li>
            <li>蛇碰到墙壁、自身或障碍物时游戏结束</li>
            <li>游戏分数越高，蛇的长度越长，游戏难度增加</li>
            <li>达到特定分数会触发成就提醒</li>
        </ol>
    </div>

    <div class="section">
        <h2>功能说明</h2>
        <h3>1. 难度等级</h3>
        <ul>
            <li><strong>简单</strong>: 游戏速度较慢（200ms每帧）</li>
            <li><strong>中等</strong>: 游戏速度适中（150ms每帧）</li>
            <li><strong>困难</strong>: 游戏速度较快（100ms每帧）</li>
        </ul>

        <h3>2. 画布尺寸</h3>
        <ul>
            <li>800x800: 较大画布，适合大屏幕</li>
            <li>600x600: 中等画布，平衡游戏体验</li>
            <li>400x400: 较小画布，适合快速游戏</li>
        </ul>

        <h3>3. 游戏统计</h3>
        <ul>
            <li>总游戏次数: 已玩过的游戏总次数</li>
            <li>总得分: 所有游戏的累计得分</li>
            <li>平均得分: 所有游戏的平均得分</li>
        </ul>

        <h3>4. 游戏记录</h3>
        <p>显示最近10次游戏记录，包括游戏时间、得分和难度等级。</p>

        <h3>5. 皮肤选择</h3>
        <p>点击不同颜色的皮肤选项即可切换蛇的颜色，支持:
            <ul>
                <li>蓝色（默认）</li>
                <li>绿色</li>
                <li>紫色</li>
                <li>红色</li>
                <li>橙色</li>
            </ul>
        </p>
    </div>

    <div class="section">
        <h2>游戏成就</h2>
        <p>游戏中达到以下分数会触发成就提醒:</p>
        <ul>
            <li><strong>100分</strong>: 入门成就</li>
            <li><strong>200分</strong>: 熟练成就</li>
            <li><strong>300分</strong>: 大师成就</li>
        </ul>
    </div>

    <div class="section">
        <h2>数据持久化</h2>
        <div class="important">
            <strong>注意:</strong> 游戏数据会自动保存到浏览器的本地存储（localStorage）中，即使关闭浏览器或刷新页面，数据仍然会保留。
        </div>
        <p>自动保存的数据包括:</p>
        <ul>
            <li>最高分</li>
            <li>最近10次游戏记录</li>
            <li>游戏统计信息（总游戏次数、总得分、平均得分）</li>
        </ul>
    </div>

    <div class="section">
        <h2>常见问题</h2>
        <h3>Q: 游戏如何暂停和继续？</h3>
        <p>A: 按下空格键即可暂停游戏，再次按下空格键继续游戏。</p>

        <h3>Q: 如何重新开始游戏？</h3>
        <p>A: 游戏结束后，点击"重新开始"按钮即可重新开始游戏，游戏会进行3秒倒计时。</p>

        <h3>Q: 游戏数据保存在哪里？</h3>
        <p>A: 游戏数据保存在浏览器的本地存储中，不会上传到服务器。</p>

        <h3>Q: 如何清除游戏数据？</h3>
        <p>A: 可以通过浏览器的清除数据功能清除本地存储中的游戏数据。</p>

        <h3>Q: 游戏支持移动端吗？</h3>
        <p>A: 游戏主要针对键盘控制设计，移动端体验可能不佳，建议使用PC端游玩。</p>
    </div>

    <div class="section">
        <h2>技术实现</h2>
        <p>游戏使用以下技术实现:</p>
        <ul>
            <li>HTML5 Canvas: 游戏渲染</li>
            <li>JavaScript: 游戏逻辑</li>
            <li>CSS3: 界面样式和动画</li>
            <li>Web Audio API: 音效播放</li>
            <li>localStorage: 数据持久化</li>
        </ul>
    </div>
</body>
</html>