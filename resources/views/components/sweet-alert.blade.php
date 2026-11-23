@if (session('success') || session('error') || session('info'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof window.showParkAlert !== 'function') return;

            @if (session('success'))
                window.showParkAlert({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: @json(session('success')),
                });
            @elseif (session('error'))
                window.showParkAlert({
                    icon: 'error',
                    title: 'Terjadi Kendala',
                    text: @json(session('error')),
                });
            @elseif (session('info'))
                window.showParkAlert({
                    icon: 'info',
                    title: 'Informasi',
                    text: @json(session('info')),
                });
            @endif
        });
    </script>
@endif
