@extends('layouts.app')

@section('content')

<style>
    :root {
        --brand: #c8852a;
        --brand-hover: #a86d1f;
        --brand-soft: #fdf3e3;
        --muted: #6b7280;
        --border: #ececec;
        --ink: #1f1f1f;
        --page: #f6f3ee;
        --danger: #dc2626;
        --success: #16a34a;
        --info: #2563eb;
    }

    .dash { max-width: 1200px; margin: 0 auto; display: flex; flex-direction: column; gap: 2rem; }

    /* ===== HERO COM IMAGEM DE FUNDO ===== */
    .hero {
        position: relative;
        overflow: hidden;
        border-radius: 1.5rem;
        min-height: 260px;
        padding: 2.5rem;
        color: white;
        display: flex;
        flex-direction: column;
        justify-content: center;

        /* 🖼️ ALTERA A IMAGEM AQUI */
        background-image: url('{{ asset('principal.jpg') }}');
        background-size: cover;
        background-position: center;
    }

    /* Overlay escuro para texto ficar legível */
    .hero::before {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, rgba(124, 57, 17, 0.66) 0%, rgba(0,0,0,0.6) 100%);
        border-radius: 1.5rem;
    }

    .hero > * { position: relative; z-index: 1; }

    .hero-eyebrow {
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .12em;
        opacity: .9;
    }
    .hero h1 { font-size: 36px; font-weight: 800; margin-top: .5rem; }
    .hero p { font-size: 15px; opacity: .9; margin-top: .5rem; max-width: 520px; line-height: 1.5; }

    /* ===== STATS ===== */
    .stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; }
    .stat {
        background: white;
        border-radius: 18px;
        padding: 1.5rem;
        box-shadow: 0 1px 2px rgba(15,15,15,.04), 0 8px 24px -12px rgba(15,15,15,.08);
        display: flex;
        align-items: center;
        gap: 1rem;
        transition: transform .2s, box-shadow .2s;
    }
    .stat:hover { transform: translateY(-2px); box-shadow: 0 12px 32px -12px rgba(15,15,15,.12); }
    .stat-icon {
        width: 52px; height: 52px; border-radius: 16px;
        display: flex; align-items: center; justify-content: center; flex-shrink: 0;
    }
    .stat-icon svg { width: 24px; height: 24px; }
    .stat-icon.brand { background: var(--brand-soft); color: var(--brand); }
    .stat-icon.blue { background: #dbeafe; color: var(--info); }
    .stat-icon.red { background: #fee2e2; color: var(--danger); }
    .stat-label { font-size: 14px; color: var(--muted); }
    .stat-value { font-size: 28px; font-weight: 800; color: var(--ink); }
    .stat-delta { font-size: 12px; color: var(--muted); margin-top: 2px; }

    /* ===== SECTION HEADERS ===== */
    .section-head { display: flex; align-items: flex-end; justify-content: space-between; margin-bottom: 1rem; }
    .section-head h2 { font-size: 20px; font-weight: 700; color: var(--ink); }
    .section-head p { font-size: 14px; color: var(--muted); margin-top: 2px; }

    /* ===== BOTÃO ADICIONAR ===== */
    .btn-brand {
        display: inline-flex; align-items: center; gap: .5rem;
        background: var(--brand); color: white;
        border: none; border-radius: 12px;
        padding: .6rem 1.25rem;
        font-size: 14px; font-weight: 600;
        cursor: pointer; transition: background .15s;
        text-decoration: none;
    }
    .btn-brand:hover { background: var(--brand-hover); }

    /* ===== EMPLOYEE CARD ===== */
    .emp-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; }
    .emp-card {
        background: white; border-radius: 18px; padding: 1.25rem;
        box-shadow: 0 1px 2px rgba(15,15,15,.04), 0 8px 24px -12px rgba(15,15,15,.08);
        transition: transform .2s, box-shadow .2s;
    }
    .emp-card:hover { transform: translateY(-2px); box-shadow: 0 12px 32px -12px rgba(15,15,15,.12); }
    .emp-name { font-size: 16px; font-weight: 700; color: var(--ink); }
    .emp-subject { font-size: 14px; color: var(--muted); margin-top: 2px; }
    .emp-email {
        display: flex; align-items: center; gap: .5rem;
        font-size: 14px; color: var(--muted); margin-top: .75rem;
    }
    .emp-email svg { width: 16px; height: 16px; flex-shrink: 0; }
    .emp-times { display: grid; grid-template-columns: 1fr 1fr; gap: .5rem; margin-top: 1rem; }
    .emp-time {
        border: 1px solid var(--border); border-radius: 12px; padding: .5rem .75rem;
    }
    .emp-time-label { font-size: 11px; color: var(--muted); display: flex; align-items: center; gap: .25rem; }
    .emp-time-label svg { width: 14px; height: 14px; }
    .emp-time-label.in svg { color: var(--success); }
    .emp-time-label.out svg { color: var(--danger); }
    .emp-time-value { font-size: 16px; font-weight: 700; margin-top: 2px; color: var(--ink); }
    .emp-footer {
        display: flex; align-items: center; justify-content: space-between;
        border-top: 1px solid var(--border); padding-top: .75rem; margin-top: 1rem;
        font-size: 12px;
    }
    .emp-since { display: flex; align-items: center; gap: .25rem; color: var(--muted); }
    .emp-since svg { width: 14px; height: 14px; }
    .emp-link { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: var(--brand); text-decoration: none; }
    .emp-link:hover { color: var(--brand-hover); }

    /* ===== CATEGORY FILTER ===== */
    .cats { display: grid; grid-template-columns: repeat(5, 1fr); gap: .75rem; }
    .cat {
        background: white; border: 1px solid var(--border); border-radius: 1rem;
        padding: 1.25rem 1rem; text-align: center; cursor: pointer;
        display: flex; flex-direction: column; align-items: center; gap: .5rem;
        transition: border-color .15s, background .15s, transform .15s;
        font-family: inherit;
    }
    .cat:hover { border-color: var(--brand); background: var(--brand-soft); transform: translateY(-2px); }
    .cat.active { background: var(--brand); border-color: var(--brand); color: white; }
    .cat-icon {
        width: 40px; height: 40px; border-radius: 50%;
        background: var(--brand-soft); color: var(--brand);
        display: flex; align-items: center; justify-content: center;
    }
    .cat.active .cat-icon { background: rgba(255,255,255,.2); color: white; }
    .cat-icon svg { width: 20px; height: 20px; }
    .cat-label { font-size: 14px; font-weight: 700; }
    .cat-count { font-size: 12px; color: var(--muted); }
    .cat.active .cat-count { color: rgba(255,255,255,.85); }

    /* ===== PROFESSOR CARD ===== */
    .prof-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.25rem; }
    .prof {
        position: relative; overflow: hidden; border-radius: 1.5rem;
        aspect-ratio: 4/5;
        background: linear-gradient(180deg, #a86d1f 0%, #4a3520 100%);
    }
    .prof img { width: 100%; height: 100%; object-fit: cover; display: block; transition: transform .5s; }
    .prof:hover img { transform: scale(1.05); }
    .prof-badge {
        position: absolute; top: 1rem; left: 1rem;
        background: rgba(255,255,255,.95); padding: .25rem .75rem; border-radius: 999px;
        font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: .06em;
        color: var(--ink);
    }
    .prof-info {
        position: absolute; inset: 0; display: flex; flex-direction: column; justify-content: flex-end;
        padding: 1.25rem;
        background: linear-gradient(to top, rgba(0,0,0,.85), rgba(0,0,0,.4) 40%, transparent 60%);
        color: white;
    }
    .prof-name { font-size: 18px; font-weight: 800; }
    .prof-subject { font-size: 14px; opacity: .85; }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 1024px) {
        .emp-grid { grid-template-columns: repeat(2, 1fr); }
        .prof-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 768px) {
        .stats, .emp-grid { grid-template-columns: 1fr; }
        .cats { grid-template-columns: repeat(2, 1fr); }
        .prof-grid { grid-template-columns: repeat(2, 1fr); }
        .hero h1 { font-size: 28px; }
        .section-head { flex-direction: column; align-items: flex-start; gap: .75rem; }
    }
