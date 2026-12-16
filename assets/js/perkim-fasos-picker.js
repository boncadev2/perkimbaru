(function () {
    function isUnitCount(input) {
        return input.type === 'number' && !input.matches('.luas-fasos, [data-picker-area]');
    }

    function hasFacilityData(row) {
        return Array.from(row.querySelectorAll('input')).some(function (input) {
            if (isUnitCount(input)) {
                return Number(input.value) !== 0;
            }
            return input.value.trim() !== '';
        });
    }

    function setupFacilityGroup(group, canAdd) {
        const rows = group.querySelectorAll('.ff-row');
        rows.forEach(function (row) {
            row.hidden = !hasFacilityData(row);
        });
        if (!canAdd) return;

        const header = group.querySelector('.ff-head');
        const title = header.querySelector('h6').textContent.trim();
        const menu = document.createElement('div');
        menu.className = 'ff-fasos-options';
        menu.id = 'fasos-pilih-' + rows[0].querySelector('input').id;
        menu.setAttribute('role', 'group');
        menu.setAttribute('aria-label', 'Pilihan ' + title);
        menu.hidden = true;
        header.after(menu);

        const add = document.createElement('button');
        add.type = 'button';
        add.className = 'ff-fasos-add';
        add.textContent = '+';
        add.setAttribute('aria-label', 'Tambah ' + title);
        add.setAttribute('aria-controls', menu.id);
        add.setAttribute('aria-expanded', 'false');
        header.append(add);

        function setMenuOpen(open) {
            menu.hidden = !open;
            add.setAttribute('aria-expanded', String(open));
        }

        add.addEventListener('click', function () {
            setMenuOpen(menu.hidden);
        });
        group.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && !menu.hidden) {
                setMenuOpen(false);
                add.focus();
                event.preventDefault();
            }
        });

        rows.forEach(function (row) {
            const label = row.firstElementChild.textContent.trim();
            const option = document.createElement('button');
            option.type = 'button';
            option.className = 'btn btn-outline-secondary btn-sm';
            option.textContent = label;
            option.hidden = !row.hidden;
            option.addEventListener('click', function () {
                row.hidden = false;
                option.hidden = true;
                setMenuOpen(false);
                add.hidden = !menu.querySelector('button:not([hidden])');
                row.querySelector('input').focus();
            });
            menu.append(option);

            const remove = document.createElement('button');
            remove.type = 'button';
            remove.className = 'ff-fasos-remove';
            remove.textContent = '−';
            remove.setAttribute('aria-label', 'Hapus ' + label);
            remove.addEventListener('click', function () {
                row.querySelectorAll('input').forEach(function (input) {
                    input.value = isUnitCount(input) ? '0' : '';
                });
                row.hidden = true;
                option.hidden = false;
                setMenuOpen(false);
                add.hidden = false;
                const area = row.querySelector('.luas-fasos, [data-picker-area]');
                if (area) area.dispatchEvent(new Event('input', { bubbles: true }));
                add.focus();
            });
            row.append(remove);
        });
        add.hidden = !menu.querySelector('button:not([hidden])');
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('[data-fasos-picker]').forEach(function (layout) {
            const canAdd = layout.dataset.fasosPicker === 'edit';
            layout.querySelectorAll('.ff-group').forEach(function (group) {
                setupFacilityGroup(group, canAdd);
            });
        });
    });
})();
