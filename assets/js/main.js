// JavaScript principal pour l'application d'infirmerie

document.addEventListener('DOMContentLoaded', function() {
    // Confirmation avant suppression
    const deleteLinks = document.querySelectorAll('a[href*="supprimer"]');
    deleteLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            if (!confirm('Êtes-vous sûr de vouloir supprimer cet élément?')) {
                e.preventDefault();
            }
        });
    });

    // Validation des formulaires
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const required = form.querySelectorAll('[required]');
            let valid = true;
            
            required.forEach(field => {
                if (!field.value.trim()) {
                    valid = false;
                    field.classList.add('is-invalid');
                } else {
                    field.classList.remove('is-invalid');
                }
            });
            
            if (!valid) {
                e.preventDefault();
                alert('Veuillez remplir tous les champs obligatoires');
            }
        });
    });

    // Auto-hide des alertes
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });

    // Gestion desチェックボックス des médicaments
    const medCheckboxes = document.querySelectorAll('.medicament-checkbox');
    medCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const row = this.closest('tr');
            const quantiteInput = row.querySelector('.quantite-input');
            if (quantiteInput) {
                quantiteInput.disabled = !this.checked;
                if (!this.checked) {
                    quantiteInput.value = 1;
                }
            }
        });
    });
});
