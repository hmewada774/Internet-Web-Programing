$(document).ready(function() {
    const canvas = $("#snakeGame")[0];
    const ctx = canvas.getContext("2d");
    const grid = 20;
    
    let snake, food, dx, dy, score, gameInterval;

    function init() {
        // Clear any existing game loop
        if (gameInterval) clearInterval(gameInterval);

        // Reset variables
        score = 0;
        $('#score').text(score);
        dx = grid;
        dy = 0;
        
        // Initial snake position
        snake = [{x: 160, y: 160}, {x: 140, y: 160}, {x: 120, y: 160}];
        
        createFood();
        
        // Speed: 150ms is slower and more beginner-friendly
        gameInterval = setInterval(draw, 150); 
    }

    function createFood() {
        food = {
            x: Math.floor(Math.random() * (canvas.width / grid)) * grid,
            y: Math.floor(Math.random() * (canvas.height / grid)) * grid
        };
    }

    function draw() {
        const head = { x: snake[0].x + dx, y: snake[0].y + dy };

        // Wall or Self Collision
        if (head.x < 0 || head.x >= canvas.width || head.y < 0 || head.y >= canvas.height || collision(head, snake)) {
            clearInterval(gameInterval);
            alert("Game Over! Final Score: " + score);
            return;
        }

        snake.unshift(head);

        if (head.x === food.x && head.y === food.y) {
            score += 10;
            $('#score').text(score);
            createFood();
        } else {
            snake.pop();
        }

        // Draw Canvas
        ctx.fillStyle = "black";
        ctx.fillRect(0, 0, canvas.width, canvas.height);

        // Draw Food
        ctx.fillStyle = "#ff4d4d";
        ctx.fillRect(food.x, food.y, grid - 2, grid - 2);

        // Draw Snake
        ctx.fillStyle = "#00ff88";
        snake.forEach(part => ctx.fillRect(part.x, part.y, grid - 2, grid - 2));
    }

    function collision(head, array) {
        return array.some(part => part.x === head.x && part.y === head.y);
    }

    // Input Handling
    $(document).keydown(function(e) {
        const key = e.which;
        if (key === 37 && dx === 0) { dx = -grid; dy = 0; } // Left
        else if (key === 38 && dy === 0) { dx = 0; dy = -grid; } // Up
        else if (key === 39 && dx === 0) { dx = grid; dy = 0; } // Right
        else if (key === 40 && dy === 0) { dx = 0; dy = grid; } // Down
    });

    // Button Listener
    $("#restartBtn").click(function() {
        init();
        $(this).blur(); // Remove focus so spacebar/arrows don't trigger the button
    });

    // Start the game for the first time
    init();
});