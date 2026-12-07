const gesimaticStaticFormsFormSubmit = async (event) => {
    event.preventDefault();

    const form = event.currentTarget;
    if (!form.checkValidity()) {
        form.reportValidity();
        return;
    }

    const submitButton = form.querySelector('.gesimatic-form__button');
    if (submitButton.disabled) {
        return;
    }

    const config = JSON.parse(form.dataset.config);
    const notice = form.querySelector('[data-gesimatic="alert"]');
    const data = Object.fromEntries(new FormData(form).entries());

    submitButton.disabled = true;
    notice.classList.remove('display-none');
    notice.classList.add('gesimatic-alert-warning');
    notice.textContent = config.warningLabel;

    try {
        const response = await fetch(config.restUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-WP-Nonce': config.nonce
            },
            body: JSON.stringify(data)
        });

        const result = await response.json();

        if (response.ok && result?.success === true) {
            notice.textContent = config.successLabel;
            notice.classList.remove('gesimatic-alert-warning');
            form.reset();
        } else {
            const message = result?.message;
            notice.textContent = typeof message === 'string' && message.trim()
                ? message
                : config.errorLabel;
        }
    } catch (error) {
        notice.textContent = config.errorLabel;
    } finally {
        submitButton.disabled = false;
    }
};

window.addEventListener('load', () => {
    document.querySelectorAll('.wp-block-gesimatic-static-forms-user-register').forEach((form) => {
        form.addEventListener('submit', gesimaticStaticFormsFormSubmit);
    });
});
