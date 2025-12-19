document.addEventListener('DOMContentLoaded', function () {
    initFeedbackForm();
});

function initFeedbackForm() {
    const form = document.getElementById('feedback-form');
    if (!form) return;

    const submitBtn = document.getElementById('submit-btn');
    const formContainer = document.getElementById('form-container');
    const successContainer = document.getElementById('success-container');

    form.addEventListener('submit', async function (e) {
        e.preventDefault();
        clearErrors();

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Отправка...';

        const formData = new FormData(form);

        try {
            const response = await fetch('/api/tickets', {
                method: 'POST',
                body: formData,
                headers: { 'Accept': 'application/json' }
            });

            const data = await response.json();

            if (response.ok) {
                formContainer.classList.add('hidden');
                successContainer.classList.remove('hidden');
            } else {
                handleErrors(data);
            }
        } catch (error) {
            alert('Ошибка сети. Проверьте подключение и попробуйте снова.');
        } finally {
            submitBtn.disabled = false;
            submitBtn.textContent = 'Отправить';
        }
    });
}

function handleErrors(data) {
    if (data.errors) {
        Object.keys(data.errors).forEach(field => {
            const errorEl = document.querySelector(`[data-field="${field}"]`);
            if (errorEl) {
                errorEl.textContent = data.errors[field][0];
                errorEl.classList.remove('hidden');
            }
        });
    } else {
        alert(data.message || 'Произошла ошибка. Попробуйте снова.');
    }
}

function clearErrors() {
    document.querySelectorAll('.field-error').forEach(el => {
        el.textContent = '';
        el.classList.add('hidden');
    });
}

function resetForm() {
    const form = document.getElementById('feedback-form');
    const formContainer = document.getElementById('form-container');
    const successContainer = document.getElementById('success-container');

    if (form) {
        form.reset();
        formContainer.classList.remove('hidden');
        successContainer.classList.add('hidden');
    }
}
