(function () {
    const areaSelector = '[data-komersil-area]';
    const areaGroups = {
        'luas-fasos': 'total_luas_fasos',
        'luas-fasum': 'total_luas_fasum',
        'luas-psu': 'total_luas_psu',
    };

    function normalizeArea(input) {
        const value = input.value.trim().replace(',', '.');
        const parts = /^(\d*)(?:\.(\d*))?$/.exec(value);
        if (!parts || (!parts[1] && !parts[2])) {
            input.value = value;
            return;
        }
        const whole = parts[1].replace(/^0+(?=\d)/, '') || '0';
        const fraction = (parts[2] || '').replace(/0+$/, '');
        input.value = fraction ? whole + '.' + fraction : whole;
    }

    function updateTotals(form) {
        Object.entries(areaGroups).forEach(function ([className, totalId]) {
            const total = form.elements.namedItem(totalId);
            if (!total) return;

            let hundredths = 0;
            form.querySelectorAll('.' + className).forEach(function (input) {
                const value = Number(input.value);
                if (input.validity.valid && Number.isFinite(value)) {
                    hundredths += Math.round(value * 100);
                }
            });
            total.value = hundredths / 100;
        });
    }

    function prepare(form) {
        const inputs = Array.from(form.querySelectorAll(areaSelector));
        inputs.forEach(normalizeArea);
        updateTotals(form);
        return inputs.every(input => input.reportValidity());
    }

    document.addEventListener('DOMContentLoaded', function () {
        const inputs = Array.from(document.querySelectorAll(areaSelector));
        inputs.forEach(function (input) {
            input.pattern = input.id === 'idLuasLahan'
                ? '(?:[0-9]+(?:\\.[0-9]+)?|\\.[0-9]+)'
                : '(?:[0-9]{1,10}(?:\\.[0-9]{1,2})?|\\.[0-9]{1,2})';
            normalizeArea(input);

            input.addEventListener('input', function () {
                if (!input.value.includes(',')) return;
                const { selectionStart, selectionEnd } = input;
                input.value = input.value.replace(',', '.');
                input.setSelectionRange(selectionStart, selectionEnd);
            });
            input.addEventListener('blur', function () {
                normalizeArea(input);
                updateTotals(input.form);
            });
        });

        new Set(inputs.map(input => input.form)).forEach(function (form) {
            updateTotals(form);
            form.addEventListener('input', function (event) {
                if (event.target.matches(areaSelector)) updateTotals(form);
            });
        });
    });

    window.PerkimCommercialArea = { prepare };
})();
