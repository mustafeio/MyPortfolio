{{-- Runs before the page is drawn, so a visitor who chose light mode never sees a dark flash --}}
<script>
    (function () {
        const root = document.documentElement;

        try {
            if (localStorage.getItem('theme') === 'light') root.dataset.theme = 'light';
        } catch (e) {}

        function label() {
            const text = root.dataset.theme === 'light' ? 'Switch to dark mode' : 'Switch to light mode';
            document.querySelectorAll('[data-theme-toggle]').forEach(function (button) {
                button.setAttribute('aria-label', text);
                button.title = text;
            });
        }

        document.addEventListener('DOMContentLoaded', label);
        document.addEventListener('click', function (event) {
            if (!event.target.closest('[data-theme-toggle]')) return;

            root.dataset.theme = root.dataset.theme === 'light' ? 'dark' : 'light';
            try { localStorage.setItem('theme', root.dataset.theme); } catch (e) {}
            label();
        });
    })();
</script>
