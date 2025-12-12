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
        
        h1 {
            color: #333;
            margin-bottom: 20px;
            font-size: 32px;
        }
        
        .score {
            font-size: 24px;
            color: #667eea;
            margin-bottom: 10px;
            font-weight: bold;
        }
        
        .high-score {
            font-size: 18px;
            color: #764ba2;
            margin-bottom: 10px;
            font-weight: bold;
        }
        
        .skin-selector {
            margin-bottom: 20px;
            display: flex;
            justify-content: center;
            gap: 10px;
            align-items: center;
        }
        
        .skin-option {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            cursor: pointer;
            border: 3px solid transparent;
            transition: border-color 0.3s;
        }
        
        .skin-option.selected {
            border-color: #333;
        }
        
        .countdown {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 100px;
            font-weight: bold;
            color: rgba(102, 126, 234, 0.8);
            z-index: 100;
            display: none;
        }
        
        .countdown.show {
            display: block;
        }
        
        .achievement {
            position: absolute;
            top: 20%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: rgba(102, 126, 234, 0.9);
            color: white;
            padding: 20px 40px;
            border-radius: 10px;
            font-size: 24px;
            font-weight: bold;
            display: none;
            animation: fadeInOut 2s ease-in-out;
        }
        
        .achievement.show {
            display: block;
        }
        
        @keyframes fadeInOut {
            0% { opacity: 0; transform: translate(-50%, -50%) scale(0.8); }
            20% { opacity: 1; transform: translate(-50%, -50%) scale(1); }
            80% { opacity: 1; transform: translate(-50%, -50%) scale(1); }
            100% { opacity: 0; transform: translate(-50%, -50%) scale(0.8); }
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
        
        .stats {
            margin-top: 20px;
            display: flex;
            justify-content: center;
            gap: 30px;
            font-size: 14px;
            color: #666;
        }
        
        .stat-item {
            text-align: center;
        }
        
        .stat-label {
            font-weight: bold;
            display: block;
        }
        
        .stat-value {
            color: #667eea;
            font-weight: bold;
        }
        
        .game-history {
            margin-top: 30px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
            padding: 0 20px;
        }
        
        .history-title {
            font-weight: bold;
            color: #333;
            margin-bottom: 10px;
            font-size: 16px;
        }
        
        .history-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }
        
        .history-table th {
            background-color: #667eea;
            color: white;
            padding: 8px;
            text-align: left;
        }
        
        .history-table td {
            padding: 8px;
            border-bottom: 1px solid #eee;
            color: #666;
        }
        
        .history-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        
        .settings {
            margin-bottom: 20px;
            display: flex;
            justify-content: center;
            gap: 20px;
            align-items: center;
        }
        
        .setting-group {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 5px;
        }
        
        .setting-label {
            font-size: 14px;
            color: #666;
            font-weight: bold;
        }
        
        .difficulty-select, .canvas-size-select {
            padding: 5px 10px;
            border: 2px solid #667eea;
            border-radius: 5px;
            background: white;
            color: #667eea;
            font-size: 14px;
            cursor: pointer;
        }
        
        .difficulty-select:focus, .canvas-size-select:focus {
            outline: none;
            border-color: #5568d3;
        }
        
        .game-over {
            display: none;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: rgba(255, 255, 255, 0.95);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 0 30px rgba(0, 0, 0, 0.4);
            text-align: center;
            font-size: 28px;
            font-weight: bold;
            color: #333;
            z-index: 1000;
        }
        
        .game-over.show {
            animation: fadeIn 0.3s ease-in-out;
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translate(-50%, -50%) scale(0.8);
            }
            to {
                opacity: 1;
                transform: translate(-50%, -50%) scale(1);
            }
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
        <div class="settings">
            <div class="setting-group">
                <label class="setting-label">难度等级</label>
                <select id="difficultySelect" class="difficulty-select">
                    <option value="easy">简单</option>
                    <option value="medium" selected>中等</option>
                    <option value="hard">困难</option>
                </select>
            </div>
            <div class="setting-group">
                <label class="setting-label">画布大小</label>
                <select id="canvasSizeSelect" class="canvas-size-select">
                    <option value="400x400">400x400</option>
                    <option value="600x600">600x600</option>
                    <option value="800x600">800x600</option>
                </select>
            </div>
            <div class="setting-group">
                <label class="setting-label">蛇皮肤</label>
                <div class="skin-selector">
                    <div class="skin-option selected" id="skin-blue" style="background: #667eea;"></div>
                    <div class="skin-option" id="skin-green" style="background: #4ecdc4;"></div>
                    <div class="skin-option" id="skin-purple" style="background: #9b59b6;"></div>
                    <div class="skin-option" id="skin-red" style="background: #e74c3c;"></div>
                    <div class="skin-option" id="skin-orange" style="background: #f39c12;"></div>
                </div>
            </div>
        </div>
        <div class="score">得分: <span id="score">0</span></div>
        <div class="high-score">最高分: <span id="highScore">0</span></div>
        <canvas id="gameCanvas" width="400" height="400"></canvas>
        <div class="controls">
            使用方向键或 WASD 控制蛇的移动 | 按空格键暂停/继续
        </div>
        <div class="stats" id="stats">
            <div class="stat-item">
                <span class="stat-label">总游戏次数</span>
                <span class="stat-value" id="stat-total-games">0</span>
            </div>
            <div class="stat-item">
                <span class="stat-label">总得分</span>
                <span class="stat-value" id="stat-total-score">0</span>
            </div>
            <div class="stat-item">
                <span class="stat-label">平均得分</span>
                <span class="stat-value" id="stat-average-score">0</span>
            </div>
        </div>
        <div class="game-history">
            <div class="history-title">最近10次游戏记录</div>
            <table class="history-table">
                <thead>
                    <tr>
                        <th>时间</th>
                        <th>得分</th>
                        <th>难度</th>
                    </tr>
                </thead>
                <tbody id="history-body">
                    <!-- 记录将动态生成 -->
                </tbody>
            </table>
        </div>
    </div>
    
    <div class="countdown" id="countdown">3</div>
    
    <div class="achievement" id="achievement">🎉 恭喜！你达到了 100 分！</div>
    
    <div class="game-over" id="gameOver">
        <div style="color: #e74c3c; margin-bottom: 15px;">😵 游戏结束！</div>
        <div style="font-size: 20px; margin-bottom: 15px; color: #666;">得分: <span id="finalScore" style="color: #667eea;">0</span></div>
        <button id="restart" onclick="startGameWithCountdown()" style="padding: 10px 20px; font-size: 18px; background-color: #667eea; color: white; border: none; border-radius: 5px; cursor: pointer;">重新开始</button>
    </div>

    <script>
        const canvas = document.getElementById('gameCanvas');
        const ctx = canvas.getContext('2d');
        const scoreElement = document.getElementById('score');
        const gameOverElement = document.getElementById('gameOver');
        const finalScoreElement = document.getElementById('finalScore');
        const highScoreElement = document.getElementById('highScore');
        const difficultySelect = document.getElementById('difficultySelect');
        const canvasSizeSelect = document.getElementById('canvasSizeSelect');

        const gridSize = 20;
        let tileCount = canvas.width / gridSize;

        let snake = [
            {x: 10, y: 10}
        ];
        let food = {};
        let obstacles = [];
        let dx = 0;
        let dy = 0;
        let score = 0;
        let gameRunning = false;
        let gamePaused = false;
        let gameInterval;
        let difficulty = 'medium';
        let speed = 200; // ms per move
        let snakeColor = '#667eea';
        let snakeHeadColor = '#5568d3';
        let lastAchievement = 0;
        
        // 持久化数据
        let highScore = parseInt(localStorage.getItem('snakeHighScore')) || 0;
        let gameHistory = JSON.parse(localStorage.getItem('snakeGameHistory')) || [];
        let gameStats = JSON.parse(localStorage.getItem('snakeGameStats')) || {
            totalGames: 0,
            totalScore: 0,
            bestScore: 0,
            averageScore: 0
        };
        
        // 音效系统
        const audioContext = new (window.AudioContext || window.webkitAudioContext)();
        
        function playSound(frequency, duration, type = 'sine') {
            const oscillator = audioContext.createOscillator();
            const gainNode = audioContext.createGain();
            
            oscillator.connect(gainNode);
            gainNode.connect(audioContext.destination);
            
            oscillator.type = type;
            oscillator.frequency.setValueAtTime(frequency, audioContext.currentTime);
            
            gainNode.gain.setValueAtTime(0.1, audioContext.currentTime);
            gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + duration);
            
            oscillator.start(audioContext.currentTime);
            oscillator.stop(audioContext.currentTime + duration);
        }
        
        // 初始化最高分显示
        highScoreElement.textContent = highScore;
        
        // 初始化统计信息
        function updateStats() {
            document.getElementById('stat-total-games').textContent = gameStats.totalGames;
            document.getElementById('stat-total-score').textContent = gameStats.totalScore;
            document.getElementById('stat-average-score').textContent = gameStats.averageScore;
        }
        
        // 初始化游戏记录
        function renderGameHistory() {
            const historyBody = document.getElementById('history-body');
            historyBody.innerHTML = '';
            
            // 按时间倒序显示
            const sortedHistory = [...gameHistory].reverse();
            
            sortedHistory.forEach(game => {
                const row = document.createElement('tr');
                
                const dateCell = document.createElement('td');
                dateCell.textContent = new Date(game.timestamp).toLocaleString();
                row.appendChild(dateCell);
                
                const scoreCell = document.createElement('td');
                scoreCell.textContent = game.score;
                row.appendChild(scoreCell);
                
                const difficultyCell = document.createElement('td');
                difficultyCell.textContent = game.difficulty;
                row.appendChild(difficultyCell);
                
                historyBody.appendChild(row);
            });
        }
        
        updateStats();
        renderGameHistory();

        function generateObstacles() {
            obstacles = [];
            const obstacleCount = Math.floor(tileCount / 10);
            
            for (let i = 0; i < obstacleCount; i++) {
                const obstacle = {
                    x: Math.floor(Math.random() * tileCount),
                    y: Math.floor(Math.random() * tileCount)
                };
                
                // 确保障碍物不生成在蛇身上
                const collision = snake.some(segment => segment.x === obstacle.x && segment.y === obstacle.y);
                if (!collision) {
                    obstacles.push(obstacle);
                }
            }
        }
        
        function randomFood() {
            const foodTypes = [
                { type: 'normal', color: '#ff6b6b', score: 10 },
                { type: 'gold', color: '#ffd93d', score: 20 },
                { type: 'silver', color: '#95a5a6', score: 15 }
            ];
            
            const randomType = foodTypes[Math.floor(Math.random() * foodTypes.length)];
            food = {
                x: Math.floor(Math.random() * tileCount),
                y: Math.floor(Math.random() * tileCount),
                type: randomType.type,
                color: randomType.color,
                scoreValue: randomType.score
            };
            
            // 确保食物不生成在蛇身上或障碍物上
            const collision = snake.some(segment => segment.x === food.x && segment.y === food.y) || 
                           obstacles.some(obstacle => obstacle.x === food.x && obstacle.y === food.y);
            if (collision) {
                randomFood();
            }
        }

        function drawGame() {
            clearCanvas();
            drawSnake();
            drawFood();
            drawObstacles();
            drawScore();
        }
        
        function drawObstacles() {
            ctx.fillStyle = '#2c3e50';
            obstacles.forEach(obstacle => {
                ctx.fillRect(obstacle.x * gridSize, obstacle.y * gridSize, gridSize - 2, gridSize - 2);
            });
        }

        function clearCanvas() {
            ctx.fillStyle = '#f0f0f0';
            ctx.fillRect(0, 0, canvas.width, canvas.height);
        }

        function drawSnake() {
            snake.forEach((segment, index) => {
                if (index === 0) {
                    ctx.fillStyle = snakeHeadColor;
                } else {
                    ctx.fillStyle = snakeColor;
                }
                ctx.fillRect(segment.x * gridSize, segment.y * gridSize, gridSize - 2, gridSize - 2);
            });
        }

        function drawFood() {
            ctx.fillStyle = food.color;
            ctx.fillRect(food.x * gridSize, food.y * gridSize, gridSize - 2, gridSize - 2);
        }

        function drawScore() {
            scoreElement.textContent = score;
        }

        function moveSnake() {
            if (!gameRunning) return;

            const head = {x: snake[0].x + dx, y: snake[0].y + dy};

            // 检查墙壁碰撞
            if (head.x < 0 || head.x >= tileCount || head.y < 0 || head.y >= tileCount) {
                playSound(200, 0.3, 'sawtooth'); // 游戏结束音效
                gameOver();
                return;
            }

            // 检查自身碰撞
            for (let segment of snake) {
                if (head.x === segment.x && head.y === segment.y) {
                    playSound(200, 0.3, 'sawtooth'); // 游戏结束音效
                    gameOver();
                    return;
                }
            }
            
            // 检查障碍物碰撞
            for (let obstacle of obstacles) {
                if (head.x === obstacle.x && head.y === obstacle.y) {
                    playSound(200, 0.3, 'sawtooth'); // 游戏结束音效
                    gameOver();
                    return;
                }
            }

            snake.unshift(head);

            // 检查是否吃到食物
            if (head.x === food.x && head.y === food.y) {
                score += food.scoreValue;
                playSound(800, 0.1); // 吃到食物的音效
                checkAchievements();
                randomFood();
            } else {
                snake.pop();
            }
        }

        function gameOver() {
            gameRunning = false;
            finalScoreElement.textContent = score;
            
            // 更新最高分
            if (score > highScore) {
                highScore = score;
                highScoreElement.textContent = highScore;
                localStorage.setItem('snakeHighScore', highScore);
                gameStats.bestScore = highScore;
            }
            
            // 更新游戏统计
            gameStats.totalGames++;
            gameStats.totalScore += score;
            gameStats.averageScore = Math.round(gameStats.totalScore / gameStats.totalGames);
            
            // 添加到游戏历史记录
            gameHistory.push({
                score: score,
                date: new Date().toISOString(),
                difficulty: difficulty
            });
            
            // 只保留最近10条记录
            if (gameHistory.length > 10) {
                gameHistory.shift();
            }
            
            // 保存到localStorage
            localStorage.setItem('snakeGameHistory', JSON.stringify(gameHistory));
            localStorage.setItem('snakeGameStats', JSON.stringify(gameStats));
            
            // 更新统计信息
            updateStats();
            renderGameHistory();
            
            gameOverElement.classList.add('show');
        }

        function startGameWithCountdown() {
            const countdownElement = document.getElementById('countdown');
            countdownElement.classList.add('show');
            let count = 3;
            
            const countdownInterval = setInterval(() => {
                count--;
                if (count > 0) {
                    countdownElement.textContent = count;
                } else {
                    clearInterval(countdownInterval);
                    countdownElement.classList.remove('show');
                    restartGame();
                }
            }, 1000);
        }
        
        function restartGame() {
            snake = [{x: Math.floor(tileCount / 2), y: Math.floor(tileCount / 2)}];
            dx = 0;
            dy = 0;
            score = 0;
            gameRunning = false;
            gamePaused = false;
            gameOverElement.classList.remove('show');
            generateObstacles();
            randomFood();
            drawGame();
        }

        function changeDirection(event) {
            // 防止事件冒泡和默认行为
            event.preventDefault();
            
            const goingUp = dy === -1;
            const goingDown = dy === 1;
            const goingRight = dx === 1;
            const goingLeft = dx === -1;
            
            // 如果游戏未运行，允许直接设置初始方向，不做反向移动限制
            const allowAnyDirection = !gameRunning;

            // 处理箭头键
            switch(event.keyCode) {
                case 37: // 左箭头
                    if (allowAnyDirection || !goingRight) {
                        dx = -1;
                        dy = 0;
                    }
                    break;
                case 38: // 上箭头
                    if (allowAnyDirection || !goingDown) {
                        dx = 0;
                        dy = -1;
                    }
                    break;
                case 39: // 右箭头
                    if (allowAnyDirection || !goingLeft) {
                        dx = 1;
                        dy = 0;
                    }
                    break;
                case 40: // 下箭头
                    if (allowAnyDirection || !goingUp) {
                        dx = 0;
                        dy = 1;
                    }
                    break;
            }

            // 处理 WASD 键
            switch(event.key.toLowerCase()) {
                case 'a': // 左
                    if (allowAnyDirection || !goingRight) {
                        dx = -1;
                        dy = 0;
                    }
                    break;
                case 'w': // 上
                    if (allowAnyDirection || !goingDown) {
                        dx = 0;
                        dy = -1;
                    }
                    break;
                case 'd': // 右
                    if (allowAnyDirection || !goingLeft) {
                        dx = 1;
                        dy = 0;
                    }
                    break;
                case 's': // 下
                    if (allowAnyDirection || !goingUp) {
                        dx = 0;
                        dy = 1;
                    }
                    break;
            }
        }

        // 难度等级变更事件
        difficultySelect.addEventListener('change', (e) => {
            difficulty = e.target.value;
            updateSpeed();
        });
        
        // 画布尺寸变更事件
        canvasSizeSelect.addEventListener('change', (e) => {
            const [width, height] = e.target.value.split('x');
            canvas.width = parseInt(width);
            canvas.height = parseInt(height);
            tileCount = canvas.width / gridSize;
            restartGame();
        });
        
        // 皮肤选择事件
        document.querySelectorAll('.skin-option').forEach(option => {
            option.addEventListener('click', (e) => {
                document.querySelectorAll('.skin-option').forEach(opt => opt.classList.remove('selected'));
                e.target.classList.add('selected');
                
                const skinId = e.target.id;
                switch(skinId) {
                    case 'skin-blue':
                        snakeColor = '#667eea';
                        snakeHeadColor = '#5568d3';
                        break;
                    case 'skin-green':
                        snakeColor = '#4ecdc4';
                        snakeHeadColor = '#3b948f';
                        break;
                    case 'skin-purple':
                        snakeColor = '#9b59b6';
                        snakeHeadColor = '#8e44ad';
                        break;
                    case 'skin-red':
                        snakeColor = '#e74c3c';
                        snakeHeadColor = '#c0392b';
                        break;
                    case 'skin-orange':
                        snakeColor = '#f39c12';
                        snakeHeadColor = '#e67e22';
                        break;
                }
            });
        });
        
        // 检查成就
        function checkAchievements() {
            const achievementElement = document.getElementById('achievement');
            if (score >= 100 && lastAchievement < 100) {
                achievementElement.textContent = '🎉 恭喜！你达到了 100 分！';
                achievementElement.classList.add('show');
                setTimeout(() => achievementElement.classList.remove('show'), 2000);
                lastAchievement = 100;
                playSound(600, 0.2);
            } else if (score >= 200 && lastAchievement < 200) {
                achievementElement.textContent = '🏆 恭喜！你达到了 200 分！';
                achievementElement.classList.add('show');
                setTimeout(() => achievementElement.classList.remove('show'), 2000);
                lastAchievement = 200;
                playSound(700, 0.2);
            } else if (score >= 300 && lastAchievement < 300) {
                achievementElement.textContent = '🎖️ 恭喜！你达到了 300 分！';
                achievementElement.classList.add('show');
                setTimeout(() => achievementElement.classList.remove('show'), 2000);
                lastAchievement = 300;
                playSound(800, 0.2);
            }
        }
        
        // 暂停功能
        document.addEventListener('keydown', (e) => {
            if (e.keyCode === 32) { // 空格键
                e.preventDefault();
                togglePause();
            }
        });
        
        function updateSpeed() {
            switch(difficulty) {
                case 'easy': speed = 250; break;
                case 'medium': speed = 200; break;
                case 'hard': speed = 150; break;
            }
            if (gameInterval) {
                clearInterval(gameInterval);
                gameInterval = setInterval(() => {
                    moveSnake();
                    drawGame();
                }, speed);
            }
        }
        
        function togglePause() {
            if (!gameRunning) return;
            gamePaused = !gamePaused;
            if (gamePaused) {
                clearInterval(gameInterval);
            } else {
                gameInterval = setInterval(() => {
                    moveSnake();
                    drawGame();
                }, speed);
            }
        }
        
        // 方向控制事件
        document.addEventListener('keydown', (e) => {
            // 确保游戏 canvas 获得焦点
            canvas.focus();
            
            // 处理游戏暂停和继续
            if (e.keyCode === 32) { // 空格键
                e.preventDefault();
                togglePause();
                return;
            }
            
            // 保存修改前的方向
            const prevDx = dx;
            const prevDy = dy;
            
            // 处理方向键输入
            changeDirection(e);
            
            // 当游戏未运行未暂停且方向发生有效变化时启动游戏
            if (!gameRunning && !gamePaused && (dx !== prevDx || dy !== prevDy) && (dx !== 0 || dy !== 0)) {
                gameRunning = true;
                gameInterval = setInterval(() => {
                    moveSnake();
                    drawGame();
                }, speed);
            }
        });
        
        // 让 canvas 可以获得焦点
        canvas.setAttribute('tabindex', '0');
        canvas.setAttribute('role', 'button');
        canvas.setAttribute('aria-label', '贪吃蛇游戏画布');
        randomFood();
        drawGame();
    </script>
</body>
</html>

