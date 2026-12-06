/**
 * GelaStock · Escaneo de cubetas
 * Lee el QR con html5-qrcode, consulta la cubeta por fetch y registra el
 * movimiento elegido sin recargar la página.
 */
(() => {
    'use strict';

    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    const baseUrl = window.GelaStock.lookupUrl;

    const $ = (id) => document.getElementById(id);
    const el = {
        start: $('btn-start'),
        stop: $('btn-stop'),
        next: $('btn-next'),
        cameraMsg: $('camera-msg'),
        manualForm: $('manual-form'),
        manualCode: $('manual-code'),
        result: $('result'),
        actions: $('r-actions'),
        noActions: $('r-no-actions'),
        destWrap: $('r-destination-wrap'),
        dest: $('r-destination'),
        toast: $('toast'),
    };

    const placeholder = document.querySelector('.reader__placeholder');
    let scanner = null;
    let busy = false;        // evita procesar el mismo QR varias veces seguidas
    let currentCode = null;

    /* ---------- Cámara ---------- */

    async function startCamera() {
        if (typeof Html5Qrcode === 'undefined') {
            el.cameraMsg.textContent = 'No se ha podido cargar el lector de QR. Revisa la conexión.';
            return;
        }

        placeholder?.remove();
        scanner ??= new Html5Qrcode('reader');

        try {
            await scanner.start(
                { facingMode: 'environment' },          // cámara trasera del móvil
                { fps: 10, qrbox: { width: 240, height: 240 } },
                onScan,
                () => {}                                // fallos de lectura frame a frame: se ignoran
            );
            el.start.hidden = true;
            el.stop.hidden = false;
            el.cameraMsg.textContent = 'Cámara activa. Centra el código en el recuadro.';
        } catch (err) {
            if (placeholder) document.getElementById('reader').appendChild(placeholder);
            el.cameraMsg.textContent = window.isSecureContext
                ? 'No se pudo acceder a la cámara. Revisa los permisos del navegador.'
                : 'La cámara solo funciona con HTTPS (o en localhost). Usa la búsqueda manual.';
        }
    }

    async function stopCamera() {
        if (scanner?.isScanning) {
            await scanner.stop();
        }
        if (placeholder) document.getElementById('reader').appendChild(placeholder);
        el.start.hidden = false;
        el.stop.hidden = true;
        el.cameraMsg.textContent = '';
    }

    async function onScan(text) {
        if (busy) return;
        busy = true;
        if (scanner?.isScanning) scanner.pause(true);
        navigator.vibrate?.(80);
        await lookup(text);
    }

    /* ---------- Peticiones ---------- */

    async function request(url, options = {}) {
        const response = await fetch(url, {
            ...options,
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrf,
                'X-Requested-With': 'XMLHttpRequest',
            },
            credentials: 'same-origin',
        });

        const data = await response.json().catch(() => ({}));

        if (!response.ok) {
            const firstError = data.errors ? Object.values(data.errors)[0][0] : null;
            throw new Error(firstError || data.message || 'Error inesperado.');
        }
        return data;
    }

    async function lookup(rawCode) {
        const code = rawCode.trim().toUpperCase();
        try {
            const data = await request(`${baseUrl}/${encodeURIComponent(code)}`);
            currentCode = code;
            render(data);
        } catch (err) {
            showToast(err.message, 'error');
            resume();
        }
    }

    async function registerMovement(type, needsDestination) {
        const body = { type };
        if (needsDestination) {
            body.destination_id = Number(el.dest.value) || null;
        }

        setActionsDisabled(true);
        try {
            const data = await request(
                `${baseUrl}/${encodeURIComponent(currentCode)}/movimiento`,
                { method: 'POST', body: JSON.stringify(body) }
            );
            render(data);
            showToast(data.message, 'success');
        } catch (err) {
            showToast(err.message, 'error');
            setActionsDisabled(false);
        }
    }

    /* ---------- Interfaz ---------- */

    function render({ tub, actions, destinations }) {
        $('r-flavor').textContent = tub.flavor;
        $('r-code').textContent = tub.code;
        $('r-swatch').style.setProperty('--swatch', tub.color);
        $('r-batch').textContent = tub.batch;
        $('r-expiry').textContent = tub.expiry_date;
        $('r-location').textContent = tub.location ?? '—';
        $('r-allergens').textContent = tub.allergens.length ? tub.allergens.join(', ') : 'Ninguno declarado';
        $('r-link').href = tub.url;
        $('r-expired').hidden = !tub.expired;

        const status = $('r-status');
        status.textContent = tub.status_label;
        status.className = `badge badge--${tub.status}`;

        // Selector de tienda (solo para "Envío a tienda")
        el.dest.innerHTML = '';
        destinations.forEach(({ id, name }) => el.dest.add(new Option(name, id)));
        el.destWrap.hidden = destinations.length === 0;

        // Botones de acción según el estado de la cubeta y el rol del usuario
        el.actions.innerHTML = '';
        actions.forEach(({ type, label, icon, needs_destination }) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = `btn btn--action btn--${type}`;
            btn.append(iconEl(icon), document.createTextNode(label));
            btn.addEventListener('click', () => {
                if (type === 'merma' && !confirm('¿Registrar esta cubeta como merma? No se puede deshacer.')) return;
                registerMovement(type, needs_destination);
            });
            el.actions.appendChild(btn);
        });
        el.noActions.hidden = actions.length > 0;

        el.result.hidden = false;
        el.result.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    function setActionsDisabled(disabled) {
        el.actions.querySelectorAll('button').forEach((b) => (b.disabled = disabled));
    }

    function resume() {
        busy = false;
        if (scanner?.isScanning) scanner.resume();
    }

    function nextScan() {
        el.result.hidden = true;
        currentCode = null;
        el.manualCode.value = '';
        resume();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function iconEl(name) {
        const i = document.createElement('i');
        i.className = `ti ti-${name}`;
        i.setAttribute('aria-hidden', 'true');
        return i;
    }

    let toastTimer;
    function showToast(message, type) {
        el.toast.replaceChildren(
            iconEl(type === 'success' ? 'circle-check' : 'alert-circle'),
            document.createTextNode(message)
        );
        el.toast.className = `toast toast--${type}`;
        el.toast.hidden = false;
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => (el.toast.hidden = true), 3500);
    }

    /* ---------- Eventos ---------- */

    el.start.addEventListener('click', startCamera);
    el.stop.addEventListener('click', stopCamera);
    el.next.addEventListener('click', nextScan);

    el.manualForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const code = el.manualCode.value;
        if (code.trim()) {
            busy = true;
            lookup(code);
        }
    });
})();
