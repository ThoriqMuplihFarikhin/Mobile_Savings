<script>
    try {
        if (localStorage.getItem('td-text-size') === 'big') {
            document.documentElement.classList.add('big');
        }
    } catch (e) {}

    window.toggleUkuranTeks = function () {
        try {
            const el = document.documentElement;
            const aktif = el.classList.toggle('big');
            localStorage.setItem('td-text-size', aktif ? 'big' : '');
            window.dispatchEvent(new CustomEvent('td-text-size-changed', { detail: { big: aktif } }));
        } catch (e) {}
    };
</script>
