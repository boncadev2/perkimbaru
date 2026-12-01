/**
 * Year Picker Calendar (Format Kalender Khusus Tahun Saja)
 * PERKIM Kampar - Ocu RahMan
 */
(function($) {
    'use strict';

    function renderYearGrid($dropdown, viewYear, $input) {
        var nowYear = new Date().getFullYear();
        var startDecade = Math.floor(viewYear / 10) * 10;
        var endDecade = startDecade + 9;

        $dropdown.find('.yearpicker-title').text(startDecade + ' - ' + endDecade);
        $dropdown.data('viewYear', viewYear);

        var selectedVal = parseInt($input.val(), 10) || 0;
        var $grid = $dropdown.find('.yearpicker-grid').empty();

        // Tampilkan 12 sel (3 baris x 4 kolom) dari startDecade - 1 sampai endDecade + 2
        for (var y = startDecade - 1; y <= endDecade + 2; y++) {
            var $cell = $('<div class="yearpicker-cell">' + y + '</div>');
            $cell.data('year', y);

            if (y < startDecade || y > endDecade) {
                $cell.addClass('out-of-range');
            }
            if (y === nowYear) {
                $cell.addClass('current-year');
            }
            if (y === selectedVal) {
                $cell.addClass('selected');
            }
            $grid.append($cell);
        }
    }

    // Event buka dropdown kalender tahun
    $(document).on('click', '.input-yearpicker, .btn-trigger-yearpicker', function(e) {
        e.stopPropagation();
        var $wrapper = $(this).closest('.input-group');
        var $input = $wrapper.find('.input-yearpicker');
        var $dropdown = $wrapper.find('.yearpicker-dropdown');

        if (!$dropdown.length) {
            $dropdown = $('<div class="yearpicker-dropdown shadow-lg">' +
                '<div class="yearpicker-header">' +
                    '<button type="button" class="btn-yp-nav btn-yp-prev" title="10 tahun sebelumnya"><i class="la la-chevron-left"></i></button>' +
                    '<span class="yearpicker-title font-weight-bold"></span>' +
                    '<button type="button" class="btn-yp-nav btn-yp-next" title="10 tahun berikutnya"><i class="la la-chevron-right"></i></button>' +
                '</div>' +
                '<div class="yearpicker-grid"></div>' +
                '<div class="yearpicker-footer">' +
                    '<button type="button" class="btn-yp-action btn-yp-today"><i class="la la-calendar-check-o mr-1"></i>Tahun Ini</button>' +
                    '<button type="button" class="btn-yp-action btn-yp-clear text-danger"><i class="la la-times mr-1"></i>Hapus</button>' +
                '</div>' +
            '</div>');
            $wrapper.append($dropdown);
        }

        var isVisible = $dropdown.is(':visible');
        $('.yearpicker-dropdown').hide();

        if (!isVisible) {
            var nowYear = new Date().getFullYear();
            var curVal = parseInt($input.val(), 10) || nowYear;
            renderYearGrid($dropdown, curVal, $input);
            $dropdown.fadeIn(120);
        }
    });

    // Navigasi dekade sebelumnya
    $(document).on('click', '.yearpicker-dropdown .btn-yp-prev', function(e) {
        e.stopPropagation();
        var $dropdown = $(this).closest('.yearpicker-dropdown');
        var $input = $dropdown.closest('.input-group').find('.input-yearpicker');
        var curViewYear = ($dropdown.data('viewYear') || new Date().getFullYear()) - 10;
        renderYearGrid($dropdown, curViewYear, $input);
    });

    // Navigasi dekade berikutnya
    $(document).on('click', '.yearpicker-dropdown .btn-yp-next', function(e) {
        e.stopPropagation();
        var $dropdown = $(this).closest('.yearpicker-dropdown');
        var $input = $dropdown.closest('.input-group').find('.input-yearpicker');
        var curViewYear = ($dropdown.data('viewYear') || new Date().getFullYear()) + 10;
        renderYearGrid($dropdown, curViewYear, $input);
    });

    // Pilih tahun pada sel grid
    $(document).on('click', '.yearpicker-dropdown .yearpicker-cell', function(e) {
        e.stopPropagation();
        var chosenYear = $(this).data('year');
        var $dropdown = $(this).closest('.yearpicker-dropdown');
        var $input = $dropdown.closest('.input-group').find('.input-yearpicker');

        $input.val(chosenYear).trigger('change').trigger('input');
        $dropdown.fadeOut(100);
    });

    // Tombol Pilih Tahun Ini
    $(document).on('click', '.yearpicker-dropdown .btn-yp-today', function(e) {
        e.stopPropagation();
        var $dropdown = $(this).closest('.yearpicker-dropdown');
        var $input = $dropdown.closest('.input-group').find('.input-yearpicker');
        var thisYear = new Date().getFullYear();

        $input.val(thisYear).trigger('change').trigger('input');
        $dropdown.fadeOut(100);
    });

    // Tombol Hapus / Kosongkan Tahun
    $(document).on('click', '.yearpicker-dropdown .btn-yp-clear', function(e) {
        e.stopPropagation();
        var $dropdown = $(this).closest('.yearpicker-dropdown');
        var $input = $dropdown.closest('.input-group').find('.input-yearpicker');

        $input.val('').trigger('change').trigger('input');
        $dropdown.fadeOut(100);
    });

    // Tutup jika klik di luar dropdown
    $(document).on('click', function(e) {
        if (!$(e.target).closest('.yearpicker-dropdown, .input-group:has(.input-yearpicker)').length) {
            $('.yearpicker-dropdown').fadeOut(100);
        }
    });

    // Tutup jika tombol ESC ditekan
    $(document).on('keydown', function(e) {
        if (e.key === 'Escape' || e.keyCode === 27) {
            $('.yearpicker-dropdown').fadeOut(100);
        }
    });

})(jQuery);
