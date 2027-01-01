@php
$icons = [
'success' => 'bi-check-circle-fill',
'error' => 'bi-exclamation-circle-fill',
'warning' => 'bi-exclamation-triangle-fill',
'info' => 'bi-info-circle-fill',
];

$titles = [
'success' => 'Berhasil',
'error' => 'Gagal',
'warning' => 'Peringatan',
'info' => 'Informasi',
];

$items = [];

// 1) Flash message dari controller (format: Toast::make()/success()/...)
if (is_array($toast = session('toast')) && filled($toast['message'] ?? null)) {
$type = in_array($toast['type'] ?? null, \App\Support\Toast::TYPES, true)
? $toast['type']
: 'info';

$items[] = [
'type' => $type,
'title' => $titles[$type],
'icon' => $icons[$type],
'message' => (string) $toast['message'],
'autohide' => (bool) ($toast['autohide'] ?? true),
'delay' => max(0, (int) ($toast['delay'] ?? 5000)),
];
}

// 2) Validation errors ($errors di-share oleh middleware web / ShareErrorsFromSession)
if (isset($errors) && $errors->any()) {
$messages = array_values(array_unique($errors->all()));
$text = count($messages) > 1
? implode(' ', array_slice($messages, 0, 3))
: ($messages[0] ?? '');

if ($text !== '') {
$items[] = [
'type' => 'error',
'title' => $titles['error'],
'icon' => $icons['error'],
'message' => $text,
'autohide' => false,
'delay' => 0,
];
}
}
@endphp

@if (count($items))
<div class="toast-container position-fixed bottom-0 start-0 p-3 sst-toast-container" id="toastContainer" role="region" aria-label="Notifikasi">
    @foreach ($items as $item)
    <div class="toast sst-toast sst-toast--{{ $item['type'] }}" role="alert" aria-atomic="true"
        data-autohide="{{ $item['autohide'] ? 'true' : 'false' }}" data-delay="{{ $item['delay'] }}">
        <span class="sst-toast-icon" aria-hidden="true">
            <i class="bi {{ $item['icon'] }}"></i>
        </span>
        <div class="sst-toast-content">
            <strong class="sst-toast-title">{{ $item['title'] }}</strong>
            <span class="sst-toast-message">{{ $item['message'] }}</span>
        </div>
        <button type="button" class="sst-toast-close" data-toast-dismiss aria-label="Tutup notifikasi">
            <svg width="14" height="14" viewBox="0 0 14 14" fill="none" aria-hidden="true">
                <path d="M1 1L13 13M13 1L1 13" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
            </svg>
        </button>
    </div>
    @endforeach
</div>
@endif

@once
<script>
    (function() {
        function initToasts() {
            var container = document.getElementById('toastContainer');
            if (!container) return;

            var toasts = Array.prototype.slice.call(container.querySelectorAll('.toast'));

            function dismiss(el) {
                if (window.bootstrap && window.bootstrap.Toast) {
                    window.bootstrap.Toast.getOrCreateInstance(el).hide();
                } else {
                    el.classList.remove('show');
                    el.remove();
                    if (!container.querySelector('.toast')) container.remove();
                }
            }

            toasts.forEach(function(el) {
                var autohide = el.getAttribute('data-autohide') !== 'false';
                var delay = parseInt(el.getAttribute('data-delay') || '5000', 10);

                if (window.bootstrap && window.bootstrap.Toast) {
                    var instance = window.bootstrap.Toast.getOrCreateInstance(el, {
                        autohide: autohide,
                        delay: delay
                    });
                    instance.show();
                } else {
                    // Bootstrap JS belum termuat (CDN gagal): tetap tampilkan toast.
                    el.classList.add('show');
                    if (autohide && delay > 0) {
                        setTimeout(function() {
                            dismiss(el);
                        }, delay);
                    }
                }

                // Escape menutup toast saat fokus berada di dalamnya.
                el.addEventListener('keydown', function(event) {
                    if (event.key === 'Escape') dismiss(el);
                });

                el.querySelectorAll('[data-toast-dismiss]').forEach(function(btn) {
                    btn.addEventListener('click', function() {
                        dismiss(el);
                    });
                });
            });
        }

        // Skrip ini dirender sebelum bundle Bootstrap di akhir body, jadi tunggu
        // DOM selesai (semua script parser-blocking sudah jalan) sebelum init.
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initToasts);
        } else {
            initToasts();
        }
    })();
</script>
@endonce