<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="KV Wood Works - Coming Soon">
    <title>KV Wood Works | Coming Soon</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500&display=swap"
        rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f0f23 100%);
            color: #fff;
            overflow: hidden;
            position: relative;
        }

        /* Animated wood grain background */
        .bg-pattern {
            position: absolute;
            inset: 0;
            opacity: 0.03;
            background-image: repeating-linear-gradient(90deg,
                    transparent,
                    transparent 50px,
                    rgba(139, 90, 43, 0.5) 50px,
                    rgba(139, 90, 43, 0.5) 51px);
        }

        /* Floating particles */
        .particle {
            position: absolute;
            width: 4px;
            height: 4px;
            background: rgba(212, 175, 55, 0.4);
            border-radius: 50%;
            animation: float 8s ease-in-out infinite;
        }

        .particle:nth-child(1) {
            left: 10%;
            top: 20%;
            animation-delay: 0s;
        }

        .particle:nth-child(2) {
            left: 20%;
            top: 80%;
            animation-delay: 1s;
        }

        .particle:nth-child(3) {
            left: 60%;
            top: 30%;
            animation-delay: 2s;
        }

        .particle:nth-child(4) {
            left: 80%;
            top: 70%;
            animation-delay: 3s;
        }

        .particle:nth-child(5) {
            left: 40%;
            top: 50%;
            animation-delay: 4s;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0) rotate(0deg);
                opacity: 0.4;
            }

            50% {
                transform: translateY(-30px) rotate(180deg);
                opacity: 0.8;
            }
        }

        .container {
            text-align: center;
            z-index: 10;
            padding: 2rem;
            max-width: 600px;
        }

        .logo-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
            display: inline-block;
            animation: pulse 2s ease-in-out infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.05);
            }
        }

        h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(2.5rem, 6vw, 4rem);
            font-weight: 700;
            margin-bottom: 0.5rem;
            background: linear-gradient(135deg, #d4af37, #f4e4bc, #d4af37);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .tagline {
            font-size: 1.1rem;
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 3rem;
            font-weight: 300;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .coming-soon-badge {
            display: inline-block;
            padding: 1rem 2.5rem;
            background: rgba(212, 175, 55, 0.1);
            border: 2px solid rgba(212, 175, 55, 0.3);
            border-radius: 50px;
            font-size: 1.25rem;
            font-weight: 500;
            color: #d4af37;
            letter-spacing: 4px;
            text-transform: uppercase;
            animation: glow 3s ease-in-out infinite;
        }

        @keyframes glow {

            0%,
            100% {
                box-shadow: 0 0 20px rgba(212, 175, 55, 0.2);
            }

            50% {
                box-shadow: 0 0 40px rgba(212, 175, 55, 0.4);
            }
        }

        .description {
            margin-top: 2rem;
            color: rgba(255, 255, 255, 0.6);
            line-height: 1.8;
            font-size: 1rem;
        }

        .divider {
            width: 60px;
            height: 2px;
            background: linear-gradient(90deg, transparent, #d4af37, transparent);
            margin: 2rem auto;
        }

        footer {
            position: absolute;
            bottom: 2rem;
            color: rgba(255, 255, 255, 0.4);
            font-size: 0.875rem;
        }

        /* Smooth transition for redirect */
        .fade-out {
            animation: fadeOut 0.5s ease forwards;
        }

        @keyframes fadeOut {
            to {
                opacity: 0;
                transform: scale(1.02);
            }
        }
    </style>
</head>

<body>
    <div class="bg-pattern"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>

    <div class="container">
        <div class="logo-icon">🪵</div>
        <h1>KV Wood Works</h1>
        <p class="tagline">Crafting Excellence</p>

        <div class="divider"></div>

        <span class="coming-soon-badge">Coming Soon</span>

        <p class="description">
            We're putting the finishing touches on something beautiful.<br>
            Premium handcrafted woodwork, coming your way soon.
        </p>
    </div>

    <footer>
        &copy;
        <?php echo date('Y'); ?> KV Wood Works. All rights reserved.
    </footer>

    <script>
        // Poll server every 2 seconds for status
        function checkStatus() {
            fetch('check_status.php?' + Date.now())
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'live' && data.redirect) {
                        // Add fade out animation before redirect
                        document.body.classList.add('fade-out');
                        setTimeout(() => {
                            window.location.href = data.redirect;
                        }, 400);
                    }
                })
                .catch(err => console.log('Status check failed, retrying...'));
        }

        // Start polling
        setInterval(checkStatus, 2000);

        // Also check immediately on load
        checkStatus();
    </script>
</body>

</html>