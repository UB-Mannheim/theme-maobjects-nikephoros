/* Loaded with defer by the configuration form, after its fields are parsed. */
(function () {
    'use strict';

    const script = document.currentScript;
    const form = script.closest('form');
    if (!document.body.classList.contains('theme-configuration') || !form ||
        form.classList.contains('maobjects-configuration')) {
        return;
    }

    function element(tag, className, text) {
        const node = document.createElement(tag);
        node.className = className;
        node.textContent = text || '';
        return node;
    }

    const sections = Array.from(form.querySelectorAll('fieldset'))
        .filter(fieldset => !fieldset.parentElement.closest('fieldset') &&
            fieldset.querySelector(':scope > legend'))
        .map((fieldset, index) => {
            const legend = fieldset.querySelector(':scope > legend');
            const section = element('details', 'maobjects-config-section');
            fieldset.before(section);
            section.append(element('summary', '', legend.textContent), fieldset);
            // Keep the fieldset's accessible name without a duplicate visible heading.
            legend.classList.add('sr-only');
            section.open = index === 0 || !!fieldset.querySelector('.error li, .errors li, [aria-invalid="true"]');
            return section;
        });
    if (!sections.length) {
        return;
    }

    const stylesheet = document.createElement('link');
    stylesheet.rel = 'stylesheet';
    stylesheet.href = new URL('../css/theme-configuration.css', script.src).href;
    document.head.append(stylesheet);
    form.classList.add('maobjects-configuration');

    const controls = element('div', 'maobjects-config-controls');
    ['maobjects_configuration_expand', 'maobjects_configuration_collapse'].forEach((id, index) => {
        const button = form.querySelector('#' + id);
        button.style.removeProperty('display');
        button.addEventListener('click', () => {
            sections.forEach(section => { section.open = index === 0; });
        });
        controls.append(button);
    });
    sections[0].before(controls);

    function revealField(field) {
        const section = field && field.closest('.maobjects-config-section');
        if (section) {
            section.open = true;
        }
    }

    // Reveal closed sections before native validation tries to focus a field.
    form.addEventListener('invalid', event => revealField(event.target), true);
    function revealAnchor() {
        try {
            revealField(document.getElementById(decodeURIComponent(location.hash.slice(1))));
        } catch (error) {
            // Ignore malformed URL fragments.
        }
    }
    window.addEventListener('hashchange', revealAnchor);
    revealAnchor();
}());
