<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <title>BOLIQUECHUA - Aprende Quechua</title>
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;500;600;700&family=Nunito:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --pri:     #E8450A;
            --pri-dk:  #9B2D06;
            --pri-lt:  #FF6B35;
            --gold:    #F5A623;
            --gold-lt: #FFD166;
            --teal:    #00C9A7;
            --bg:      #0D0704;
            --bg-dk:   #080402;
            --card:    #1E0E06;
            --card-dk: #170B04;
            --text:    #F0DCC0;
            --muted:   #A07050;
            --border:  rgba(232,100,10,0.15);
            --glow:    rgba(232,69,10,0.5);
            --r-sm: 10px;
            --r-md: 16px;
            --r-lg: 22px;
        }

        * { margin:0; padding:0; box-sizing:border-box; }

        body {
            font-family: 'Nunito', sans-serif;
            background: var(--bg);
            min-height: 100vh;
            width: 100%;
        }

        /* SPLASH */
        #splash {
            position: fixed;
            inset: 0;
            z-index: 9999;
            background: #0D0704;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        #splash::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(232,69,10,0.07) 1px, transparent 1px),
                linear-gradient(90deg, rgba(232,69,10,0.07) 1px, transparent 1px);
            background-size: 40px 40px;
            animation: gridPulse 3s ease-in-out infinite;
        }

        @keyframes gridPulse {
            0%,100% { opacity: 0.5; }
            50%      { opacity: 1; }
        }

        .radar-rings {
            position: absolute;
            width: 600px; height: 600px;
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
        }

        .ring {
            position: absolute;
            border-radius: 50%;
            border: 1px solid rgba(232,69,10,0.2);
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            animation: ringPulse 3s ease-out infinite;
        }

        .ring:nth-child(1) { width: 120px; height: 120px; animation-delay: 0s; }
        .ring:nth-child(2) { width: 220px; height: 220px; animation-delay: 0.3s; }
        .ring:nth-child(3) { width: 340px; height: 340px; animation-delay: 0.6s; }
        .ring:nth-child(4) { width: 460px; height: 460px; animation-delay: 0.9s; }
        .ring:nth-child(5) { width: 580px; height: 580px; animation-delay: 1.2s; }

        @keyframes ringPulse {
            0%   { opacity: 0; transform: translate(-50%,-50%) scale(0.8); }
            40%  { opacity: 1; }
            100% { opacity: 0; transform: translate(-50%,-50%) scale(1.05); }
        }

        .chakana-bg {
            position: absolute;
            width: 340px; height: 340px;
            opacity: 0.06;
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            animation: chakanaRotate 20s linear infinite;
        }

        @keyframes chakanaRotate {
            from { transform: translate(-50%, -50%) rotate(0deg); }
            to   { transform: translate(-50%, -50%) rotate(360deg); }
        }

        .particles { position: absolute; inset: 0; pointer-events: none; }
        .particle {
            position: absolute;
            width: 3px; height: 3px;
            border-radius: 50%;
            animation: floatUp linear infinite;
            opacity: 0;
        }

        @keyframes floatUp {
            0%   { opacity: 0; transform: translateY(0) scale(1); }
            10%  { opacity: 1; }
            90%  { opacity: 0.6; }
            100% { opacity: 0; transform: translateY(-100vh) scale(0.3); }
        }

        .splash-logo-wrap {
            position: relative;
            z-index: 2;
            text-align: center;
            animation: logoReveal 0.8s cubic-bezier(.22,1,.36,1) 0.4s both;
        }

        @keyframes logoReveal {
            from { opacity: 0; transform: translateY(30px) scale(0.9); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }

        .splash-icon {
            font-size: 5em;
            line-height: 1;
            display: block;
            margin-bottom: 16px;
            filter: drop-shadow(0 0 24px rgba(232,69,10,0.9));
            animation: iconFloat 2s ease-in-out infinite;
        }

        .splash-icon svg {
            width: 100px; height: 100px;
            filter: drop-shadow(0 0 20px rgba(232,69,10,0.7));
        }

        @keyframes iconFloat {
            0%,100% { transform: translateY(0); }
            50%      { transform: translateY(-10px); }
        }

        .splash-title {
            font-family: 'Rajdhani', sans-serif;
            font-size: 3.2em;
            font-weight: 700;
            letter-spacing: 6px;
            color: #fff;
            text-transform: uppercase;
            line-height: 1;
            text-shadow: 0 0 30px rgba(232,69,10,0.6);
        }

        .splash-title span {
            color: var(--gold);
            text-shadow: 0 0 30px rgba(245,166,35,0.8);
        }

        .splash-sub {
            font-family: 'Rajdhani', sans-serif;
            font-size: 0.88em;
            letter-spacing: 5px;
            color: rgba(255,255,255,0.4);
            text-transform: uppercase;
            margin-top: 8px;
        }

        .splash-lines {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 28px 0;
            animation: logoReveal 0.8s cubic-bezier(.22,1,.36,1) 0.7s both;
        }

        .splash-line {
            height: 1px;
            width: 80px;
            background: linear-gradient(90deg, transparent, var(--pri), transparent);
        }

        .splash-diamond {
            width: 8px; height: 8px;
            background: var(--gold);
            transform: rotate(45deg);
            box-shadow: 0 0 12px var(--gold);
        }

        .splash-welcome {
            position: relative;
            z-index: 2;
            text-align: center;
            animation: logoReveal 0.8s cubic-bezier(.22,1,.36,1) 1s both;
        }

        .splash-welcome-text {
            font-family: 'Rajdhani', sans-serif;
            font-size: 1em;
            letter-spacing: 4px;
            color: rgba(255,255,255,0.5);
            text-transform: uppercase;
        }

        .splash-username {
            font-family: 'Rajdhani', sans-serif;
            font-size: 1.6em;
            font-weight: 700;
            color: #fff;
            letter-spacing: 3px;
            margin-top: 4px;
            text-shadow: 0 0 16px rgba(245,166,35,0.5);
        }

        .splash-loader {
            position: relative;
            z-index: 2;
            width: 200px;
            margin-top: 36px;
            animation: logoReveal 0.8s cubic-bezier(.22,1,.36,1) 1.2s both;
        }

        .loader-track {
            height: 3px;
            background: rgba(255,255,255,0.08);
            border-radius: 2px;
            overflow: hidden;
        }

        .loader-bar {
            height: 100%;
            width: 0%;
            background: linear-gradient(90deg, var(--pri), var(--gold));
            border-radius: 2px;
            box-shadow: 0 0 12px var(--pri);
            animation: loadBar 2.4s cubic-bezier(.4,0,.2,1) 1.4s forwards;
        }

        @keyframes loadBar {
            0%   { width: 0%; }
            60%  { width: 75%; }
            100% { width: 100%; }
        }

        .loader-pct {
            font-family: 'Rajdhani', sans-serif;
            font-size: 0.75em;
            letter-spacing: 2px;
            color: rgba(255,255,255,0.3);
            text-align: right;
            margin-top: 6px;
        }

        .splash-exit {
            animation: splashFadeOut 0.7s cubic-bezier(.4,0,1,1) forwards;
        }

        @keyframes splashFadeOut {
            0%   { opacity: 1; transform: scale(1); }
            100% { opacity: 0; transform: scale(1.04); }
        }

        /* APP - AHORA OCUPA TODA LA PANTALLA EN PC */
        .app-wrapper {
            width: 100%;
            min-height: 100vh;
            background: var(--bg);
            position: relative;
            display: flex;
            flex-direction: column;
            opacity: 0;
            transform: translateY(12px);
            transition: opacity 0.6s ease, transform 0.6s ease;
        }

        .app-wrapper.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* Partículas lobby */
        .lobby-particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100vh;
            pointer-events: none;
            z-index: 2;
            overflow: hidden;
        }

        .lp {
            position: absolute;
            border-radius: 50%;
            opacity: 0;
            animation: lobbyFloat linear infinite;
            background: #E8450A;
            box-shadow: 0 0 6px #E8450A;
        }

        @keyframes lobbyFloat {
            0%   { opacity: 0;   transform: translateY(0)      scale(1); }
            8%   { opacity: 1; }
            85%  { opacity: 0.7; }
            100% { opacity: 0;   transform: translateY(-105vh) scale(0.2); }
        }

        .app-wrapper::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100vh;
            background-image:
                repeating-linear-gradient(45deg,  rgba(93,40,10,0.06) 0, rgba(93,40,10,0.06) 1px, transparent 1px, transparent 16px),
                repeating-linear-gradient(-45deg, rgba(93,40,10,0.04) 0, rgba(93,40,10,0.04) 1px, transparent 1px, transparent 16px);
            pointer-events: none;
            z-index: 0;
        }

        /* Header */
        .header {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 22px 30px 12px;
            border-bottom: 1px solid var(--border);
            background: linear-gradient(180deg, var(--bg-dk), transparent);
        }

        .logo-wrap { display: flex; flex-direction: column; }

        .logo {
            font-family: 'Rajdhani', sans-serif;
            font-size: 2.2em;
            font-weight: 700;
            letter-spacing: 3px;
            color: var(--text);
            text-transform: uppercase;
            line-height: 1;
        }

        .logo span {
            color: var(--pri);
            text-shadow: 0 0 10px rgba(232,69,10,0.35);
        }

        .tagline {
            font-size: 0.7em;
            font-weight: 700;
            color: var(--muted);
            letter-spacing: 3px;
            text-transform: uppercase;
            margin-top: 3px;
        }

        .header-avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--pri-lt), var(--pri-dk));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4em;
            border: 2px solid rgba(232,69,10,0.4);
            box-shadow: 0 0 16px rgba(232,69,10,0.3);
            cursor: pointer;
            transition: box-shadow 0.2s, transform 0.2s;
        }

        .header-avatar:hover {
            box-shadow: 0 0 24px rgba(232,69,10,0.7);
            transform: scale(1.06);
        }

        /* Stats bar */
        .stats-bar {
            position: relative;
            z-index: 1;
            display: flex;
            gap: 12px;
            padding: 16px 30px 10px;
        }

        .stat-pill {
            flex: 0 1 auto;
            display: flex;
            align-items: center;
            gap: 8px;
            background: var(--card);
            border: 1.5px solid var(--border);
            border-radius: 12px;
            padding: 10px 18px;
            position: relative;
            overflow: hidden;
            transition: transform 0.15s;
        }

        .stat-pill.hearts::after {
            content: '';
            position: absolute;
            bottom: 0; left: 10%; right: 10%;
            height: 2px;
            background: #e74c3c;
            box-shadow: 0 0 6px #e74c3c;
        }

        .stat-pill.streak::after {
            content: '';
            position: absolute;
            bottom: 0; left: 10%; right: 10%;
            height: 2px;
            background: var(--gold);
            box-shadow: 0 0 6px var(--gold);
        }

        .stat-pill.score::after {
            content: '';
            position: absolute;
            bottom: 0; left: 10%; right: 10%;
            height: 2px;
            background: var(--teal);
            box-shadow: 0 0 6px var(--teal);
        }

        .stat-icon { font-size: 1.2em; line-height: 1; }

        .stat-val {
            font-family: 'Rajdhani', sans-serif;
            font-size: 1.3em;
            font-weight: 700;
            color: var(--text);
        }

        /* Sección */
        .section-header {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 20px 30px 10px;
        }

        .section-line {
            flex: 1;
            height: 1px;
            background: linear-gradient(90deg, var(--border), transparent);
        }

        .section-title {
            font-family: 'Rajdhani', sans-serif;
            font-size: 0.9em;
            font-weight: 600;
            color: var(--muted);
            letter-spacing: 3px;
            text-transform: uppercase;
        }

        /* Grid categorías - más grande */
        .categories-grid {
            position: relative;
            z-index: 1;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            padding: 20px 30px 30px;
        }

        .category-card {
            background: var(--card);
            border-radius: var(--r-lg);
            padding: 32px 20px 28px;
            text-align: center;
            cursor: pointer;
            border: 1.5px solid var(--border);
            text-decoration: none;
            display: block;
            position: relative;
            overflow: hidden;
            transition: transform 0.18s, box-shadow 0.18s;
        }

        .category-card::before,
        .category-card::after {
            content: '';
            position: absolute;
            width: 12px;
            height: 12px;
        }

        .category-card::before {
            top: 8px;
            left: 8px;
            border-top: 2px solid var(--c, var(--pri));
            border-left: 2px solid var(--c, var(--pri));
            border-radius: 3px 0 0 0;
        }

        .category-card::after {
            bottom: 8px;
            right: 8px;
            border-bottom: 2px solid var(--c, var(--pri));
            border-right: 2px solid var(--c, var(--pri));
            border-radius: 0 0 3px 0;
        }

        .category-card:nth-child(2n)  { --c: #F5A623; }
        .category-card:nth-child(3n)  { --c: #00C9A7; }
        .category-card:nth-child(4n)  { --c: #9B59B6; }

        .category-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 32px rgba(0,0,0,0.2), 0 0 0 1px var(--c, var(--pri));
        }

        .category-card:active { transform: scale(0.98); }

        .cat-top-bar {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--c, var(--pri));
            box-shadow: 0 0 10px var(--c, var(--pri));
        }

        /* Íconos profesionales (SVG en línea) */
        .cat-icon {
            width: 70px;
            height: 70px;
            margin: 0 auto 15px;
            display: block;
            filter: drop-shadow(0 4px 12px rgba(0,0,0,0.3));
            transition: transform 0.2s;
        }

        .category-card:hover .cat-icon { transform: scale(1.08) translateY(-3px); }

        .cat-name {
            font-size: 1.3em;
            font-weight: 800;
            color: var(--text);
            line-height: 1.3;
            letter-spacing: 1px;
        }

        .cat-tag {
            display: inline-block;
            margin-top: 12px;
            font-family: 'Rajdhani', sans-serif;
            font-size: 0.8em;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--c, var(--pri));
            opacity: 0.9;
        }

        /* Bottom nav */
        .bottom-nav {
            position: sticky;
            bottom: 0;
            background: var(--card-dk);
            display: flex;
            justify-content: space-around;
            align-items: center;
            padding: 12px 20px 20px;
            border-top: 1px solid var(--border);
            z-index: 100;
            margin-top: auto;
        }

        .bottom-nav::before {
            content: '';
            position: absolute;
            top: -1px;
            left: 20%;
            right: 20%;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--pri), transparent);
            box-shadow: 0 0 8px var(--pri);
        }

        .nav-btn {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
            cursor: pointer;
            padding: 8px 24px;
            border-radius: var(--r-sm);
            transition: background 0.15s, transform 0.15s;
            border: none;
            background: none;
            font-family: inherit;
            position: relative;
        }

        .nav-btn.active::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 25%;
            right: 25%;
            height: 2px;
            background: var(--pri);
            box-shadow: 0 0 6px var(--pri);
            border-radius: 2px;
        }

        .nav-btn:active { transform: scale(0.92); }
        .ni { font-size: 1.4em; line-height: 1; }

        .nl {
            font-family: 'Rajdhani', sans-serif;
            font-size: 0.7em;
            font-weight: 600;
            color: var(--muted);
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .nav-btn.active .nl { color: var(--pri); }

        /* Modales */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.7);
            backdrop-filter: blur(4px);
            z-index: 500;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .modal-overlay.show { display: flex; }

        .modal-sheet {
            background: #1A0A03;
            border-radius: 28px;
            padding: 22px 28px 32px;
            width: 90%;
            max-width: 420px;
            animation: sheetUp 0.3s cubic-bezier(.22,1,.36,1);
            border: 1px solid rgba(232,100,10,0.2);
            position: relative;
            cursor: default;
            max-height: 85vh;
            overflow-y: auto;
        }

        @keyframes sheetUp {
            from { transform: scale(0.96) translateY(20px); opacity: 0; }
            to   { transform: scale(1) translateY(0); opacity: 1; }
        }

        .sheet-handle {
            width: 40px;
            height: 4px;
            background: var(--border);
            border-radius: 2px;
            margin: 0 auto 16px;
        }

        .sheet-title {
            font-family: 'Rajdhani', sans-serif;
            font-size: 1.3em;
            font-weight: 700;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: var(--text);
            text-align: center;
            margin-bottom: 20px;
        }

        .profile-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--pri-lt), var(--pri-dk));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.2em;
            margin: 0 auto 12px;
            border: 3px solid rgba(232,69,10,0.5);
            box-shadow: 0 0 24px rgba(232,69,10,0.4);
        }

        .profile-name {
            text-align: center;
            font-family: 'Rajdhani', sans-serif;
            font-size: 1.2em;
            font-weight: 700;
            letter-spacing: 2px;
            color: var(--text);
        }

        .profile-stats {
            display: flex;
            justify-content: center;
            gap: 24px;
            margin: 18px 0;
            padding: 14px;
            background: var(--bg-dk);
            border-radius: var(--r-md);
            border: 1px solid var(--border);
        }

        .ps-item { display: flex; flex-direction: column; align-items: center; gap: 4px; }

        .ps-val {
            font-family: 'Rajdhani', sans-serif;
            font-size: 1.5em;
            font-weight: 700;
            color: var(--pri);
        }

        .ps-lbl {
            font-size: 0.7em;
            font-weight: 700;
            color: var(--muted);
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .sheet-divider {
            border: none;
            border-top: 1px solid var(--border);
            margin: 16px 0;
        }

        .sheet-btn {
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
            background: #2A1208;
            border: 1.5px solid rgba(232,100,10,0.2);
            border-radius: var(--r-md);
            padding: 14px 18px;
            font-family: inherit;
            font-size: 1em;
            font-weight: 700;
            color: var(--text);
            cursor: pointer;
            margin-bottom: 12px;
            transition: background 0.15s, transform 0.1s;
        }

        .sheet-btn:hover  { background: #3A1A0A; }
        .sheet-btn:active { transform: scale(0.98); }
        .sheet-btn.danger { color: #FF6B6B; border-color: rgba(255,80,80,0.25); }
        .sheet-btn .sb-icon { font-size: 1.2em; }

        .logro-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 16px;
            background: #0D0704;
            border-radius: var(--r-sm);
            border: 1px solid rgba(232,100,10,0.15);
            margin-bottom: 10px;
        }

        .logro-icon { font-size: 1.5em; }
        .logro-name { font-weight: 800; font-size: 0.95em; color: var(--text); }
        .logro-desc { font-size: 0.75em; color: var(--muted); font-weight: 600; }

        /* ========== RESPONSIVE CELULAR ========== */
        @media (max-width: 768px) {
            .header {
                padding: 16px 20px 10px;
            }

            .logo {
                font-size: 1.6em;
            }

            .tagline {
                font-size: 0.6em;
            }

            .header-avatar {
                width: 40px;
                height: 40px;
                font-size: 1.1em;
            }

            .stats-bar {
                padding: 12px 20px 8px;
                gap: 8px;
            }

            .stat-pill {
                padding: 6px 12px;
            }

            .stat-val {
                font-size: 1em;
            }

            .stat-icon {
                font-size: 1em;
            }

            .section-header {
                padding: 16px 20px 8px;
            }

            .section-title {
                font-size: 0.75em;
            }

            .categories-grid {
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                gap: 14px;
                padding: 16px 20px 24px;
            }

            .category-card {
                padding: 24px 16px 20px;
            }

            .cat-icon {
                width: 50px;
                height: 50px;
            }

            .cat-name {
                font-size: 1em;
            }

            .cat-tag {
                font-size: 0.7em;
                margin-top: 8px;
            }

            .bottom-nav {
                padding: 8px 16px 16px;
            }

            .nav-btn {
                padding: 6px 16px;
            }

            .ni {
                font-size: 1.2em;
            }

            .nl {
                font-size: 0.6em;
            }

            .modal-sheet {
                padding: 16px 20px 24px;
                max-width: 95%;
            }

            .profile-avatar {
                width: 60px;
                height: 60px;
                font-size: 1.6em;
            }

            .profile-name {
                font-size: 1em;
            }

            .profile-stats {
                gap: 16px;
                padding: 10px;
            }

            .ps-val {
                font-size: 1.2em;
            }

            .ps-lbl {
                font-size: 0.6em;
            }

            .sheet-btn {
                padding: 12px 14px;
                font-size: 0.9em;
            }

            .logro-item {
                padding: 10px 12px;
            }

            .logro-name {
                font-size: 0.85em;
            }

            .logro-desc {
                font-size: 0.7em;
            }
        }

        @media (max-width: 480px) {
            .categories-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .category-card {
                padding: 20px 16px;
            }

            .cat-icon {
                width: 45px;
                height: 45px;
            }

            .stats-bar {
                flex-wrap: wrap;
                justify-content: center;
            }
        }
    </style>
</head>
<body>

<!-- SPLASH -->
<div id="splash">
    <div class="radar-rings">
        <div class="ring"></div>
        <div class="ring"></div>
        <div class="ring"></div>
        <div class="ring"></div>
        <div class="ring"></div>
    </div>

    <svg class="chakana-bg" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M33 0H67V33H100V67H67V100H33V67H0V33H33V0Z" fill="#E8450A"/>
        <circle cx="50" cy="50" r="10" fill="none" stroke="#E8450A" stroke-width="2"/>
    </svg>

    <div class="particles" id="particles"></div>

    <div class="splash-logo-wrap">
        <div class="splash-icon">
            <svg viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M50 10 L20 30 L20 70 L50 90 L80 70 L80 30 L50 10Z" stroke="#E8450A" stroke-width="2.5" fill="none" stroke-linejoin="round"/>
                <circle cx="50" cy="50" r="12" stroke="#F5A623" stroke-width="2" fill="none"/>
                <path d="M50 38 L56 50 L50 62 L44 50 Z" fill="#E8450A" opacity="0.8"/>
            </svg>
        </div>
        <div class="splash-title">BOLI<span>QUECHUA</span></div>
        <div class="splash-sub">Sistema de aprendizaje · v2.0</div>
    </div>

    <div class="splash-lines">
        <div class="splash-line"></div>
        <div class="splash-diamond"></div>
        <div class="splash-line"></div>
    </div>

    <div class="splash-welcome">
        <div class="splash-welcome-text">Bienvenido de vuelta</div>
        <div class="splash-username">{{ $nombreUsuario }}</div>
    </div>

    <div class="splash-loader">
        <div class="loader-track"><div class="loader-bar"></div></div>
        <div class="loader-pct" id="loaderPct">0%</div>
    </div>
</div>

<!-- APP -->
<div class="app-wrapper" id="appWrapper">

    <div class="lobby-particles" id="lobbyParticles"></div>

    <div class="header">
        <div class="logo-wrap">
            <div class="logo">BOLI<span>QUECHUA</span></div>
            <div class="tagline">Aprende quechua jugando</div>
        </div>
        <div class="header-avatar" onclick="showProfile()">🦙</div>
    </div>

    <div class="stats-bar">
        <div class="stat-pill hearts">
            <span class="stat-icon">❤️</span>
            <span class="stat-val">{{ $vidas }}</span>
        </div>
        <div class="stat-pill streak">
            <span class="stat-icon">🔥</span>
            <span class="stat-val">{{ $racha }}</span>
        </div>
        <div class="stat-pill score">
            <span class="stat-icon">⭐</span>
            <span class="stat-val">{{ $puntuacion }}</span>
        </div>
    </div>

    <div class="section-header">
        <div class="section-line"></div>
        <div class="section-title">Elige una lección</div>
        <div class="section-line" style="background:linear-gradient(270deg,var(--border),transparent);"></div>
    </div>

    <div class="categories-grid">
        <a class="category-card" href="{{ url('juego/1') }}">
            <div class="cat-top-bar"></div>
            <svg class="cat-icon" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M24 4 L10 14 L10 34 L24 44 L38 34 L38 14 L24 4Z" stroke="#F5A623" stroke-width="2" fill="none" stroke-linejoin="round"/>
                <circle cx="24" cy="24" r="6" stroke="#F5A623" stroke-width="1.5" fill="none"/>
            </svg>
            <div class="cat-name">Animales</div>
            <div class="cat-tag">Jugar ▶</div>
        </a>
        <a class="category-card" href="{{ url('juego/2') }}">
            <div class="cat-top-bar"></div>
            <svg class="cat-icon" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M8 28 L24 14 L40 28" stroke="#E8450A" stroke-width="2" fill="none"/>
                <circle cx="24" cy="28" r="10" stroke="#E8450A" stroke-width="2" fill="none"/>
            </svg>
            <div class="cat-name">Saludos</div>
            <div class="cat-tag">Jugar ▶</div>
        </a>
        <a class="category-card" href="{{ url('juego/3') }}">
            <div class="cat-top-bar"></div>
            <svg class="cat-icon" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M24 8 L34 18 L34 34 L24 44 L14 34 L14 18 L24 8Z" stroke="#00C9A7" stroke-width="2" fill="none"/>
            </svg>
            <div class="cat-name">Emociones</div>
            <div class="cat-tag">Jugar ▶</div>
        </a>
        <a class="category-card" href="{{ url('juego/4') }}">
            <div class="cat-top-bar"></div>
            <svg class="cat-icon" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect x="10" y="18" width="28" height="20" rx="4" stroke="#9B59B6" stroke-width="2" fill="none"/>
                <circle cx="19" cy="28" r="2.5" fill="#9B59B6" opacity="0.6"/>
                <circle cx="29" cy="28" r="2.5" fill="#9B59B6" opacity="0.6"/>
            </svg>
            <div class="cat-name">Partes del Cuerpo</div>
            <div class="cat-tag">Jugar ▶</div>
        </a>
        <a class="category-card" href="{{ url('juego/5') }}">
            <div class="cat-top-bar"></div>
            <svg class="cat-icon" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="24" cy="24" r="14" stroke="#F5A623" stroke-width="2" fill="none"/>
                <path d="M18 20 L20 22 L18 24" stroke="#F5A623" stroke-width="1.5" fill="none"/>
                <path d="M30 20 L28 22 L30 24" stroke="#F5A623" stroke-width="1.5" fill="none"/>
            </svg>
            <div class="cat-name">Expresiones</div>
            <div class="cat-tag">Jugar ▶</div>
        </a>
        <a class="category-card" href="{{ url('juego/6') }}">
            <div class="cat-top-bar"></div>
            <svg class="cat-icon" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M12 18 L24 10 L36 18 L36 30 L24 38 L12 30 L12 18Z" stroke="#E8450A" stroke-width="2" fill="none"/>
            </svg>
            <div class="cat-name">Colores</div>
            <div class="cat-tag">Jugar ▶</div>
        </a>
    </div>

    <div class="bottom-nav">
        <button class="nav-btn active" onclick="window.location.href='{{ url('/categorias') }}'">
            <span class="ni">🏠</span><span class="nl">Inicio</span>
        </button>
        <button class="nav-btn" onclick="window.location.href='{{ url('/categorias') }}'">
            <span class="ni">📖</span><span class="nl">Lecciones</span>
        </button>
        <button class="nav-btn" onclick="showLogros()">
            <span class="ni">🏆</span><span class="nl">Logros</span>
        </button>
        <button class="nav-btn" onclick="showProfile()">
            <span class="ni">👤</span><span class="nl">Perfil</span>
        </button>
    </div>
</div>

<!-- Sheet: Logros -->
<div class="modal-overlay" id="logrosModal" onclick="closeModal('logrosModal')">
    <div class="modal-sheet" onclick="event.stopPropagation()">
        <div class="sheet-handle"></div>
        <div class="sheet-title">🏆 Mis Logros</div>
        <div class="logro-list">
            <div class="logro-item">
                <div class="logro-icon">🌟</div>
                <div><div class="logro-name">Primera lección</div><div class="logro-desc">Completaste tu primera lección</div></div>
            </div>
            <div class="logro-item">
                <div class="logro-icon">🔥</div>
                <div><div class="logro-name">Racha de 7 días</div><div class="logro-desc">Juega 7 días seguidos</div></div>
            </div>
            <div class="logro-item">
                <div class="logro-icon">💎</div>
                <div><div class="logro-name">100 palabras</div><div class="logro-desc">Aprende 100 palabras en quechua</div></div>
            </div>
            <div class="logro-item">
                <div class="logro-icon">🦙</div>
                <div><div class="logro-name">Maestro andino</div><div class="logro-desc">Completa todas las categorías</div></div>
            </div>
        </div>
        <button class="sheet-btn" onclick="closeModal('logrosModal')"><span class="sb-icon">✕</span> Cerrar</button>
    </div>
</div>

<!-- Sheet: Perfil -->
<div class="modal-overlay" id="profileModal" onclick="closeModal('profileModal')">
    <div class="modal-sheet" onclick="event.stopPropagation()">
        <div class="sheet-handle"></div>
        <div class="profile-avatar">🦙</div>
        <div class="profile-name">{{ $nombreUsuario }}</div>
        <div class="profile-stats">
            <div class="ps-item"><span class="ps-val">{{ $puntuacion }}</span><span class="ps-lbl">⭐ Puntos</span></div>
            <div class="ps-item"><span class="ps-val">{{ $racha }}</span><span class="ps-lbl">🔥 Racha</span></div>
            <div class="ps-item"><span class="ps-val">{{ $vidas }}</span><span class="ps-lbl">❤️ Vidas</span></div>
        </div>
        <hr class="sheet-divider">
        <button class="sheet-btn" onclick="toggleTheme(); closeModal('profileModal')"><span class="sb-icon">🌓</span> Cambiar tema</button>
        <form method="POST" action="{{ route('logout') }}" style="margin:0;">
            @csrf
            <button type="submit" class="sheet-btn danger"><span class="sb-icon">🚪</span> Cerrar sesión</button>
        </form>
        <button class="sheet-btn" onclick="closeModal('profileModal')"><span class="sb-icon">✕</span> Cerrar</button>
    </div>
</div>

<script>
    const lobbyColors = ['#F5A623','#E8450A','#FFD166','#FF6B35','#00C9A7'];
    const lpCont = document.getElementById('lobbyParticles');

    function spawnLobbyParticle() {
        const p = document.createElement('div');
        p.className = 'lp';
        const size = 2 + Math.random() * 4;
        const dur  = 5 + Math.random() * 8;
        const color = lobbyColors[Math.floor(Math.random() * lobbyColors.length)];
        p.style.cssText = `
            left: ${Math.random() * 100}%;
            bottom: ${-5 + Math.random() * 10}%;
            width: ${size}px;
            height: ${size}px;
            background: ${color};
            box-shadow: 0 0 ${size * 2}px ${color};
            animation-duration: ${dur}s;
        `;
        lpCont.appendChild(p);
        setTimeout(() => p.remove(), dur * 1000);
    }

    setTimeout(() => {
        for (let i = 0; i < 35; i++) setTimeout(spawnLobbyParticle, i * 80);
        setInterval(spawnLobbyParticle, 280);
    }, 4200);

    const cont = document.getElementById('particles');
    for (let i = 0; i < 40; i++) {
        const p = document.createElement('div');
        p.className = 'particle';
        p.style.cssText = `
            left:${Math.random()*100}%;
            top:${70+Math.random()*30}%;
            width:${2+Math.random()*4}px;
            height:${2+Math.random()*4}px;
            animation-duration:${3+Math.random()*6}s;
            animation-delay:${Math.random()*4}s;
            background:${Math.random()>.5?'#F5A623':'#E8450A'};
        `;
        cont.appendChild(p);
    }

    let n = 0;
    const pctEl = document.getElementById('loaderPct');
    const iv = setInterval(() => {
        n = Math.min(n + Math.floor(Math.random()*8)+2, 100);
        if (pctEl) pctEl.textContent = n + '%';
        if (n >= 100) clearInterval(iv);
    }, 70);

    setTimeout(() => {
        const splash = document.getElementById('splash');
        const app = document.getElementById('appWrapper');
        if (splash) splash.classList.add('splash-exit');
        setTimeout(() => {
            if (splash) splash.style.display = 'none';
            if (app) app.classList.add('visible');
        }, 650);
    }, 4000);

    function showLogros() { document.getElementById('logrosModal')?.classList.add('show'); }
    function showProfile() { document.getElementById('profileModal')?.classList.add('show'); }
    function closeModal(id) { document.getElementById(id)?.classList.remove('show'); }

    let dark = true;
    function toggleTheme() {
        dark = !dark;
        const r = document.documentElement.style;
        if (dark) {
            r.setProperty('--bg', '#0D0704');
            r.setProperty('--bg-dk', '#080402');
            r.setProperty('--card', '#1E0E06');
            r.setProperty('--card-dk', '#170B04');
            r.setProperty('--text', '#F0DCC0');
            r.setProperty('--muted', '#A07050');
            r.setProperty('--border', 'rgba(232,100,10,0.15)');
        } else {
            r.setProperty('--bg', '#E8D5B7');
            r.setProperty('--bg-dk', '#D4C0A0');
            r.setProperty('--card', '#F5E6CC');
            r.setProperty('--card-dk', '#EDD9B8');
            r.setProperty('--text', '#2C1A08');
            r.setProperty('--muted', '#6B4226');
            r.setProperty('--border', 'rgba(93,58,26,0.18)');
        }
    }
</script>
</body>
</html>