</style>

<div class="dash">

    {{-- 🖼️ HERO COM IMAGEM DE FUNDO --}}
    <section class="hero">
        <p class="hero-eyebrow">Instituto Superior Politécnico Alvorecer da Juventude</p>
        <h1>Olá, {{ explode(' ', auth()->user()->name)[0] }}!</h1>
        <p>Bem-vindo de volta à gestão de docentes, turmas e horários. Aqui está o resumo de hoje.</p>
    </section>

    {{-- 📊 STATS --}}
    <section class="stats">
        <div class="stat">
            <div class="stat-icon brand">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>
                    <path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
            </div>
            <div>
                <p class="stat-label">Funcionários</p>
                <p class="stat-value">25</p>
                <p class="stat-delta">+3 este mês</p>
            </div>
        </div>
        <div class="stat">
            <div class="stat-icon blue">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
                </svg>
            </div>
            <div>
                <p class="stat-label">Turnos Hoje</p>
                <p class="stat-value">12</p>
                <p class="stat-delta">4 em curso</p>
            </div>
        </div>
        <div class="stat">
            <div class="stat-icon red">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="10" cy="7" r="4"/>
                    <line x1="17" y1="8" x2="22" y2="13"/><line x1="22" y1="8" x2="17" y2="13"/>
                </svg>
            </div>
            <div>
                <p class="stat-label">Faltas</p>
                <p class="stat-value">3</p>
                <p class="stat-delta">Hoje</p>
            </div>
        </div>
    </section>

    {{-- 👨‍🏫 AULAS ATUAIS --}}
    <section>
        <div class="section-head">
            <div>
                <h2>Aulas atuais</h2>
                <p>Docentes com aulas no turno atual</p>
            </div>
        </div>
        <div class="emp-grid">
            @php
                $featured = [
                    ['name'=>'Ricardo Silva','subject'=>'Anatomia Humana','email'=>'ricardo.silva@ispaj.ao','entrada'=>'08:00','saida'=>'17:00','since'=>'2018'],
                    ['name'=>'Ana Ferreira','subject'=>'Direito Constitucional','email'=>'ana.ferreira@ispaj.ao','entrada'=>'09:00','saida'=>'18:00','since'=>'2020'],
                    ['name'=>'Miguel Santos','subject'=>'Cálculo Diferencial I','email'=>'miguel.santos@ispaj.ao','entrada'=>'07:00','saida'=>'16:00','since'=>'2016'],
                ];
            @endphp

            @foreach($featured as $emp)
                <div class="emp-card">
                    <p class="emp-name">{{ $emp['name'] }}</p>
                    <p class="emp-subject">{{ $emp['subject'] }}</p>
                    <div class="emp-email">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                            <polyline points="22,6 12,13 2,6"/>
                        </svg>
                        {{ $emp['email'] }}
                    </div>
                    <div class="emp-times">
                        <div class="emp-time">
                            <p class="emp-time-label in">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
                                    <polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/>
                                </svg>
                                Entrada
                            </p>
                            <p class="emp-time-value">{{ $emp['entrada'] }}</p>
                        </div>
                        <div class="emp-time">
                            <p class="emp-time-label out">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                                    <polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>
                                </svg>
                                Saída
                            </p>
                            <p class="emp-time-value">{{ $emp['saida'] }}</p>
                        </div>
                    </div>
                    <div class="emp-footer">
                        <span class="emp-since">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/>
                                <line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
                            </svg>
                            Desde {{ $emp['since'] }}
                        </span>
                        <a href="#" class="emp-link">Ver horário →</a>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- 🗂️ FILTRO DE CATEGORIAS --}}
    <section>
        <div class="section-head">
            <div>
                <h2>Quem você procura hoje?</h2>
                <p>Filtre o corpo docente por área</p>
            </div>
        </div>
        <div class="cats">
            <button class="cat active">
                <div class="cat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/>
                        <rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>
                    </svg>
                </div>
                <p class="cat-label">Todos</p>
                <p class="cat-count">8 docentes</p>
            </button>
            <button class="cat">
                <div class="cat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                    </svg>
                </div>
                <p class="cat-label">Saúde</p>
                <p class="cat-count">2 docentes</p>
            </button>
            <button class="cat">
                <div class="cat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m16 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1z"/>
                        <path d="m2 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1z"/>
                        <path d="M7 21h10"/><path d="M12 3v18"/><path d="M3 7h2c2 0 5-1 7-2 2 1 5 2 7 2h2"/>
                    </svg>
                </div>
                <p class="cat-label">Humanas</p>
                <p class="cat-count">2 docentes</p>
            </button>
            <button class="cat">
                <div class="cat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M10 2v7.31"/><path d="M14 9.3V1.99"/><path d="M8.5 2h7"/>
                        <path d="M14 9.3a6.5 6.5 0 1 1-4 0"/>
                    </svg>
                </div>
                <p class="cat-label">Exatas</p>
                <p class="cat-count">2 docentes</p>
            </button>
            <button class="cat">
                <div class="cat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="4" y="2" width="16" height="20" rx="2"/>
                        <path d="M9 22v-4h6v4"/><path d="M8 6h.01M16 6h.01M12 6h.01M12 10h.01M12 14h.01M16 10h.01M16 14h.01M8 10h.01M8 14h.01"/>
                    </svg>
                </div>
                <p class="cat-label">Gestão</p>
                <p class="cat-count">2 docentes</p>
            </button>
        </div>
    </section>

    {{-- 🎓 PROFESSORES --}}
    <section>
        <div class="section-head">
            <div>
                <h2>Professores</h2>
                <p>Equipa docente completa · 4 resultados</p>
            </div>
            <a href="#" class="btn-brand">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="16" height="16">
                    <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
                </svg>
                Adicionar
            </a>
        </div>
        <div class="prof-grid">
            @php
                $professores = [
                    ['name'=>'Dra. Lucinda Mendes','subject'=>'Anatomia Humana','category'=>'Saúde','img'=>'images/prof-saude.webp'],
                    ['name'=>'Prof. Joana Quitumba','subject'=>'Direito Constitucional','category'=>'Humanas','img'=>'images/prof-humanas.webp'],
                    ['name'=>'Eng. Paulo Tavares','subject'=>'Cálculo Diferencial I','category'=>'Exatas','img'=>'images/prof-exatas.webp'],
                    ['name'=>'Dr. Eduardo Bandeira','subject'=>'Gestão Estratégica','category'=>'Gestão','img'=>'images/prof-gestao.webp'],
                ];
            @endphp

            @foreach($professores as $p)
                <div class="prof">
                    <img src="{{ asset($p['img']) }}" alt="{{ $p['name'] }}"
                         onerror="this.style.display='none'">
                    <span class="prof-badge">{{ $p['category'] }}</span>
                    <div class="prof-info">
                        <p class="prof-name">{{ $p['name'] }}</p>
                        <p class="prof-subject">{{ $p['subject'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

</div>
@endsection