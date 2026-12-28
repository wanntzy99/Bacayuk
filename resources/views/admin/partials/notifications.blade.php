<div id="toasts" aria-live="polite" style="position:fixed;right:1rem;top:5rem;z-index:50;display:flex;flex-direction:column;gap:.75rem;width:min(440px,calc(100vw - 2rem))"></div>
<div id="popups" aria-live="polite" style="position:fixed;right:1rem;bottom:1rem;z-index:50;display:flex;flex-direction:column;gap:.75rem;width:min(440px,calc(100vw - 2rem));max-height:80vh;overflow-y:auto"></div>
<script>
(() => {
    const endpoint = {!! json_encode(route('admin.notifications.feed', [], false)) !!};
    const CLOSED = 'bacayuk-closed', SOUND = 'bacayuk-sound';
    const btn = document.getElementById('sound-toggle');
    const box = document.getElementById('popups');
    const toasts = document.getElementById('toasts');
    const read = (k) => { try { return JSON.parse(localStorage.getItem(k)); } catch (e) { return null; } };
    const save = (k, v) => localStorage.setItem(k, JSON.stringify(v));
    const soundOn = () => localStorage.getItem(SOUND) !== 'off';
    let audio, busy = false, list = [], known = null;
    const sig = (n) => n.key + ':' + n.state;

    const el = (tag, text, style) => {
        const node = document.createElement(tag);
        if (text) node.textContent = text;
        if (style) node.style.cssText = style;
        return node;
    };

    // "tung ting tung ting", diulang selama masih ada popup
    const ring = (once) => {
        if (!soundOn() || !audio || audio.state !== 'running' || (once !== true && !list.length)) return;
        [523, 1047, 523, 1047].forEach((hz, i) => {
            const osc = audio.createOscillator(), gain = audio.createGain();
            const t = audio.currentTime + i * 0.22;
            osc.frequency.value = hz;
            gain.gain.setValueAtTime(0.25, t);
            gain.gain.exponentialRampToValueAtTime(0.001, t + 0.2);
            osc.connect(gain).connect(audio.destination);
            osc.start(t);
            osc.stop(t + 0.21);
        });
    };
    const unlock = () => { audio ??= new AudioContext(); audio.resume(); };
    const dismiss = (items) => {
        save(CLOSED, [...(read(CLOSED) || []), ...items.map(sig)].slice(-1000));
        list = list.filter((n) => !items.includes(n));
        render();
    };

    // Info selain pesanan: hilang sendiri setelah 5 detik, tanpa tombol tutup
    const toast = (n) => {
        const card = el('div', '', 'background:#fff;border:2px solid #d6d3d1;border-radius:1rem;padding:1.25rem;box-shadow:0 12px 30px rgba(0,0,0,.2)');
        card.append(
            el('p', n.title, 'font-size:1.25rem;font-weight:700;margin-bottom:.35rem'),
            el('p', n.text, 'font-size:1rem')
        );
        toasts.append(card);
        setTimeout(() => card.remove(), 5000);
    };

    const render = () => {
        box.replaceChildren();
        if (list.length > 1) {
            const all = el('button', 'Tutup semua (' + list.length + ')', 'align-self:flex-end;padding:.4rem .9rem;border-radius:.5rem;background:#1c1917;color:#fff;font-size:.875rem');
            all.type = 'button';
            all.onclick = () => dismiss([...list]);
            box.append(all);
        }
        [...list].reverse().forEach((n) => {
            const card = el('div', '', 'flex-shrink:0;background:#fff;border:2px solid #059669;border-radius:1rem;padding:1.25rem;box-shadow:0 12px 30px rgba(0,0,0,.2)');
            const link = el('a', 'Lihat detail', 'color:#047857;font-weight:600;margin-right:1.5rem');
            link.href = n.url;
            const close = el('button', 'Tutup', 'color:#be123c;font-weight:600');
            close.type = 'button';
            close.onclick = () => dismiss([n]);
            card.append(
                el('p', n.title, 'font-size:1.25rem;font-weight:700;margin-bottom:.35rem'),
                el('p', n.text, 'font-size:1rem;margin-bottom:.9rem'),
                link, close
            );
            box.append(card);
        });
    };

    const check = async () => {
        if (busy) return;
        busy = true;
        try {
            const res = await fetch(endpoint, { headers: { Accept: 'application/json' } });
            if (!res.ok) return;
            const events = await res.json();
            // Saat pertama dipakai, info lama diabaikan; pesanan yang menunggu tetap tampil
            if (read(CLOSED) === null) {
                save(CLOSED, events.filter((n) => !n.key.startsWith('order-')).map(sig));
            }
            // Daftar popup selalu disusun ulang dari data server
            const closed = read(CLOSED);
            const open = events.filter((n) => !closed.includes(sig(n)));
            list = open.filter((n) => n.key.startsWith('order-'));
            const info = open.filter((n) => !n.key.startsWith('order-'));
            const changed = list.some((n) => !known || !known.includes(sig(n)));
            known = list.map(sig);
            if (info.length) {
                save(CLOSED, [...closed, ...info.map(sig)].slice(-1000));
                info.forEach(toast);
                if (!list.length) ring(true);
            }
            render();
            if (changed) ring();
        } catch (e) {
        } finally {
            busy = false;
        }
    };

    const label = () => btn.textContent = soundOn() ? '🔔 Bunyi: Aktif' : '🔕 Bunyi: Mati';
    btn.onclick = () => {
        localStorage.setItem(SOUND, soundOn() ? 'off' : 'on');
        label();
        unlock();
    };
    document.addEventListener('click', unlock);
    document.addEventListener('keydown', unlock);
    window.addEventListener('storage', () => {
        const closed = read(CLOSED) || [];
        list = list.filter((n) => !closed.includes(sig(n)));
        render();
        label();
    });

    unlock();
    label();
    check();
    setInterval(check, 10000);
    setInterval(() => ring(), 2000);
})();
</script>
