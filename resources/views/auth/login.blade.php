<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — WMS Pallet Monitor P2</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/wms-p2.css') }}">
</head>

<body class="wms-body">
    <div class="glass-login-scene">
        <!-- Ambient Glowing Orbs di belakang kaca -->
        <div class="glass-orb-1"></div>
        <div class="glass-orb-2"></div>

        <!-- Kartu Utama Frosted Glass -->
        <div class="glass-login-container">
            <!-- Panel Kiri: Frosted Transparent Info -->
            <div class="glass-login-info">
                <div>
                    <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 32px;">
                        <div
                            style="background: rgba(255, 255, 255, 0.94); padding: 9px 15px; border-radius: 14px; box-shadow: 0 6px 20px rgba(0, 0, 0, 0.25);">
                            <img src="{{ asset('images/indofood-logo.svg') }}" alt="Indofood"
                                style="height: 28px; width: auto; display: block;"
                                onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-block';">
                            <span
                                style="display: none; font-weight: 800; font-size: 16px; color: var(--v1-blue); letter-spacing: 0.05em;">INDOFOOD</span>
                        </div>
                        <span
                            style="background: rgba(16, 185, 129, 0.2); border: 1px solid rgba(52, 211, 153, 0.4); color: #6ee7b7; padding: 5px 12px; border-radius: 999px; font-size: 11px; font-weight: 800; letter-spacing: 0.05em;">
                            ● GUDANG P2 LIVE
                        </span>
                    </div>

                    <div
                        style="font-size: 12px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: #7dd3fc; margin-bottom: 8px;">
                        Warehouse Management System • v2.0
                    </div>

                    <h1
                        style="font-size: 32px; font-weight: 800; line-height: 1.2; letter-spacing: -0.02em; margin-bottom: 14px;">
                        WMS Pallet Monitor<br>Finished Goods P2
                    </h1>

                    <p style="font-size: 14px; color: rgba(226, 232, 240, 0.88); line-height: 1.65;">
                        Kontrol ketersediaan fisik pallet kosong, kapasitas ruang penyimpanan P2, simulasi konversi
                        karton per SKU, serta laporan serah terima 3 shift dalam satu layar terpadu.
                    </p>
                </div>

                <!-- 3 Mini Glass Cards di Bawah -->
                <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; margin-top: 28px;">
                    <div
                        style="background: rgba(255, 255, 255, 0.08); border: 1px solid rgba(255, 255, 255, 0.16); border-radius: 14px; padding: 12px;">
                        <div style="font-size: 12.5px; font-weight: 800; color: #38bdf8;">Dual-Check</div>
                        <div style="font-size: 11px; color: #cbd5e1; margin-top: 2px;">Pallet & Slot P2</div>
                    </div>
                    <div
                        style="background: rgba(255, 255, 255, 0.08); border: 1px solid rgba(255, 255, 255, 0.16); border-radius: 14px; padding: 12px;">
                        <div style="font-size: 12.5px; font-weight: 800; color: #34d399;">Auto-SKU</div>
                        <div style="font-size: 11px; color: #cbd5e1; margin-top: 2px;">Karton ➔ Pallet</div>
                    </div>
                    <div
                        style="background: rgba(255, 255, 255, 0.08); border: 1px solid rgba(255, 255, 255, 0.16); border-radius: 14px; padding: 12px;">
                        <div style="font-size: 12.5px; font-weight: 800; color: #fbbf24;">3 Shift</div>
                        <div style="font-size: 11px; color: #cbd5e1; margin-top: 2px;">Rekap & CSV</div>
                    </div>
                </div>
            </div>

            <!-- Panel Kanan: Form Login -->
            <div class="glass-login-form-pane">
                <div style="margin-bottom: 24px;">
                    <h2
                        style="font-size: 24px; font-weight: 800; color: var(--text-primary); letter-spacing: -0.015em;">
                        Masuk ke Sistem</h2>
                    <p style="font-size: 13.5px; color: var(--text-secondary); margin-top: 4px;">Gunakan akun
                        operasional Gudang Finished Goods P2.</p>
                </div>

                @if ($errors->any())
                    <div class="v14-alert error" style="padding: 10px 14px; font-size: 13px;">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('login.post') }}" method="POST"
                    style="display: flex; flex-direction: column; gap: 16px;">
                    @csrf
                    <div>
                        <label class="v14-label">Email Pengguna</label>
                        <input type="email" name="email" value="{{ old('email', 'petugas@p2.local') }}" required
                            class="v14-input" style="background: #ffffff; border-color: #cbd5e1;">
                    </div>

                    <div>
                        <label class="v14-label">Password</label>
                        <div style="position: relative; display: flex; align-items: center;">
                            <input type="password" name="password" id="login_password" value="password" required
                                class="v14-input"
                                style="background: #ffffff; border-color: #cbd5e1; padding-right: 44px;">
                            <button type="button" id="toggle_login_pw" title="Lihat / Sembunyikan Password"
                                style="position: absolute; right: 10px; background: none; border: none; color: var(--text-muted); cursor: pointer; display: flex; align-items: center; justify-content: center; padding: 4px;">
                                <!-- Icon Mata Terbuka -->
                                <svg id="eye_open_login" width="18" height="18" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                                <!-- Icon Mata Tertutup -->
                                <svg id="eye_closed_login" style="display: none;" width="18" height="18"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path
                                        d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24">
                                    </path>
                                    <line x1="1" y1="1" x2="23" y2="23"></line>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="v14-btn v14-btn-blue"
                        style="width: 100%; padding: 12px; font-size: 14px; margin-top: 4px;">
                        Masuk ke Dashboard P2 →
                    </button>
                </form>

                <div
                    style="margin-top: 24px; padding: 12px 14px; background: rgba(15, 23, 42, 0.04); border-radius: 12px; font-size: 12px; color: var(--text-secondary);">
                    <div style="font-weight: 700; color: var(--text-primary); margin-bottom: 4px;">Akun Demo Cepat:
                    </div>
                    <div style="margin-bottom: 2px;">• Petugas: <code class="mono"
                            style="font-weight: 700;">petugas@p2.local</code> • <code class="mono">password</code>
                    </div>
                    <div>• Supervisor: <code class="mono" style="font-weight: 700;">admin@p2.local</code> • <code
                            class="mono">password</code></div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const pwInput = document.getElementById('login_password');
        const toggleBtn = document.getElementById('toggle_login_pw');
        const eyeOpen = document.getElementById('eye_open_login');
        const eyeClosed = document.getElementById('eye_closed_login');

        toggleBtn.addEventListener('click', () => {
            const isHidden = pwInput.type === 'password';
            pwInput.type = isHidden ? 'text' : 'password';
            eyeOpen.style.display = isHidden ? 'none' : 'block';
            eyeClosed.style.display = isHidden ? 'block' : 'none';
        });
    </script>
</body>

</html>
