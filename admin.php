<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <title>Launch Admin | KV Wood Works</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            -webkit-tap-highlight-color: transparent;
        }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            background: linear-gradient(145deg, #0f172a, #1e293b);
            color: #fff;
            padding: 2rem;
        }

        .admin-container {
            text-align: center;
            max-width: 400px;
            width: 100%;
        }

        .admin-badge {
            display: inline-block;
            padding: 0.5rem 1rem;
            background: rgba(99, 102, 241, 0.15);
            border: 1px solid rgba(99, 102, 241, 0.3);
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
            color: #818cf8;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 1.5rem;
        }

        h1 {
            font-size: 1.75rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .subtitle {
            color: #94a3b8;
            margin-bottom: 3rem;
        }

        .status-card {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 16px;
            padding: 2rem;
            margin-bottom: 2rem;
        }

        .status-indicator {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            margin-bottom: 1rem;
        }

        .status-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #fbbf24;
            animation: blink 2s ease-in-out infinite;
        }

        .status-dot.live {
            background: #22c55e;
            animation: none;
        }

        @keyframes blink {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.4;
            }
        }

        .status-text {
            font-size: 1rem;
            font-weight: 500;
        }

        .status-text.pending {
            color: #fbbf24;
        }

        .status-text.live {
            color: #22c55e;
        }

        .launch-btn {
            width: 100%;
            padding: 1.25rem 2rem;
            font-size: 1.25rem;
            font-weight: 700;
            color: #fff;
            background: linear-gradient(135deg, #22c55e, #16a34a);
            border: none;
            border-radius: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 8px 30px rgba(34, 197, 94, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
        }

        .launch-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 40px rgba(34, 197, 94, 0.4);
        }

        .launch-btn:active {
            transform: translateY(0);
        }

        .launch-btn:disabled {
            background: #475569;
            cursor: not-allowed;
            box-shadow: none;
        }

        .launch-btn.launching {
            background: linear-gradient(135deg, #6366f1, #4f46e5);
            box-shadow: 0 8px 30px rgba(99, 102, 241, 0.3);
        }

        .launch-btn.success {
            background: linear-gradient(135deg, #22c55e, #16a34a);
        }

        .spinner {
            width: 24px;
            height: 24px;
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-top-color: #fff;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        .message {
            margin-top: 1.5rem;
            padding: 1rem;
            border-radius: 12px;
            font-size: 0.9rem;
            display: none;
        }

        .message.success {
            display: block;
            background: rgba(34, 197, 94, 0.1);
            border: 1px solid rgba(34, 197, 94, 0.3);
            color: #22c55e;
        }

        .message.error {
            display: block;
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #ef4444;
        }

        .footer-note {
            margin-top: 3rem;
            color: #64748b;
            font-size: 0.8rem;
        }

        /* Already launched state */
        .already-live {
            text-align: center;
        }

        .already-live .check-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
        }

        .view-site-btn {
            display: inline-block;
            margin-top: 1.5rem;
            padding: 1rem 2rem;
            background: linear-gradient(135deg, #6366f1, #4f46e5);
            color: #fff;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .view-site-btn:hover {
            transform: translateY(-2px);
        }
    </style>
</head>

<body>
    <?php
    $statusFile = __DIR__ . '/status.json';
    $isLive = false;

    if (file_exists($statusFile)) {
        $data = json_decode(file_get_contents($statusFile), true);
        $isLive = ($data['status'] ?? '') === 'live';
    }
    ?>

    <div class="admin-container">
        <span class="admin-badge">🔐 Admin Panel</span>
        <h1>Launch Control</h1>
        <p class="subtitle">KV Wood Works</p>

        <?php if ($isLive): ?>
            <div class="already-live">
                <div class="check-icon">✅</div>
                <h2 style="color: #22c55e; margin-bottom: 0.5rem;">Website is Live!</h2>
                <p style="color: #94a3b8;">Your website was launched successfully.</p>
                <a href="index.php" class="view-site-btn">View Live Site →</a>
            </div>
        <?php else: ?>
            <div class="status-card">
                <div class="status-indicator">
                    <span class="status-dot" id="statusDot"></span>
                    <span class="status-text pending" id="statusText">Waiting to Launch</span>
                </div>
                <p style="color: #64748b; font-size: 0.875rem;">
                    Click the button below to make your website live instantly.
                </p>
            </div>

            <button class="launch-btn" id="launchBtn" onclick="launchWebsite()">
                <span id="btnIcon">🚀</span>
                <span id="btnText">Launch Website</span>
            </button>

            <div class="message" id="message"></div>
        <?php endif; ?>

        <p class="footer-note">
            🔒 This page is for authorized administrators only
        </p>
    </div>

    <script>
        function launchWebsite() {
            const btn = document.getElementById('launchBtn');
            const btnIcon = document.getElementById('btnIcon');
            const btnText = document.getElementById('btnText');
            const statusDot = document.getElementById('statusDot');
            const statusText = document.getElementById('statusText');
            const message = document.getElementById('message');

            // Disable button and show loading
            btn.disabled = true;
            btn.classList.add('launching');
            btnIcon.innerHTML = '<div class="spinner"></div>';
            btnText.textContent = 'Launching...';

            fetch('launch.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' }
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Update UI to success state
                        btn.classList.remove('launching');
                        btn.classList.add('success');
                        btnIcon.innerHTML = '✓';
                        btnText.textContent = 'Launched!';

                        statusDot.classList.add('live');
                        statusText.textContent = 'Website is Live!';
                        statusText.classList.remove('pending');
                        statusText.classList.add('live');

                        message.textContent = '🎉 ' + data.message + ' Redirecting...';
                        message.classList.add('success');

                        // Redirect immediately to live site
                        setTimeout(() => {
                            window.location.href = data.redirect;
                        }, 500);
                    } else {
                        throw new Error(data.error || 'Launch failed');
                    }
                })
                .catch(error => {
                    btn.disabled = false;
                    btn.classList.remove('launching');
                    btnIcon.innerHTML = '🚀';
                    btnText.textContent = 'Try Again';

                    message.textContent = '❌ ' + error.message;
                    message.classList.add('error');
                });
        }
    </script>
</body>

</html>