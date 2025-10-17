<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Happy Birthday to me</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Dancing+Script:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --bg1: #e6f2ff;
            --bg2: #b3d9ff;
            --accent: #0066cc;
            --light-blue: #4da6ff;
            --dark-blue: #004d99;
            --gold: #ffd166;
        }

        * {
            box-sizing: border-box;
        }

        html, body {
            height: 100%; 
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(rgba(230, 242, 255, 0.8), rgba(179, 217, 255, 0.8)), 
                        url('./images/R8.jpg') no-repeat center center fixed;
            background-size: cover;
            background: position 100px;
            background-attachment: fixed;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            min-height: 100vh;
            position: relative;
        }

        .card-surprise {
            width: 100%;
            max-width: min(500px, 95vw);
            border-radius: clamp(16px, 4vw, 24px);
            padding: clamp(1rem, 4vw, 2rem);
            background: linear-gradient(180deg, rgba(255,255,255,0.95), rgba(255,255,255,0.85));
            box-shadow: 0 15px 40px rgba(0,0,0,0.2), 0 0 30px rgba(0, 102, 204, 0.4);
            border: 2px solid rgba(255,255,255,0.5);
            position: relative;
            overflow: hidden;
            backdrop-filter: blur(12px);
            margin: 0.5rem auto;
            transform: translateY(0);
            transition: transform 0.5s ease, box-shadow 0.5s ease;
        }

        .card-surprise:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 45px rgba(0,0,0,0.25), 0 0 35px rgba(0, 102, 204, 0.5);
        }

        h1.title {
            font-family: 'Dancing Script', cursive;
            font-size: clamp(28px, 8vw, 52px);
            margin: 0 0 clamp(0.25rem, 1.5vw, 0.5rem);
            color: var(--dark-blue);
            text-align: center;
            text-shadow: 0 2px 10px rgba(0, 102, 204, 0.4);
            word-break: break-word;
            line-height: 1.1;
            animation: titlePulse 3s ease-in-out infinite;
        }

        @keyframes titlePulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.03); }
            100% { transform: scale(1); }
        }

        p.lead {
            font-size: clamp(14px, 3.5vw, 20px);
            text-align: center;
            color: #333;
            margin-bottom: clamp(1rem, 3vw, 1.5rem);
            line-height: 1.4;
            font-weight: 500;
            padding: 0 clamp(0.5rem, 2vw, 1rem);
        }

        .birthday-image-container {
            position: relative;
            width: clamp(120px, 30vw, 200px);
            height: clamp(120px, 30vw, 200px);
            margin: 0 auto clamp(1rem, 3vw, 1.5rem);
            border-radius: 50%;
            padding: clamp(4px, 1.5vw, 8px);
            background: linear-gradient(45deg, var(--dark-blue), var(--light-blue), var(--accent));
            box-shadow: 0 0 20px rgba(0, 102, 204, 0.5);
        }

        .image-placeholder {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background: linear-gradient(45deg, #66b3ff, #99ccff);
            display: flex;
            justify-content: center;
            align-items: center;
            border: clamp(2px, 1vw, 4px) solid white;
        }

        
        .birthday-image-container .candle-container {
            position: relative;
            width: 100%;
            height: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 10;
        }

        .birthday-image-container .candle {
            width: 40px;
            height: 70px;
            background: linear-gradient(to right, #f0f0f0, #e0e0e0, #f0f0f0);
            border-radius: 3px 3px 0 0;
            position: relative;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        .birthday-image-container .candle::before {
            content: '';
            position: absolute;
            top: -12px;
            left: 50%;
            transform: translateX(-50%);
            width: 16px;
            height: 24px;
            background: #ffa500;
            border-radius: 50% 50% 20% 20%;
            box-shadow: 0 0 15px #ff8c00, 0 0 30px #ff4500;
            animation: flicker 1.5s infinite alternate;
        }

        .birthday-image-container .candle::after {
            content: '';
            position: absolute;
            top: -4px;
            left: 50%;
            transform: translateX(-50%);
            width: 4px;
            height: 12px;
            background: #ffeb3b;
            border-radius: 50% 50% 20% 20%;
            animation: flame 0.8s infinite alternate;
        }

        .birthday-image-container .wax-drip {
            position: absolute;
            width: 6px;
            height: 12px;
            background: #ffa500;
            border-radius: 0 0 3px 3px;
            top: 60px;
            left: 17px;
            opacity: 0.8;
        }

        .birthday-image-container .wax-drip:nth-child(2) {
            top: 65px;
            left: 14px;
            height: 8px;
            width: 8px;
        }

        .birthday-image-container .wax-drip:nth-child(3) {
            top: 68px;
            left: 20px;
            height: 6px;
            width: 5px;
        }

        .birthday-image-container .smoke {
            position: absolute;
            top: -20px;
            left: 50%;
            transform: translateX(-50%);
            width: 6px;
            height: 15px;
            background: rgba(200, 200, 200, 0.3);
            border-radius: 50%;
            animation: smoke 3s infinite ease-out;
            opacity: 0;
        }

        @keyframes flicker {
            0%, 100% {
                transform: translateX(-50%) scale(1);
                opacity: 0.9;
            }
            25% {
                transform: translateX(-50%) scale(1.05) translateX(1px);
                opacity: 1;
            }
            50% {
                transform: translateX(-50%) scale(0.95) translateX(-1px);
                opacity: 0.8;
            }
            75% {
                transform: translateX(-50%) scale(1.02) translateX(0.5px);
                opacity: 0.95;
            }
        }

        @keyframes flame {
            0%, 100% {
                height: 12px;
                background: #ffeb3b;
                box-shadow: 0 0 8px #ffeb3b, 0 0 16px #ff8c00;
            }
            50% {
                height: 14px;
                background: #ffff00;
                box-shadow: 0 0 12px #ffff00, 0 0 24px #ff4500;
            }
        }

        @keyframes smoke {
            0% {
                transform: translateX(-50%) translateY(0) scale(1);
                opacity: 0;
            }
            20% {
                opacity: 0.3;
            }
            100% {
                transform: translateX(-50%) translateY(-40px) scale(1.8);
                opacity: 0;
            }
        }

        .reveal-box {
            padding: clamp(0.75rem, 3vw, 1.5rem);
            border-radius: clamp(12px, 3vw, 18px);
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid rgba(0,0,0,0.05);
            box-shadow: inset 0 0 20px rgba(0, 102, 204, 0.15), 0 5px 15px rgba(0,0,0,0.05);
            margin-bottom: clamp(1rem, 3vw, 1.5rem);
            word-break: break-word;
            min-height: clamp(100px, 25vh, 140px);
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .reveal-box::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(255,255,255,0) 0%, rgba(255,255,255,0.4) 100%);
            z-index: 0;
        }

        .message {
            font-size: clamp(0.85rem, 3.5vw, 1.1rem);
            color: #2b2b2b;
            line-height: 1.5;
            white-space: pre-wrap;
            margin: 0;
            position: relative;
            z-index: 1;
        }

        .typing {
            border-right: .14em solid rgba(0,0,0,0.5);
            animation: caret 1s steps(1) infinite;
        }

        @keyframes caret {
            50% { border-color: transparent; }
        }

        .small-note {
            font-size: clamp(0.65rem, 2.5vw, 0.9rem);
            margin-top: clamp(0.5rem, 1.5vw, 0.75rem);
            color: #666;
            font-style: italic;
            position: relative;
            z-index: 1;
        }

        .button-container {
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: clamp(0.5rem, 2vw, 1rem);
            margin-top: clamp(1rem, 3vw, 1.5rem);
        }

        @media (min-width: 480px) {
            .button-container {
                flex-direction: row;
                flex-wrap: wrap;
            }
        }

        .btn-surprise {
            width: 100%;
            max-width: min(240px, 85vw);
            margin: 0 auto;
            display: block;
            border-radius: clamp(12px, 3vw, 16px);
            font-weight: 600;
            transition: all 0.3s ease;
            font-size: clamp(14px, 3.5vw, 17px);
            padding: clamp(0.6rem, 2.5vw, 0.9rem) clamp(1rem, 4vw, 1.5rem);
            position: relative;
            overflow: hidden;
            z-index: 1;
            min-height: clamp(44px, 10vw, 50px);
            background: linear-gradient(90deg, var(--accent), var(--light-blue));
            border: none;
            color: #fff;
            box-shadow: 0 6px 20px rgba(0, 102, 204, 0.4);
        }

        .btn-surprise:hover, .btn-surprise:active {
            transform: translateY(-2px) scale(1.03);
            box-shadow: 0 10px 25px rgba(0, 102, 204, 0.6);
        }

        .btn-surprise:disabled {
            opacity: 0.7;
            transform: none;
            box-shadow: 0 4px 15px rgba(0, 102, 204, 0.3);
        }

        #confetti-canvas {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 0;
        }

        .floating {
            position: fixed;
            bottom: -50px;
            font-size: clamp(16px, 4vw, 24px);
            color: var(--light-blue);
            animation: floatUp 8s linear infinite;
            opacity: 0.8;
            pointer-events: none;
            z-index: 1000;
            text-shadow: 0 0 8px rgba(255,255,255,0.8);
        }

        @keyframes floatUp {
            from {
                transform: translateY(0) scale(1) rotate(0deg);
                opacity: 1;
            }
            to {
                transform: translateY(-110vh) scale(1.3) rotate(180deg);
                opacity: 0;
            }
        }

        .signature {
            position: absolute;
            left: clamp(12px, 3vw, 20px);
            bottom: clamp(8px, 2vw, 16px);
            font-size: clamp(0.65rem, 2.5vw, 0.9rem);
            color: #888;
            font-style: italic;
        }

        .music-controls {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: clamp(6px, 2vw, 10px);
            margin-top: clamp(10px, 3vw, 15px);
        }

        .music-btn {
            background: transparent;
            border: none;
            color: var(--dark-blue);
            font-size: clamp(1.2rem, 4vw, 1.5rem);
            cursor: pointer;
            transition: all 0.3s ease;
            padding: clamp(4px, 1vw, 8px);
            min-width: clamp(32px, 8vw, 40px);
            min-height: clamp(32px, 8vw, 40px);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .music-btn:hover {
            transform: scale(1.1);
            color: var(--accent);
        }

        .progress-container {
            width: clamp(100px, 25vw, 150px);
            height: clamp(3px, 1vw, 5px);
            background: rgba(0, 102, 204, 0.2);
            border-radius: 5px;
            overflow: hidden;
        }

        .progress-bar {
            height: 100%;
            background: linear-gradient(90deg, var(--dark-blue), var(--accent));
            width: 0%;
            transition: width 0.1s linear;
        }

        .modal-content {
            background: linear-gradient(180deg, rgba(255,255,255,0.95), rgba(255,255,255,0.85));
            border-radius: clamp(16px, 4vw, 24px);
            border: 2px solid rgba(255,255,255,0.5);
            box-shadow: 0 15px 40px rgba(0,0,0,0.2), 0 0 30px rgba(0, 102, 204, 0.4);
            backdrop-filter: blur(12px);
        }

        .modal-header {
            border-bottom: 1px solid rgba(0,0,0,0.1);
            padding: 1.5rem 1.5rem 1rem;
        }

        .modal-title {
            font-family: 'Dancing Script', cursive;
            font-size: clamp(24px, 6vw, 32px);
            color: var(--dark-blue);
            text-align: center;
            width: 100%;
        }

        .modal-body {
            padding: 1.5rem;
        }

        .form-label {
            font-weight: 600;
            color: #333;
            margin-bottom: 0.5rem;
        }

        .form-control {
            border-radius: 12px;
            border: 1px solid rgba(0,0,0,0.1);
            padding: 0.75rem 1rem;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            box-shadow: 0 0 0 3px rgba(0, 102, 204, 0.2);
            border-color: var(--accent);
        }

        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }

        .btn-send {
            background: linear-gradient(90deg, var(--accent), var(--light-blue));
            border: none;
            color: white;
            font-weight: 600;
            padding: 0.75rem 1.5rem;
            border-radius: 12px;
            width: 100%;
            margin-top: 1rem;
            transition: all 0.3s ease;
        }

        .btn-send:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 102, 204, 0.4);
        }

        .btn-send:disabled {
            opacity: 0.7;
            transform: none;
        }

        .alert {
            border-radius: 12px;
            border: none;
            padding: 1rem 1.5rem;
            margin-top: 1rem;
        }

        .alert-success {
            background: rgba(40, 167, 69, 0.1);
            color: #155724;
        }

        .alert-danger {
            background: rgba(220, 53, 69, 0.1);
            color: #721c24;
        }

        
        @media (max-width: 360px) {
            body {
                padding: 0.25rem;
            }
            
            .card-surprise {
                padding: 0.75rem;
            }
            
            h1.title {
                font-size: 24px;
            }
            
            p.lead {
                font-size: 13px;
                margin-bottom: 0.75rem;
            }
            
            .birthday-image-container {
                width: 100px;
                height: 100px;
            }
            
            .reveal-box {
                padding: 0.6rem;
                min-height: 90px;
            }
            
            .message {
                font-size: 0.8rem;
                line-height: 1.4;
            }
            
            .modal-body {
                padding: 1rem;
            }
        }

        
        @media (max-width: 576px) {
            body {
                padding: 0.5rem;
            }
            
            .card-surprise {
                border-radius: 16px;
            }
            
            .btn-surprise {
                min-height: 44px;
            }
        }

        
        @media (min-width: 768px) {
            .card-surprise {
                max-width: 500px;
            }
        }

        
        @media (min-width: 992px) {
            .card-surprise:hover {
                transform: translateY(-10px);
            }
        }

        .sparkle {
            position: absolute;
            width: clamp(6px, 2vw, 10px);
            height: clamp(6px, 2vw, 10px);
            background: white;
            border-radius: 50%;
            box-shadow: 0 0 8px 2px white;
            animation: sparkle 2s linear infinite;
            pointer-events: none;
        }

        @keyframes sparkle {
            0% { opacity: 0; transform: scale(0) rotate(0deg); }
            50% { opacity: 1; transform: scale(1) rotate(180deg); }
            100% { opacity: 0; transform: scale(0) rotate(360deg); }
        }

        
        @media screen and (max-width: 768px) {
            body {
                -webkit-text-size-adjust: 100%;
            }
        }

        
        @media (hover: none) and (pointer: coarse) {
            .btn-surprise:hover, .btn-surprise:active {
                transform: none;
            }
            
            .card-surprise:hover {
                transform: none;
            }
            
            .music-btn:hover {
                transform: none;
            }
            
            .btn-send:hover {
                transform: none;
            }
        }
    </style>
