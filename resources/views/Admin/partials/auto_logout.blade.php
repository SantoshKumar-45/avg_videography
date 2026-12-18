@php($idleTimeoutSeconds = max(60, (int) config('session.idle_timeout_minutes', 15) * 60))

<li class="pt-0">
    <div class="px-2 py-2 rounded text-center small" style="background: rgba(15, 23, 42, 0.9); border: 1px solid #1f2937; color: #94a3b8;">
        <i class="fa fa-clock me-1 text-warning"></i>
        Auto Logout: <strong id="idleCountdownText" class="text-white">--:--</strong>
    </div>
</li>

<form id="autoLogoutForm" action="{{ route('admin.logout') }}" method="POST" style="display:none;">
    @csrf
    <input type="hidden" name="reason" value="timeout">
</form>

<div id="idleWarningToast"
     style="display:none; position:fixed; bottom:24px; right:24px; z-index:2000; max-width:340px; background:#111827; border:1px solid #f59e0b; border-radius:14px; padding:16px 18px; box-shadow:0 12px 35px rgba(0,0,0,0.6);">
    <div class="d-flex align-items-start gap-2">
        <i class="fa fa-triangle-exclamation text-warning mt-1"></i>
        <div>
            <div class="fw-bold text-white mb-1">Inactivity Warning</div>
            <div class="small text-secondary mb-2">
                You will be auto-logged out in <strong id="idleWarningSeconds" class="text-warning">30</strong>s due to inactivity.
            </div>
            <button type="button" id="stayLoggedInBtn" class="btn btn-sm btn-warning fw-semibold">
                Stay Logged In
            </button>
        </div>
    </div>
</div>

<script>
    (function () {
        const totalSeconds = {{ $idleTimeoutSeconds }};
        const warningThreshold = 30;
        const keepAliveUrl = @json(route('admin.keep-alive'));
        const loginUrl = @json(route('admin.login'));
        const csrfToken = @json(csrf_token());

        const countdownEl = document.getElementById('idleCountdownText');
        const warningToast = document.getElementById('idleWarningToast');
        const warningSecsEl = document.getElementById('idleWarningSeconds');
        const stayBtn = document.getElementById('stayLoggedInBtn');
        const autoLogoutForm = document.getElementById('autoLogoutForm');

        let remaining = totalSeconds;
        let lastPingAt = Date.now();
        let loggingOut = false;

        function formatMMSS(sec) {
            const m = Math.floor(sec / 60);
            const s = sec % 60;
            return (m < 10 ? '0' + m : m) + ':' + (s < 10 ? '0' + s : s);
        }

        function pingServer() {
            const now = Date.now();
            if (now - lastPingAt < 60000) return;
            lastPingAt = now;

            fetch(keepAliveUrl, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                }
            }).then(res => {
                if (res.status === 401) {
                    window.location.href = loginUrl;
                }
            }).catch(() => {});
        }

        function resetTimer(forcePing = false) {
            if (loggingOut) return;
            remaining = totalSeconds;
            if (warningToast) warningToast.style.display = 'none';
            if (countdownEl) countdownEl.textContent = formatMMSS(remaining);
            if (forcePing) lastPingAt = 0;
            pingServer();
        }

        ['mousemove', 'mousedown', 'keydown', 'scroll', 'touchstart', 'click'].forEach(evt => {
            document.addEventListener(evt, () => resetTimer(false), { passive: true });
        });

        if (stayBtn) {
            stayBtn.addEventListener('click', () => resetTimer(true));
        }

        if (countdownEl) countdownEl.textContent = formatMMSS(remaining);

        setInterval(() => {
            if (loggingOut) return;
            remaining -= 1;
            if (remaining < 0) remaining = 0;

            if (countdownEl) countdownEl.textContent = formatMMSS(remaining);

            if (remaining <= warningThreshold && remaining > 0) {
                if (warningToast) warningToast.style.display = 'block';
                if (warningSecsEl) warningSecsEl.textContent = String(remaining);
            } else if (warningToast) {
                warningToast.style.display = 'none';
            }

            if (remaining <= 0) {
                loggingOut = true;
                if (autoLogoutForm) {
                    autoLogoutForm.submit();
                } else {
                    window.location.href = loginUrl;
                }
            }
        }, 1000);
    })();
</script>
