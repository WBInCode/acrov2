@extends('layouts.app')

@section('header', 'Profil dziecka')
@section('breadcrumb-parent', 'Zawodnicy')
@section('breadcrumb-parent-url', '/admin/children')

@push('styles')
<style>
.cp-page { max-width: 960px; margin: 0 auto; }
.cp-loading { text-align: center; color: var(--text-secondary); padding: 60px; }
.cp-back { display: inline-flex; align-items: center; gap: 6px; font-size: 13px; color: var(--text-secondary); text-decoration: none; margin-bottom: 16px; transition: color var(--ease); }
.cp-back:hover { color: var(--accent); }

.cp-header { display: flex; gap: 20px; align-items: center; background: var(--bg-elevated); border: 1px solid var(--border); border-radius: var(--r-lg); padding: 24px; margin-bottom: 20px; }
.cp-avatar { width: 64px; height: 64px; border-radius: 50%; background: var(--accent); display: flex; align-items: center; justify-content: center; font-size: 24px; font-weight: 700; color: #000; flex-shrink: 0; }
.cp-name { font-size: 22px; font-weight: 700; color: var(--text); }
.cp-sub { font-size: 13px; color: var(--text-secondary); margin-top: 2px; }
.cp-badges { display: flex; gap: 6px; margin-top: 8px; flex-wrap: wrap; }
.cp-badge { font-size: 11px; padding: 3px 10px; border-radius: var(--r-pill); font-weight: 600; }
.cp-badge-active { background: var(--green-muted); color: var(--green); }
.cp-badge-inactive { background: var(--red-muted); color: var(--red); }
.cp-badge-age { background: var(--blue-muted); color: var(--blue); }

.cp-tabs { display: flex; gap: 4px; margin-bottom: 20px; background: var(--bg-elevated); border: 1px solid var(--border); border-radius: var(--r-md); padding: 4px; }
.cp-tab { flex: 1; padding: 10px; text-align: center; border-radius: var(--r-sm); cursor: pointer; font-size: 13px; font-weight: 500; color: var(--text-secondary); border: none; background: transparent; transition: all var(--ease); font-family: inherit; }
.cp-tab:hover { color: var(--text); background: var(--bg-hover); }
.cp-tab.active { background: var(--accent); color: #000; font-weight: 600; }

.cp-section { background: var(--bg-elevated); border: 1px solid var(--border); border-radius: var(--r-lg); padding: 20px; margin-bottom: 16px; }
.cp-section h3 { font-size: 15px; font-weight: 600; color: var(--text); margin-bottom: 14px; }

.cp-detail-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
.cp-detail-item label { display: block; font-size: 11px; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 0.3px; margin-bottom: 2px; }
.cp-detail-item .val { font-size: 14px; color: var(--text); }

.cp-parent-card { display: flex; gap: 14px; align-items: center; background: var(--bg-surface); border-radius: var(--r-sm); padding: 14px; }
.cp-parent-avatar { width: 40px; height: 40px; border-radius: 50%; background: var(--blue-muted); display: flex; align-items: center; justify-content: center; font-size: 15px; font-weight: 600; color: var(--blue); flex-shrink: 0; }
.cp-parent-name { font-weight: 600; color: var(--text); font-size: 14px; }
.cp-parent-sub { font-size: 12px; color: var(--text-secondary); }
.cp-parent-link { display: inline-block; margin-top: 6px; font-size: 12px; color: var(--accent); text-decoration: none; }
.cp-parent-link:hover { text-decoration: underline; }

/* Stats */
.cp-stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(90px, 1fr)); gap: 10px; margin-bottom: 16px; }
.cp-stat { text-align: center; padding: 12px 8px; background: var(--bg-surface); border-radius: var(--r-sm); }
.cp-stat-val { font-size: 22px; font-weight: 700; color: var(--accent); }
.cp-stat-label { font-size: 10px; color: var(--text-secondary); margin-top: 2px; text-transform: uppercase; letter-spacing: 0.3px; }

.cp-table { width: 100%; border-collapse: collapse; font-size: 13px; }
.cp-table th { text-align: left; font-size: 11px; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 0.3px; padding: 8px 10px; border-bottom: 1px solid var(--border); }
.cp-table td { padding: 8px 10px; color: var(--text-secondary); border-bottom: 1px solid rgba(255,255,255,.03); }
.cp-table tr:hover td { background: rgba(255,255,255,.02); }

