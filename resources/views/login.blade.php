<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login • Aplikasi Pengaduan Sarana Prasarana</title>
    <style>
:root{
    --primary:#3b82f6;
    --primary-light:#93c5fd;
    --bg1:#eef6ff;
    --bg2:#ffffff;
    --text:#0f172a;
    --muted:#64748b;
    --radius:22px;
}

*{box-sizing:border-box}

body{
    margin:0;
    font-family: Inter, ui-sans-serif, system-ui;
    background: linear-gradient(135deg, #e0f2ff, #ffffff 60%);
    display:flex;
    align-items:center;
    justify-content:center;
    min-height:100vh;
    padding:30px;
}

/* WRAPPER */
.wrapper{
    width:100%;
    max-width:1100px;
    display:grid;
    grid-template-columns: 1.2fr 1fr;
    gap:40px;
    align-items:center;
}

/* HERO STARTUP STYLE */
.hero{
    padding:50px;
}

.badge{
    display:inline-flex;
    align-items:center;
    gap:12px;
    font-weight:600;
    color:var(--primary);
}

.logo{
    width:52px;
    height:52px;
    border-radius:16px;
    background:linear-gradient(135deg,var(--primary),var(--primary-light));
    display:grid;
    place-items:center;
    color:white;
    font-weight:900;
    font-size:18px;
    box-shadow:0 10px 30px rgba(59,130,246,.35);
}

.title{
    margin:25px 0 15px;
    font-size:42px;
    font-weight:800;
    line-height:1.2;
}

.subtitle{
    font-size:16px;
    color:var(--muted);
    max-width:520px;
    line-height:1.7;
}

.school{
    margin-top:25px;
    font-weight:600;
    color:var(--primary);
}

/* CARD GLASS STYLE */
.card{
    backdrop-filter: blur(20px);
    background: rgba(255,255,255,.65);
    border:1px solid rgba(255,255,255,.4);
    border-radius:var(--radius);
    padding:40px;
    box-shadow: 0 30px 60px rgba(0,0,0,.08);
}

.card h2{
    margin:0;
    font-size:26px;
}

.muted{
    color:var(--muted);
    font-size:14px;
}

form{
    margin-top:25px;
}

.field{
    margin-bottom:18px;
}

label{
    display:block;
    margin-bottom:6px;
    font-weight:600;
}

input[type="email"],
input[type="password"]{
    width:100%;
    padding:15px;
    border-radius:14px;
    border:1px solid #e2e8f0;
    background:white;
    font-size:15px;
    transition:.25s;
}

input:focus{
    border-color:var(--primary);
    box-shadow:0 0 0 4px rgba(59,130,246,.15);
    outline:none;
}

/* BUTTON STARTUP */
.btn{
    width:100%;
    padding:15px;
    border:none;
    border-radius:16px;
    font-weight:700;
    font-size:15px;
    cursor:pointer;
    color:white;
    background:linear-gradient(135deg,var(--primary),#60a5fa);
    box-shadow:0 15px 30px rgba(59,130,246,.35);
    transition:.2s;
}

.btn:hover{
    transform:translateY(-3px);
    box-shadow:0 20px 40px rgba(59,130,246,.45);
}

.actions{
    display:flex;
    justify-content:space-between;
    font-size:14px;
    margin-bottom:15px;
}

.footer{
    margin-top:20px;
    text-align:center;
    font-size:13px;
    color:var(--muted);
}

/* RESPONSIVE */
@media(max-width:900px){
    .wrapper{
        grid-template-columns:1fr;
    }
    .title{
        font-size:32px;
    }
}
</style>
</head>

<body>
    <div class="wrapper">
        @if (session('info'))
            <div class="notif">
                <p>{{ session('info') }}</p>
            </div>
        @endif
        <section class="hero">
            <div>
                <div class="badge">
                    <div class="logo">SP</div>
                    <div>Aplikasi Pengaduan</div>
                </div>
                <div class="title">Pengaduan Sarana & Prasarana</div>
                <div class="subtitle">Laporkan kerusakan fasilitas sekolah dengan cepat, transparan, dan terdokumentasi.
                    Sistem membantu sekolah menindaklanjuti laporan secara efisien.</div>
                <div class="school">SMK Purnawarman</div>
            </div>
            <div class="wave"></div>
        </section>

        <section class="card">
            <h2>Masuk ke Sistem</h2>
            <div class="muted">Gunakan email dan kata sandi yang terdaftar.</div>
            <form id="loginForm" method="POST" action="{{ route('login.process') }}">
                @csrf
                <div class="field">
                    <label for="email">Email</label>
                    <div class="input-wrap">
                        <input id="email" name="email" type="email" placeholder="nama@sekolah.sch.id"
                            required />
                    </div>
                    <div class="error" id="emailError">Email tidak valid.</div>
                </div>
                <div class="field">
                    <label for="password">Password</label>
                    <div class="input-wrap">
                        <input id="password" name="password" type="password" placeholder="Masukkan password"
                            minlength="5" required />
                        <button class="toggle" type="button" aria-label="Tampilkan password" id="togglePwd">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#1f6feb"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                    <div class="error" id="pwdError">Password minimal 5 karakter.</div>
                </div>
                <div class="actions">
                    <label class="remember"><input type="checkbox" name="remember" /> Ingat saya</label>
                    <a class="muted" href="#">Lupa password?</a>
                </div>
                <button class="btn" type="submit">Masuk</button>
            </form>
            <div class="footer">© <span id="year"></span> SMK Purnawarman • Sistem Pengaduan Sarpras</div>
        </section>
    </div>

    <script>
        const form = document.getElementById('loginForm');
        const email = document.getElementById('email');
        const pwd = document.getElementById('password');
        const emailErr = document.getElementById('emailError');
        const pwdErr = document.getElementById('pwdError');
        const toggle = document.getElementById('togglePwd');

        document.getElementById('year').textContent = new Date().getFullYear();

        toggle.addEventListener('click', () => {
            const isPwd = pwd.getAttribute('type') === 'password';
            pwd.setAttribute('type', isPwd ? 'text' : 'password');
            toggle.setAttribute('aria-label', isPwd ? 'Sembunyikan password' : 'Tampilkan password');
        });

        function validate() {
            let ok = true;
            if (!email.checkValidity()) {
                emailErr.style.display = 'block';
                ok = false;
            } else {
                emailErr.style.display = 'none';
            }
            if (!pwd.checkValidity()) {
                pwdErr.style.display = 'block';
                ok = false;
            } else {
                pwdErr.style.display = 'none';
            }
            return ok;
        }

        form.addEventListener('submit', (e) => {
            if (!validate()) {
                e.preventDefault();
            }
        });
    </script>
</body>

</html>