</head>
<body>
    <div class="card-surprise">
        <canvas id="confetti-canvas"></canvas>
        <div class="text-center">
            <h1 class="title">Happy Birthday, to Me! 🎂</h1>
            <p class="lead">Blessed be the God and Father of our Lord Jesus who has blessed me </p>
            
            <div class="birthday-image-container">
                <div class="image-placeholder">
                    <div class="candle-container">
                        <div class="candle">
                            <div class="wax-drip"></div>
                            <div class="wax-drip"></div>
                            <div class="wax-drip"></div>
                            <div class="smoke"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="reveal-box text-center">
            <div id="message" class="message"></div>
            <div class="small-note">God bless you all <br>
                <span style="font-weight: bold; color: #004d99"><i>From VICENT</i></span>
            </div>
        </div>

        <div class="button-container">
            <button id="openBtn" class="btn-surprise">
                <i class="fas fa-gift"></i> My Message
            </button>
            <button id="celebrateBtn" class="btn-surprise" data-bs-toggle="modal" data-bs-target="#celebrateModal">
                <i class="fas fa-heart"></i> Celebrate with Me
            </button>
        </div>
        
        <div class="music-controls">
            <button class="music-btn" id="playBtn">
                <i class="fas fa-play"></i>
            </button>
            <div class="progress-container">
                <div class="progress-bar" id="progressBar"></div>
            </div>
            <button class="music-btn" id="muteBtn">
                <i class="fas fa-volume-up"></i>
            </button>
        </div>
    </div>

    <div class="modal fade" id="celebrateModal" tabindex="-1" aria-labelledby="celebrateModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="celebrateModalLabel">Send Birthday Wishes to Rheinah!</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="birthdayForm" action="send_birthday_wishes.php" method="POST">
                        <div class="mb-3">
                            <label for="senderName" class="form-label">Your Name</label>
                            <input type="text" class="form-control" id="senderName" name="senderName" required>
                        </div>
                        <div class="mb-3">
                            <label for="senderEmail" class="form-label">Your Email</label>
                            <input type="email" class="form-control" id="senderEmail" name="senderEmail" required>
                        </div>
                        <div class="mb-3">
                            <label for="birthdayMessage" class="form-label">Your Birthday Message</label>
                            <textarea class="form-control" id="birthdayMessage" name="birthdayMessage" placeholder="Write your special birthday wishes for Rheinah..." required></textarea>
                        </div>
                        <button type="submit" class="btn-send" id="sendBtn">
                            <i class="fas fa-paper-plane"></i> Send Birthday Wishes
                        </button>
                    </form>
                    <div id="formAlert" class="alert d-none"></div>
                </div>
            </div>
        </div>
    </div>

    <audio id="birthday-music" loop>
        <source src="audio/audio.mp3" type="audio/mpeg">
    </audio>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function(){
            const canvas = document.getElementById('confetti-canvas');
            const ctx = canvas.getContext('2d');
            let W, H, pieces = [];
            
            function resize() {
                W = canvas.width = canvas.clientWidth;
                H = canvas.height = canvas.clientHeight;
            }
            
            window.addEventListener('resize', resize);
            resize();
            
            function random(min, max) {
                return Math.random() * (max - min) + min;
            }
            
            function makePiece() {
                const colors = ['#0066cc', '#4da6ff', '#004d99', '#66b3ff', '#99ccff', '#b3e0ff'];
                return {
                    x: random(0, W),
                    y: -10,
                    r: random(4, 10),
                    color: colors[Math.floor(Math.random() * colors.length)],
                    speed: random(1.5, 4),
                    sway: random(-1, 1),
                    rotation: random(0, 360),
                    rotationSpeed: random(-5, 5)
                };
            }
            
            function draw() {
                ctx.clearRect(0, 0, W, H);
                pieces.forEach((p, index) => {
                    ctx.save();
                    ctx.translate(p.x, p.y);
                    ctx.rotate(p.rotation * Math.PI / 180);
                    
                    ctx.fillStyle = p.color;
                    ctx.beginPath();
                
                    if (Math.random() > 0.7) {
                        ctx.moveTo(0, 0 - p.r/2);
                        ctx.bezierCurveTo(
                            0 + p.r/2, 0 - p.r/2,
                            0 + p.r, 0,
                            0, 0 + p.r
                        );
                        ctx.bezierCurveTo(
                            0 - p.r, 0,
                            0 - p.r/2, 0 - p.r/2,
                            0, 0 - p.r/2
                        );
                    } else {
                        // Circle
                        ctx.arc(0, 0, p.r, 0, 2 * Math.PI);
                    }
                    
                    ctx.fill();
                    ctx.restore();
                    
                    p.y += p.speed;
                    p.x += p.sway;
                    p.rotation += p.rotationSpeed;
                    
                    if (p.y > H + 20) {
                        pieces.splice(index, 1);
                    }
                });
                requestAnimationFrame(draw);
            }
            
            draw();
            
            window.confettiBurst = function(count) {
                for (let i = 0; i < (count || 50); i++) {
                    pieces.push(makePiece());
                }
            }
        })();

        // Typing effect
        function typeText(el, text, speed = 30) {
            el.textContent = '';
            let i = 0;
            const run = () => {
                if (i <= text.length) {
                    el.textContent = text.slice(0, i);
                    i++;
                    setTimeout(run, speed);
                } else {
                    el.classList.remove('typing');
                }
            };
            el.classList.add('typing');
            run();
        }

        function createSparkles() {
            const card = document.querySelector('.card-surprise');
            for (let i = 0; i < 15; i++) {
                setTimeout(() => {
                    const sparkle = document.createElement('div');
                    sparkle.className = 'sparkle';
                    sparkle.style.left = Math.random() * 100 + '%';
                    sparkle.style.top = Math.random() * 100 + '%';
                    sparkle.style.animationDelay = Math.random() * 2 + 's';
                    card.appendChild(sparkle);
                    
                    setTimeout(() => {
                        sparkle.remove();
                    }, 2000);
                }, i * 200);
            }
        }

        const openBtn = document.getElementById('openBtn');
        const celebrateBtn = document.getElementById('celebrateBtn');
        const message = document.getElementById('message');
        const playBtn = document.getElementById('playBtn');
        const muteBtn = document.getElementById('muteBtn');
        const progressBar = document.getElementById('progressBar');
        const music = document.getElementById('birthday-music');
        const birthdayForm = document.getElementById('birthdayForm');
        const formAlert = document.getElementById('formAlert');
        const sendBtn = document.getElementById('sendBtn');

        const emotionalMessage = `

🎉🎂
Thinking of you on your birthday, Rheinah! I just wanted to take a moment to say how much I genuinely appreciate our friendship. You have such a beautiful and resilient spirit—the way you navigate life with both strength and kindness is something I truly admire. You have this incredible ability to make the people around you feel seen and valued, and you absolutely make the world a better place just by being in it.

I'm so grateful for all the conversations, the laughter, and the memories we've built. As you step into this new chapter, I hope it brings you immense joy, exciting new adventures, and everything your heart has been wishing for. You deserve all the happiness in the world. Cheers to you, my wonderful friend!
 🥳`;

        let heartInterval;

        openBtn.addEventListener('click', () => {
            confettiBurst(150);
            createSparkles();
        
            typeText(message, emotionalMessage, 35);
            
            music.play().catch(e => {
                console.log("Audio play failed:", e);
            });
            
            openBtn.disabled = true;
            openBtn.innerHTML = '<i class="fas fa-heart"></i> Message Revealed!';
            
            if (heartInterval) clearInterval(heartInterval);
            heartInterval = setInterval(() => {
                const heart = document.createElement("div");
                heart.className = "floating";
                heart.innerHTML = "💙";
                heart.style.left = Math.random() * 100 + "vw";
                heart.style.fontSize = (Math.random() * 16 + 16) + "px";
                heart.style.animationDuration = (Math.random() * 4 + 6) + "s";
                document.body.appendChild(heart);
                setTimeout(() => heart.remove(), 10000);
            }, 500);
        });

        let isPlaying = false;
        
        playBtn.addEventListener('click', () => {
            if (isPlaying) {
                music.pause();
                playBtn.innerHTML = '<i class="fas fa-play"></i>';
            } else {
                music.play().then(() => {
                    playBtn.innerHTML = '<i class="fas fa-pause"></i>';
                }).catch(e => {
                    console.log("Audio play failed:", e);
                    alert("Click the 'Open Special Message' button first to enable music");
                });
            }
            isPlaying = !isPlaying;
        });

        let isMuted = false;
        
        muteBtn.addEventListener('click', () => {
            if (isMuted) {
                music.muted = false;
                muteBtn.innerHTML = '<i class="fas fa-volume-up"></i>';
            } else {
                music.muted = true;
                muteBtn.innerHTML = '<i class="fas fa-volume-mute"></i>';
            }
            isMuted = !isMuted;
        });

        music.addEventListener('timeupdate', () => {
            const progress = (music.currentTime / music.duration) * 100;
            progressBar.style.width = progress + '%';
        });

        birthdayForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const senderName = document.getElementById('senderName').value;
            const senderEmail = document.getElementById('senderEmail').value;
            const birthdayMessage = document.getElementById('birthdayMessage').value;
            
            sendBtn.disabled = true;
            sendBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
            
            try {
                const formData = new FormData();
                formData.append('senderName', senderName);
                formData.append('senderEmail', senderEmail);
                formData.append('birthdayMessage', birthdayMessage);
                
                const response = await fetch('send_birthday_wishes.php', {
                    method: 'POST',
                    body: formData
                });
                
                const contentType = response.headers.get('content-type');
                if (!contentType || !contentType.includes('application/json')) {
                    throw new Error('Server returned invalid response format');
                }
                
                const result = await response.json();
                
                if (result.success) {
                    formAlert.className = 'alert alert-success';
                    formAlert.innerHTML = '<i class="fas fa-check-circle"></i> ' + result.message;
                    formAlert.classList.remove('d-none');
                    
                    birthdayForm.reset();
                    
                    setTimeout(() => {
                        const modal = bootstrap.Modal.getInstance(document.getElementById('celebrateModal'));
                        if (modal) {
                            modal.hide();
                        }
            
                        confettiBurst(100);
                        createSparkles();
                    }, 3000);
                } else {
                    throw new Error(result.message);
                }
                
            } catch (error) {
                console.error('Error:', error);
                formAlert.className = 'alert alert-danger';
                formAlert.innerHTML = '<i class="fas fa-exclamation-triangle"></i> ' + 
                    (error.message || 'Sorry, there was an error sending your message. Please try again later.');
                formAlert.classList.remove('d-none');
            } finally {
                sendBtn.disabled = false;
                sendBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Send Birthday Wishes';
            }
        });

        document.getElementById('celebrateModal').addEventListener('show.bs.modal', () => {
            formAlert.classList.add('d-none');
            birthdayForm.reset();
        });

        document.addEventListener('click', function initAudio() {
            document.removeEventListener('click', initAudio);
        });
        createSparkles();
    </script>
</body>
</html>