import Alpine from '@alpinejs/csp';

function initRfqComposer() {
    const root = document.querySelector('[data-rfq-composer]');
    if (!root) {
        return;
    }

    const configScript = root.querySelector('[data-rfq-config]');
    if (!configScript) {
        return;
    }

    let config;
    try {
        config = JSON.parse(configScript.textContent || '{}');
    } catch {
        return;
    }

    const tabs = config.tabs || {};
    let activeTab = config.defaultTab && tabs[config.defaultTab]
        ? config.defaultTab
        : Object.keys(tabs)[0];

    if (!activeTab || !tabs[activeTab]) {
        return;
    }

    const tabButtons = root.querySelectorAll('[data-rfq-tab]');
    const noteEl = root.querySelector('[data-rfq-note]');
    const labelName = root.querySelector('[data-rfq-label="name"]');
    const labelLocation = root.querySelector('[data-rfq-label="location"]');
    const labelTopic = root.querySelector('[data-rfq-label="topic"]');
    const labelVolume = root.querySelector('[data-rfq-label="volume"]');
    const labelMessage = root.querySelector('[data-rfq-label="message"]');

    const inputName = root.querySelector('[data-rfq-input="name"]');
    const inputLocation = root.querySelector('[data-rfq-input="location"]');
    const inputTopic = root.querySelector('[data-rfq-input="topic"]');
    const inputVolume = root.querySelector('[data-rfq-input="volume"]');
    const inputMessage = root.querySelector('[data-rfq-input="message"]');

    const mailtoEl = root.querySelector('[data-rfq-mailto]');
    const whatsappEl = root.querySelector('[data-rfq-whatsapp]');
    const copyBtn = root.querySelector('[data-rfq-copy]');
    const copyDefault = root.querySelector('[data-rfq-copy-default]');
    const copyDone = root.querySelector('[data-rfq-copy-done]');
    const previewSubject = root.querySelector('[data-rfq-preview-subject]');
    const previewBody = root.querySelector('[data-rfq-preview-body]');

    let copyTimer = null;

    const activeClasses = ['border-seyra-navy', 'bg-seyra-navy', 'text-white', 'shadow-sm'];
    const inactiveClasses = ['border-slate-200', 'bg-white', 'text-slate-700', 'hover:border-slate-300', 'hover:bg-slate-50'];

    const buildMessage = () => {
        const current = tabs[activeTab];
        const labels = current.output_labels || ['Name', 'Location', 'Topic', 'Volume', 'Notes'];
        const topicValue = inputTopic ? inputTopic.value : '';
        const subject = (current.subject_prefix || '') + topicValue;
        const body = [
            `${labels[0]}: ${(inputName && inputName.value.trim()) || '-'}`,
            `${labels[1]}: ${(inputLocation && inputLocation.value.trim()) || '-'}`,
            `${labels[2]}: ${topicValue || '-'}`,
            `${labels[3]}: ${(inputVolume && inputVolume.value.trim()) || '-'}`,
            `${labels[4]}: ${(inputMessage && inputMessage.value.trim()) || '-'}`,
        ].join('\n');

        return { subject, body };
    };

    const updatePreview = () => {
        const { subject, body } = buildMessage();

        if (previewSubject) {
            previewSubject.textContent = subject;
        }
        if (previewBody) {
            previewBody.textContent = body;
        }
        if (mailtoEl) {
            mailtoEl.setAttribute(
                'href',
                `mailto:${config.email || 'export@ptseyra.com'}?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(body)}`
            );
        }
        if (whatsappEl && config.whatsappDigits) {
            whatsappEl.setAttribute(
                'href',
                `https://wa.me/${config.whatsappDigits}?text=${encodeURIComponent(`${subject}\n\n${body}`)}`
            );
        }
    };

    const renderTab = (resetInputs) => {
        const current = tabs[activeTab];

        tabButtons.forEach((btn) => {
            const isSelected = btn.getAttribute('data-rfq-tab') === activeTab;
            btn.setAttribute('aria-selected', isSelected ? 'true' : 'false');
            activeClasses.forEach((cls) => btn.classList.toggle(cls, isSelected));
            inactiveClasses.forEach((cls) => btn.classList.toggle(cls, !isSelected));

            const desc = btn.querySelector('[data-rfq-tab-desc]');
            if (desc) {
                desc.classList.toggle('text-slate-200', isSelected);
                desc.classList.toggle('text-slate-500', !isSelected);
            }
        });

        if (noteEl) noteEl.textContent = current.note || '';
        if (labelName) labelName.textContent = current.name_label || '';
        if (labelLocation) labelLocation.textContent = current.location_label || '';
        if (labelTopic) labelTopic.textContent = current.topic_label || '';
        if (labelVolume) labelVolume.textContent = current.volume_label || '';
        if (labelMessage) labelMessage.textContent = current.message_label || '';

        if (inputName) inputName.placeholder = current.name_placeholder || '';
        if (inputLocation) inputLocation.placeholder = current.location_placeholder || '';
        if (inputVolume) inputVolume.placeholder = current.volume_placeholder || '';
        if (inputMessage) inputMessage.placeholder = current.message_placeholder || '';

        if (resetInputs) {
            if (inputName) inputName.value = '';
            if (inputLocation) inputLocation.value = '';
            if (inputVolume) inputVolume.value = '';
            if (inputMessage) inputMessage.value = '';
        }

        if (inputTopic) {
            inputTopic.innerHTML = '';
            (current.topics || []).forEach((item) => {
                const option = document.createElement('option');
                option.value = item;
                option.textContent = item;
                inputTopic.appendChild(option);
            });
        }

        updatePreview();
    };

    tabButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const target = btn.getAttribute('data-rfq-tab');
            if (!target || target === activeTab || !tabs[target]) {
                return;
            }
            activeTab = target;
            renderTab(true);
        });
    });

    [inputName, inputLocation, inputTopic, inputVolume, inputMessage].forEach((field) => {
        if (!field) {
            return;
        }
        field.addEventListener('input', updatePreview);
        field.addEventListener('change', updatePreview);
    });

    if (copyBtn) {
        copyBtn.addEventListener('click', () => {
            const { subject, body } = buildMessage();
            const fullText = `${subject}\n\n${body}`;

            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(fullText).catch(() => {});
            }

            if (copyDefault && copyDone) {
                copyDefault.classList.add('hidden');
                copyDone.classList.remove('hidden');

                if (copyTimer) {
                    clearTimeout(copyTimer);
                }

                copyTimer = setTimeout(() => {
                    copyDone.classList.add('hidden');
                    copyDefault.classList.remove('hidden');
                }, 2000);
            }
        });
    }

    updatePreview();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initRfqComposer);
} else {
    initRfqComposer();
}

window.Alpine = Alpine;

Alpine.data('navbar', () => ({
    mobileMenuOpen: false,

    get mobileMenuClosed() {
        return !this.mobileMenuOpen;
    },

    get ariaExpanded() {
        return this.mobileMenuOpen ? 'true' : 'false';
    },

    toggle() {
        this.mobileMenuOpen = !this.mobileMenuOpen;
    },

    close() {
        this.mobileMenuOpen = false;
    },
}));

Alpine.start();
