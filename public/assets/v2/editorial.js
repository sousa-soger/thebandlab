const checkout = document.querySelector('[data-checkout]');

const menuToggle = document.querySelector('[data-menu-toggle]');
const siteNav = document.getElementById('site-nav');
menuToggle?.addEventListener('click', () => {
    const open = siteNav?.classList.toggle('is-open');
    menuToggle.setAttribute('aria-expanded', String(Boolean(open)));
});

document.addEventListener('click', (event) => {
    const packageLink = event.target.closest('[data-book-package]');
    if (packageLink && !event.ctrlKey && !event.metaKey && !event.shiftKey && !event.altKey) {
        const select = document.querySelector('#enquiry [data-booking-package]');
        if (select) {
            select.value = packageLink.dataset.bookPackage || '';
            select.dispatchEvent(new Event('change', { bubbles: true }));
        }
    }

    const typeLink = event.target.closest('[data-application-type]');
    if (typeLink && !event.ctrlKey && !event.metaKey && !event.shiftKey && !event.altKey) {
        const radio = document.querySelector(`#join input[name="applicationType"][value="${typeLink.dataset.applicationType}"], #join input[type="radio"][value="${typeLink.dataset.applicationType}"]`);
        if (radio && !radio.checked) {
            radio.checked = true;
            radio.dispatchEvent(new Event('change', { bubbles: true }));
        }
    }

    const link = event.target.closest('[data-join-lab]');
    if (!link || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;

    const select = document.querySelector('#join [data-preferred-lab]');
    if (!select) return;

    const code = link.dataset.joinLab || '';
    const option = code ? Array.from(select.options).find((entry) => entry.dataset.labCode === code) : null;
    const nextValue = option ? option.value : '';
    if (select.value !== nextValue) {
        select.value = nextValue;
        select.dispatchEvent(new Event('change', { bubbles: true }));
    }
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

document.addEventListener('click', (event) => {
    const link = event.target.closest('a');
    if (!link) return;

    const track = link.dataset.track;
    const href = link.getAttribute('href') || '';

    if (track === 'buy_tickets' || href.includes('t2u.asia/e/50852')) {
        window.tblTrack?.('buy_tickets', { href });
    } else if (track === 'gift_a_seat' || href.includes('t2u.asia/e/52940')) {
        window.tblTrack?.('gift_a_seat', { href });
    } else if (href.includes('wa.me/')) {
        window.tblTrack?.('whatsapp_click', { href });
    }
});

whatsappAlerts?.addEventListener('submit', () => {
    window.tblTrack?.('whatsapp_click', { source: 'footer_alerts' });
});

window.addEventListener('tbl-form-submitted', (event) => {
    const form = event.detail?.form;
    if (form) {
        window.tblTrack?.('form_submit_' + form, { form });
    }
});
