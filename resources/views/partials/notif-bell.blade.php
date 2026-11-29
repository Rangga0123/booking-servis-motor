@php
    $notifUser = auth()->user();

    $notifJumlah = $notifUser ? $notifUser->unreadNotifications()->count() : 0;
    $notifDaftar = $notifUser
        ? $notifUser->unreadNotifications()->latest()->take(8)->get()
        : collect();

    $bisaBaca = \Illuminate\Support\Facades\Route::has('notifikasi.baca');
    $bisaBacaSemua = \Illuminate\Support\Facades\Route::has('notifikasi.baca-semua');
@endphp

<style>
    .notif-wrap {
        position: relative;
        flex-shrink: 0;
    }

    .notif-btn {
        position: relative;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        border: 1px solid #e6ebf3;
        border-radius: 11px;
        background: #fff;
        color: #263b5d;
        cursor: pointer;
        transition: all .2s ease;
    }

    .notif-btn svg {
        width: 19px;
        height: 19px;
    }

    .notif-btn:hover,
    .notif-btn[aria-expanded="true"] {
        background: #f1f5fc;
        border-color: #d5e0f2;
        color: #315fbd;
    }

    .notif-btn:focus-visible {
        outline: 3px solid rgba(49,95,189,.25);
        outline-offset: 2px;
    }

    .notif-badge {
        position: absolute;
        top: -6px;
        right: -6px;
        min-width: 19px;
        height: 19px;
        padding: 0 5px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 2px solid #fff;
        border-radius: 99px;
        background: #e5384f;
        color: #fff;
        font-size: 10px;
        font-weight: 800;
        line-height: 1;
    }

    .notif-dropdown {
        display: none;
        position: absolute;
        right: 0;
        top: calc(100% + 10px);
        width: 350px;
        background: #fff;
        border: 1px solid #e8edf4;
        border-radius: 16px;
        box-shadow: 0 18px 45px rgba(20,35,62,.14);
        overflow: hidden;
        z-index: 1200;
    }

    .notif-dropdown.show {
        display: block;
        animation: dropIn .2s ease both;
    }

    .notif-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 14px 16px;
        background: linear-gradient(180deg, #f7f9fd, #fff);
        border-bottom: 1px solid #edf1f7;
    }

    .notif-head strong {
        color: #17243c;
        font-size: 14px;
        font-weight: 800;
    }

    .notif-readall {
        padding: 5px 8px;
        border: 0;
        border-radius: 7px;
        background: transparent;
        color: #315fbd;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
    }

    .notif-readall:hover {
        background: #eef3fc;
    }

    .notif-list {
        max-height: 380px;
        overflow-y: auto;
    }

    .notif-form {
        display: block;
        margin: 0;
    }

    .notif-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        width: 100%;
        padding: 14px 16px;
        border: 0;
        border-bottom: 1px solid #f0f3f8;
        background: #fff;
        color: #17243c;
        text-align: left;
        cursor: pointer;
        transition: background .18s ease;
    }

    .notif-item:hover {
        background: #f5f8fd;
    }

    .notif-icon {
        flex-shrink: 0;
        width: 34px;
        height: 34px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        background: #e7efff;
        color: #315fbd;
    }

    .notif-icon svg {
        width: 17px;
        height: 17px;
    }

    .notif-body {
        display: flex;
        flex-direction: column;
        gap: 3px;
        min-width: 0;
    }

    .notif-body strong {
        font-size: 13px;
        font-weight: 800;
        line-height: 1.4;
    }

    .notif-body span {
        color: #52627d;
        font-size: 12.5px;
        line-height: 1.55;
        overflow-wrap: anywhere;
    }

    .notif-body small {
        color: #8a96a9;
        font-size: 11px;
    }

    .notif-empty {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 10px;
        padding: 36px 16px;
        color: #8190a8;
        font-size: 13px;
        text-align: center;
    }

    .notif-empty-icon {
        width: 46px;
        height: 46px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #f1f5fc;
        color: #9aa9c2;
    }

    .notif-empty-icon svg {
        width: 22px;
        height: 22px;
    }

    /* HP: kotak melebar di bawah topbar */
    @media (max-width:700px) {
        .notif-wrap {
            position: static;
        }

        .notif-dropdown {
            position: fixed;
            top: 64px;
            left: 10px;
            right: 10px;
            width: auto;
        }

        .notif-list {
            max-height: calc(100vh - 160px);
        }
    }