.cp-s-badge { font-size: 11px; padding: 2px 8px; border-radius: var(--r-sm); font-weight: 500; }
.cp-s-present { background: var(--green-muted); color: var(--green); }
.cp-s-absent { background: var(--red-muted); color: var(--red); }
.cp-s-excused { background: var(--yellow-muted); color: var(--yellow); }

.cp-group-pill { display: inline-flex; align-items: center; gap: 6px; padding: 6px 14px; border-radius: var(--r-sm); font-size: 12px; color: var(--text); font-weight: 500; background: rgba(255,255,255,.06); margin: 3px 4px 3px 0; border-left: 3px solid var(--accent); }
.cp-group-pill .cp-unenroll { cursor: pointer; color: var(--red); font-size: 10px; margin-left: 4px; background: none; border: none; }
.cp-group-pill .cp-unenroll:hover { color: #fca5a5; }
.cp-enroll-inline { display: inline-flex; gap: 6px; margin-top: 10px; align-items: center; }
.cp-enroll-inline select, .cp-enroll-inline button { padding: 6px 10px; font-size: 12px; border-radius: var(--r-sm); }

.cp-notes-text { font-size: 13px; color: var(--text-secondary); font-style: italic; white-space: pre-wrap; }

@media (max-width: 600px) {
    .cp-header { flex-direction: column; text-align: center; }
    .cp-badges { justify-content: center; }
    .cp-stats { grid-template-columns: repeat(2, 1fr); }
    .cp-detail-grid { grid-template-columns: 1fr; }
}
</style>
@endpush

@section('content')
<div class="cp-page" id="cp-app" data-child-id="{{ $childId }}">
    <div class="cp-loading">Ładowanie profilu…</div>
</div>
@endsection

@push('scripts')
<script>
(function() {
    const childId = document.getElementById('cp-app').dataset.childId;
    const CSRF = document.querySelector('meta[name="csrf-token"]')?.content;
    const IS_ADMIN = {{ $isAdmin ? 'true' : 'false' }};
    const hdr = { 'Accept': 'application/json', 'Content-Type': 'application/json' };
    if (CSRF) hdr['X-CSRF-TOKEN'] = CSRF;

    const STATUS_PL = { present: 'Obecny', absent: 'Nieobecny', excused: 'Usprawiedliwiony' };
    let allGroups = [];

    function el(tag, attrs, ...kids) {
        const e = document.createElement(tag);
        if (attrs) Object.entries(attrs).forEach(([k,v]) => {
            if (k === 'className') e.className = v;
            else if (k === 'innerHTML') e.innerHTML = v;
            else if (k.startsWith('on')) e.addEventListener(k.slice(2), v);
            else e.setAttribute(k, v);
        });
        kids.flat().forEach(c => c && e.append(typeof c === 'string' ? document.createTextNode(c) : c));
        return e;
    }

    async function api(url, opts = {}) {
        if (opts.body && typeof opts.body === 'object') opts.body = JSON.stringify(opts.body);
        const res = await fetch('/api' + url, { credentials: 'same-origin', ...opts, headers: hdr });
        const json = await res.json();
        if (!res.ok) throw new Error(json.message || 'Błąd');
        return json;
    }

    async function loadGroups() { try { allGroups = await api('/groups'); } catch(_) {} }

    async function load() {
        const app = document.getElementById('cp-app');
        try {
            await loadGroups();
            const d = await api('/children/admin/' + childId);
            app.innerHTML = '';

            // Back link
            app.appendChild(el('a', { className: 'cp-back', href: '/admin/children' }, '← Lista zawodników'));

            renderHeader(app, d.child);
            renderTabs(app, d);
        } catch (e) {
            app.innerHTML = `<div class="cp-loading" style="color:#f87171">${e.message}</div>`;
        }
    }

    function renderHeader(app, c) {
        const initials = (c.first_name?.[0] || '') + (c.last_name?.[0] || '');
        app.appendChild(el('div', { className: 'cp-header' },
            el('div', { className: 'cp-avatar' }, initials || '?'),
            el('div', null,
                el('div', { className: 'cp-name' }, `${c.first_name} ${c.last_name}`),
                el('div', { className: 'cp-sub' }, c.birth_date ? `Ur. ${c.birth_date}` : 'Brak daty urodzenia'),
                el('div', { className: 'cp-badges' },
                    c.age != null ? el('span', { className: 'cp-badge cp-badge-age' }, c.age + ' lat') : null,
                    el('span', { className: 'cp-badge ' + (c.is_active ? 'cp-badge-active' : 'cp-badge-inactive') }, c.is_active ? 'Aktywny' : 'Nieaktywny'),
                ),
            ),
        ));
    }

    function renderTabs(app, d) {
        const tabs = [
            { key: 'info', label: 'Dane' },
            { key: 'groups', label: 'Grupy' },
            { key: 'attendance', label: 'Obecność' },
        ];

        const tabBar = el('div', { className: 'cp-tabs' });
        const content = el('div');

        tabs.forEach((t, i) => {
            const btn = el('button', { className: 'cp-tab' + (i === 0 ? ' active' : ''), onclick: () => {
                tabBar.querySelectorAll('.cp-tab').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                showTab(content, t.key, d);
            }}, t.label);
            tabBar.appendChild(btn);
        });

        app.append(tabBar, content);
        showTab(content, 'info', d);
    }

    function showTab(container, key, d) {
        container.innerHTML = '';
        if (key === 'info') renderInfo(container, d);
        if (key === 'groups') renderGroups(container, d);
        if (key === 'attendance') renderAttendance(container, d.attendance);
    }

    function renderInfo(c, d) {
        const ch = d.child;
        const p = d.parent;

        // Child details
        const sec = el('div', { className: 'cp-section' }, el('h3', null, 'Dane osobowe'));
        const grid = el('div', { className: 'cp-detail-grid' });
        const items = [
            ['Imię', ch.first_name],
            ['Nazwisko', ch.last_name],
            ['Data urodzenia', ch.birth_date || '—'],
            ['Wiek', ch.age != null ? ch.age + ' lat' : '—'],
            ['Dodano', ch.created_at || '—'],
            ['Status', ch.is_active ? 'Aktywny' : 'Nieaktywny'],
        ];
        items.forEach(([lbl, val]) => {
            grid.appendChild(el('div', { className: 'cp-detail-item' },
                el('label', null, lbl),
                el('div', { className: 'val' }, val),
            ));
        });
        sec.appendChild(grid);
        if (ch.notes) {
            sec.appendChild(el('div', { style: 'margin-top:12px' },
                el('label', { style: 'font-size:11px;color:#888;text-transform:uppercase;letter-spacing:0.3px' }, 'Notatki'),
                el('div', { className: 'cp-notes-text' }, ch.notes),
            ));
        }
        c.appendChild(sec);

        // Parent
        if (p) {
            const psec = el('div', { className: 'cp-section' }, el('h3', null, 'Rodzic'));
            const card = el('div', { className: 'cp-parent-card' },
                el('div', { className: 'cp-parent-avatar' }, (p.first_name?.[0] || '') + (p.last_name?.[0] || '')),
                el('div', null,
                    el('div', { className: 'cp-parent-name' }, `${p.first_name || ''} ${p.last_name || ''}`),
                    el('div', { className: 'cp-parent-sub' }, `${p.email}${p.phone ? ' · ' + p.phone : ''}`),
                    el('a', { className: 'cp-parent-link', href: '/profile/' + p.id }, 'Zobacz profil rodzica →'),
                ),
            );
            psec.appendChild(card);
            c.appendChild(psec);
        }
    }

    function renderGroups(c, d) {
        const sec = el('div', { className: 'cp-section' }, el('h3', null, 'Zapisane grupy'));
        const groups = d.groups || [];
        const wrap = el('div');

        if (groups.length) {
            groups.forEach(g => {
                const pill = el('span', { className: 'cp-group-pill', style: 'border-left-color:' + (g.color || '#D4AF37') },
                    (g.class_type ? g.class_type + ' · ' : '') + g.group_name,
                    g.enrolled_at ? el('span', { style: 'font-size:10px;color:#888;margin-left:4px' }, '(od ' + g.enrolled_at + ')') : null,
                    el('button', { className: 'cp-unenroll', title: 'Wypisz z grupy', onclick: async () => {
                        if (!confirm('Wypisać z grupy ' + g.group_name + '?')) return;
                        try {
                            await api(`/children/${d.child.id}/enrollments/${g.enrollment_id}`, { method: 'DELETE' });
                            load();
                        } catch (e) { alert(e.message); }
                    }}, '✕'),
                );
                wrap.appendChild(pill);
            });
        } else {
            wrap.appendChild(el('div', { style: 'color:#888;font-size:13px' }, 'Brak aktywnych zapisów do grup.'));
        }

        // Enroll form
        const currentIds = groups.map(g => g.group_id);
        const available = allGroups.filter(g => !currentIds.includes(g.id));
        if (available.length) {
            const enrollForm = el('div', { className: 'cp-enroll-inline' });
            const sel = el('select');
            sel.innerHTML = '<option value="">+ Zapisz do grupy</option>';
            available.forEach(g => {
                const o = document.createElement('option');
                o.value = g.id;
                o.textContent = (g.class_type_name || '') + ' – ' + g.name;
                sel.appendChild(o);
            });
            const btn = el('button', { className: 'ac-btn ac-btn-primary ac-btn-sm', onclick: async () => {
                if (!sel.value) return;
                try {
                    await api(`/children/${d.child.id}/enroll`, { method: 'POST', body: { group_id: Number(sel.value) } });
                    load();
                } catch (e) { alert(e.message); }
            }}, 'Zapisz');
            enrollForm.append(sel, btn);
            wrap.appendChild(enrollForm);
        }

        sec.appendChild(wrap);
        c.appendChild(sec);
    }

    function renderAttendance(c, a) {
        // Stats
        const sec = el('div', { className: 'cp-section' },
            el('h3', null, 'Statystyki obecności'),
            el('div', { className: 'cp-stats' },
                statBox(a.rate + '%', 'Frekwencja'),
                statBox(a.present, 'Obecny'),
                statBox(a.absent, 'Nieobecny'),
                statBox(a.excused, 'Uspraw.'),
                statBox(a.total, 'Łącznie'),
            ),
        );
        c.appendChild(sec);

        // Per group
        if (a.by_group && a.by_group.length) {
            const gs = el('div', { className: 'cp-section' }, el('h3', null, 'Frekwencja wg grupy'));
            const tbl = el('table', { className: 'cp-table' });
            tbl.innerHTML = '<thead><tr><th>Grupa</th><th>Obecny</th><th>Nieobecny</th><th>Uspraw.</th><th>Frekwencja</th></tr></thead>';
            const tbody = el('tbody');
            a.by_group.forEach(g => {
                const rate = g.total > 0 ? Math.round(g.present / g.total * 100) : 0;
                const cls = rate >= 70 ? 'cp-s-present' : rate >= 40 ? 'cp-s-excused' : 'cp-s-absent';
                tbody.appendChild(el('tr', null,
                    el('td', null, g.group_name || '—'),
                    el('td', null, '' + g.present),
                    el('td', null, '' + g.absent),
                    el('td', null, '' + g.excused),
                    el('td', { innerHTML: `<span class="cp-s-badge ${cls}">${rate}%</span>` }),
                ));
            });
            tbl.appendChild(tbody);
            gs.appendChild(tbl);
            c.appendChild(gs);
        }

        // Recent history
        if (a.recent && a.recent.length) {
            const rs = el('div', { className: 'cp-section' }, el('h3', null, 'Ostatnie zajęcia'));
            const tbl = el('table', { className: 'cp-table' });
            tbl.innerHTML = '<thead><tr><th>Data</th><th>Grupa</th><th>Status</th></tr></thead>';
            const tbody = el('tbody');
            a.recent.forEach(r => {
                const cls = 'cp-s-' + (r.status || 'absent');
                tbody.appendChild(el('tr', null,
                    el('td', null, r.date || '—'),
                    el('td', null, r.group || '—'),
                    el('td', { innerHTML: `<span class="cp-s-badge ${cls}">${STATUS_PL[r.status] || r.status || '—'}</span>` }),
                ));
            });
            tbl.appendChild(tbody);
            rs.appendChild(tbl);
            c.appendChild(rs);
        }

        if (!a.total) {
            c.appendChild(el('div', { style: 'color:#888;font-size:13px;text-align:center;padding:20px' }, 'Brak danych o obecności.'));
        }
    }

    function statBox(val, label) {
        return el('div', { className: 'cp-stat' },
            el('div', { className: 'cp-stat-val' }, '' + val),
            el('div', { className: 'cp-stat-label' }, label),
        );
    }

    load();
})();
</script>
@endpush
