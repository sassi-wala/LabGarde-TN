document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    if (form) {
        form.addEventListener('submit', function(e) {
            const email = document.querySelector('input[name="email"]').value.trim();
            const pwd = document.querySelector('input[name="mdp"]').value.trim();
            if (!email || !pwd) {
                e.preventDefault();
                alert('Tous les champs sont requis.');
            }
        });
    }
});