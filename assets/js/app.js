document.addEventListener('DOMContentLoaded', () => {
    const alerts = document.querySelectorAll('.auto-dismiss');
    alerts.forEach(alert => {
        setTimeout(() => {
            const bootstrapAlert = bootstrap.Alert.getOrCreateInstance(alert);
            bootstrapAlert.close();
        }, Number(alert.dataset.timeout || 4000));
    });

    const backToTop = document.querySelector('[data-action="back-to-top"]');
    if (backToTop) {
        window.addEventListener('scroll', () => {
            backToTop.classList.toggle('show', window.scrollY > 300);
        });
        backToTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
    }

    initCheckoutSummary();
    initPasswordToggles();
    initEmailJs();
    initCategoryNav();
});

function initCategoryNav() {
    const categoryMenu = document.querySelector('.navbar-categories-menu');
    if (!categoryMenu || !window.matchMedia('(min-width: 1200px)').matches) {
        return;
    }

    const mainToggle = categoryMenu.querySelector('.dropdown-toggle');
    const mainMenu = categoryMenu.querySelector('.navbar-categories-dropdown');
    let closeTimer;

    const openMenu = (menu) => {
        if (!menu) {
            return;
        }

        menu.classList.add('show');
        menu.previousElementSibling?.setAttribute('aria-expanded', 'true');
    };

    const closeMenu = (menu) => {
        if (!menu) {
            return;
        }

        menu.classList.remove('show');
        menu.previousElementSibling?.setAttribute('aria-expanded', 'false');
    };

    const scheduleClose = () => {
        clearTimeout(closeTimer);
        closeTimer = window.setTimeout(() => {
            categoryMenu.querySelectorAll('.dropdown-menu.show').forEach(closeMenu);
        }, 180);
    };

    categoryMenu.addEventListener('mouseenter', () => {
        clearTimeout(closeTimer);
        openMenu(mainMenu);
        mainToggle?.setAttribute('aria-expanded', 'true');
    });

    categoryMenu.addEventListener('mouseleave', scheduleClose);

    categoryMenu.querySelectorAll('.navbar-category-group').forEach(group => {
        const submenu = group.querySelector('.navbar-subcategory-dropdown');
        const toggle = group.querySelector('.dropdown-toggle');

        group.addEventListener('mouseenter', () => {
            clearTimeout(closeTimer);
            openMenu(submenu);
            toggle?.setAttribute('aria-expanded', 'true');
        });

        group.addEventListener('mouseleave', scheduleClose);
    });
}

function initPasswordToggles() {
    document.querySelectorAll('[data-password-toggle]').forEach(button => {
        const targetId = button.getAttribute('data-password-toggle');
        const input = targetId ? document.getElementById(targetId) : null;

        if (!input) {
            return;
        }

        button.addEventListener('click', () => {
            const shouldShow = input.type === 'password';
            input.type = shouldShow ? 'text' : 'password';
            button.textContent = shouldShow ? 'Hide' : 'Show';
            button.setAttribute('aria-label', shouldShow ? 'Hide password' : 'Show password');
            button.setAttribute('aria-pressed', shouldShow ? 'true' : 'false');
        });
    });
}

