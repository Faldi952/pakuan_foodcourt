<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — Pakuan Food Court</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --accent: #6c47ff;
            --accent-glow: rgba(108, 71, 255, 0.4);
            --neon-cyan: #00d8ff;
            --neon-green: #00ff94;
            --dark-bg: #0a0b14;
            --dark-surface: #111225;
            --dark-border: rgba(108, 71, 255, 0.18);
        }
        
        * { box-sizing: border-box; margin: 0; padding: 0; }
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--dark-bg);
            color: #fff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        /* Abstract Background Elements */
        .bg-orb-1 { position: absolute; top: -10%; left: -5%; width: 50vw; height: 50vw; background: radial-gradient(circle, rgba(108,71,255,0.15) 0%, transparent 60%); z-index: 0; pointer-events: none; }
        .bg-orb-2 { position: absolute; bottom: -20%; right: -10%; width: 60vw; height: 60vw; background: radial-gradient(circle, rgba(0,216,255,0.1) 0%, transparent 60%); z-index: 0; pointer-events: none; }
        .grid-bg { 
            position: absolute; inset: 0; z-index: 0; opacity: 0.15; pointer-events: none;
            background-image: linear-gradient(var(--dark-border) 1px, transparent 1px), linear-gradient(90deg, var(--dark-border) 1px, transparent 1px);
            background-size: 40px 40px;
            transform: perspective(500px) rotateX(60deg) translateY(-100px) translateZ(-200px);
            animation: gridMove 20s linear infinite;
        }

        @keyframes gridMove {
            0% { transform: perspective(500px) rotateX(60deg) translateY(0) translateZ(-200px); }
            100% { transform: perspective(500px) rotateX(60deg) translateY(40px) translateZ(-200px); }
        }

        .login-box {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 900px;
            display: flex;
            border-radius: 24px;
            overflow: hidden;
            background: rgba(17, 18, 37, 0.6);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--dark-border);
            box-shadow: 0 24px 80px rgba(0,0,0,0.5), inset 0 1px 0 rgba(255,255,255,0.1);
        }

        .login-box::before {
            content: '';
            position: absolute; top: 0; left: 0; right: 0; height: 2px;
            background: linear-gradient(90deg, transparent, var(--accent), var(--neon-cyan), transparent);
            animation: aurora 4s linear infinite;
            background-size: 200% 100%;
        }

        @keyframes aurora {
            0% { background-position: 0% 0%; }
            100% { background-position: 200% 0%; }
        }

        .form-side {
            width: 50%;
            padding: 48px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .ill-side {
            width: 50%;
            background: linear-gradient(145deg, rgba(108,71,255,0.1), rgba(10,11,20,0.8));
            border-left: 1px solid var(--dark-border);
            padding: 48px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .ill-side::after {
            content: '';
            position: absolute; width: 300px; height: 300px; border-radius: 50%;
            background: var(--accent); opacity: 0.15; filter: blur(60px); top: 50%; left: 50%; transform: translate(-50%, -50%);
        }

        .logo-icon {
            width: 56px; height: 56px;
            border-radius: 16px;
            background: linear-gradient(135deg, var(--accent), var(--neon-cyan));
            display: inline-flex; align-items: center; justify-content: center;
            box-shadow: 0 8px 32px var(--accent-glow), inset 0 2px 0 rgba(255,255,255,0.3);
            margin-bottom: 24px;
        }

        h1 { font-family: 'Space Grotesk', sans-serif; font-size: 1.8rem; font-weight: 700; margin-bottom: 8px; letter-spacing: -0.03em; }
        p.subtitle { color: #8b8ea5; font-size: 0.9rem; margin-bottom: 32px; }

        .input-group { margin-bottom: 20px; position: relative; }
        .input-group label { display: block; font-size: 0.8rem; font-weight: 600; color: #a1a3c6; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.05em; }
        
        .input-3d {
            width: 100%;
            padding: 14px 18px;
            background: rgba(10, 11, 20, 0.5);
            border: 1px solid var(--dark-border);
            border-radius: 12px;
            color: #fff;
            font-size: 0.95rem;
            outline: none;
            transition: all 0.3s ease;
            box-shadow: inset 0 2px 4px rgba(0,0,0,0.2);
        }
        
        .input-3d:focus {
            border-color: var(--accent);
            background: rgba(10, 11, 20, 0.8);
            box-shadow: 0 0 0 3px var(--accent-glow), inset 0 2px 4px rgba(0,0,0,0.2);
        }

        .btn-submit {
            width: 100%;
            padding: 16px;
            margin-top: 12px;
            background: linear-gradient(135deg, var(--accent), #8b6dff);
            color: #fff;
            border: none;
            border-radius: 12px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 8px 24px var(--accent-glow);
            position: relative;
            overflow: hidden;
            display: flex; justify-content: center; align-items: center; gap: 10px;
        }
        
        .btn-submit::after {
            content: ''; position: absolute; top: 0; left: -100%; width: 50%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s ease;
        }
        .btn-submit:hover::after { left: 150%; }
        .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 12px 32px var(--accent-glow); }
        .btn-submit:active { transform: scale(0.98); }

        .form-options {
            display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; font-size: 0.85rem;
        }
        
        .checkbox-label { display: flex; align-items: center; gap: 8px; color: #a1a3c6; cursor: pointer; }
        .checkbox-label input { appearance: none; width: 18px; height: 18px; border: 1px solid var(--dark-border); border-radius: 5px; background: rgba(10,11,20,0.5); cursor: pointer; position: relative; transition: all 0.2s; }
        .checkbox-label input:checked { background: var(--accent); border-color: var(--accent); }
        .checkbox-label input:checked::after { content: '✓'; position: absolute; color: white; font-size: 12px; left: 3px; top: 0px; font-weight: bold; }

        .forgot-link { color: var(--neon-cyan); text-decoration: none; font-weight: 600; transition: text-shadow 0.2s; }
        .forgot-link:hover { text-shadow: 0 0 8px rgba(0,216,255,0.6); }

        .ill-content { position: relative; z-index: 2; width: 100%; max-width: 300px; }
        .ill-img { width: 100%; height: auto; border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.4); border: 1px solid rgba(255,255,255,0.1); transform: perspective(1000px) rotateY(-15deg) rotateX(5deg); transition: transform 0.5s ease; }
        .ill-side:hover .ill-img { transform: perspective(1000px) rotateY(-5deg) rotateX(2deg); }
        
        @media (max-width: 768px) {
            .login-box { flex-direction: column; mx-4; max-width: 400px; }
            .ill-side { display: none; }
            .form-side { width: 100%; padding: 32px 24px; }
        }
    </style>
</head>
<body>

    <div class="bg-orb-1"></div>
    <div class="bg-orb-2"></div>
    <div class="grid-bg"></div>

    <div class="login-box">
        
        <div class="form-side">
            <div class="logo-icon">
                <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="white" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
            </div>
            
            <h1>Portal Admin</h1>
            <p class="subtitle">Masuk untuk mengelola sistem operasional food court.</p>

            @if(session('error'))
                <div style="background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.3);color:#fca5a5;padding:12px 16px;border-radius:12px;font-size:0.85rem;margin-bottom:24px;display:flex;align-items:center;gap:10px">
                    <svg width="16" height="16" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login') }}">
                @csrf
                
                <div class="input-group">
                    <label for="email">Email Address</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required class="input-3d" placeholder="admin@pakuan.com" autocomplete="email">
                    @error('email') <p style="color:#f87171;font-size:0.75rem;margin-top:6px">{{ $message }}</p> @enderror
                </div>

                <div class="input-group">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" required class="input-3d" placeholder="••••••••" autocomplete="current-password">
                    @error('password') <p style="color:#f87171;font-size:0.75rem;margin-top:6px">{{ $message }}</p> @enderror
                </div>

                <div class="form-options">
                    <label class="checkbox-label" for="remember">
                        <input type="checkbox" name="remember" id="remember">
                        <span>Ingat Saya</span>
                    </label>
                    <a href="#" class="forgot-link">Lupa Sandi?</a>
                </div>

                <button type="submit" class="btn-submit">
                    Masuk Sekarang
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </button>
            </form>
        </div>

        <div class="ill-side">
            <div class="ill-content">
                <h2 style="font-family:'Space Grotesk',sans-serif;font-size:2rem;font-weight:700;margin-bottom:12px;color:#fff">Sistem Terpadu</h2>
                <p style="color:#8b8ea5;font-size:0.95rem;line-height:1.6;margin-bottom:32px">Pantau tenant, laporan, dan pendapatan dengan tampilan yang modern dan profesional.</p>
                <div style="position:relative">
                    <!-- Placeholder using UI element styled like a dashboard card -->
                    <div style="background:rgba(10,11,20,0.8);border:1px solid rgba(255,255,255,0.1);border-radius:20px;padding:24px;box-shadow:0 20px 40px rgba(0,0,0,0.5);transform:perspective(1000px) rotateY(-15deg) rotateX(5deg);transition:transform 0.5s" class="ill-img">
                        <div style="display:flex;justify-content:space-between;margin-bottom:20px">
                            <div style="width:40px;height:40px;border-radius:10px;background:var(--accent);opacity:0.8"></div>
                            <div style="width:60%;height:12px;background:rgba(255,255,255,0.1);border-radius:6px;margin-top:14px"></div>
                        </div>
                        <div style="width:100%;height:60px;background:linear-gradient(90deg,var(--accent),var(--neon-cyan));opacity:0.2;border-radius:8px;margin-bottom:12px"></div>
                        <div style="display:flex;gap:12px">
                            <div style="flex:1;height:40px;background:rgba(255,255,255,0.05);border-radius:8px"></div>
                            <div style="flex:1;height:40px;background:rgba(255,255,255,0.05);border-radius:8px"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div style="position:absolute;bottom:24px;width:100%;text-align:center;color:#6b6e8f;font-size:0.8rem">
        © {{ date('Y') }} Pakuan Food Court • Version 2.0
    </div>

</body>
</html>
