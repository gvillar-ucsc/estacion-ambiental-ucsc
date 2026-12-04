export async function fetchTelemetrySnapshot() {
    const [conn, temp, hum, thom, mpp, uv] = await Promise.all([
        fetch('/metrics/connection').then(r => { if (!r.ok) throw new Error(); return r.json(); }),
        fetch('/metrics/temperature').then(r => { if (!r.ok) throw new Error(); return r.json(); }),
        fetch('/metrics/humidity').then(r => { if (!r.ok) throw new Error(); return r.json(); }),
        fetch('/metrics/thom').then(r => { if (!r.ok) throw new Error(); return r.json(); }),
        fetch('/metrics/mpp').then(r => { if (!r.ok) throw new Error(); return r.json(); }),
        fetch('/metrics/uv').then(r => { if (!r.ok) throw new Error(); return r.json(); }),
    ]);

    return {
        online: Boolean(conn.online),
        metrics: {
            temperature: temp,
            humidity: hum,
            thom: thom,
            mpp: mpp,
            uv: uv,
        },
    };
}