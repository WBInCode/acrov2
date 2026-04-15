(function () {
  const S = window.MSC_APPROVALS || {};
  const ROOT = (S.root || '').replace(/\/?$/, '/');
  const NONCE = S.nonce || '';
  if (!ROOT) { return; }
  const $ = (q, c = document) => c.querySelector(q);
  // Pending elements
  const bodyPending = $('#msc-appr-body');
  const statPending = $('#msc-appr-status');
  // Active elements
  const bodyActive = $('#msc-active-body');
  const statActive = $('#msc-active-status');
  const T = (k, ...a) => { if (!S.i18n || !S.i18n[k]) return k; let v = S.i18n[k]; if (a.length) { try { v = vsprintf(v, a); } catch { } } return v; };
  const CAN_ROLES = !!S.canChangeRoles;
  function setStatus(el, msg, err = false) { if (!el) return; el.textContent = msg || ''; el.className = err ? 'apr-status apr-error' : 'apr-status'; }
  async function api(path, method = 'GET', data) {
    const res = await fetch(ROOT + path, { method, headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': NONCE, 'Content-Type': 'application/json' }, body: data ? JSON.stringify(data) : undefined });
    if (!res.ok) { let msg = res.statusText; try { const j = await res.json(); if (j.message) msg = j.message; } catch { } throw new Error(msg); } return await res.json();
  }

  async function loadAll() {
    loadPending();
    loadActive();
  }
  async function loadPending() {
    setStatus(statPending, S.i18n.loading);
    if (bodyPending) bodyPending.innerHTML = '<tr><td colspan="5">' + S.i18n.loading + '</td></tr>';
    try {
      const rows = await api('approvals');
      renderPending(rows || []);
      setStatus(statPending, rows.length ? S.i18n.pendingCount.replace('%d', rows.length) : S.i18n.nonePending);
    } catch (e) { setStatus(statPending, e.message || 'Błąd', true); }
  }
  function renderPending(rows) {
    if (!bodyPending) return; bodyPending.innerHTML = '';
    if (!rows.length) { bodyPending.innerHTML = '<tr><td colspan="5" class="apr-empty">' + S.i18n.emptyShort + '</td></tr>'; return; }
    const frag = document.createDocumentFragment();
    rows.forEach(r => {
      const tr = document.createElement('tr');
      tr.innerHTML = `<td>${r.id}</td><td>${r.email}</td><td>${r.first_name || ''}</td><td>${r.last_name || ''}</td><td class="apr-actions"><button class="apr-btn apr-btn-approve" data-approve="${r.id}"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg>${S.i18n.approve}</button><button class="apr-btn apr-btn-danger" data-reject="${r.id}"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>${S.i18n.reject}</button></td>`;
      frag.appendChild(tr);
    });
    bodyPending.appendChild(frag);
  }

  async function loadActive() {
    setStatus(statActive, S.i18n.loading);
    if (bodyActive) bodyActive.innerHTML = '<tr><td colspan="6">' + S.i18n.loading + '</td></tr>';
    try {
      const rows = await api('approvals/active');
      renderActive(rows || []);
      setStatus(statActive, rows.length ? S.i18n.activeCount.replace('%d', rows.length) : S.i18n.noneActive);
    } catch (e) { setStatus(statActive, e.message || 'Błąd', true); }
  }
  function renderActive(rows) {
    if (!bodyActive) return; bodyActive.innerHTML = '';
    if (!rows.length) { bodyActive.innerHTML = '<tr><td colspan="6" class="apr-empty">' + S.i18n.emptyShort + '</td></tr>'; return; }
    const currentId = S.currentUserId || 0;
    const frag = document.createDocumentFragment();
    rows.forEach(r => {
      const isAdmin = r.role === 'msc_admin';
      const isModerator = r.role === 'msc_moderator';
      let actions = '';
      if (CAN_ROLES) {
        if (isAdmin) {
          if (r.id !== currentId) {
            actions = '<button class="apr-btn" data-role="msc_user" data-user="' + r.id + '">' + S.i18n.takeAdmin + '</button>' +
              '<button class="apr-btn apr-btn-blue" data-role="msc_moderator" data-user="' + r.id + '">' + S.i18n.takeAdminToMod + '</button>' +
              '<button class="apr-btn apr-btn-danger" data-delete-user="' + r.id + '">' + S.i18n.deleteUser + '</button>';
          }
          else { actions = '<span class="apr-btn-you">' + S.i18n.you + '</span>'; }
        } else if (isModerator) {
          actions = '<button class="apr-btn apr-btn-gold" data-role="msc_admin" data-user="' + r.id + '">' + S.i18n.giveAdmin + '</button>' +
            '<button class="apr-btn" data-role="msc_user" data-user="' + r.id + '">' + S.i18n.takeModerator + '</button>' +
            '<button class="apr-btn apr-btn-danger" data-delete-user="' + r.id + '">' + S.i18n.deleteUser + '</button>';
        } else {
          actions = '<button class="apr-btn apr-btn-gold" data-role="msc_admin" data-user="' + r.id + '">' + S.i18n.giveAdmin + '</button>' +
            '<button class="apr-btn apr-btn-blue" data-role="msc_moderator" data-user="' + r.id + '">' + S.i18n.giveModerator + '</button>' +
            '<button class="apr-btn apr-btn-danger" data-delete-user="' + r.id + '">' + S.i18n.deleteUser + '</button>';
        }
      } else {
        actions = '<span class="apr-btn-you">' + S.i18n.noRolePerms + '</span>';
      }
      const tr = document.createElement('tr');
      const roleClass = isAdmin ? 'apr-role-admin' : (isModerator ? 'apr-role-mod' : 'apr-role-user');
      const roleLabel = isAdmin ? S.i18n.admin : (isModerator ? S.i18n.moderator : S.i18n.user);
      tr.innerHTML = `<td>${r.id}</td><td>${r.email}</td><td>${r.first_name || ''}</td><td>${r.last_name || ''}</td><td><span class="apr-role ${roleClass}">${roleLabel}</span></td><td class="apr-actions">${actions}</td>`;
      frag.appendChild(tr);
    });
    bodyActive.appendChild(frag);
  }

  document.addEventListener('click', e => {
    const a = e.target.closest('[data-approve]');
    if (a) { e.preventDefault(); actPending(Number(a.dataset.approve), true); }
    const r = e.target.closest('[data-reject]');
    if (r) { e.preventDefault(); if (confirm(S.i18n.confirmDelete)) actPending(Number(r.dataset.reject), false); }
    const roleBtn = e.target.closest('[data-role][data-user]');
    if (roleBtn) {
      e.preventDefault();
      const uid = Number(roleBtn.dataset.user);
      const role = roleBtn.dataset.role;
      // optimistic UI update: change role cell and actions before server reply
      try {
        const tr = roleBtn.closest('tr');
        if (tr) {
          const cells = tr.querySelectorAll('td');
          // role label is the 5th column (index 4)
          const roleCell = cells[4];
          if (roleCell) {
            const rc = role === 'msc_admin' ? 'apr-role-admin' : (role === 'msc_moderator' ? 'apr-role-mod' : 'apr-role-user');
            const rl = role === 'msc_admin' ? S.i18n.admin : (role === 'msc_moderator' ? S.i18n.moderator : S.i18n.user);
            roleCell.innerHTML = '<span class="apr-role ' + rc + '">' + rl + '</span>';
          }
          const actionsCell = cells[5];
          if (actionsCell && CAN_ROLES) {
            if (role === 'msc_admin') actionsCell.innerHTML = '<button class="apr-btn" data-role="msc_user" data-user="' + uid + '">' + S.i18n.takeAdmin + '</button>' +
              '<button class="apr-btn apr-btn-blue" data-role="msc_moderator" data-user="' + uid + '">' + S.i18n.takeAdminToMod + '</button>' +
              '<button class="apr-btn apr-btn-danger" data-delete-user="' + uid + '">' + S.i18n.deleteUser + '</button>';
            else if (role === 'msc_moderator') actionsCell.innerHTML = '<button class="apr-btn apr-btn-gold" data-role="msc_admin" data-user="' + uid + '">' + S.i18n.giveAdmin + '</button>' +
              '<button class="apr-btn" data-role="msc_user" data-user="' + uid + '">' + S.i18n.takeModerator + '</button>' +
              '<button class="apr-btn apr-btn-danger" data-delete-user="' + uid + '">' + S.i18n.deleteUser + '</button>';
            else actionsCell.innerHTML = '<button class="apr-btn apr-btn-gold" data-role="msc_admin" data-user="' + uid + '">' + S.i18n.giveAdmin + '</button>' +
              '<button class="apr-btn apr-btn-blue" data-role="msc_moderator" data-user="' + uid + '">' + S.i18n.giveModerator + '</button>' +
              '<button class="apr-btn apr-btn-danger" data-delete-user="' + uid + '">' + S.i18n.deleteUser + '</button>';
          }
        }
      } catch (_e) { }
      actRole(uid, role);
    }
    const del = e.target.closest('[data-delete-user]');
    if (del) {
      e.preventDefault();
      const uid = Number(del.getAttribute('data-delete-user'));
      if (!uid) return;
      if (!confirm(S.i18n.confirmDelete)) return;
      actDelete(uid);
    }
  });

  async function actPending(id, approve) {
    if (!id) return; setStatus(statPending, S.i18n.processing);
    try {
      // Changed to RESTful endpoints
      if (approve) await api('approvals/' + id + '/approve', 'POST');
      else await api('approvals/' + id + '/reject', 'POST');
      loadAll();
    } catch (e) { setStatus(statPending, e.message || 'Błąd', true); }
  }
  async function actRole(id, role) {
    if (!id || !role) return; setStatus(statActive, S.i18n.processing);
    try {
      await api('approvals/' + id + '/role', 'POST', { role });
      // Refresh both sections to reflect changed counts consistently
      loadAll();
    } catch (e) { setStatus(statActive, e.message || 'Błąd', true); }
  }

  async function actDelete(id) {
    if (!id) return; setStatus(statActive, S.i18n.processing);
    try {
      // Using reject endpoint which performs delete
      await api('approvals/' + id + '/reject', 'POST');
      loadAll();
    } catch (e) { setStatus(statActive, e.message || 'Błąd', true); }
  }

  // Signal active view for background tuning
  try { document.dispatchEvent(new CustomEvent('msc:view:approvals')); } catch (_e) { }
  loadAll();
})();