function initCheckoutSummary() {
    const shippingInputs = document.querySelectorAll('input[name="shipping_method"][data-fee]');
    const shippingTargets = document.querySelectorAll('[data-checkout-shipping]');
    const grandTotalTargets = document.querySelectorAll('[data-checkout-grand-total]');
    const shippingLabelTargets = document.querySelectorAll('[data-checkout-shipping-label]');
    const deliveryDateTargets = document.querySelectorAll('[data-checkout-delivery-date]');
    const subtotalElement = document.querySelector('[data-checkout-subtotal]');

    if (!shippingInputs.length || !subtotalElement) {
        return;
    }

    const subtotal = Number(subtotalElement.dataset.checkoutSubtotal || 0);
    const formatter = new Intl.NumberFormat('en-IN', {
        style: 'currency',
        currency: 'INR',
    });

    const updateSummary = () => {
        const selected = document.querySelector('input[name="shipping_method"][data-fee]:checked');
        if (!selected) {
            return;
        }

        const fee = Number(selected.dataset.fee || 0);
        const label = selected.closest('.checkout-option')?.querySelector('strong')?.textContent?.trim() || 'Shipping';
        const total = subtotal + fee;
        const deliveryDate = new Date();
        deliveryDate.setDate(deliveryDate.getDate() + Number(selected.dataset.deliveryDays || 0));
        const deliveryDateLabel = deliveryDate.toLocaleDateString('en-IN', {
            day: '2-digit',
            month: 'short',
            year: 'numeric',
        });

        shippingTargets.forEach(target => {
            target.textContent = fee > 0 ? formatter.format(fee) : 'Free';
        });
        grandTotalTargets.forEach(target => {
            target.textContent = formatter.format(total);
        });
        shippingLabelTargets.forEach(target => {
            target.textContent = `(${label})`;
        });
        deliveryDateTargets.forEach(target => {
            target.textContent = deliveryDateLabel;
        });
    };

    shippingInputs.forEach(input => input.addEventListener('change', updateSummary));
    updateSummary();
}

function initEmailJs() {
    const config = window.emailJsConfig || {};
    const { publicKey, templates = {} } = config;
    if (!window.emailjs || !publicKey) {
        return;
    }

    try {
        emailjs.init(publicKey);
    } catch (error) {
        console.error('EmailJS initialization failed', error);
        return;
    }

    document.querySelectorAll('[data-emailjs-form]').forEach(form => {
        const templateKey = form.getAttribute('data-emailjs-form');
        const templateConfig = templates[templateKey];

        if (!templateConfig || !templateConfig.serviceId || !templateConfig.templateId) {
            return;
        }

        form.addEventListener('submit', event => handleEmailJsSubmit(event, form, templateConfig));
    });
}

function handleEmailJsSubmit(event, form, templateConfig) {
    if (form.dataset.emailjsSending === 'true' || form.dataset.emailjsSent === 'true') {
        return;
    }

    event.preventDefault();

    const statusAlert = form.parentElement?.querySelector('[data-emailjs-status]') || form.querySelector('[data-emailjs-status]');
    const showStatus = (message, type = 'info') => {
        if (!statusAlert) {
            return;
        }
        statusAlert.classList.remove('d-none', 'alert-info', 'alert-danger', 'alert-success');
        statusAlert.classList.add(`alert-${type}`);
        statusAlert.textContent = message;
    };

    showStatus?.('Sending message…', 'info');
    form.dataset.emailjsSending = 'true';

    const formData = new FormData(form);
    const templateParams = {};

    formData.forEach((value, key) => {
        if (key.toLowerCase().includes('password') || key.toLowerCase().includes('confirm')) {
            return;
        }

        if (Object.prototype.hasOwnProperty.call(templateParams, key)) {
            const existing = templateParams[key];
            templateParams[key] = Array.isArray(existing) ? [...existing, value] : [existing, value];
        } else {
            templateParams[key] = value;
        }
    });

    Object.keys(templateParams).forEach(key => {
        if (Array.isArray(templateParams[key])) {
            templateParams[key] = templateParams[key].join(', ');
        }
    });

    templateParams.source_page = window.location.href;

    emailjs
        .send(templateConfig.serviceId, templateConfig.templateId, templateParams)
        .then(() => {
            form.dataset.emailjsSent = 'true';
            showStatus?.('Email sent successfully. Completing submission…', 'success');
            setTimeout(() => form.submit(), 400);
        })
        .catch(error => {
            console.error('EmailJS send failed', error);
            showStatus?.('Unable to send email via EmailJS. Submitting normally…', 'danger');
            setTimeout(() => form.submit(), 400);
        })
        .finally(() => {
            form.dataset.emailjsSending = 'false';
        });
}
