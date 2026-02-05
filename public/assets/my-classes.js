(function () {
  // --- Guards / config -------------------------------------------------------
  const S = window.MSC_MINE || {};
  const ROOT  = (S.root || "").replace(/\/?$/, "/");
  const NONCE = S.nonce || "";
  if (!ROOT) { console.warn("[menageSC] MSC_MINE.root missing"); return; }

  // --- Helpers ---------------------------------------------------------------
  const $  = (q, ctx = document) => ctx.querySelector(q);

  function flash(msg, type = "info") {
    const box = $("#msc-mine-alert");
    if (!box) return;
    box.setAttribute("role", "status");
    box.setAttribute("aria-live", "polite");
    box.innerHTML = "";
    const div = document.createElement("div");
    div.className = "notice";
    const colors = { success:"#00a32a", error:"#b32d2e", info:"#2271b1", warning:"#dba617" };
    div.style.borderLeft = `4px solid ${colors[type] || "#2271b1"}`;
    div.style.padding = "8px 12px";
    div.textContent = String(msg || "");
    box.appendChild(div);
    setTimeout(() => { if (box.contains(div)) box.removeChild(div); }, 3500);
  }

  async function api(path, opts = {}, signal) {
    const headers = {
      Accept: "application/json",
      "X-WP-Nonce": NONCE,
      ...(opts.body ? { "Content-Type": "application/json" } : {}),
      ...(opts.headers || {})
    };
    const res = await fetch(ROOT + String(path).replace(/^\//, ""), { ...opts, headers, signal });
    if (!res.ok) {
      let msg = res.statusText || "HTTP error";
      try { const j = await res.json(); if (j?.message) msg = j.message; } catch {}
      const e = new Error(msg); e.status = res.status; throw e;
    }
    if (res.status === 204) return {}; // no content (e.g., DELETE)
    try { return await res.json(); } catch { return {}; }
  }

  const dtFmt = new Intl.DateTimeFormat(undefined, {
    year: "numeric", month: "2-digit", day: "2-digit", hour: "2-digit", minute: "2-digit"
  });
  const tmFmt = new Intl.DateTimeFormat(undefined, { hour: "2-digit", minute: "2-digit" });

  function toDate(d){
    const y=d.getFullYear(), m=String(d.getMonth()+1).padStart(2,'0'), da=String(d.getDate()).padStart(2,'0');
    return `${y}-${m}-${da}`;
  }

  // --- UI refs ---------------------------------------------------------------
  const ui = {
    from: $('#msc-mine-from'),
    to:   $('#msc-mine-to'),
    body: $('#msc-mine-table tbody'),
    alert: $('#msc-mine-alert')
  };
  if (ui.alert) { ui.alert.setAttribute("role","status"); ui.alert.setAttribute("aria-live","polite"); }

  // default: today -> +30d
  const now = new Date();
  if (ui.from) ui.from.value = toDate(now);
  if (ui.to)   ui.to.value   = toDate(new Date(now.getTime()+30*86400000));

  // auto reload when date range changes (debounced)
  [ui.from, ui.to].forEach(el=> el?.addEventListener('change', () => {
    clearTimeout(loadMyEnrollments._t); loadMyEnrollments._t = setTimeout(loadMyEnrollments, 250);
  }));
  document.addEventListener('click', onTableClick);

  // --- Load enrollments ------------------------------------------------------
  let loadCtrl;
  async function loadMyEnrollments(){
  const athleteId = Number(S.userId || 0);
  if(!athleteId){ flash('Brak ID użytkownika.', 'error'); return; }

    // cancel previous
    if (loadCtrl) loadCtrl.abort();
    loadCtrl = new AbortController();

    // loading row
    if (ui.body) {
      ui.body.innerHTML = "";
      const tr = document.createElement("tr");
      const td = document.createElement("td");
      td.colSpan = 3;
      td.textContent = S.i18n?.load || "Loading…";
      tr.appendChild(td);
      ui.body.appendChild(tr);
    }

    const qs = new URLSearchParams();
    qs.set('limit','500');
    qs.set('athlete_id', String(athleteId));
    if(ui.from?.value) qs.set('from', ui.from.value);
    if(ui.to?.value)   qs.set('to', ui.to.value);

    try{
      const rows = await api(`enrollments?${qs.toString()}`, {}, loadCtrl.signal);
      renderRows(Array.isArray(rows) ? rows : []);
    }catch(e){
      if (e?.name === "AbortError") return;
      renderError(`${S.i18n?.error || 'Error'}: ${e?.message || ''}`);
    }
  }

  function renderRows(rows) {
    if (!ui.body) return;
    ui.body.innerHTML = "";

    if (!rows.length) {
      const tr = document.createElement("tr");
      const td = document.createElement("td");
      td.colSpan = 3;
      td.textContent = S.i18n?.noEnrolls || "No enrollments.";
      tr.appendChild(td);
      ui.body.appendChild(tr);
      return;
    }

    const frag = document.createDocumentFragment();
    rows.forEach(r => {
      const tr = document.createElement("tr");

      const td1 = document.createElement("td");
      // toleruj ISO i "YYYY-MM-DD HH:mm:ss"
      const s = r?.starts_at ? new Date(String(r.starts_at).replace(" ","T")) : null;
      const e = r?.ends_at   ? new Date(String(r.ends_at).replace(" ","T"))   : null;
      const when = s ? `${dtFmt.format(s)} – ${e ? tmFmt.format(e) : ""}` : `#${r?.session_id || ""}`;
      const groupLabel = r?.group_code || r?.group_name
        ? `${r.group_code ? `${r.group_code} — ` : ""}${r.group_name || ""}`
        : `G:${String(r?.group_id ?? "")}`;
      td1.textContent = `#${r?.session_id ?? ""} — ${when} (${groupLabel})`;
      tr.appendChild(td1);

      const td2 = document.createElement("td");
      const parts = [r?.status || ""];
      if (r?.session_status === "canceled") parts.push("/ canceled");
      td2.textContent = parts.filter(Boolean).join(" ");
      tr.appendChild(td2);

      const td3 = document.createElement("td");
      const btn = document.createElement("button");
      btn.className = "button";
      btn.type = "button";
      btn.dataset.unenroll = String(r?.id || "");
      btn.textContent = S.i18n?.remove || "Remove";
      td3.appendChild(btn);
      tr.appendChild(td3);

      frag.appendChild(tr);
    });

    ui.body.appendChild(frag);
  }

  function renderError(msg) {
    if (!ui.body) return;
    ui.body.innerHTML = "";
    const tr = document.createElement("tr");
    const td = document.createElement("td");
    td.colSpan = 3;
    td.textContent = String(msg || "Error");
    tr.appendChild(td);
    ui.body.appendChild(tr);
  }

  // --- Delete enrollment -----------------------------------------------------
  async function onTableClick(ev){
    const b = ev.target.closest('[data-unenroll]');
    if(!b) return;

    const id = Number(b.dataset.unenroll || 0);
    if(!id) return;
    if(!confirm('Usunąć zapis?')) return;

    b.disabled = true;
    try{
      await api(`enrollments/${id}`, { method:'DELETE' });
      flash(S.i18n?.removed || 'Enrollment removed.', 'success');
      await loadMyEnrollments();
    }catch(e){
      flash(e?.message || (S.i18n?.error || 'Error'), 'error');
    }finally{
      b.disabled = false;
    }
  }

  // --- Init ------------------------------------------------------------------
  // opcjonalnie: Enter w filtrach wywołuje ładowanie
  [ui.from, ui.to].forEach(el => {
    el?.addEventListener("keydown", (e) => { if (e.key === "Enter") loadMyEnrollments(); });
  });

  // auto-load on mount
  loadMyEnrollments();
})();
