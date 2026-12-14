(() => {
  const $ = (s, ctx=document) => ctx.querySelector(s);
  const $$ = (s, ctx=document) => Array.from(ctx.querySelectorAll(s));

  // LOGIN
  if (window.PAGE === 'login') {
    const toggle = $('#togglePassword');
    const pass = $('#passwordField');
    const icon = $('#togglePasswordIcon');
    if (toggle && pass) {
      toggle.addEventListener('click', () => {
        const show = pass.type === 'password';
        pass.type = show ? 'text' : 'password';
        toggle.setAttribute('aria-label', show ? 'Ocultar contraseña' : 'Mostrar contraseña');
        if (icon) icon.textContent = show ? '🙈' : '👁️';
        const text = $('#togglePasswordText');
        if (text) text.textContent = show ? 'Ocultar' : 'Ver';
      });
    }
    const form = $('#loginForm');
    if (form) {
      form.addEventListener('submit', () => {
        const btn = $('#loginSubmit');
        if (btn) {
          btn.disabled = true;
          btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Ingresando...';
        }
      });
    }

    const zone = $('#heroChips');
    if (zone) {
      let active = null;
      let offsetX = 0;
      let offsetY = 0;

      $$('.hero-chip', zone).forEach(chip => {
        chip.setAttribute('draggable', 'true');

        chip.addEventListener('dragstart', (e) => {
          active = chip;
          chip.classList.add('dragging');
          const rect = chip.getBoundingClientRect();
          offsetX = e.clientX - rect.left;
          offsetY = e.clientY - rect.top;
          e.dataTransfer.effectAllowed = 'move';
          e.dataTransfer.setData('text/plain', chip.textContent.trim());
        });

        chip.addEventListener('dragend', () => {
          if (active) active.classList.remove('dragging');
          active = null;
        });
      });

      zone.addEventListener('dragover', (e) => {
        e.preventDefault();
        if (!active) return;
        const rect = zone.getBoundingClientRect();
        const x = e.clientX - rect.left - offsetX;
        const y = e.clientY - rect.top - offsetY;
        active.style.left = Math.max(0, Math.min(x, rect.width - active.offsetWidth)) + 'px';
        active.style.top = Math.max(0, Math.min(y, rect.height - active.offsetHeight)) + 'px';
      });

      zone.addEventListener('drop', (e) => e.preventDefault());
    }
  }


  async function api(url, options={}) {
    const res = await fetch(url, {
      headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', ...(options.headers||{}) },
      credentials: 'same-origin',
      ...options,
    });
    const text = await res.text();
    let data;
    try { data = JSON.parse(text); } catch { throw new Error('Respuesta inválida del servidor.'); }
    if (!res.ok || data.ok === false) throw new Error(data.error || 'Error en la solicitud.');
    return data;
  }

  function escapeHtml(str) {
    return String(str ?? '').replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]));
  }

  function addMsg(kind, html) {
    const log = $('#chatLog');
    const wrap = document.createElement('div');
    wrap.className = `msg ${kind === 'user' ? 'msg-user' : 'msg-bot'}`;
    wrap.innerHTML = `<div class="msg-body">${html}</div>`;
    log.appendChild(wrap);
    log.scrollTop = log.scrollHeight;
  }

  function renderBotResponse(data) {
    let html = `<div>${escapeHtml(data.respuesta || '')}</div>`;
    if (data.fuente) {
      const f = data.fuente;
      html += `<div class="source-box"><strong>Fuente:</strong> ${escapeHtml(f.documento || 'N/D')}`
        + (f.referencia ? ` (${escapeHtml(f.referencia)})` : '')
        + ` · <strong>Versión:</strong> ${escapeHtml(f.version || 'N/D')}`
        + ` · <strong>Fecha:</strong> ${escapeHtml(String(f.fecha || '').slice(0,19).replace('T',' '))}</div>`;
    }
    if (data.derivar_a) {
      html += `<div class="source-box"><strong>Derivar a:</strong> ${escapeHtml(data.derivar_a.rol)} (${escapeHtml(data.derivar_a.area)})</div>`;
    }
    if (Array.isArray(data.opciones) && data.opciones.length) {
      html += `<div class="source-box"><strong>Opciones relacionadas:</strong><ul class="mb-0 ps-3">`
        + data.opciones.map(o => `<li><button type="button" class="btn btn-link btn-sm p-0 sample-q">${escapeHtml(o.pregunta)}</button></li>`).join('')
        + `</ul></div>`;
    }
    if (data.resultado === 'no_encontrado') {
      html += `<div class="msg-meta">Consulta registrada para revisión.</div>`;
    }
    return html;
  }

  async function handleChatSubmit(text) {
    const q = (text ?? $('#chatInput').value).trim();
    if (!q) return;
    addMsg('user', escapeHtml(q));
    $('#chatInput').value = '';
    try {
      const data = await api('../modules/asistente/buscar.php', { method: 'POST', body: JSON.stringify({ pregunta: q }) });
      addMsg('bot', renderBotResponse(data));
      bindSampleButtons();
    } catch (e) {
      addMsg('bot', `<span class="text-danger">${escapeHtml(e.message)}</span>`);
    }
  }

  function bindSampleButtons() {
    $$('.sample-q').forEach(btn => {
      if (btn.dataset.bound) return;
      btn.dataset.bound = '1';
      btn.addEventListener('click', () => {
        const text = btn.textContent.trim();
        if (window.PAGE === 'chat') { $('#chatInput').value = text; handleChatSubmit(text); }
        else { window.location.href = 'chat.php'; }
      });
    });
  }

  // CHAT
  if (window.PAGE === 'chat') {
    const form = $('#chatForm');
    form.addEventListener('submit', (e) => { e.preventDefault(); handleChatSubmit(); });
    bindSampleButtons();
  }

  // PEDIDOS
  if (window.PAGE === 'pedidos') {
    const form = $('#pedidoForm');
    const out = $('#pedidoResult');
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      const codigo = $('#codigoPedido').value.trim();
      out.innerHTML = '<span class="text-muted">Consultando...</span>';
      try {
        const data = await api('../modules/pedidos/consultar.php', { method:'POST', body: JSON.stringify({ codigo }) });
        if (data.resultado === 'encontrado') {
          const p = data.pedido;
          out.innerHTML = `<div class="fw-semibold mb-1">Pedido ${escapeHtml(p.codigo)}</div>
            <div><span class="pill">Etapa</span> ${escapeHtml(p.etapa)}</div>
            <div><span class="pill">Ubicación</span> ${escapeHtml(p.ubicacion)}</div>
            <div><span class="pill">Avance</span> ${Number(p.avance)}%</div>
            <div><span class="pill">Estado</span> ${escapeHtml(p.estado)}</div>
            <div class="small text-muted mt-2">Actualizado: ${escapeHtml(String(p.fecha_actualizacion).slice(0,19).replace('T',' '))}</div>`;
        } else {
          out.innerHTML = `<div class="text-danger fw-semibold">No encontrado</div><div>${escapeHtml(data.mensaje || '')}</div>` +
            (data.derivar_a ? `<div class="small mt-2">Derivar a: ${escapeHtml(data.derivar_a.rol)} (${escapeHtml(data.derivar_a.area)})</div>` : '');
        }
      } catch (e) { out.innerHTML = `<span class="text-danger">${escapeHtml(e.message)}</span>`; }
    });
    $$('.pedido-quick').forEach(b => b.addEventListener('click', () => { $('#codigoPedido').value = b.dataset.code; form.dispatchEvent(new Event('submit')); }));
  }

  // INCIDENCIAS
  if (window.PAGE === 'incidencias') {
    const out = $('#incResult');
    const tbody = $('#incTableBody');
    async function loadIncidencias() {
      try {
        const data = await api('../modules/incidencias/responsables.php?tipo=listar');
        tbody.innerHTML = data.items.map(i => `<tr>
          <td><button class="btn btn-link btn-sm p-0 inc-quick">${escapeHtml(i.tipo)}</button></td>
          <td>${escapeHtml(i.rol)}</td><td>${escapeHtml(i.area)}</td>
          <td><span class="badge text-bg-${i.prioridad==='alta'?'danger':(i.prioridad==='media'?'warning':'secondary')}">${escapeHtml(i.prioridad)}</span></td>
        </tr>`).join('') || '<tr><td colspan="4" class="text-muted">Sin registros.</td></tr>';
        $$('.inc-quick', tbody).forEach(b => b.addEventListener('click', () => { $('#tipoInc').value = b.textContent.trim(); $('#incForm').dispatchEvent(new Event('submit')); }));
      } catch (e) { tbody.innerHTML = `<tr><td colspan="4" class="text-danger">${escapeHtml(e.message)}</td></tr>`; }
    }
    $('#incForm').addEventListener('submit', async (e) => {
      e.preventDefault();
      out.innerHTML = '<span class="text-muted">Consultando...</span>';
      try {
        const tipo = $('#tipoInc').value.trim();
        const data = await api('../modules/incidencias/responsables.php', { method:'POST', body: JSON.stringify({ tipo }) });
        if (data.resultado === 'encontrado') {
          const i = data.incidencia;
          out.innerHTML = `<div class="fw-semibold">${escapeHtml(i.tipo)}</div>
            <div class="small text-muted mb-2">${escapeHtml(i.descripcion)}</div>
            <div><span class="pill">Responsable</span> ${escapeHtml(i.rol)}</div>
            <div><span class="pill">Área</span> ${escapeHtml(i.area)}</div>
            <div><span class="pill">Contacto</span> ${escapeHtml(i.contacto)}</div>
            <div><span class="pill">Prioridad</span> ${escapeHtml(i.prioridad)}</div>`;
        } else {
          out.innerHTML = `<div class="text-danger fw-semibold">No encontrado</div><div>${escapeHtml(data.mensaje || '')}</div>`;
        }
      } catch (e) { out.innerHTML = `<span class="text-danger">${escapeHtml(e.message)}</span>`; }
    });
    loadIncidencias();
  }

  // HISTORIAL
  if (window.PAGE === 'historial') {
    async function loadHist() {
      const body = $('#histBody');
      const der = $('#derBody');
      try {
        const data = await api('../modules/historial/listar.php');
        body.innerHTML = data.consultas.map(c => `<tr>
          <td class="small">${escapeHtml(String(c.fecha_hora).slice(0,19).replace('T',' '))}</td>
          <td>${escapeHtml(c.usuario)} <span class="text-muted small">(${escapeHtml(c.rol)})</span></td>
          <td>${escapeHtml(c.tipo)}</td>
          <td>${escapeHtml(c.pregunta)}</td>
          <td>${badgeResultado(c.resultado)}</td>
        </tr>`).join('') || '<tr><td colspan="5" class="text-muted">Sin consultas.</td></tr>';
        der.innerHTML = data.derivaciones.map(d => `<tr>
          <td class="small">${escapeHtml(String(d.fecha_hora).slice(0,19).replace('T',' '))}</td>
          <td>${d.consulta_id}</td>
          <td>${escapeHtml(d.motivo)}</td>
          <td>${escapeHtml(d.rol)} (${escapeHtml(d.area)})</td>
          <td><span class="badge text-bg-secondary">${escapeHtml(d.estado)}</span></td>
        </tr>`).join('') || '<tr><td colspan="5" class="text-muted">Sin derivaciones.</td></tr>';
      } catch (e) { body.innerHTML = `<tr><td colspan="5" class="text-danger">${escapeHtml(e.message)}</td></tr>`; }
    }
    function badgeResultado(r) {
      const map = {resuelto:'success', encontrado:'success', no_encontrado:'danger', aclaracion:'warning'};
      const cls = map[r] || 'secondary';
      const label = (r||'').replace('_',' ');
      return `<span class="badge text-bg-${cls}">${escapeHtml(label)}</span>`;
    }
    $('#btnReloadHist').addEventListener('click', loadHist);
    loadHist();
  }

  // CONOCIMIENTOS
  if (window.PAGE === 'conocimientos') {
    const body = $('#kcBody');
    const msg = $('#kcMsg');
    async function loadMeta() {
      const data = await api('../modules/conocimientos/meta.php');
      $('#kcCategoria').innerHTML = data.categorias.map(c=>`<option value="${c.id}">${escapeHtml(c.nombre)}</option>`).join('');
      $('#kcFuente').innerHTML = data.fuentes.map(f=>`<option value="${f.id}">${escapeHtml(f.nombre_documento)} (${escapeHtml(f.version||'')})</option>`).join('');
    }
    async function loadList() {
      const data = await api('../modules/conocimientos/listar.php');
      body.innerHTML = data.items.map(i => `<tr>
        <td>${i.id}</td>
        <td class="small">${escapeHtml(i.pregunta)}</td>
        <td>${escapeHtml(i.categoria)}</td>
        <td class="small">${escapeHtml(i.fuente)}</td>
        <td>${i.estado==1?'<span class="badge text-bg-success">Activo</span>':'<span class="badge text-bg-secondary">Inactivo</span>'}</td>
        <td class="text-nowrap">
          <button class="btn btn-sm btn-outline-primary kc-edit" data-id="${i.id}">Editar</button>
          <button class="btn btn-sm btn-outline-warning kc-toggle" data-id="${i.id}">${i.estado==1?'Desactivar':'Activar'}</button>
        </td>
      </tr>`).join('') || '<tr><td colspan="6" class="text-muted">Sin registros.</td></tr>';
      $$('.kc-edit', body).forEach(b => b.addEventListener('click', () => {
        const item = data.items.find(x => String(x.id) === b.dataset.id);
        if (!item) return;
        $('#kcId').value = item.id;
        $('#kcPregunta').value = item.pregunta;
        $('#kcRespuesta').value = item.respuesta;
        $('#kcClaves').value = item.palabras_clave;
        $('#kcSinonimos').value = item.sinonimos || '';
        $('#kcCategoria').value = item.categoria_id || getCategoriaIdByName(data.items, item); // fallback below
        $('#kcVersion').value = item.version || 'v1.0';
        // select categoria/fuente by name
        selectByText($('#kcCategoria'), item.categoria);
        selectByContains($('#kcFuente'), item.fuente);
        msg.textContent = 'Editando #' + item.id;
        msg.className = 'small mt-2 text-primary';
      }));
      $$('.kc-toggle', body).forEach(b => b.addEventListener('click', async () => {
        try { await api('../modules/conocimientos/editar.php', {method:'POST', body: JSON.stringify({id: Number(b.dataset.id), toggle_estado: true})}); loadList(); }
        catch(e){ alert(e.message); }
      }));
    }
    function selectByText(sel, text){ for(const o of sel.options){ if(o.textContent.trim()===text) { sel.value=o.value; return; } } }
    function selectByContains(sel, text){ for(const o of sel.options){ if(o.textContent.includes(text)) { sel.value=o.value; return; } } }
    function getCategoriaIdByName(){ return ''; }
    function resetForm(){ $('#kcId').value=''; $('#kcForm').reset(); $('#kcVersion').value='v1.0'; msg.textContent=''; }
    $('#kcResetBtn').addEventListener('click', resetForm);
    $('#kcForm').addEventListener('submit', async (e) => {
      e.preventDefault();
      const payload = {
        id: Number($('#kcId').value || 0),
        pregunta: $('#kcPregunta').value.trim(),
        respuesta: $('#kcRespuesta').value.trim(),
        palabras_clave: $('#kcClaves').value.trim(),
        sinonimos: $('#kcSinonimos').value.trim(),
        categoria_id: Number($('#kcCategoria').value),
        fuente_id: Number($('#kcFuente').value),
        version: $('#kcVersion').value.trim() || 'v1.0'
      };
      try {
        if (payload.id) await api('../modules/conocimientos/editar.php', {method:'POST', body: JSON.stringify(payload)});
        else await api('../modules/conocimientos/registrar.php', {method:'POST', body: JSON.stringify(payload)});
        msg.textContent = 'Guardado correctamente.'; msg.className='small mt-2 text-success';
        resetForm(); loadList();
      } catch(err){ msg.textContent = err.message; msg.className='small mt-2 text-danger'; }
    });
    loadMeta().then(loadList).catch(e=>{ body.innerHTML = `<tr><td colspan="6" class="text-danger">${escapeHtml(e.message)}</td></tr>`; });
  }
})();



