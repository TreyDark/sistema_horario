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
        --danger: #dc2626;
        --success: #16a34a;
    }

    .form-wrap { max-width: 760px; margin: 0 auto; }

    /* ===== HEADER ===== */
    .form-header { margin-bottom: 2rem; }
    .form-header h1 {
        font-size: 28px; font-weight: 800; color: var(--ink);
        display: flex; align-items: center; gap: .75rem;
    }
    .form-header h1 svg {
        width: 32px; height: 32px;
        background: var(--brand-soft); color: var(--brand);
        padding: 6px; border-radius: 12px;
    }
    .form-header p { color: var(--muted); margin-top: .5rem; }

    /* ===== ALERTAS ===== */
    .alert {
        display: flex; align-items: center; gap: .75rem;
        padding: 1rem 1.25rem; border-radius: 14px;
        margin-bottom: 1.5rem; font-size: 14px; font-weight: 500;
        animation: slideDown .3s ease-out;
    }
    .alert svg { width: 20px; height: 20px; flex-shrink: 0; }
    .alert-success { background: #d1fae5; color: #065f46; border: 1px solid #6ee7b7; }
    .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }

    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* ===== TABS ===== */
    .tabs {
        display: flex; gap: .5rem;
        background: white; padding: .5rem; border-radius: 16px;
        box-shadow: 0 1px 2px rgba(15,15,15,.04), 0 8px 24px -12px rgba(15,15,15,.08);
        margin-bottom: 1.5rem; overflow-x: auto;
    }
    .tab {
        flex: 1; min-width: 130px;
        display: flex; align-items: center; justify-content: center; gap: .5rem;
        padding: .75rem 1rem; border-radius: 12px;
        font-size: 14px; font-weight: 600; color: var(--muted);
        cursor: pointer; border: none; background: transparent;
        font-family: inherit; transition: all .15s; white-space: nowrap;
    }
    .tab svg { width: 16px; height: 16px; }
    .tab:hover { background: var(--brand-soft); color: var(--brand); }
    .tab.active { background: var(--brand); color: white; }

    /* ===== CARD ===== */
    .form-card {
        background: white; border-radius: 18px;
        padding: 2rem;
        box-shadow: 0 1px 2px rgba(15,15,15,.04), 0 8px 24px -12px rgba(15,15,15,.08);
    }
    .form-card-title {
        font-size: 18px; font-weight: 700; color: var(--ink);
        margin-bottom: 1.5rem; padding-bottom: 1rem;
        border-bottom: 1px solid var(--border);
        display: flex; align-items: center; gap: .5rem;
    }
    .form-card-title svg { width: 20px; height: 20px; color: var(--brand); }

    /* ===== CAMPOS ===== */
    .field { margin-bottom: 1.25rem; }
    .field-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }

    .field label {
        display: block; font-size: 13px; font-weight: 600;
        color: var(--ink); margin-bottom: .5rem;
    }
    .field label .required { color: var(--danger); }

    .field input,
    .field select,
    .field textarea {
        width: 100%; padding: .75rem 1rem;
        border: 1px solid var(--border); border-radius: 12px;
        font-size: 14px; color: var(--ink);
        font-family: inherit; background: white;
        transition: border-color .15s, box-shadow .15s;
        box-sizing: border-box;
    }
    .field input:focus,
    .field select:focus,
    .field textarea:focus {
        outline: none;
        border-color: var(--brand);
        box-shadow: 0 0 0 3px rgba(200, 133, 42, 0.15);
    }
    .field input.has-error,
    .field select.has-error { border-color: var(--danger); }
    .field-error { color: var(--danger); font-size: 12px; margin-top: .35rem; }

    /* ===== AÇÕES ===== */
    .form-actions {
        display: flex; align-items: center; justify-content: flex-end; gap: .75rem;
        border-top: 1px solid var(--border); padding-top: 1.5rem; margin-top: 1.5rem;
    }
    .btn {
        display: inline-flex; align-items: center; gap: .5rem;
        padding: .75rem 1.5rem; border-radius: 12px;
        font-size: 14px; font-weight: 600; cursor: pointer;
        border: none; transition: all .15s;
        text-decoration: none; font-family: inherit;
    }
    .btn svg { width: 16px; height: 16px; }
    .btn-secondary { background: white; color: var(--muted); border: 1px solid var(--border); }
    .btn-secondary:hover { background: #f9fafb; color: var(--ink); }
    .btn-brand { background: var(--brand); color: white; }
    .btn-brand:hover { background: var(--brand-hover); }

    /* ===== PAINÉIS ===== */
    .panel { display: none; }
    .panel.active { display: block; animation: fadeIn .2s ease-out; }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(5px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @media (max-width: 640px) {
        .field-row { grid-template-columns: 1fr; }
        .tab { font-size: 12px; padding: .5rem; }
        .tab span { display: none; }
    }
</style>

<div class="form-wrap">

    {{-- 📌 HEADER --}}
    <div class="form-header">
        <h1>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/>
            </svg>
            Gestão Académica
        </h1>
        <p>Crie cursos, turmas, disciplinas e horários numa única página.</p>
    </div>

    {{-- ✅ ALERTAS --}}
    @if(session('success'))
        <div class="alert alert-success">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>
            </svg>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
            Existem erros no formulário. Verifique abaixo.
        </div>
    @endif

    {{-- 🗂️ TABS --}}
    <div class="tabs">
        <button class="tab active" data-tab="curso">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/>
            </svg>
            <span>Curso</span>
        </button>
        <button class="tab" data-tab="turma">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/>
            </svg>
            <span>Turma</span>
        </button>
        <button class="tab" data-tab="disciplina">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>
            </svg>
            <span>Disciplina</span>
        </button>
        <button class="tab" data-tab="horario">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
            </svg>
            <span>Horário</span>
        </button>
    </div>

    {{-- ━━━━━━━━━━━━━━━━━━━━━━━━━━━━ --}}
    {{-- 📘 CURSO --}}
    {{-- ━━━━━━━━━━━━━━━━━━━━━━━━━━━━ --}}
    <div class="panel active" id="panel-curso">
        <div class="form-card">
            <h2 class="form-card-title">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/>
                </svg>
                Novo Curso
            </h2>
            <form method="POST" action="/cursos">
                @csrf

                <div class="field">
                    <label for="curso_nome">Nome do Curso <span class="required">*</span></label>
                    <input type="text" id="curso_nome" name="nome" value="{{ old('nome') }}"
                           placeholder="Ex: Engenharia Informática" required>
                    @error('nome') <p class="field-error">{{ $message }}</p> @enderror
                </div>

                <div class="field">
                    <label for="coordenador_id">Coordenador <span class="required">*</span></label>
                    <select id="coordenador_id" name="coordenador_id" required>
                        <option value="">— Selecione o coordenador —</option>
                        @foreach($coordenadores as $c)
                            <option value="{{ $c->id }}" {{ old('coordenador_id') == $c->id ? 'selected' : '' }}>
                                {{ $c->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('coordenador_id') <p class="field-error">{{ $message }}</p> @enderror
                </div>

                <div class="form-actions">
                    <a href="/dashboard" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-brand">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                        </svg>
                        Salvar Curso
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- ━━━━━━━━━━━━━━━━━━━━━━━━━━━━ --}}
    {{-- 🎓 TURMA --}}
    {{-- ━━━━━━━━━━━━━━━━━━━━━━━━━━━━ --}}
    <div class="panel" id="panel-turma">
        <div class="form-card">
            <h2 class="form-card-title">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/>
                </svg>
                Nova Turma
            </h2>
            <form method="POST" action="/turmas">
                @csrf

                <div class="field">
                    <label for="turma_nome">Nome da Turma <span class="required">*</span></label>
                    <input type="text" id="turma_nome" name="nome"
                           placeholder="Ex: Turma A — 1º Ano" required>
                </div>

                <div class="field-row">
                    <div class="field">
                        <label for="turma_curso">Curso <span class="required">*</span></label>
                        <select id="turma_curso" name="curso_id" required>
                            <option value="">— Selecione o curso —</option>
                            @isset($cursos)
                                @foreach($cursos as $curso)
                                    <option value="{{ $curso->id }}">{{ $curso->nome }}</option>
                                @endforeach
                            @endisset
                        </select>
                    </div>

                    <div class="field">
                        <label for="turma_ano">Ano Letivo <span class="required">*</span></label>
                        <select id="turma_ano" name="ano" required>
                            <option value="">— Selecione —</option>
                            <option value="1">1º Ano</option>
                            <option value="2">2º Ano</option>
                            <option value="3">3º Ano</option>
                            <option value="4">4º Ano</option>
                            <option value="5">5º Ano</option>
                        </select>
                    </div>
                </div>

                <div class="form-actions">
                    <a href="/dashboard" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-brand">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                        </svg>
                        Salvar Turma
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- ━━━━━━━━━━━━━━━━━━━━━━━━━━━━ --}}
    {{-- 📚 DISCIPLINA --}}
    {{-- ━━━━━━━━━━━━━━━━━━━━━━━━━━━━ --}}
    <div class="panel" id="panel-disciplina">
        <div class="form-card">
            <h2 class="form-card-title">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>
                </svg>
                Nova Disciplina
            </h2>
            <form method="POST" action="/disciplinas">
                @csrf

                <div class="field">
                    <label for="disc_nome">Nome da Disciplina <span class="required">*</span></label>
                    <input type="text" id="disc_nome" name="nome"
                           placeholder="Ex: Programação Web" required>
                </div>

                <div class="field-row">
                    <div class="field">
                        <label for="disc_curso">Curso <span class="required">*</span></label>
                        <select id="disc_curso" name="curso_id" required>
                            <option value="">— Selecione o curso —</option>
                            @isset($cursos)
                                @foreach($cursos as $curso)
                                    <option value="{{ $curso->id }}">{{ $curso->nome }}</option>
                                @endforeach
                            @endisset
                        </select>
                    </div>

                    <div class="field">
                        <label for="disc_professor">Professor</label>
                        <select id="disc_professor" name="professor_id">
                            <option value="">— Selecione o professor —</option>
                            @isset($professores)
                                @foreach($professores as $prof)
                                    <option value="{{ $prof->id }}">{{ $prof->name }}</option>
                                @endforeach
                            @endisset
                        </select>
                    </div>
                </div>

                <div class="field">
                    <label for="disc_carga">Carga Horária (horas)</label>
                    <input type="number" id="disc_carga" name="carga_horaria"
                           placeholder="Ex: 60" min="1">
                </div>

                <div class="form-actions">
                    <a href="/dashboard" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-brand">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                        </svg>
                        Salvar Disciplina
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- ━━━━━━━━━━━━━━━━━━━━━━━━━━━━ --}}
    {{-- 🕒 HORÁRIO --}}
    {{-- ━━━━━━━━━━━━━━━━━━━━━━━━━━━━ --}}
    <div class="panel" id="panel-horario">
        <div class="form-card">
            <h2 class="form-card-title">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
                </svg>
                Novo Horário
            </h2>
            <form method="POST" action="/horarios">
                @csrf

                <div class="field-row">
                    <div class="field">
                        <label for="hor_turma">Turma <span class="required">*</span></label>
                        <select id="hor_turma" name="turma_id" required>
                            <option value="">— Selecione a turma —</option>
                            @isset($turmas)
                                @foreach($turmas as $turma)
                                    <option value="{{ $turma->id }}">{{ $turma->nome }}</option>
                                @endforeach
                            @endisset
                        </select>
                    </div>

                    <div class="field">
                        <label for="hor_disciplina">Disciplina <span class="required">*</span></label>
                        <select id="hor_disciplina" name="disciplina_id" required>
                            <option value="">— Selecione a disciplina —</option>
                            @isset($disciplinas)
                                @foreach($disciplinas as $disc)
                                    <option value="{{ $disc->id }}">{{ $disc->nome }}</option>
                                @endforeach
                            @endisset
                        </select>
                    </div>
                </div>

                <div class="field">
                    <label for="hor_dia">Dia da Semana <span class="required">*</span></label>
                    <select id="hor_dia" name="dia_semana" required>
                        <option value="">— Selecione —</option>
                        <option value="segunda">Segunda-feira</option>
                        <option value="terca">Terça-feira</option>
                        <option value="quarta">Quarta-feira</option>
                        <option value="quinta">Quinta-feira</option>
                        <option value="sexta">Sexta-feira</option>
                        <option value="sabado">Sábado</option>
                    </select>
                </div>

                <div class="field-row">
                    <div class="field">
                        <label for="hor_inicio">Hora de Início <span class="required">*</span></label>
                        <input type="time" id="hor_inicio" name="hora_inicio" required>
                    </div>

                    <div class="field">
                        <label for="hor_fim">Hora de Fim <span class="required">*</span></label>
                        <input type="time" id="hor_fim" name="hora_fim" required>
                    </div>
                </div>

                <div class="field">
                    <label for="hor_sala">Sala</label>
                    <input type="text" id="hor_sala" name="sala"
                           placeholder="Ex: Sala 12 — Bloco A">
                </div>

                <div class="form-actions">
                    <a href="/dashboard" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-brand">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                        </svg>
                        Salvar Horário
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>

{{-- 🔄 JS para alternar tabs --}}
<script>
    document.querySelectorAll('.tab').forEach(tab => {
        tab.addEventListener('click', () => {
            const target = tab.dataset.tab;

            // Remover active de tudo
            document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
            document.querySelectorAll('.panel').forEach(p => p.classList.remove('active'));

            // Ativar selecionado
            tab.classList.add('active');
            document.getElementById('panel-' + target).classList.add('active');

            // Guardar no localStorage
            localStorage.setItem('activeTab', target);
        });
    });

    // Restaurar última tab aberta
    const lastTab = localStorage.getItem('activeTab');
    if (lastTab) {
        const tab = document.querySelector(`.tab[data-tab="${lastTab}"]`);
        if (tab) tab.click();
    }
</script>

@endsection