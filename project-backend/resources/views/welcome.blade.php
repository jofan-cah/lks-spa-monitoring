<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistem Monitoring Penyaluran Pembiayaan UMKM</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #f8fafc; color: #1e293b; }

        /* Hero */
        .hero {
            background: linear-gradient(135deg, #4f46e5 0%, #0ea5e9 100%);
            color: white;
            padding: 80px 24px 60px;
            text-align: center;
        }
        .badge {
            display: inline-block;
            background: rgba(255,255,255,0.2);
            border: 1px solid rgba(255,255,255,0.3);
            border-radius: 999px;
            padding: 4px 14px;
            font-size: 13px;
            margin-bottom: 20px;
        }
        .hero h1 { font-size: clamp(24px, 5vw, 42px); font-weight: 800; line-height: 1.2; margin-bottom: 16px; }
        .hero p { font-size: 16px; opacity: 0.85; max-width: 560px; margin: 0 auto 32px; }
        .hero-btn {
            display: inline-block;
            background: white;
            color: #4f46e5;
            font-weight: 700;
            padding: 12px 32px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 15px;
            transition: transform 0.15s, box-shadow 0.15s;
            box-shadow: 0 4px 14px rgba(0,0,0,0.15);
        }
        .hero-btn:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(0,0,0,0.2); }

        /* Stats */
        .stats {
            display: flex;
            justify-content: center;
            gap: 40px;
            flex-wrap: wrap;
            padding: 40px 24px;
            background: white;
            border-bottom: 1px solid #e2e8f0;
        }
        .stat-item { text-align: center; }
        .stat-num { font-size: 32px; font-weight: 800; color: #4f46e5; }
        .stat-label { font-size: 13px; color: #64748b; margin-top: 4px; }

        /* Alur */
        .section { padding: 60px 24px; max-width: 1000px; margin: 0 auto; }
        .section-title { text-align: center; font-size: 22px; font-weight: 700; margin-bottom: 8px; }
        .section-sub { text-align: center; color: #64748b; font-size: 14px; margin-bottom: 40px; }

        .flow {
            display: flex;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 0;
            justify-content: center;
        }
        .flow-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            width: 130px;
        }
        .flow-icon {
            width: 56px; height: 56px;
            background: #eef2ff;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 24px;
            border: 2px solid #c7d2fe;
        }
        .flow-text { font-size: 12px; color: #475569; margin-top: 10px; line-height: 1.4; }
        .flow-arrow {
            font-size: 20px; color: #c7d2fe;
            margin-top: 14px; padding: 0 4px;
        }

        /* Roles */
        .roles { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 20px; }
        .role-card {
            border-radius: 16px;
            padding: 28px;
            border: 1px solid #e2e8f0;
            background: white;
        }
        .role-card.admin { border-top: 4px solid #4f46e5; }
        .role-card.survey { border-top: 4px solid #0891b2; }
        .role-card.customer { border-top: 4px solid #16a34a; }
        .role-icon { font-size: 32px; margin-bottom: 12px; }
        .role-title { font-size: 17px; font-weight: 700; margin-bottom: 8px; }
        .role-desc { font-size: 13px; color: #64748b; margin-bottom: 14px; line-height: 1.6; }
        .role-tag {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 600;
        }
        .role-card.admin .role-tag { background: #eef2ff; color: #4f46e5; }
        .role-card.survey .role-tag { background: #ecfeff; color: #0891b2; }
        .role-card.customer .role-tag { background: #f0fdf4; color: #16a34a; }
        .feature-list { list-style: none; margin-top: 14px; }
        .feature-list li { font-size: 12px; color: #475569; padding: 3px 0; display: flex; gap: 8px; }
        .feature-list li::before { content: '✓'; color: #22c55e; font-weight: 700; flex-shrink: 0; }

        /* Tech */
        .tech-grid { display: flex; flex-wrap: wrap; gap: 12px; justify-content: center; }
        .tech-pill {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 999px;
            padding: 8px 20px;
            font-size: 14px;
            font-weight: 500;
            color: #334155;
            display: flex; align-items: center; gap: 8px;
        }

        /* API */
        .api-section { background: #0f172a; border-radius: 16px; padding: 32px; color: #e2e8f0; }
        .api-section h3 { font-size: 16px; font-weight: 700; margin-bottom: 20px; color: white; }
        .endpoint-list { display: grid; gap: 8px; }
        .endpoint {
            display: flex; align-items: center; gap: 12px;
            font-size: 13px; font-family: 'Courier New', monospace;
        }
        .method {
            padding: 2px 8px; border-radius: 4px; font-size: 11px; font-weight: 700;
            min-width: 48px; text-align: center;
        }
        .get    { background: #064e3b; color: #6ee7b7; }
        .post   { background: #1e3a5f; color: #93c5fd; }
        .put    { background: #451a03; color: #fcd34d; }
        .delete { background: #450a0a; color: #fca5a5; }
        .path   { color: #94a3b8; }

        /* Footer */
        footer {
            background: #1e293b;
            color: #94a3b8;
            text-align: center;
            padding: 24px;
            font-size: 13px;
        }
        footer strong { color: white; }

        @media (max-width: 640px) {
            .flow-arrow { display: none; }
            .flow-item { width: 100px; }
        }
    </style>
</head>
<body>

<!-- Hero -->
<div class="hero">
    <div class="badge">🏆 LKS SMK Web Technologies DIY 2026</div>
    <h1>Sistem Monitoring<br>Penyaluran Pembiayaan UMKM</h1>
    <p>Platform digital untuk pengajuan, verifikasi, dan monitoring penyaluran dana pembiayaan usaha mikro, kecil, dan menengah.</p>
    <a href="http://localhost:5173" class="hero-btn" target="_blank">🚀 Buka Aplikasi</a>
</div>

<!-- Stats -->
<div class="stats">
    <div class="stat-item">
        <div class="stat-num">3</div>
        <div class="stat-label">Role Pengguna</div>
    </div>
    <div class="stat-item">
        <div class="stat-num">39</div>
        <div class="stat-label">API Endpoint</div>
    </div>
    <div class="stat-item">
        <div class="stat-num">6</div>
        <div class="stat-label">Tabel Database</div>
    </div>
    <div class="stat-item">
        <div class="stat-num">9</div>
        <div class="stat-label">Upload Foto</div>
    </div>
</div>

<!-- Alur Sistem -->
<div class="section">
    <div class="section-title">Alur Sistem</div>
    <div class="section-sub">Proses pengajuan hingga pencairan dana pembiayaan</div>

    <div class="flow">
        <div class="flow-item"><div class="flow-icon">📝</div><div class="flow-text">Customer Registrasi & Lengkapi Profil</div></div>
        <div class="flow-arrow">→</div>
        <div class="flow-item"><div class="flow-icon">🏪</div><div class="flow-text">Daftarkan UMKM & Upload Dokumen</div></div>
        <div class="flow-arrow">→</div>
        <div class="flow-item"><div class="flow-icon">🎫</div><div class="flow-text">Ajukan Ticket Bantuan</div></div>
        <div class="flow-arrow">→</div>
        <div class="flow-item"><div class="flow-icon">🔢</div><div class="flow-text">Sistem Hitung Amortisasi Otomatis</div></div>
        <div class="flow-arrow">→</div>
        <div class="flow-item"><div class="flow-icon">🔍</div><div class="flow-text">Surveyor Survey Lapangan</div></div>
        <div class="flow-arrow">→</div>
        <div class="flow-item"><div class="flow-icon">✅</div><div class="flow-text">Admin Approve / Reject</div></div>
        <div class="flow-arrow">→</div>
        <div class="flow-item"><div class="flow-icon">💰</div><div class="flow-text">Dana Cair & Jadwal Cicilan</div></div>
    </div>
</div>

<!-- Role & Fitur -->
<div style="background: #f8fafc; padding: 60px 24px;">
    <div style="max-width: 1000px; margin: 0 auto;">
        <div class="section-title">Role & Fitur</div>
        <div class="section-sub">Tiga level akses dengan fitur yang berbeda</div>
        <div class="roles">
            <div class="role-card admin">
                <div class="role-icon">👨‍💼</div>
                <div class="role-title">Admin</div>
                <span class="role-tag">admin@umkm.id</span>
                <ul class="feature-list">
                    <li>Dashboard statistik & monitoring</li>
                    <li>CRUD master bantuan pembiayaan</li>
                    <li>Kelola users (tambah surveyor)</li>
                    <li>Verifikasi data customer</li>
                    <li>Assign surveyor ke ticket</li>
                    <li>Approve / Reject pengajuan</li>
                </ul>
            </div>
            <div class="role-card survey">
                <div class="role-icon">🔍</div>
                <div class="role-title">Surveyor</div>
                <span class="role-tag">surveyor@umkm.id</span>
                <ul class="feature-list">
                    <li>Lihat daftar ticket yang diassign</li>
                    <li>Input hasil survey lapangan</li>
                    <li>Upload foto crosscheck (KTP, rumah, usaha)</li>
                    <li>Input omzet aktual & aset</li>
                    <li>Beri rekomendasi layak / tidak layak</li>
                </ul>
            </div>
            <div class="role-card customer">
                <div class="role-icon">👤</div>
                <div class="role-title">Customer</div>
                <span class="role-tag">budi@gmail.com</span>
                <ul class="feature-list">
                    <li>Registrasi & lengkapi profil diri</li>
                    <li>Upload foto KTP, rumah, selfie</li>
                    <li>Daftarkan UMKM & upload dokumen</li>
                    <li>Ajukan ticket bantuan pembiayaan</li>
                    <li>Preview cicilan sebelum submit</li>
                    <li>Lihat jadwal amortisasi</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Stack Teknologi -->
<div class="section">
    <div class="section-title">Stack Teknologi</div>
    <div class="section-sub">Dibangun dengan teknologi modern</div>
    <div class="tech-grid">
        <div class="tech-pill">⚡ Laravel 11</div>
        <div class="tech-pill">🔐 Laravel Sanctum</div>
        <div class="tech-pill">💚 Vue.js 3 (SPA)</div>
        <div class="tech-pill">🍍 Pinia</div>
        <div class="tech-pill">🎨 Tailwind CSS v4</div>
        <div class="tech-pill">🗄️ MySQL</div>
        <div class="tech-pill">🔑 Multi Guard Auth</div>
        <div class="tech-pill">📐 UUID Primary Key</div>
        <div class="tech-pill">🗑️ Soft Delete</div>
    </div>
</div>

<!-- API Endpoints -->
<div style="background: #f8fafc; padding: 60px 24px;">
    <div style="max-width: 1000px; margin: 0 auto;">
        <div class="section-title">API Endpoints</div>
        <div class="section-sub">39 endpoint RESTful siap digunakan</div>
        <div class="api-section">
            <h3>Contoh Endpoint</h3>
            <div class="endpoint-list">
                <div class="endpoint"><span class="method post">POST</span><span class="path">/api/login</span><span style="color:#475569;font-family:sans-serif;font-size:12px">— Unified login (semua role)</span></div>
                <div class="endpoint"><span class="method post">POST</span><span class="path">/api/register</span><span style="color:#475569;font-family:sans-serif;font-size:12px">— Registrasi customer</span></div>
                <div class="endpoint"><span class="method get">GET</span><span class="path">/api/admin/dashboard</span><span style="color:#475569;font-family:sans-serif;font-size:12px">— Statistik monitoring</span></div>
                <div class="endpoint"><span class="method get">GET</span><span class="path">/api/admin/ticketings</span><span style="color:#475569;font-family:sans-serif;font-size:12px">— List semua ticket</span></div>
                <div class="endpoint"><span class="method put">PUT</span><span class="path">/api/admin/ticketings/{id}/approve</span><span style="color:#475569;font-family:sans-serif;font-size:12px">— Approve ticket</span></div>
                <div class="endpoint"><span class="method put">PUT</span><span class="path">/api/admin/ticketings/{id}/assign-surveyor</span><span style="color:#475569;font-family:sans-serif;font-size:12px">— Assign surveyor</span></div>
                <div class="endpoint"><span class="method post">POST</span><span class="path">/api/survey/ticketings/{id}</span><span style="color:#475569;font-family:sans-serif;font-size:12px">— Input hasil survey</span></div>
                <div class="endpoint"><span class="method post">POST</span><span class="path">/api/customer/ticketings</span><span style="color:#475569;font-family:sans-serif;font-size:12px">— Ajukan ticket bantuan</span></div>
                <div class="endpoint"><span class="method get">GET</span><span class="path">/api/customer/ticketings/preview</span><span style="color:#475569;font-family:sans-serif;font-size:12px">— Preview amortisasi</span></div>
                <div class="endpoint"><span class="method get">GET</span><span class="path">/api/customer/ticketings/{id}/cicilan</span><span style="color:#475569;font-family:sans-serif;font-size:12px">— Jadwal cicilan</span></div>
            </div>
        </div>
    </div>
</div>

<!-- Demo Akun -->
<div class="section">
    <div class="section-title">Akun Demo</div>
    <div class="section-sub">Semua password: <code style="background:#f1f5f9;padding:2px 8px;border-radius:4px;font-size:13px">password</code></div>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px;max-width:700px;margin:0 auto;">
        <div style="background:white;border:1px solid #e2e8f0;border-radius:12px;padding:20px;text-align:center;">
            <div style="font-size:28px;margin-bottom:8px">👨‍💼</div>
            <div style="font-weight:700;font-size:14px">Admin</div>
            <div style="color:#64748b;font-size:12px;margin-top:4px">admin@umkm.id</div>
        </div>
        <div style="background:white;border:1px solid #e2e8f0;border-radius:12px;padding:20px;text-align:center;">
            <div style="font-size:28px;margin-bottom:8px">🔍</div>
            <div style="font-weight:700;font-size:14px">Surveyor</div>
            <div style="color:#64748b;font-size:12px;margin-top:4px">surveyor@umkm.id</div>
        </div>
        <div style="background:white;border:1px solid #e2e8f0;border-radius:12px;padding:20px;text-align:center;">
            <div style="font-size:28px;margin-bottom:8px">👤</div>
            <div style="font-weight:700;font-size:14px">Customer</div>
            <div style="color:#64748b;font-size:12px;margin-top:4px">budi@gmail.com</div>
        </div>
    </div>
    <div style="text-align:center;margin-top:32px;">
        <a href="http://localhost:5173" style="display:inline-block;background:#4f46e5;color:white;font-weight:700;padding:14px 40px;border-radius:10px;text-decoration:none;font-size:15px;">
            Masuk ke Aplikasi →
        </a>
    </div>
</div>

<footer>
    <strong>Sistem Monitoring Penyaluran Pembiayaan UMKM</strong><br>
    <span style="margin-top:4px;display:block">LKS SMK Web Technologies DIY 2026 · Laravel 11 + Vue.js 3 SPA</span>
</footer>

</body>
</html>
