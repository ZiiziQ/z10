(function () {
  const map = document.querySelector('#map');
  if (!map) return;

  const canEdit = document.body.dataset.editAssets === 'true';
  const defaultAvatar = map.dataset.defaultAvatar || 'avatars/default.png';
  let activeDragMarker = null;

  function enableDrag(marker, endpoint, idAttr) {
    if (!canEdit || marker.dataset.dragBound === 'true') return;
    marker.dataset.dragBound = 'true';

    let dragging = false;

    marker.addEventListener('pointerdown', event => {
      event.preventDefault();
      dragging = true;
      activeDragMarker = marker;
      marker.setPointerCapture(event.pointerId);
    });

    marker.addEventListener('pointermove', event => {
      if (!dragging) return;
      const rect = map.getBoundingClientRect();
      const x = Math.max(0, Math.min(rect.width, event.clientX - rect.left));
      const y = Math.max(0, Math.min(rect.height, event.clientY - rect.top));
      marker.style.left = (x / rect.width * 100) + '%';
      marker.style.top = (y / rect.height * 100) + '%';
    });

    marker.addEventListener('pointerup', async event => {
      if (!dragging) return;
      dragging = false;
      marker.releasePointerCapture(event.pointerId);

      const x = Math.round(parseFloat(marker.style.left) / 100 * 920);
      const y = Math.round(parseFloat(marker.style.top) / 100 * 520);

      const form = new FormData();
      form.set('id', marker.dataset[idAttr]);
      form.set('x', x);
      form.set('y', y);

      try {
        await fetch(endpoint, { method: 'POST', body: form });
        marker.dataset.x = x;
        marker.dataset.y = y;
      } finally {
        activeDragMarker = null;
      }
    });

    marker.addEventListener('pointercancel', () => {
      dragging = false;
      activeDragMarker = null;
    });
  }

  map.querySelectorAll('.asset-marker').forEach(m => enableDrag(m, 'api_asset_position.php', 'id'));
  map.querySelectorAll('.employee-marker').forEach(m => enableDrag(m, 'api_employee_position.php', 'idp'));

  const stateLabels = {
    0: 'Brak',
    1: 'Praca lokalna',
    2: 'Praca zdalna online',
    4: 'Dyżur pod telefonem',
    5: 'Praca lokalna u klienta',
    6: 'Po pracy',
    7: 'Urlop',
    8: 'L4'
  };
  const stateIcons = {
    0: '',
    1: '',
    2: '🔌',
    4: '📞',
    5: '⚒️',
    6: '🌙',
    7: '☀️',
    8: '🛏️'
  };

  async function refreshMapState() {
    if (activeDragMarker) return;
    const planId = map.dataset.plan || 1;

    try {
      const res = await fetch(`api_map_state.php?plan=${encodeURIComponent(planId)}&_=${Date.now()}`, {
        cache: 'no-store'
      });
      if (!res.ok) return;
      const data = await res.json();
      if (!data.ok || activeDragMarker) return;

      // 1. Synchronizacja środków trwałych
      const assetsLayer = document.querySelector('#assets-layer');
      if (assetsLayer && Array.isArray(data.assets)) {
        const activeIds = new Set();

        data.assets.forEach(a => {
          const idStr = String(a.ids);
          activeIds.add(idStr);
          const lx = (parseFloat(a.Xs) / 920 * 100) + '%';
          const ly = (parseFloat(a.Ys) / 520 * 100) + '%';
          const titleText = `${a.nazwa} (${a.identyfikator}) – ${a.pomieszczenie || ''}`;

          let div = assetsLayer.querySelector(`.asset-marker[data-id="${idStr}"]`);
          if (!div) {
            div = document.createElement('div');
            div.className = 'asset-marker';
            div.dataset.id = idStr;

            const img = document.createElement('img');
            img.alt = '';
            const span = document.createElement('span');

            div.appendChild(img);
            div.appendChild(span);
            assetsLayer.appendChild(div);
            enableDrag(div, 'api_asset_position.php', 'id');
          }

          div.dataset.x = a.Xs;
          div.dataset.y = a.Ys;
          div.title = titleText;
          div.style.left = lx;
          div.style.top = ly;

          const img = div.querySelector('img');
          const expectedSrc = `assets/${a.nazwa_pliku}`;
          if (img && img.getAttribute('src') !== expectedSrc) {
            img.setAttribute('src', expectedSrc);
          }
          const span = div.querySelector('span');
          if (span && span.textContent !== a.identyfikator) {
            span.textContent = a.identyfikator;
          }
        });

        assetsLayer.querySelectorAll('.asset-marker').forEach(el => {
          if (!activeIds.has(el.dataset.id)) el.remove();
        });
      }

      // 2. Synchronizacja pracowników
      const empLayer = document.querySelector('#employees-layer');
      if (empLayer && Array.isArray(data.employees)) {
        const activeEmpIds = new Set();

        data.employees.forEach(em => {
          const st = parseInt(em.stan, 10);
          if (st === 0) return;

          const idStr = String(em.idp);
          activeEmpIds.add(idStr);
          const lx = (parseFloat(em.Xs) / 920 * 100) + '%';
          const ly = (parseFloat(em.Ys) / 520 * 100) + '%';
          const titleText = `${em.nazwisko} – ${stateLabels[st] || ''}`;
          const rawFoto = (em.foto || '').trim().split('/').pop();
          const expectedSrc = (!rawFoto || rawFoto === 'default.png')
            ? defaultAvatar
            : `avatars/${encodeURIComponent(rawFoto)}`;

          let div = empLayer.querySelector(`.employee-marker[data-idp="${idStr}"]`);
          if (!div) {
            div = document.createElement('div');
            div.className = 'employee-marker';
            div.dataset.idp = idStr;

            const img = document.createElement('img');
            img.alt = em.nazwisko;
            img.onerror = function () {
              if (this.getAttribute('src') !== defaultAvatar) {
                this.src = defaultAvatar;
              } else {
                this.onerror = null;
                this.src = 'assets/default.svg';
              }
            };

            const badge = document.createElement('span');
            badge.className = 'state-badge';

            div.appendChild(img);
            div.appendChild(badge);
            empLayer.appendChild(div);
            enableDrag(div, 'api_employee_position.php', 'idp');
          }

          div.dataset.state = String(st);
          div.title = titleText;
          div.style.left = lx;
          div.style.top = ly;

          const img = div.querySelector('img');
          if (img && img.getAttribute('src') !== expectedSrc && img.getAttribute('src') !== 'assets/default.svg') {
            img.setAttribute('src', expectedSrc);
          }
          const badge = div.querySelector('.state-badge');
          const iconText = stateIcons[st] || '';
          if (badge && badge.textContent !== iconText) {
            badge.textContent = iconText;
          }
        });

        empLayer.querySelectorAll('.employee-marker').forEach(el => {
          if (!activeEmpIds.has(el.dataset.idp)) el.remove();
        });
      }
    } catch (e) {}
  }

  setInterval(refreshMapState, 1000);
})();