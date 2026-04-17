@extends('layouts.app')

@section('header', 'Profil zawodnika')
@section('breadcrumb-parent', 'Zawodnicy')
@section('breadcrumb-parent-url', '/admin/children')

@push('styles')
<style>
.profile-page { max-width: 960px; margin: 0 auto; }
.profile-loading { text-align: center; color: var(--text-secondary); padding: 60px; }

/* Header card */
.profile-header { display: flex; gap: 20px; align-items: center; background: var(--bg-elevated); border: 1px solid var(--border); border-radius: var(--r-lg); padding: 24px; margin-bottom: 20px; }
.profile-avatar { width: 64px; height: 64px; border-radius: 50%; background: var(--accent); display: flex; align-items: center; justify-content: center; font-size: 24px; font-weight: 700; color: #000; flex-shrink: 0; }
.profile-name { font-size: 22px; font-weight: 700; color: var(--text); }
.profile-email { font-size: 13px; color: var(--text-secondary); margin-top: 2px; }
.profile-badges { display: flex; gap: 6px; margin-top: 8px; flex-wrap: wrap; }
.profile-badge { font-size: 11px; padding: 3px 10px; border-radius: var(--r-pill); font-weight: 600; }
.profile-badge.admin { background: var(--red-muted); color: var(--red); }
.profile-badge.moderator { background: var(--blue-muted); color: var(--blue); }
.profile-badge.user { background: var(--green-muted); color: var(--green); }
.profile-badge.active { background: var(--green-muted); color: var(--green); }
.profile-badge.inactive { background: var(--red-muted); color: var(--red); }

/* Tabs */
.profile-tabs { display: flex; gap: 4px; margin-bottom: 20px; background: var(--bg-elevated); border: 1px solid var(--border); border-radius: var(--r-md); padding: 4px; }
.profile-tab { flex: 1; padding: 10px; text-align: center; border-radius: var(--r-sm); cursor: pointer; font-size: 13px; font-weight: 500; color: var(--text-secondary); border: none; background: transparent; transition: all var(--ease); font-family: inherit; }
.profile-tab:hover { color: var(--text); background: var(--bg-hover); }
.profile-tab.active { background: var(--accent); color: #000; font-weight: 600; }

/* Section cards */
.profile-section { background: var(--bg-elevated); border: 1px solid var(--border); border-radius: var(--r-lg); padding: 20px; margin-bottom: 16px; }
.profile-section h3 { font-size: 15px; font-weight: 600; color: var(--text); margin-bottom: 14px; }

/* Stats row */
.stats-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(100px, 1fr)); gap: 10px; margin-bottom: 16px; }
.stat-box { text-align: center; padding: 14px 8px; background: var(--bg-surface); border: 1px solid var(--border); border-radius: var(--r-sm); }
.stat-val { font-size: 24px; font-weight: 700; color: var(--accent); }
.stat-label { font-size: 11px; color: var(--text-secondary); margin-top: 2px; text-transform: uppercase; letter-spacing: 0.3px; }

/* Table */
.profile-table { width: 100%; border-collapse: collapse; font-size: 13px; }
.profile-table th { text-align: left; font-size: 11px; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 0.3px; padding: 8px 10px; border-bottom: 1px solid var(--border); }
.profile-table td { padding: 8px 10px; color: var(--text-secondary); border-bottom: 1px solid rgba(255,255,255,.03); }
.profile-table tr:hover td { background: var(--bg-hover); }

/* Status badges */
.s-badge { font-size: 11px; padding: 2px 8px; border-radius: var(--r-sm); font-weight: 500; }
.s-present { background: var(--green-muted); color: var(--green); }
.s-absent { background: var(--red-muted); color: var(--red); }
.s-excused { background: var(--yellow-muted); color: var(--yellow); }
.s-pending { background: var(--yellow-muted); color: var(--yellow); }
.s-approved { background: var(--green-muted); color: var(--green); }
.s-rejected { background: var(--red-muted); color: var(--red); }
.s-submitted { background: var(--blue-muted); color: var(--blue); }

/* Groups pills */
.group-pill { display: inline-block; padding: 4px 12px; border-radius: var(--r-sm); font-size: 12px; margin: 2px 4px 2px 0; color: var(--text); font-weight: 500; }

/* Children cards */
.child-card { background: var(--bg-surface); border: 1px solid var(--border); border-radius: var(--r-sm); padding: 12px 16px; margin-bottom: 8px; transition: border-color var(--ease); }
.child-card:hover { border-color: var(--border-hover); }
.child-name { font-weight: 600; color: var(--text); font-size: 14px; }
.child-meta { font-size: 12px; color: var(--text-secondary); margin-top: 2px; }

.hidden { display: none !important; }

