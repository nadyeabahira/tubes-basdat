<script>
    const btnHamburger   = document.getElementById('btnHamburger');
    const btnCloseDrawer = document.getElementById('btnCloseDrawer');
    const sidebarDrawer  = document.getElementById('sidebarDrawer');
    const sidebarOverlay = document.getElementById('sidebarOverlay');

    function toggleDrawer(open) {
        if (open) {
            sidebarDrawer.classList.add('open');
            sidebarOverlay.classList.add('active');
        } else {
            sidebarDrawer.classList.remove('open');
            sidebarOverlay.classList.remove('active');
        }
    }

    btnHamburger.addEventListener('click', () => toggleDrawer(true));
    btnCloseDrawer.addEventListener('click', () => toggleDrawer(false));
    sidebarOverlay.addEventListener('click', () => toggleDrawer(false));
</script>
</body>
</html>