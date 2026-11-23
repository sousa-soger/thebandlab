const checkout = document.querySelector('[data-checkout]');

document.addEventListener('click', (event) => {
    const link = event.target.closest('[data-join-lab]');
    if (!link || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;

    const select = document.querySelector('#join [data-preferred-lab]');
    if (!select) return;

    const option = Array.from(select.options).find((entry) => entry.dataset.labCode === link.dataset.joinLab);
    if (!option || select.value === option.value) return;

    select.value = option.value;
    select.dispatchEvent(new Event('change', { bubbles: true }));
});

for (const control of document.querySelectorAll('[data-quantity]')) {
    const input = control.querySelector('input');
    for (const button of control.querySelectorAll('[data-quantity-step]')) {
        button.addEventListener('click', () => {
            if (button.dataset.quantityStep === 'up') {
                input.stepUp();
            } else {
                input.stepDown();
            }
        });
    }
}

checkout?.addEventListener('change', (event) => {
    if (event.target.name !== 'delivery') return;

    const fee = event.target.value === 'delivery' ? 1000 : 0;
    checkout.querySelector('[data-delivery]').textContent = fee ? 'RM10.00' : 'Free';
    const total = (Number(checkout.dataset.subtotal) + fee) / 100;
    checkout.querySelector('[data-total]').textContent = 'RM' + total.toFixed(2);
});

const alerts = document.querySelector('[data-alerts]');
alerts?.addEventListener('click', (event) => {
    const button = event.target.closest('[data-alert-channel]');
    if (!button) return;

    for (const option of alerts.querySelectorAll('[data-alert-channel]')) {
        option.setAttribute('aria-pressed', String(option === button));
    }
    for (const panel of alerts.querySelectorAll('[data-alert-panel]')) {
        panel.hidden = panel.dataset.alertPanel !== button.dataset.alertChannel;
    }
});

const whatsappAlerts = document.querySelector('[data-whatsapp-alert-form]');
whatsappAlerts?.addEventListener('submit', () => {
    const phone = whatsappAlerts.querySelector('[data-whatsapp-number]').value.trim();
    const message = whatsappAlerts.elements.namedItem('text');
    const request = "I'd like to receive The Band Lab concert alerts.";
    message.value = phone ? request + ' My WhatsApp number is ' + phone + '.' : request;
});

for (const button of document.querySelectorAll('[data-filter]')) {
    button.addEventListener('click', () => {
        const { filter, filterKind } = button.dataset;
        const prefix = filterKind === 'product' ? 'Product/' : 'Concert/';
        for (const option of document.querySelectorAll(`[data-filter-kind="${filterKind}"]`)) {
            option.setAttribute('aria-pressed', String(option === button));
        }
        for (const card of document.querySelectorAll(`[data-section^="${prefix}"]`)) {
            const matches = filterKind === 'concert' ? card.dataset.category === filter : card.textContent.includes(filter);
            card.hidden = filter !== 'All' && !matches;
        }
    });
}

const policyLinks = document.querySelectorAll('[data-policy]');
const policyPanels = document.querySelectorAll('[data-policy-panel]');
function selectPolicy() {
    const hash = window.location.hash.slice(1);
    const selected = Array.from(policyPanels).some((panel) => panel.id === hash) ? hash : 'terms';
    for (const link of policyLinks) {
        link.setAttribute('aria-current', String(link.dataset.policy === selected));
    }
    for (const panel of policyPanels) {
        panel.hidden = panel.id !== selected;
    }
}

if (policyPanels.length) {
    selectPolicy();
    window.addEventListener('hashchange', selectPolicy);
}