@media (max-width: 600px) {
    .profile-header { flex-direction: column; text-align: center; }
    .profile-badges { justify-content: center; }
    .stats-row { grid-template-columns: repeat(2, 1fr); }
}
</style>
@endpush

@section('content')
<div class="profile-page" id="profile-app" data-user-id="{{ $profileId }}">
    <div class="profile-loading">Ładowanie profilu…</div>
</div>
@endsection

@push('scripts')
<script>
(function() {
    const uid = document.getElementById('profile-app').dataset.userId;
    const CSRF = document.querySelector('meta[name="csrf-token"]')?.content;
    const ROLE_LABELS = { msc_admin: 'Admin', msc_moderator: 'Trener', msc_user: 'Zawodnik', msc_parent: 'Rodzic' };
    const STATUS_PL = { present: 'Obecny', absent: 'Nieobecny', excused: 'Usprawiedliwiony', none: '—', pending: 'Oczekuje', approved: 'Zaakceptowano', rejected: 'Odrzucono', submitted: 'Przesłano' };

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

    async function load() {
        const app = document.getElementById('profile-app');
        try {
            const res = await fetch(`/api/profile/${uid}`, { headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF }, credentials: 'same-origin' });
            if (!res.ok) throw new Error('Brak dostępu');
            const d = await res.json();
            app.innerHTML = '';
            renderHeader(app, d.user, d.is_parent);
            renderTabs(app, d);
        } catch (e) {
            app.innerHTML = `<div class="profile-loading" style="color:#f87171">${e.message}</div>`;
        }
    }

    function renderHeader(app, u, isParent) {
        const initials = (u.first_name?.[0] || '') + (u.last_name?.[0] || '');
        const roleCls = u.role === 'msc_admin' ? 'admin' : u.role === 'msc_moderator' ? 'moderator' : 'user';
        const roleLabel = isParent ? 'Rodzic' : (ROLE_LABELS[u.role] || u.role);
        app.appendChild(el('div', { className: 'profile-header' },
            el('div', { className: 'profile-avatar' }, initials || '?'),
            el('div', null,
                el('div', { className: 'profile-name' }, `${u.first_name || ''} ${u.last_name || ''}`.trim() || u.email),
                el('div', { className: 'profile-email' }, `${u.email}${u.phone ? ' · ' + u.phone : ''}`),
                el('div', { className: 'profile-badges' },
                    el('span', { className: `profile-badge ${roleCls}` }, roleLabel),
                    el('span', { className: `profile-badge ${u.is_active ? 'active' : 'inactive'}` }, u.is_active ? 'Aktywny' : 'Nieaktywny'),
                ),
            ),
        ));
    }

    function renderTabs(app, d) {
        const isParent = d.is_parent;
        const tabs = [];

        if (!isParent) {
            tabs.push({ key: 'attendance', label: 'Obecność' });
        }
        if (d.children_attendance && d.children_attendance.length) {
            tabs.push({ key: 'children_att', label: 'Obecność dzieci' });
        }
        tabs.push({ key: 'payments', label: 'Płatności' });
        tabs.push({ key: 'documents', label: 'Zgody' });
        if (!isParent) {
            tabs.push({ key: 'groups', label: 'Grupy' });
        }
        if (d.children.length) tabs.push({ key: 'children', label: 'Dzieci' });

        const tabBar = el('div', { className: 'profile-tabs' });
        const content = el('div', { className: 'profile-content' });

        tabs.forEach((t, i) => {
            const btn = el('button', { className: 'profile-tab' + (i === 0 ? ' active' : ''), onclick: () => {
                tabBar.querySelectorAll('.profile-tab').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                content.innerHTML = '';
                renderSection(content, t.key, d);
            }}, t.label);
            tabBar.appendChild(btn);
        });

        app.append(tabBar, content);
        renderSection(content, tabs[0].key, d);
    }

    function renderSection(container, key, d) {
        container.innerHTML = '';
        if (key === 'attendance') renderAttendance(container, d.attendance);
        if (key === 'children_att') renderChildrenAttendance(container, d.children_attendance);
        if (key === 'payments') renderPayments(container, d.payments);
        if (key === 'documents') renderDocuments(container, d.documents);
        if (key === 'groups') renderGroups(container, d.groups);
        if (key === 'children') renderChildren(container, d.children);
    }

    function renderAttendance(c, a) {
        const sec = el('div', { className: 'profile-section' },
            el('h3', null, 'Statystyki obecności'),
            el('div', { className: 'stats-row' },
                statBox(a.rate + '%', 'Frekwencja'),
                statBox(a.present, 'Obecny'),
                statBox(a.absent, 'Nieobecny'),
                statBox(a.excused, 'Usprawiedliwiony'),
                statBox(a.total, 'Łącznie'),
            ),
        );
        c.appendChild(sec);

        if (a.by_group.length) {
            const gSec = el('div', { className: 'profile-section' }, el('h3', null, 'Frekwencja wg grupy'));
            const tbl = el('table', { className: 'profile-table' });
            tbl.innerHTML = '<thead><tr><th>Grupa</th><th>Obecny</th><th>Nieobecny</th><th>Uspraw.</th><th>Frekwencja</th></tr></thead>';
            const tbody = el('tbody');
            a.by_group.forEach(g => {
                const rate = g.total > 0 ? Math.round(g.present / g.total * 100) : 0;
                tbody.appendChild(el('tr', null,
                    el('td', null, g.group_name),
                    el('td', null, '' + g.present),
                    el('td', null, '' + g.absent),
                    el('td', null, '' + g.excused),
                    el('td', { innerHTML: `<span class="s-badge ${rate >= 70 ? 's-present' : rate >= 40 ? 's-excused' : 's-absent'}">${rate}%</span>` }),
                ));
            });
            tbl.appendChild(tbody);
            gSec.appendChild(tbl);
            c.appendChild(gSec);
        }

        if (a.recent.length) {
            const rSec = el('div', { className: 'profile-section' }, el('h3', null, 'Ostatnie zajęcia'));
            const tbl = el('table', { className: 'profile-table' });
            tbl.innerHTML = '<thead><tr><th>Data</th><th>Grupa</th><th>Status</th></tr></thead>';
            const tbody = el('tbody');
            a.recent.forEach(r => {
                tbody.appendChild(el('tr', null,
                    el('td', null, r.date || '—'),
                    el('td', null, r.group || '—'),
                    el('td', { innerHTML: `<span class="s-badge s-${r.status}">${STATUS_PL[r.status] || r.status}</span>` }),
                ));
            });
            tbl.appendChild(tbody);
            rSec.appendChild(tbl);
            c.appendChild(rSec);
        }
    }

    function renderPayments(c, p) {
        const sec = el('div', { className: 'profile-section' },
            el('h3', null, 'Podsumowanie płatności'),
            el('div', { className: 'stats-row' },
                statBox(p.total_approved.toFixed(2) + ' zł', 'Zaakceptowane'),
                statBox(p.total_pending.toFixed(2) + ' zł', 'Oczekujące'),
                statBox(p.items.length, 'Łącznie'),
            ),
        );
        c.appendChild(sec);

        if (p.items.length) {
            const hSec = el('div', { className: 'profile-section' }, el('h3', null, 'Historia płatności'));
            const tbl = el('table', { className: 'profile-table' });
            tbl.innerHTML = '<thead><tr><th>Data</th><th>Kwota</th><th>Opis</th><th>Status</th></tr></thead>';
            const tbody = el('tbody');
            p.items.forEach(i => {
                tbody.appendChild(el('tr', null,
                    el('td', null, i.created_at),
                    el('td', null, parseFloat(i.amount).toFixed(2) + ' zł'),
                    el('td', null, i.description || '—'),
                    el('td', { innerHTML: `<span class="s-badge s-${i.status}">${STATUS_PL[i.status] || i.status}</span>` }),
                ));
            });
            tbl.appendChild(tbody);
            hSec.appendChild(tbl);
            c.appendChild(hSec);
        } else {
            c.appendChild(el('div', { className: 'profile-section' }, el('p', { style: 'color:#888;text-align:center' }, 'Brak płatności.')));
        }
    }

    function renderDocuments(c, docs) {
        const sec = el('div', { className: 'profile-section' }, el('h3', null, 'Zgody i dokumenty'));
        if (!docs.length) {
            sec.appendChild(el('p', { style: 'color:#888;text-align:center' }, 'Brak przesłanych dokumentów.'));
        } else {
            const tbl = el('table', { className: 'profile-table' });
            tbl.innerHTML = '<thead><tr><th>Dokument</th><th>Kategoria</th><th>Status</th><th>Data</th></tr></thead>';
            const tbody = el('tbody');
            docs.forEach(d => {
                const catLabel = { declaration: 'Deklaracja', form: 'Formularz', info: 'Informacja' };
                tbody.appendChild(el('tr', null,
                    el('td', null, d.document_name || '—'),
                    el('td', null, catLabel[d.category] || d.category || '—'),
                    el('td', { innerHTML: `<span class="s-badge s-${d.status}">${STATUS_PL[d.status] || d.status}</span>` }),
                    el('td', null, d.created_at),
                ));
            });
            tbl.appendChild(tbody);
            sec.appendChild(tbl);
        }
        c.appendChild(sec);
    }

    function renderGroups(c, groups) {
        const sec = el('div', { className: 'profile-section' }, el('h3', null, 'Zapisane grupy'));
        if (!groups.length) {
            sec.appendChild(el('p', { style: 'color:#888;text-align:center' }, 'Brak zapisów do grup.'));
        } else {
            groups.forEach(g => {
                const pill = el('span', { className: 'group-pill', style: `background:${g.color || '#D4AF37'}33; border-left: 3px solid ${g.color || '#D4AF37'}` },
                    `${g.class_type ? g.class_type + ' · ' : ''}${g.group_name}`,
                );
                const meta = el('span', { style: 'font-size:11px;color:#888;margin-left:8px' },
                    `od ${g.enrolled_at || '—'}${g.valid_until ? ' do ' + g.valid_until : ''}`
                );
                const row = el('div', { style: 'margin-bottom:6px' }, pill, meta);
                sec.appendChild(row);
            });
        }
        c.appendChild(sec);
    }

    function renderChildren(c, children) {
        const sec = el('div', { className: 'profile-section' }, el('h3', null, 'Powiązane dzieci'));
        children.forEach(ch => {
            const card = el('div', { className: 'child-card' },
                el('a', { href: '/admin/children/' + ch.id, style: 'text-decoration:none' },
                    el('div', { className: 'child-name' }, `${ch.first_name} ${ch.last_name}`),
                ),
                el('div', { className: 'child-meta' },
                    ch.birth_date ? `Ur. ${ch.birth_date}${ch.age !== null ? ' (' + ch.age + ' lat)' : ''}` : '',
                ),
            );
            if (ch.groups.length) {
                ch.groups.forEach(g => {
                    card.appendChild(el('span', { className: 'group-pill', style: 'background: rgba(212,175,55,0.15); font-size:11px; margin-top:4px;' },
                        `${g.class_type ? g.class_type + ' · ' : ''}${g.group_name}`
                    ));
                });
            }
            sec.appendChild(card);
        });
        c.appendChild(sec);
    }

    function renderChildrenAttendance(c, childrenAtt) {
        childrenAtt.forEach(ca => {
            const sec = el('div', { className: 'profile-section' },
                el('h3', null, el('a', { href: '/admin/children/' + ca.child_id, style: 'color:inherit;text-decoration:none' }, ca.child_name)),
                el('div', { className: 'stats-row' },
                    statBox(ca.rate + '%', 'Frekwencja'),
                    statBox(ca.present, 'Obecny'),
                    statBox(ca.absent, 'Nieobecny'),
                    statBox(ca.excused, 'Uspraw.'),
                    statBox(ca.total, 'Łącznie'),
                ),
            );

            if (ca.by_group && ca.by_group.length) {
                const tbl = el('table', { className: 'profile-table' });
                tbl.innerHTML = '<thead><tr><th>Grupa</th><th>Obecny</th><th>Nieobecny</th><th>Uspraw.</th><th>Frekwencja</th></tr></thead>';
                const tbody = el('tbody');
                ca.by_group.forEach(g => {
                    const rate = g.total > 0 ? Math.round(g.present / g.total * 100) : 0;
                    tbody.appendChild(el('tr', null,
                        el('td', null, g.group_name),
                        el('td', null, '' + g.present),
                        el('td', null, '' + g.absent),
                        el('td', null, '' + g.excused),
                        el('td', { innerHTML: `<span class="s-badge ${rate >= 70 ? 's-present' : rate >= 40 ? 's-excused' : 's-absent'}">${rate}%</span>` }),
                    ));
                });
                tbl.appendChild(tbody);
                sec.appendChild(tbl);
            }

            if (ca.recent && ca.recent.length) {
                sec.appendChild(el('h3', { style: 'margin-top:16px' }, 'Ostatnie zajęcia'));
                const tbl = el('table', { className: 'profile-table' });
                tbl.innerHTML = '<thead><tr><th>Data</th><th>Grupa</th><th>Status</th></tr></thead>';
                const tbody = el('tbody');
                ca.recent.forEach(r => {
                    tbody.appendChild(el('tr', null,
                        el('td', null, r.date || '—'),
                        el('td', null, r.group || '—'),
                        el('td', { innerHTML: `<span class="s-badge s-${r.status || 'absent'}">${STATUS_PL[r.status] || r.status || '—'}</span>` }),
                    ));
                });
                tbl.appendChild(tbody);
                sec.appendChild(tbl);
            }

            if (!ca.total) {
                sec.appendChild(el('div', { style: 'color:#888;font-size:13px;text-align:center;padding:12px' }, 'Brak danych o obecności.'));
            }

            c.appendChild(sec);
        });
    }

    function statBox(val, label) {
        return el('div', { className: 'stat-box' },
            el('div', { className: 'stat-val' }, '' + val),
            el('div', { className: 'stat-label' }, label),
        );
    }

    load();
})();
</script>
@endpush