</style>

<div class="notif-wrap" id="notifWrap">

    <button type="button" class="notif-btn" id="notifTrigger"
            aria-label="Notifikasi" aria-expanded="false"
            aria-controls="notifDropdown" title="Notifikasi"
            onclick="toggleNotif()">

        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
             stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/>
            <path d="M13.7 21a2 2 0 0 1-3.4 0"/>
        </svg>

        @if($notifJumlah > 0)
            <span class="notif-badge">{{ $notifJumlah > 9 ? '9+' : $notifJumlah }}</span>
        @endif
    </button>

    <div class="notif-dropdown" id="notifDropdown">

        <div class="notif-head">
            <strong>Notifikasi</strong>

            @if($notifJumlah > 0 && $bisaBacaSemua)
                <form method="POST" action="{{ route('notifikasi.baca-semua') }}">
                    @csrf
                    <button type="submit" class="notif-readall">Tandai semua dibaca</button>
                </form>
            @endif
        </div>

        <div class="notif-list">
            @forelse($notifDaftar as $n)
                @php
                    $judul = $n->data['judul'] ?? $n->data['title'] ?? 'Pemberitahuan';
                    $pesan = $n->data['pesan'] ?? $n->data['message'] ?? '';
                    $url = $n->data['url'] ?? '#';
                    $waktu = $n->created_at->timezone('Asia/Jakarta')->locale('id')->diffForHumans();
                @endphp

                @if($bisaBaca)
                    <form method="POST" action="{{ route('notifikasi.baca', $n->id) }}" class="notif-form">
                        @csrf
                        <button type="submit" class="notif-item">
                            <span class="notif-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                            </span>
                            <span class="notif-body">
                                <strong>{{ $judul }}</strong>
                                @if($pesan)<span>{{ $pesan }}</span>@endif
                                <small>{{ $waktu }}</small>
                            </span>
                        </button>
                    </form>
                @else
                    <a href="{{ $url }}" class="notif-item">
                        <span class="notif-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                        </span>
                        <span class="notif-body">
                            <strong>{{ $judul }}</strong>
                            @if($pesan)<span>{{ $pesan }}</span>@endif
                            <small>{{ $waktu }}</small>
                        </span>
                    </a>
                @endif
            @empty
                <div class="notif-empty">
                    <span class="notif-empty-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/>
                            <path d="M13.7 21a2 2 0 0 1-3.4 0"/>
                        </svg>
                    </span>
                    Belum ada notifikasi baru.
                </div>
            @endforelse
        </div>
    </div>
</div>

@push('scripts')
<script>
    function toggleNotif() {
        const dropdown = document.getElementById('notifDropdown');
        const trigger = document.getElementById('notifTrigger');
        if (!dropdown || !trigger) return;

        const isOpen = dropdown.classList.toggle('show');
        trigger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');

        if (isOpen && typeof closeProfileDropdown === 'function') {
            closeProfileDropdown();
        }
    }

    function closeNotif() {
        const dropdown = document.getElementById('notifDropdown');
        const trigger = document.getElementById('notifTrigger');

        if (dropdown) dropdown.classList.remove('show');
        if (trigger) trigger.setAttribute('aria-expanded', 'false');
    }

    document.addEventListener('click', function (event) {
        const wrap = document.getElementById('notifWrap');
        if (wrap && !wrap.contains(event.target)) closeNotif();

        const profile = document.getElementById('profileWrap');
        if (profile && profile.contains(event.target)) closeNotif();
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') closeNotif();
    });
</script>
@endpush