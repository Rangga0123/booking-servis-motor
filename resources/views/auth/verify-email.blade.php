<x-guest-layout>
    <div id="verifyPage" class="royal-auth-page">
        <style>
            #verifyPage {
                --navy: #142440;
                --blue: #244a78;
                --gold: #c69b48;
                --muted: #718096;
                font-family: 'Inter', 'Segoe UI', sans-serif;
            }

            #verifyPage .royal-card {
                max-width: 480px;
                margin: 25px auto;
                padding: 35px;
                background: #fff;
                border: 1px solid #e9edf3;
                border-radius: 22px;
                box-shadow: 0 18px 55px rgba(20,36,64,.09);
                animation: royalFade .6s ease;
            }

            #verifyPage .royal-brand {
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 10px;
                margin-bottom: 28px;
            }

            #verifyPage .royal-logo {
                width: 45px;
                height: 45px;
                display: grid;
                place-items: center;
                color: #fff;
                background: var(--navy);
                border-radius: 13px;
                font-size: 21px;
            }

            #verifyPage .royal-brand strong {
                display: block;
                color: var(--navy);
                font-size: 17px;
                letter-spacing: 1px;
            }

            #verifyPage .royal-brand small {
                color: var(--muted);
                font-size: 10px;
                letter-spacing: 2px;
            }

            #verifyPage .royal-language {
                display: flex;
                justify-content: center;
                gap: 7px;
                margin-bottom: 25px;
            }

            #verifyPage .royal-language button {
                padding: 7px 13px;
                border: 1px solid #e2e8f0;
                border-radius: 20px;
                background: white;
                color: #64748b;
                font-size: 12px;
                cursor: pointer;
                transition: .2s;
            }

            #verifyPage .royal-language button.active {
                color: white;
                background: var(--navy);
                border-color: var(--navy);
            }

            #verifyPage .royal-icon {
                width: 82px;
                height: 82px;
                display: grid;
                place-items: center;
                margin: 0 auto 22px;
                color: var(--gold);
                background: #fbf5e9;
                border-radius: 25px;
                font-size: 37px;
            }

            #verifyPage h2 {
                color: var(--navy);
                text-align: center;
                font-size: 25px;
                font-weight: 750;
                margin-bottom: 10px;
            }

            #verifyPage .royal-desc {
                color: var(--muted);
                text-align: center;
                font-size: 13px;
                line-height: 1.8;
                margin-bottom: 25px;
            }

            #verifyPage .royal-info {
                padding: 16px;
                background: #f5f8fc;
                border: 1px solid #e8eef6;
                border-radius: 13px;
                margin-bottom: 20px;
            }

            #verifyPage .royal-info strong {
                color: var(--navy);
                font-size: 13px;
            }

            #verifyPage .royal-info p {
                color: var(--muted);
                font-size: 12px;
                line-height: 1.7;
                margin-top: 5px;
            }

            #verifyPage .royal-success {
                padding: 12px 14px;
                color: #16764a;
                background: #edfaf3;
                border: 1px solid #c9f0da;
                border-radius: 10px;
                font-size: 12px;
                margin-bottom: 17px;
            }

            #verifyPage .royal-primary {
                width: 100%;
                padding: 13px 18px;
                color: white;
                background: var(--navy);
                border: 0;
                border-radius: 11px;
                font-weight: 650;
                font-size: 13px;
                cursor: pointer;
                transition: .25s;
            }

            #verifyPage .royal-primary:hover {
                background: var(--blue);
                transform: translateY(-2px);
                box-shadow: 0 8px 18px rgba(20,36,64,.15);
            }

            #verifyPage .royal-logout {
                width: 100%;
                margin-top: 13px;
                padding: 11px;
                color: #64748b;
                background: white;
                border: 1px solid #e2e8f0;
                border-radius: 11px;
                font-size: 13px;
                cursor: pointer;
            }

            #verifyPage .royal-logout:hover {
                color: var(--navy);
                background: #f8fafc;
            }

            #verifyPage .royal-footer {
                text-align: center;
                color: #94a3b8;
                font-size: 11px;
                margin-top: 27px;
            }

            @keyframes royalFade {
                from { opacity: 0; transform: translateY(15px); }
                to { opacity: 1; transform: translateY(0); }
            }

            @media(max-width: 520px) {
                #verifyPage .royal-card {
                    margin: 10px auto;
                    padding: 25px 20px;
                    border-radius: 17px;
                }
                #verifyPage h2 { font-size: 22px; }
            }
        </style>

        <div class="royal-card">
            <div class="royal-brand">
                <div class="royal-logo">⚙</div>
                <div>
                    <strong>BENGKEL ROYAL MOTOR</strong>
                    <small>SERVICE • CARE • TRUST</small>
                </div>
            </div>

            <div class="royal-language">
                <button type="button" class="active" data-lang="id">🇮🇩 Indonesia</button>
                <button type="button" data-lang="en">🇬🇧 English</button>
            </div>

            <div class="royal-icon">✉</div>

            <h2 data-id="Verifikasi Email"
                data-en="Email Verification">Verifikasi Email</h2>

            <p class="royal-desc"
               data-id="Satu langkah lagi untuk mengaktifkan akun Bengkel Royal Motor kamu."
               data-en="One more step to activate your Bengkel Royal Motor account.">
                Satu langkah lagi untuk mengaktifkan akun Bengkel Royal Motor kamu.
            </p>

            <div class="royal-info">
                <strong data-id="Periksa kotak masuk Gmail kamu"
                        data-en="Check your Gmail inbox">
                    Periksa kotak masuk Gmail kamu
                </strong>

                <p data-id="Kami sudah mengirimkan tautan verifikasi ke alamat email yang kamu daftarkan. Klik tautan tersebut untuk memverifikasi akun."
                   data-en="We have sent a verification link to your registered email address. Click the link to verify your account.">
                    Kami sudah mengirimkan tautan verifikasi ke alamat email yang kamu daftarkan. Klik tautan tersebut untuk memverifikasi akun.
                </p>
            </div>

            @if (session('status') == 'verification-link-sent')
                <div class="royal-success">
                    ✓ <span data-id="Tautan verifikasi baru berhasil dikirim. Silakan periksa Gmail kamu."
                             data-en="A new verification link has been sent. Please check your Gmail.">
                        Tautan verifikasi baru berhasil dikirim. Silakan periksa Gmail kamu.
                    </span>
                </div>
            @endif

            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" class="royal-primary">
                    <span data-id="Kirim Ulang Email Verifikasi"
                          data-en="Resend Verification Email">
                        Kirim Ulang Email Verifikasi
                    </span>
                </button>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="royal-logout">
                    <span data-id="Keluar dari Akun"
                          data-en="Log Out">
                        Keluar dari Akun
                    </span>
                </button>
            </form>

            <div class="royal-footer">
                © {{ date('Y') }} Bengkel Royal Motor. All Rights Reserved.
            </div>
        </div>
    </div>

    <script>
        (() => {
            const page = document.getElementById('verifyPage');
            if (!page) return;

            const buttons = page.querySelectorAll('[data-lang]');
            const texts = page.querySelectorAll('[data-id]');

            buttons.forEach(button => {
                button.addEventListener('click', () => {
                    const lang = button.dataset.lang;

                    buttons.forEach(item => {
                        item.classList.toggle('active', item === button);
                    });

                    texts.forEach(item => {
                        item.textContent = item.dataset[lang];
                    });
                });
            });
        })();
    </script>
</x-guest-layout>