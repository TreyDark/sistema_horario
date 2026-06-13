<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ISPAJ — Sistema de Horários</title>
    <style>
        :root {
            --brand: #c8852a;
            --brand-hover: #a86d1f;
            --brand-soft: #fdf3e3;
            --ink: #1f1f1f;
            --muted: #6b7280;
            --page: #f6f3ee;
            --border: #ececec;
            --white: #ffffff;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background: var(--page);
            color: var(--ink);
            min-height: 100vh;
        }
        a { text-decoration: none; color: inherit; }
        ul { list-style: none; }

        /* LAYOUT */
        .app { min-height: 100vh; }
        .sidebar {
            position: fixed; left: 0; top: 0; bottom: 0; width: 256px;
            background: var(--white); border-right: 1px solid var(--border);
            display: flex; flex-direction: column; z-index: 20;
        }
        .main { padding-left: 256px; }
        .topbar {
            position: sticky; top: 0; z-index: 10;
            display: flex; align-items: center; justify-content: space-between;
            padding: 1rem 2rem; border-bottom: 1px solid var(--border);
            background: rgba(246, 243, 238, 0.85); backdrop-filter: blur(8px);
        }
        .content { padding: 1.5rem 2rem 3rem; }

        /* SIDEBAR */
        .brand-header {
            display: flex; align-items: center; gap: .75rem;
            padding: 1.25rem 1.5rem; border-bottom: 1px solid var(--border);
        }
        .brand-logo {
            width: 44px; height: 44px; border-radius: 50%;
            background: var(--brand-soft);
            display: flex; align-items: center; justify-content: center;
            color: var(--brand);
        }
        .brand-title { font-size: 12px; font-weight: 700; letter-spacing: .04em; }
        .brand-sub { font-size: 10px; color: var(--muted); margin-top: 2px; }

        .nav { flex: 1; display: flex; flex-direction: column; gap: 4px; padding: 1.25rem .75rem; overflow-y: auto; }
        .nav-section {
            margin-top: .75rem; margin-bottom: .25rem; padding: 0 1rem;
            font-size: 10px; font-weight: 700; text-transform: uppercase;
            letter-spacing: .08em; color: var(--muted);
        }
        .nav-link {
            display: flex; align-items: center; gap: .75rem;
            padding: .625rem 1rem; border-radius: .75rem;
            font-size: 14px; font-weight: 500; color: var(--muted);
            transition: background .15s, color .15s;
            background: none; border: none; width: 100%; text-align: left; cursor: pointer;
            font-family: inherit;
        }
        .nav-link:hover { background: var(--brand-soft); color: var(--ink); }
        .nav-link.active { background: var(--brand-soft); color: var(--brand); }
        .nav-link svg { width: 18px; height: 18px; flex-shrink: 0; }

        .sidebar-footer { border-top: 1px solid var(--border); padding: 1rem .75rem; }

        /* TOPBAR */
        .topbar h1 { font-size: 18px; font-weight: 700; }
        .topbar p { font-size: 12px; color: var(--muted); text-transform: capitalize; margin-top: 2px; }
        .topbar-actions { display: flex; align-items: center; gap: 1rem; }
        .icon-btn {
            background: var(--white); border: 1px solid var(--border);
            border-radius: .75rem; padding: .625rem; cursor: pointer;
            display: flex; align-items: center; justify-content: center;
        }
        .icon-btn svg { width: 16px; height: 16px; }
        .avatar-circle {
            width: 36px; height: 36px; border-radius: 50%;
            background: var(--brand); color: white;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 14px;
        }

        /* UTIL */
        .card {
            background: var(--white); border-radius: 18px;
            box-shadow: 0 1px 2px rgba(15,15,15,.04), 0 8px 24px -12px rgba(15,15,15,.08);
        }
        .btn-brand {
            background: var(--brand); color: white;
            padding: .5rem 1rem; border-radius: .75rem;
            font-size: 14px; font-weight: 600; border: none; cursor: pointer;
            font-family: inherit;
        }
        .btn-brand:hover { background: var(--brand-hover); }
    </style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

<div class="app">

    {{-- SIDEBAR --}}
    <aside class="sidebar">
        <div class="brand-header">
            <div class="brand-logo">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" width="22" height="22">
                    <circle cx="12" cy="12" r="4"/>
                    <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"/>
                </svg>
            </div>
            <div>
                <p class="brand-title">ISPAJ</p>
                <p class="brand-sub">Alvorecer da Juventude</p>
            </div>
        </div>

        <nav class="nav">
            <a href="/dashboard" class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/>
                    <rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/>
                </svg>
                Dashboard
            </a>

            @if(auth()->user()->role == 'admin')
                <p class="nav-section">Administração</p>

                <a href="/cursos/create" class="nav-link {{ request()->is('cursos*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>
                    </svg>
                    Criar Curso
                </a>
            @endif

            @if(auth()->user()->role == 'coordenador')
                <p class="nav-section">Gestão</p>

                <a href="/turmas/create" class="nav-link {{ request()->is('turmas*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/>
                    </svg>
                    Criar Turma
                </a>

                <a href="/disciplinas/create" class="nav-link {{ request()->is('disciplinas*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m16 6 4 14M12 6v14M8 8v12M4 4v16"/>
                    </svg>
                    Criar Disciplina
                </a>

                <a href="/horarios/create" class="nav-link {{ request()->is('horarios*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
                    </svg>
                    Criar Horário
                </a>
            @endif

            <p class="nav-section">Calendário</p>

            <a href="/calendario" class="nav-link {{ request()->is('calendario*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/>
                    <line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
                </svg>
                Ver Calendário
            </a>

            @if(auth()->user()->role == 'professor')
                <a href="/meus-horarios" class="nav-link {{ request()->is('meus-horarios*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/>
                        <line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
                        <polyline points="9 16 11 18 15 14"/>
                    </svg>
                    Meus Horários
                </a>
            @endif
        </nav>

        <div class="sidebar-footer">
            <form method="POST" action="/logout">
                @csrf
                <button type="submit" class="nav-link">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                        <polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>
                    </svg>
                    Sair
                </button>
            </form>
        </div>
    </aside>

    {{-- ÁREA PRINCIPAL --}}
    <div class="main">

        <header class="topbar">
            <div>
                <h1>Bem-vindo, {{ auth()->user()->name }}</h1>
                <p>{{ auth()->user()->role }}</p>
            </div>

            <div class="topbar-actions">
                <button class="icon-btn">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                        <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                    </svg>
                </button>
                <div class="avatar-circle">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
            </div>
        </header>

        <main class="content">
            @yield('content')
        </main>

    </div>
</div>

</body>
</html>