{{-- Script ringan interaksi dropdown header (tanpa JS Dashcode) --}}
<script>
    document.addEventListener('click', function (e) {
        ['notif-panel', 'profile-panel'].forEach(function (id) {
            var panel = document.getElementById(id);
            if (panel && !panel.parentElement.contains(e.target)) {
                panel.classList.add('hidden');
            }
        });
    });
</script>

@stack('scripts')
