<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>贪吃蛇游戏</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            font-family: 'Arial', sans-serif;
        }
        
        .game-container {
            text-align: center;
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }

        .config-panel {
            margin-bottom: 20px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 10px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            text-align: left;
        }

        .skin-preview {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 2px solid transparent;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-block;
            margin-right: 10px;
        }

        .skin-preview.active {
            border-color: #667eea;
            transform: scale(1.1);
        }

        .skin-option {
            display: inline-block;
            margin: 5px;
        }

        .config-section {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .config-section label {
            font-weight: bold;
            color: #333;
        }

        .config-section select,
        .config-section input[type="range"] {
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }

        .config-value {
            font-size: 12px;
            color: #666;
            text-align: right;
        }

        .stats-panel {
            margin-top: 20px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 10px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            text-align: left;
        }

        .stats-section {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .stats-section h3 {
            color: #333;
            margin-bottom: 10px;
            font-size: 16px;
        }

        .stats-item {
            display: flex;
            justify-content: space-between;
            padding: 5px 0;
            border-bottom: 1px solid #eee;
        }

        .stats-item:last-child {
            border-bottom: none;
        }

        .stats-label {
            font-weight: bold;
            color: #666;
        }

        .stats-value {
            color: #667eea;
            font-weight: bold;
        }
        
        h1 {
            color: #333;
            margin-bottom: 20px;
            font-size: 32px;
        }
        
        .score {
            font-size: 24px;
            color: #667eea;
            margin-bottom: 20px;
            font-weight: bold;
        }
        
        canvas {
            border: 3px solid #667eea;
            border-radius: 10px;
            background: #f0f0f0;
            display: block;
            margin: 0 auto;
        }
        
        .controls {
            margin-top: 20px;
            color: #666;
            font-size: 14px;
        }
        
        .game-over {
            display: none;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: rgba(0,0,0,0.8);
            color: white;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
        }

        .game-over.show {
            display: block;
        }

        .countdown {
            display: none;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 100px;
            font-weight: bold;
            color: #667eea;
            text-shadow: 0 0 20px rgba(255,255,255,0.8);
        }

        .countdown.show {
            display: block;
        }

        .achievement {
            display: none;
            position: absolute;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(0,0,0,0.8);
            color: #f9ca24;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            font-size: 24px;
            font-weight: bold;
            animation: fadeInOut 3s ease;
        }

        .achievement.show {
            display: block;
            animation: fadeInOut 3s ease-in-out;
        }

        @keyframes fadeInOut {
            0% { opacity: 0; transform: translateX(-50%) translateY(-20px); }
            10% { opacity: 1; transform: translateX(-50%) translateY(0); }
            90% { opacity: 1; transform: translateX(-50%) translateY(0); }
            100% { opacity: 0; transform: translateX(-50%) translateY(-20px); }
        }

        /* 游戏统计信息 */
        .game-stats {
            display: flex;
            justify-content: space-around;
            margin: 20px 0;
            padding: 15px;
            background-color: #f8f9fa;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .stat-item {
            text-align: center;
        }

        .stat-label {
            display: block;
            font-size: 14px;
            color: #6c757d;
            margin-bottom: 5px;
        }

        .stat-value {
            display: block;
            font-size: 24px;
            font-weight: bold;
            color: #667eea;
        }

        /* 游戏控制按钮 */
        .game-controls {
            display: flex;
            justify-content: center;
            margin: 20px 0;
        }

        .control-btn {
            padding: 10px 20px;
            font-size: 16px;
            background-color: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .control-btn:hover {
            background-color: #5568d3;
        }

        .control-btn:active {
            background-color: #4456c1;
        }
        
        .restart-btn {
            margin-top: 20px;
            padding: 10px 30px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s;
        }
        
        .restart-btn:hover {
            background: #5568d3;
        }
    </style>
</head>
<body>
    <div class="game-container">
        <h1>🐍 贪吃蛇游戏</h1>
        
        <div class="config-panel">
            <div class="config-section">
                <label for="difficulty">难度等级</label>
                <select id="difficulty">
                    <option value="easy">简单</option>
                    <option value="medium" selected>中等</option>
                    <option value="hard">困难</option>
                    <option value="custom">自定义</option>
                </select>
            </div>
            
            <div class="config-section">
                <label for="difficulty">难度等级</label>
                <select id="difficulty">
                    <option value="easy">简单</option>
                    <option value="medium" selected>中等</option>
                    <option value="hard">困难</option>
                </select>
            </div>
            
            <div class="config-section">
                <label for="speed">游戏速度
                    <span class="config-value" id="speed-value">10</span>
                </label>
                <input type="range" id="speed" min="5" max="20" value="10">
            </div>
            
            <div class="config-section">
                <label for="canvasSize">画布大小</label>
                <select id="canvasSize">
                    <option value="small">小 (300x300)</option>
                    <option value="medium" selected>中 (400x400)</option>
                    <option value="large">大 (500x500)</option>
                </select>
            </div>
            
            <div class="config-section">
                <label>选择皮肤</label>
                <div id="skinOptions">
                    <div class="skin-option">
                        <div class="skin-preview active" style="background: #667eea;" data-skin="blue"></div>
                    </div>
                    <div class="skin-option">
                        <div class="skin-preview" style="background: #ff6b6b;" data-skin="red"></div>
                    </div>
                    <div class="skin-option">
                        <div class="skin-preview" style="background: #4ecdc4;" data-skin="green"></div>
                    </div>
                    <div class="skin-option">
                        <div class="skin-preview" style="background: #f9ca24;" data-skin="yellow"></div>
                    </div>
                    <div class="skin-option">
                        <div class="skin-preview" style="background: #a29bfe;" data-skin="purple"></div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="score">得分: <span id="score">0</span></div>
        <canvas id="gameCanvas" width="400" height="400"></canvas>
        <div class="controls">
            使用方向键或 WASD 控制蛇的移动 | 按 P 键暂停/继续
        </div>

        <div class="stats-panel">
            <div class="stats-section">
                <h3>游戏统计</h3>
                <div class="stats-item">
                    <span class="stats-label">最高分:</span>
                    <span class="stats-value" id="highScore">0</span>
                </div>
                <div class="stats-item">
                    <span class="stats-label">游戏次数:</span>
                    <span class="stats-value" id="gameCount">0</span>
                </div>
                <div class="stats-item">
                    <span class="stats-label">总得分:</span>
                    <span class="stats-value" id="totalScore">0</span>
                </div>
                <div class="stats-item">
                    <span class="stats-label">平均得分:</span>
                    <span class="stats-value" id="averageScore">0</span>
                </div>
            </div>
            
            <div class="stats-section">
                <h3>最近10次记录</h3>
                <div id="recentScores">
                    <!-- 最近记录将在这里动态生成 -->
                </div>
            </div>
        </div>
    </div>
    
    <!-- 游戏控制按钮 -->
        <div class="game-controls">
            <button id="pause-btn" class="control-btn">暂停</button>
        </div>

        <!-- 游戏统计信息 -->
        <div class="game-stats">
            <div class="stat-item">
                <span class="stat-label">最高分:</span>
                <span class="stat-value" id="high-score">0</span>
            </div>
            <div class="stat-item">
                <span class="stat-label">游戏次数:</span>
                <span class="stat-value" id="games-played">0</span>
            </div>
            <div class="stat-item">
                <span class="stat-label">总得分:</span>
                <span class="stat-value" id="total-score">0</span>
            </div>
            <div class="stat-item">
                <span class="stat-label">平均得分:</span>
                <span class="stat-value" id="average-score">0</span>
            </div>
        </div>

    <!-- 游戏结束界面 -->
    <div class="game-over" id="gameOver">
        <h2>游戏结束!</h2>
        <p>最终得分: <span id="finalScore">0</span></p>
        <button class="restart-btn" onclick="restartGame()">重新开始</button>
    </div>
    
    <div class="countdown" id="countdown">3</div>
    
    <div class="achievement" id="achievement">
        <span id="achievement-text">恭喜你获得成就!</span>
    </div>

    <!-- 音效元素 -->
    <!-- 音效文件（暂时移除在线链接，避免ORB阻止） -->
    <audio id="eat-sound"></audio>
    <audio id="game-over-sound"></audio>
    <audio id="achievement-sound"></audio>

    <script>
        const canvas = document.getElementById('gameCanvas');
        const ctx = canvas.getContext('2d');
        const scoreElement = document.getElementById('score');
        const gameOverElement = document.getElementById('gameOver');
        const finalScoreElement = document.getElementById('finalScore');
        const countdownElement = document.getElementById('countdown');
        const achievementElement = document.getElementById('achievement');
        const achievementTextElement = document.getElementById('achievement-text');
        
        // 音效元素
        const eatSound = document.getElementById('eat-sound');
        const gameOverSound = document.getElementById('game-over-sound');
        const achievementSound = document.getElementById('achievement-sound');
        
        // 播放音效函数
        function playSound(sound) {
            if (sound) {
                sound.currentTime = 0;
                sound.play().catch(err => console.log('音效播放失败:', err));
            }
        }
        
        // 配置面板元素
        const difficultySelect = document.getElementById('difficulty');
        const speedSlider = document.getElementById('speed');
        const speedValue = document.getElementById('speed-value');
        const canvasSizeSelect = document.getElementById('canvasSize');
        
        // 速度滑块事件监听
        speedSlider.addEventListener('input', (e) => {
            speedValue.textContent = e.target.value;
        });
        
        // 画布大小变化事件监听
        canvasSizeSelect.addEventListener('change', (e) => {
            const size = e.target.value;
            switch(size) {
                case 'small':
                    canvas.width = 300;
                    canvas.height = 300;
                    break;
                case 'medium':
                    canvas.width = 400;
                    canvas.height = 400;
                    break;
                case 'large':
                    canvas.width = 500;
                    canvas.height = 500;
                    break;
            }
            restartGame();
        });
        
        // 游戏控制元素
        const pauseBtn = document.getElementById('pause-btn');
        
        // 游戏统计元素
        const highScoreElement = document.getElementById('high-score');
        const gamesPlayedElement = document.getElementById('games-played');
        const totalScoreElement = document.getElementById('total-score');
        const averageScoreElement = document.getElementById('average-score');
        
        // 初始化游戏统计
        function initGameStats() {
            const stats = JSON.parse(localStorage.getItem('snakeGameStats')) || {
                highScore: 0,
                gamesPlayed: 0,
                totalScore: 0
            };
            updateStatsDisplay(stats);
        }
        
        // 更新统计显示
        function updateStatsDisplay(stats) {
            highScoreElement.textContent = stats.highScore;
            gamesPlayedElement.textContent = stats.gamesPlayed;
            totalScoreElement.textContent = stats.totalScore;
            averageScoreElement.textContent = stats.gamesPlayed > 0 ? Math.round(stats.totalScore / stats.gamesPlayed) : 0;
        }
        
        // 更新游戏统计
        function updateGameStats(score) {
            const stats = JSON.parse(localStorage.getItem('snakeGameStats')) || {
                highScore: 0,
                gamesPlayed: 0,
                totalScore: 0
            };
            
            stats.gamesPlayed++;
            stats.totalScore += score;
            stats.highScore = Math.max(stats.highScore, score);
            
            localStorage.setItem('snakeGameStats', JSON.stringify(stats));
            updateStatsDisplay(stats);
        }

        let gridSize = 20;
        let tileCount = canvas.width / gridSize;
        let gameSpeed = 150;
        let gameInterval;
        let isPaused = false;

        // 持久化数据
        let gameStats = {
            highScore: 0,
            gameCount: 0,
            totalScore: 0,
            recentScores: []
        };

        // 成就系统
        const achievements = [
            { score: 100, message: '新手入门' },
            { score: 500, message: '熟练玩家' },
            { score: 1000, message: '大师级别' },
            { score: 2000, message: '传奇王者' }
        ];
        let unlockedAchievements = new Set();

        // 皮肤系统
        const skins = {
            blue: { head: '#5568d3', body: '#667eea' },
            red: { head: '#e84393', body: '#ff6b6b' },
            green: { head: '#2ed573', body: '#4ecdc4' },
            yellow: { head: '#f39c12', body: '#f9ca24' },
            purple: { head: '#6c5ce7', body: '#a29bfe' }
        };
        let currentSkin = 'blue';

// 皮肤切换事件监听
document.querySelectorAll('.skin-preview').forEach(preview => {
    preview.addEventListener('click', () => {
        const skinId = preview.getAttribute('data-skin');
        if (skinId) {
            currentSkin = skinId;
            // 更新激活状态
            document.querySelectorAll('.skin-preview').forEach(p => p.classList.remove('active'));
            preview.classList.add('active');
        }
    });
});

        let snake = [
            {x: 10, y: 10}
        ];
        let food = {};
        let obstacles = [];
        let dx = 0;
        let dy = 0;
        let score = 0;
        let gameRunning = true;

        function randomFood() {
            const foodTypes = [
                { color: '#ff6b6b', value: 10 },
                { color: '#4ecdc4', value: 20 },
                { color: '#45b7d1', value: 30 },
                { color: '#f9ca24', value: 50 }
            ];
            
            const foodType = foodTypes[Math.floor(Math.random() * foodTypes.length)];
            food = {
                x: Math.floor(Math.random() * tileCount),
                y: Math.floor(Math.random() * tileCount),
                color: foodType.color,
                value: foodType.value
            };
            
            // 有一定概率生成障碍
            if (Math.random() < 0.1) {
                generateObstacle();
            }
        }

        function generateObstacle() {
            const obstacle = {
                x: Math.floor(Math.random() * tileCount),
                y: Math.floor(Math.random() * tileCount)
            };
            
            // 确保障碍不在蛇身上
            for (let segment of snake) {
                if (segment.x === obstacle.x && segment.y === obstacle.y) {
                    return generateObstacle();
                }
            }
            
            obstacles.push(obstacle);
        }

        function drawGame() {
            clearCanvas();
            drawSnake();
            drawFood();
            drawObstacles();
            drawScore();
        }

        function clearCanvas() {
            ctx.fillStyle = '#f0f0f0';
            ctx.fillRect(0, 0, canvas.width, canvas.height);
        }

        function drawSnake() {
            snake.forEach((segment, index) => {
                if (index === 0) {
                    ctx.fillStyle = skins[currentSkin].head;
                } else {
                    ctx.fillStyle = skins[currentSkin].body;
                }
                ctx.fillRect(segment.x * gridSize, segment.y * gridSize, gridSize - 2, gridSize - 2);
            });
        }

        function drawFood() {
            ctx.fillStyle = food.color || '#ff6b6b';
            ctx.fillRect(food.x * gridSize, food.y * gridSize, gridSize - 2, gridSize - 2);
        }

        function drawObstacles() {
            ctx.fillStyle = '#2d3436';
            obstacles.forEach(obstacle => {
                ctx.fillRect(obstacle.x * gridSize, obstacle.y * gridSize, gridSize - 2, gridSize - 2);
            });
        }

        function drawScore() {
            scoreElement.textContent = score;
        }

        function moveSnake() {
            if (!gameRunning || isPaused) return;

            const head = {x: snake[0].x + dx, y: snake[0].y + dy};

            // 检查墙壁碰撞
            if (head.x < 0 || head.x >= tileCount || head.y < 0 || head.y >= tileCount) {
                gameOver();
                return;
            }

            // 检查自身碰撞
            for (let segment of snake) {
                if (head.x === segment.x && head.y === segment.y) {
                    gameOver();
                    return;
                }
            }

            // 检查障碍碰撞
            for (let obstacle of obstacles) {
                if (head.x === obstacle.x && head.y === obstacle.y) {
                    gameOver();
                    return;
                }
            }

            snake.unshift(head);

            // 检查是否吃到食物
            if (head.x === food.x && head.y === food.y) {
                score += food.value || 10;
                checkAchievements();
                playSound(eatSound);
                randomFood();
            } else {
                snake.pop();
            }
        }

        function gameOver() {
            gameRunning = false;
            finalScoreElement.textContent = score;
            gameOverElement.classList.add('show');
            playSound(gameOverSound);
            updateGameStats(score);
        }

        function restartGame() {
            snake = [{x: Math.floor(tileCount / 2), y: Math.floor(tileCount / 2)}];
            obstacles = [];
            dx = 0;
            dy = 0;
            score = 0;
            gameRunning = true;
            isPaused = false;
            gameOverElement.classList.remove('show');
            stopGameLoop();
            randomFood();
            
            // 开始倒计时
            startCountdown();
        }

        function startCountdown() {
            let countdown = 3;
            countdownElement.textContent = countdown;
            countdownElement.classList.add('show');
            
            const countdownInterval = setInterval(() => {
                countdown--;
                if (countdown > 0) {
                    countdownElement.textContent = countdown;
                } else {
                    clearInterval(countdownInterval);
                    countdownElement.classList.remove('show');
                    startGameLoop();
                }
            }, 1000);
        }

        function changeDirection(event) {
            if (!gameRunning) return;

            const LEFT_KEY = 37;
            const RIGHT_KEY = 39;
            const UP_KEY = 38;
            const DOWN_KEY = 40;

            const keyPressed = event.keyCode;
            const goingUp = dy === -1;
            const goingDown = dy === 1;
            const goingRight = dx === 1;
            const goingLeft = dx === -1;

            if (keyPressed === LEFT_KEY && !goingRight) {
                dx = -1;
                dy = 0;
            }
            if (keyPressed === UP_KEY && !goingDown) {
                dx = 0;
                dy = -1;
            }
            if (keyPressed === RIGHT_KEY && !goingLeft) {
                dx = 1;
                dy = 0;
            }
            if (keyPressed === DOWN_KEY && !goingUp) {
                dx = 0;
                dy = 1;
            }

            // WASD 支持
            if ((event.key === 'a' || event.key === 'A') && !goingRight) {
                dx = -1;
                dy = 0;
            }
            if ((event.key === 'w' || event.key === 'W') && !goingDown) {
                dx = 0;
                dy = -1;
            }
            if ((event.key === 'd' || event.key === 'D') && !goingLeft) {
                dx = 1;
                dy = 0;
            }
            if ((event.key === 's' || event.key === 'S') && !goingUp) {
                dx = 0;
                dy = 1;
            }

            // 暂停/继续游戏
            if ((event.key === 'p' || event.key === 'P') && gameRunning) {
                isPaused = !isPaused;
                if (isPaused) {
                    stopGameLoop();
                } else {
                    startGameLoop();
                }
            }
        }

        // 持久化存储函数
        function loadGameStats() {
            const savedStats = localStorage.getItem('snakeGameStats');
            if (savedStats) {
                gameStats = JSON.parse(savedStats);
                updateStatsDisplay();
            }
        }

        function saveGameStats() {
            localStorage.setItem('snakeGameStats', JSON.stringify(gameStats));
        }

        function checkAchievements() {
            achievements.forEach(achievement => {
                if (score >= achievement.score && !unlockedAchievements.has(achievement.message)) {
                    unlockedAchievements.add(achievement.message);
                    showAchievement(achievement.message);
                }
            });
        }

        function showAchievement(message) {
            achievementTextElement.textContent = message;
            achievementElement.classList.add('show');
            playSound(achievementSound);
            setTimeout(() => {
                achievementElement.classList.remove('show');
            }, 3000);
        }

        function updateGameStats(finalScore) {
            gameStats.gameCount++;
            gameStats.totalScore += finalScore;
            
            if (finalScore > gameStats.highScore) {
                gameStats.highScore = finalScore;
            }
            
            gameStats.recentScores.unshift(finalScore);
            if (gameStats.recentScores.length > 10) {
                gameStats.recentScores.pop();
            }
            
            saveGameStats();
            updateStatsDisplay();
        }

        function updateStatsDisplay() {
            document.getElementById('highScore').textContent = gameStats.highScore;
            document.getElementById('gameCount').textContent = gameStats.gameCount;
            document.getElementById('totalScore').textContent = gameStats.totalScore;
            
            const averageScore = gameStats.gameCount > 0 
                ? Math.floor(gameStats.totalScore / gameStats.gameCount) 
                : 0;
            document.getElementById('averageScore').textContent = averageScore;
            
            const recentScoresElement = document.getElementById('recentScores');
            recentScoresElement.innerHTML = '';
            
            gameStats.recentScores.forEach((score, index) => {
                const scoreItem = document.createElement('div');
                scoreItem.className = 'stats-item';
                scoreItem.innerHTML = `
                    <span class="stats-label">第${index + 1}次:</span>
                    <span class="stats-value">${score}</span>
                `;
                recentScoresElement.appendChild(scoreItem);
            });
        }

        // 配置事件监听器
        difficultySelect.addEventListener('change', updateDifficulty);
        speedSlider.addEventListener('input', updateSpeed);
        canvasSizeSelect.addEventListener('change', updateCanvasSize);

        function updateDifficulty() {
            const difficulty = difficultySelect.value;
            switch (difficulty) {
                case 'easy':
                    gameSpeed = 200;
                    speedSlider.value = 200;
                    speedValueElement.textContent = '200ms';
                    break;
                case 'medium':
                    gameSpeed = 150;
                    speedSlider.value = 150;
                    speedValueElement.textContent = '150ms';
                    break;
                case 'hard':
                    gameSpeed = 100;
                    speedSlider.value = 100;
                    speedValueElement.textContent = '100ms';
                    break;
            }
            restartGame();
        }

        function updateSpeed() {
            gameSpeed = speedSlider.value;
            speedValueElement.textContent = gameSpeed + 'ms';
            difficultySelect.value = 'custom';
            restartGame();
        }

        function updateCanvasSize() {
            const size = canvasSizeSelect.value;
            canvas.width = size;
            canvas.height = size;
            canvasSizeValueElement.textContent = size + 'x' + size;
            gridSize = size <= 400 ? 20 : 30;
            tileCount = canvas.width / gridSize;
            restartGame();
        }

        function startGameLoop() {
            gameInterval = setInterval(() => {
                moveSnake();
                drawGame();
            }, gameSpeed);
        }

        function stopGameLoop() {
            clearInterval(gameInterval);
        }

        // 游戏暂停状态（已在上方声明）
        
        // 暂停/继续按钮事件
        pauseBtn.addEventListener('click', () => {
            isPaused = !isPaused;
            pauseBtn.textContent = isPaused ? '继续' : '暂停';
            if (isPaused) {
                stopGameLoop();
            } else {
                startGameLoop();
            }
        });
        
        document.addEventListener('keydown', changeDirection);
        initGameStats();
        randomFood();
        startGameLoop();
    </script>
</body>
</html>

