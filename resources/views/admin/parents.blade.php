@extends('layouts.app')

@section('header', 'Rodzice')

@section('content')
<div class="pr-page">
    <div class="pr-toolbar">
        <input type="text" id="pr-search" class="pr-input" placeholder="Szukaj po imieniu, nazwisku, email lub telefonie…">
    </div>

    <div id="pr-list" class="pr-list">
        <p class="pr-muted">Ładowanie…</p>
    </div>
</div>

<style>
.pr-page { max-width:1100px; margin:0 auto; }
.pr-toolbar { display:flex; gap:12px; margin-bottom:20px; flex-wrap:wrap; }
.pr-input { flex:1; min-width:200px; padding:10px 14px; border:1px solid #333; border-radius:8px; background:#1a1a1a; color:#f0f0f0; font-size:14px; }
.pr-input:focus { outline:none; border-color:#D4AF37; }
.pr-muted { color:#888; text-align:center; padding:40px 0; }
.pr-list { display:flex; flex-direction:column; gap:16px; }

.pr-card { background:#1a1a1a; border:1px solid #2a2a2a; border-radius:12px; overflow:hidden; transition:border-color .2s; }
.pr-card:hover { border-color:#D4AF37; }
.pr-card-head { display:flex; align-items:center; gap:14px; padding:16px 20px; cursor:pointer; }
.pr-avatar { width:44px; height:44px; border-radius:50%; background:linear-gradient(135deg,#D4AF37,#a07c1c); display:flex; align-items:center; justify-content:center; font-weight:700; font-size:16px; color:#000; flex-shrink:0; }
.pr-info { flex:1; min-width:0; }
.pr-name { font-weight:600; font-size:15px; color:#f0f0f0; }
.pr-meta { font-size:12px; color:#888; margin-top:2px; display:flex; gap:16px; flex-wrap:wrap; }
.pr-badge { background:#D4AF3722; color:#D4AF37; padding:2px 10px; border-radius:12px; font-size:12px; font-weight:600; flex-shrink:0; }
.pr-toggle { color:#888; font-size:20px; transition:transform .2s; padding:4px; }
.pr-card.open .pr-toggle { transform:rotate(180deg); }

.pr-children { display:none; padding:0 20px 16px; border-top:1px solid #2a2a2a; }
.pr-card.open .pr-children { display:block; }
.pr-children-title { font-size:12px; color:#888; text-transform:uppercase; letter-spacing:1px; margin:12px 0 8px; }
.pr-child-row { display:flex; align-items:center; gap:12px; padding:8px 0; border-bottom:1px solid #1f1f1f; }
.pr-child-row:last-child { border-bottom:none; }
.pr-child-avatar { width:32px; height:32px; border-radius:50%; background:#2a2a2a; display:flex; align-items:center; justify-content:center; font-size:12px; font-weight:600; color:#D4AF37; flex-shrink:0; }
.pr-child-info { flex:1; min-width:0; }
.pr-child-name { font-size:14px; color:#f0f0f0; }
.pr-child-name a { color:#D4AF37; text-decoration:none; }
.pr-child-name a:hover { text-decoration:underline; }
.pr-child-age { font-size:12px; color:#888; }
.pr-child-groups { display:flex; gap:6px; flex-wrap:wrap; }
.pr-group-pill { font-size:11px; padding:2px 8px; border-radius:8px; background:#D4AF3715; color:#D4AF37; border:1px solid #D4AF3733; }
.pr-empty-children { color:#666; font-size:13px; padding:8px 0; }
.pr-count { color:#888; font-size:13px; margin-bottom:8px; }

@media(max-width:640px){
    .pr-card-head { padding:12px 14px; }
    .pr-meta { flex-direction:column; gap:2px; }
    .pr-child-row { flex-wrap:wrap; }
}
</style>
@endsection

@push('scripts')
<script>
(function(){
    const search = document.getElementById('pr-search');
    const list = document.getElementById('pr-list');
    let allParents = [];

    async function load() {
        const q = search.value.trim();
        const url = '/api/parents' + (q ? '?s=' + encodeURIComponent(q) : '');
        try {
            const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
            if (!res.ok) throw new Error(res.status);
            allParents = await res.json();
            render();
        } catch(e) {
            list.innerHTML = '<p class="pr-muted">Błąd ładowania danych.</p>';
        }
    }

    function render() {
        if (!allParents.length) {
            list.innerHTML = '<p class="pr-muted">Nie znaleziono rodziców.</p>';
            return;
        }
        list.innerHTML = '<p class="pr-count">Rodziców: ' + allParents.length + '</p>';
        allParents.forEach(p => {
            const card = document.createElement('div');
            card.className = 'pr-card';
            const initials = (p.first_name?.[0] || '') + (p.last_name?.[0] || '');
            const childCount = p.children.length;

            card.innerHTML =
                '<div class="pr-card-head">' +
                    '<div class="pr-avatar">' + esc(initials) + '</div>' +
                    '<div class="pr-info">' +
                        '<div class="pr-name"><a href="/profile/' + p.id + '" style="color:inherit;text-decoration:none">' + esc(p.first_name + ' ' + p.last_name) + '</a></div>' +
                        '<div class="pr-meta">' +
                            '<span>' + esc(p.email) + '</span>' +
                            (p.phone ? '<span>📞 ' + esc(p.phone) + '</span>' : '') +
                        '</div>' +
                    '</div>' +
                    '<span class="pr-badge">' + childCount + ' ' + childLabel(childCount) + '</span>' +
                    '<span class="pr-toggle">▾</span>' +
                '</div>' +
                '<div class="pr-children">' +
                    '<div class="pr-children-title">Dzieci</div>' +
                    (childCount ? p.children.map(c =>
                        '<div class="pr-child-row">' +
                            '<div class="pr-child-avatar">' + esc((c.first_name?.[0] || '') + (c.last_name?.[0] || '')) + '</div>' +
                            '<div class="pr-child-info">' +
                                '<div class="pr-child-name"><a href="/admin/children/' + c.id + '">' + esc(c.first_name + ' ' + c.last_name) + '</a></div>' +
                                (c.age !== null ? '<div class="pr-child-age">' + c.age + ' lat</div>' : '') +
                            '</div>' +
                            '<div class="pr-child-groups">' +
                                c.groups.map(g => '<span class="pr-group-pill">' + esc(g) + '</span>').join('') +
                            '</div>' +
                        '</div>'
                    ).join('') : '<div class="pr-empty-children">Brak przypisanych dzieci</div>') +
                '</div>';

            card.querySelector('.pr-card-head').addEventListener('click', () => card.classList.toggle('open'));
            list.appendChild(card);
        });
    }

    function childLabel(n) {
        if (n === 1) return 'dziecko';
        if (n >= 2 && n <= 4) return 'dzieci';
        return 'dzieci';
    }

    function esc(s) {
        const d = document.createElement('div');
        d.textContent = s || '';
        return d.innerHTML;
    }

    let debounce;
    search.addEventListener('input', () => { clearTimeout(debounce); debounce = setTimeout(load, 300); });
    load();
})();
</script>
@endpush
