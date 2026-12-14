(() => {
    const DB_NAME = 'desawisata-offline-v1';

    if (navigator.storage?.persist) navigator.storage.persist().catch(() => {});

    const openDb = () => new Promise((resolve, reject) => {
        const req = indexedDB.open(DB_NAME, 1);

        req.onupgradeneeded = () => {
            const db = req.result;

            if (!db.objectStoreNames.contains('queue')) {
                db.createObjectStore('queue', { keyPath: 'client_uuid' });
            }

            if (!db.objectStoreNames.contains('meta')) {
                db.createObjectStore('meta');
            }
        };

        req.onsuccess = () => resolve(req.result);
        req.onerror = () => reject(req.error);
    });

    const transact = async (store, mode, action) => {
        const db = await openDb();

        return new Promise((resolve, reject) => {
            const tx = db.transaction(store, mode);
            const result = action(tx.objectStore(store));

            tx.oncomplete = () => resolve(result?.result);
            tx.onerror = () => reject(tx.error);
        });
    };

    const allQueue = async () => {
        const db = await openDb();

        return new Promise((resolve, reject) => {
            const r = db.transaction('queue').objectStore('queue').getAll();

            r.onsuccess = () => resolve(r.result);
            r.onerror = () => reject(r.error);
        });
    };

    const saveMeta = (key, value) =>
        transact('meta', 'readwrite', s => s.put(value, key));

    const getMeta = async key => {
        const db = await openDb();

        return new Promise((resolve, reject) => {
            const r = db.transaction('meta').objectStore('meta').get(key);

            r.onsuccess = () => resolve(r.result);
            r.onerror = () => reject(r.error);
        });
    };

    const csrf = () =>
        document.querySelector('meta[name="csrf-token"]')?.content ||
        document.querySelector('input[name="_token"]')?.value ||
        '';

    async function refreshBootstrap() {
        if (!navigator.onLine) return;

        try {
            const response = await fetch('/offline/bootstrap', {
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json'
                }
            });

            if (!response.ok) return;

            const data = await response.json();

            await saveMeta('bootstrap', data);
            await saveMeta('csrf', csrf());

        } catch (e) {
            /* koneksi dapat terputus kapan saja */
        }
    }

    async function syncQueue() {
        if (!navigator.onLine) return;

        const token = await getMeta('csrf') || csrf();

        for (const item of await allQueue()) {
            if (item.status === 'conflict') continue;

            try {
                const response = await fetch('/offline/sync', {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': token
                    },
                    body: JSON.stringify(item)
                });

                const result = await response.json();

                if (response.ok && result.status === 'synced') {
                    await transact('queue', 'readwrite', s =>
                        s.delete(item.client_uuid)
                    );
                } else {
                    item.status = 'conflict';
                    item.message = result.message || result.errors || 'Sinkronisasi ditolak server.';

                    await transact('queue', 'readwrite', s => s.put(item));
                }

            } catch (e) {
                break;
            }
        }

        renderQueue();
    }

    async function renderQueue() {
        const target = document.getElementById('queue');

        if (!target) return;

        const items = await allQueue();

        target.innerHTML = items.length ? '' : 'Tidak ada transaksi menunggu.';

        for (const item of items) {
            const div = document.createElement('div');
            div.className = 'queue-item';

            const title = document.createElement('strong');
            title.textContent = item.guest_name + ' · ' + item.check_in;

            const detail = document.createElement('small');
            detail.textContent = item.status === 'conflict'
                ? 'Perlu diperiksa: ' + JSON.stringify(item.message)
                : 'Menunggu sinkronisasi';

            div.append(title, detail);

            if (item.status === 'conflict') {
                const remove = document.createElement('button');

                remove.type = 'button';
                remove.textContent = 'Hapus antrean ini';
                remove.style.marginTop = '8px';

                remove.addEventListener('click', async () => {
                    await transact('queue', 'readwrite', s =>
                        s.delete(item.client_uuid)
                    );

                    renderQueue();
                });

                div.append(remove);
            }

            target.append(div);
        }
    }

    async function fillOfflineForm() {
        const data = await getMeta('bootstrap');

        if (!data) return;

        const homes = document.getElementById('homes');
        const tariffs = document.getElementById('tariffs');

        if (!homes || !tariffs) return;

        homes.innerHTML = '<option value="">Pilih homestay</option>';

        (data.homestays || []).forEach(h => {
            const o = document.createElement('option');

            o.value = h.id;
            o.textContent = `${h.name} — ${h.district} (maks. ${h.max_guests})`;
            o.dataset.capacity = h.max_guests;

            homes.append(o);
        });

        tariffs.innerHTML = '<option value="">Pilih tarif</option>';

        (data.tariffs || []).forEach(t => {
            const o = document.createElement('option');

            o.value = t.id;
            o.textContent = `${t.name} — Rp ${Number(t.amount).toLocaleString('id-ID')}`;

            tariffs.append(o);
        });
    }

    const form = document.getElementById('offlineReservation');

    if (form) {
        form.addEventListener('submit', async e => {
            e.preventDefault();

            if (!form.reportValidity()) return;

            const data = Object.fromEntries(new FormData(form).entries());

            data.client_uuid = (
                crypto.randomUUID
                    ? crypto.randomUUID()
                    : ([1e7] + -1e3 + -4e3 + -8e3 + -1e11).replace(
                        /[018]/g,
                        c => (
                            c ^ crypto.getRandomValues(new Uint8Array(1))[0] & 15 >> c / 4
                        ).toString(16)
                    )
            );

            data.guests = Number(data.guests);
            data.room_no = Number(data.room_no);
            data.homestay_id = Number(data.homestay_id);
            data.tariff_id = Number(data.tariff_id);
            data.estimated_visitors = Number(data.estimated_visitors || 0);
            data.status = 'queued';

            await transact('queue', 'readwrite', s => s.put(data));

            form.reset();

            await renderQueue();
            await syncQueue();

            alert('Reservasi tersimpan di perangkat. Status sinkronisasi dapat dilihat pada antrean.');
        });
    }

    const updateConnection = () => {
        const el = document.getElementById('connection');

        if (el) {
            el.textContent = navigator.onLine
                ? 'Online · antrean akan disinkronkan'
                : 'Offline · data disimpan di perangkat';
        }
    };

    window.addEventListener('online', async () => {
        updateConnection();
        await refreshBootstrap();
        await syncQueue();
    });

    window.addEventListener('offline', updateConnection);

    if ('serviceWorker' in navigator) {
        window.addEventListener('load', () =>
            navigator.serviceWorker.register('/sw.js').catch(() => {})
        );
    }

    if (document.getElementById('offlineReservation')) fillOfflineForm();

    refreshBootstrap().then(syncQueue);
    renderQueue();
    updateConnection();
})();
