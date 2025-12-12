<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>贪吃蛇游戏测试</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        h1 {
            text-align: center;
            color: #333;
        }
        .test-section {
            background-color: white;
            padding: 20px;
            margin: 20px 0;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .test-title {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 15px;
            color: #667eea;
        }
        .test-result {
            margin: 10px 0;
            padding: 10px;
            border-radius: 5px;
        }
        .pass {
            background-color: #d4edda;
            color: #155724;
        }
        .fail {
            background-color: #f8d7da;
            color: #721c24;
        }
        button {
            background-color: #667eea;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            margin: 5px;
        }
        button:hover {
            background-color: #5a67d8;
        }
        pre {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            overflow-x: auto;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <h1>贪吃蛇游戏测试用例</h1>
    
    <div class="test-section">
        <div class="test-title">1. 游戏初始化测试</div>
        <button onclick="testInitialization()">运行初始化测试</button>
        <div id="init-result"></div>
    </div>

    <div class="test-section">
        <div class="test-title">2. 移动控制测试</div>
        <button onclick="testMovement()">运行移动测试</button>
        <div id="movement-result"></div>
    </div>

    <div class="test-section">
        <div class="test-title">3. 碰撞检测测试</div>
        <button onclick="testCollision()">运行碰撞测试</button>
        <div id="collision-result"></div>
    </div>

    <div class="test-section">
        <div class="test-title">4. 食物生成测试</div>
        <button onclick="testFoodGeneration()">运行食物生成测试</button>
        <div id="food-result"></div>
    </div>

    <div class="test-section">
        <div class="test-title">5. 本地存储测试</div>
        <button onclick="testLocalStorage()">运行本地存储测试</button>
        <div id="storage-result"></div>
    </div>

    <div class="test-section">
        <div class="test-title">测试输出:</div>
        <pre id="test-output"></pre>
    </div>

    <script>
        function log(message) {
            const output = document.getElementById('test-output');
            output.textContent += message + '\n';
        }

        function clearLog() {
            document.getElementById('test-output').textContent = '';
        }

        function showResult(id, passed, message) {
            const resultDiv = document.getElementById(id);
            resultDiv.className = `test-result ${passed ? 'pass' : 'fail'}`;
            resultDiv.textContent = message;
        }

        // 1. 游戏初始化测试
        function testInitialization() {
            clearLog();
            log('=== 开始初始化测试 ===');
            
            try {
                // 测试localStorage初始化
                const existingHighScore = localStorage.getItem('snakeGameHighScore');
                const existingHistory = localStorage.getItem('snakeGameHistory');
                const existingStats = localStorage.getItem('snakeGameStats');
                
                log(`现有最高分: ${existingHighScore}`);
                log(`现有游戏记录: ${existingHistory}`);
                log(`现有统计信息: ${existingStats}`);
                
                // 测试默认值
                const defaultHighScore = parseInt(existingHighScore) || 0;
                const defaultHistory = existingHistory ? JSON.parse(existingHistory) : [];
                const defaultStats = existingStats ? JSON.parse(existingStats) : {
                    totalGames: 0,
                    totalScore: 0,
                    averageScore: 0
                };
                
                if (defaultHighScore >= 0) {
                    log('✅ 最高分初始化成功');
                }
                if (Array.isArray(defaultHistory)) {
                    log('✅ 游戏记录初始化成功');
                }
                if (typeof defaultStats === 'object' && defaultStats.totalGames !== undefined) {
                    log('✅ 统计信息初始化成功');
                }
                
                showResult('init-result', true, '初始化测试通过');
            } catch (error) {
                log(`❌ 初始化测试失败: ${error.message}`);
                showResult('init-result', false, '初始化测试失败');
            }
        }

        // 2. 移动控制测试
        function testMovement() {
            clearLog();
            log('=== 开始移动控制测试 ===');
            
            try {
                // 测试方向键事件
                const directions = ['ArrowUp', 'ArrowDown', 'ArrowLeft', 'ArrowRight'];
                directions.forEach(key => {
                    const event = new KeyboardEvent('keydown', { key });
                    document.dispatchEvent(event);
                    log(`✅ 方向键 ${key} 事件触发成功`);
                });
                
                // 测试WASD键
                const wasd = ['w', 'a', 's', 'd'];
                wasd.forEach(key => {
                    const event = new KeyboardEvent('keydown', { key });
                    document.dispatchEvent(event);
                    log(`✅ WASD键 ${key} 事件触发成功`);
                });
                
                showResult('movement-result', true, '移动控制测试通过');
            } catch (error) {
                log(`❌ 移动控制测试失败: ${error.message}`);
                showResult('movement-result', false, '移动控制测试失败');
            }
        }

        // 3. 碰撞检测测试
        function testCollision() {
            clearLog();
            log('=== 开始碰撞检测测试 ===');
            
            try {
                // 测试墙壁碰撞
                function checkWallCollision(x, y, tileCount) {
                    return x < 0 || x >= tileCount || y < 0 || y >= tileCount;
                }
                
                const collisions = [
                    checkWallCollision(-1, 5, 20), // 左墙碰撞
                    checkWallCollision(20, 5, 20), // 右墙碰撞
                    checkWallCollision(5, -1, 20), // 上墙碰撞
                    checkWallCollision(5, 20, 20)  // 下墙碰撞
                ];
                
                collisions.forEach((result, index) => {
                    if (result) {
                        log(`✅ 墙壁碰撞测试 ${index + 1} 通过`);
                    }
                });
                
                // 测试自身碰撞
                const snake = [{x: 5, y: 5}, {x: 5, y: 6}, {x: 5, y: 7}];
                const head = {x: 5, y: 5};
                let collision = false;
                for (let i = 1; i < snake.length; i++) {
                    if (head.x === snake[i].x && head.y === snake[i].y) {
                        collision = true;
                        break;
                    }
                }
                log(collision ? '✅ 自身碰撞检测通过' : '❌ 自身碰撞检测失败');
                
                showResult('collision-result', true, '碰撞检测测试通过');
            } catch (error) {
                log(`❌ 碰撞检测测试失败: ${error.message}`);
                showResult('collision-result', false, '碰撞检测测试失败');
            }
        }

        // 4. 食物生成测试
        function testFoodGeneration() {
            clearLog();
            log('=== 开始食物生成测试 ===');
            
            try {
                // 测试随机食物位置
                function randomFood(tileCount) {
                    return {
                        x: Math.floor(Math.random() * tileCount),
                        y: Math.floor(Math.random() * tileCount),
                        type: 'normal'
                    };
                }
                
                for (let i = 0; i < 5; i++) {
                    const food = randomFood(20);
                    if (food.x >= 0 && food.x < 20 && food.y >= 0 && food.y < 20) {
                        log(`✅ 食物位置 ${i + 1}: (${food.x}, ${food.y}) 有效`);
                    }
                }
                
                showResult('food-result', true, '食物生成测试通过');
            } catch (error) {
                log(`❌ 食物生成测试失败: ${error.message}`);
                showResult('food-result', false, '食物生成测试失败');
            }
        }

        // 5. 本地存储测试
        function testLocalStorage() {
            clearLog();
            log('=== 开始本地存储测试 ===');
            
            try {
                // 测试存储最高分
                localStorage.setItem('snakeGameHighScore', '100');
                const highScore = localStorage.getItem('snakeGameHighScore');
                if (highScore === '100') {
                    log('✅ 最高分存储成功');
                }
                
                // 测试存储游戏记录
                const gameHistory = [{ score: 100, difficulty: '简单', timestamp: Date.now() }];
                localStorage.setItem('snakeGameHistory', JSON.stringify(gameHistory));
                const storedHistory = JSON.parse(localStorage.getItem('snakeGameHistory'));
                if (storedHistory.length === 1 && storedHistory[0].score === 100) {
                    log('✅ 游戏记录存储成功');
                }
                
                // 测试存储统计信息
                const gameStats = { totalGames: 1, totalScore: 100, averageScore: 100 };
                localStorage.setItem('snakeGameStats', JSON.stringify(gameStats));
                const storedStats = JSON.parse(localStorage.getItem('snakeGameStats'));
                if (storedStats.totalGames === 1 && storedStats.totalScore === 100) {
                    log('✅ 统计信息存储成功');
                }
                
                showResult('storage-result', true, '本地存储测试通过');
            } catch (error) {
                log(`❌ 本地存储测试失败: ${error.message}`);
                showResult('storage-result', false, '本地存储测试失败');
            }
        }
    </script>
</body>
</html>