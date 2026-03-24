/**
 * Dynamic Column Visibility System - v27 (Debugging)
 * Fixed: Button missing / Click not opening modal
 */

$(function () {
    console.group("Column Visibility v27 Debug Mode");

    const toggleBtn = $('#columnConfigToggleBtn');
    const modal = $('#columnConfigModal');
    const columnList = $('#column-list');

    if (toggleBtn.length) {
        console.log("Toggle button found in DOM.");
        toggleBtn.removeClass('d-none');
        console.log("d-none removed from toggle button.");
    } else {
        console.error("Toggle button NOT found in DOM! Check column_config_modal.blade.php");
    }

    function getContext(node) {
        if (!$.fn.DataTable) return null;
        if ($.fn.DataTable.isDataTable(node)) return node.DataTable().context[0];
        const all = $.fn.dataTable.settings;
        return all.find(s => s.nTable === node[0] || (s.nTableWrapper && $.contains(s.nTableWrapper, node[0]))) || null;
    }

    function getStorageKey(table) {
        const url = window.location.pathname.replace(/\//g, '_');
        const id = table.attr('id') || 'no-id';
        const headers = table.find('thead tr:first th').slice(0, 5).map(function () { return $(this).text().trim(); }).get().join('');
        return 'col_v27_' + url + '_' + id + '_' + btoa(unescape(encodeURIComponent(headers))).substring(0, 8);
    }

    function applyVisibility(settings, colIdx, show) {
        if (!settings) return;
        const display = show ? '' : 'none';
        const api = new $.fn.DataTable.Api(settings);
        const col = api.column(colIdx);

        col.visible(show, false);
        $(col.header()).css('display', display);
        $(col.nodes()).css('display', display);
        api.columns.adjust();
    }

    function loadAndApply(tableNode) {
        const table = $(tableNode);
        const key = getStorageKey(table);
        const saved = localStorage.getItem(key);
        if (!saved) return;
        try {
            const hidden = JSON.parse(saved);
            const settings = getContext(table);
            if (settings) {
                hidden.forEach(num => { applyVisibility(settings, parseInt(num) - 1, false); });
            }
        } catch (e) { }
    }

    // --- EVENTS ---

    $(document).on('init.dt', function (e, settings) {
        console.log("init.dt detected for table: " + $(settings.nTable).attr('id'));
        loadAndApply($(settings.nTable));
    });

    $(document).on('draw.dt', function (e, settings) {
        loadAndApply($(settings.nTable));
    });

    toggleBtn.on('click', function () {
        console.log("Toggle button clicked.");
        const table = $('.datatables-basic, .admin-table, table.table').filter(':visible').first();
        console.log("Active table found:", table.length ? (table.attr('id') || 'unnamed-table') : "NONE");

        if (!table.length) {
            console.warn("No table found to configure. Check selectors.");
            return;
        }

        window.activeConfigTable = table;
        window.activeStorageKey = getStorageKey(table);
        columnList.empty();

        const settings = getContext(table);
        console.log("DataTable context for active table:", settings ? "FOUND" : "NOT FOUND");

        if (settings && settings.aoColumns) {
            console.log("Populating " + settings.aoColumns.length + " columns...");
            settings.aoColumns.forEach((col, idx) => {
                const header = $(col.nTh);
                let name = header.text().trim() || col.sTitle || 'Column ' + (idx + 1);
                if (!name || name === "[object Object]") {
                    if (header.find('input[type="checkbox"]').length) name = 'Selection';
                    else if (idx === 0) name = 'Index';
                    else name = 'Column ' + (idx + 1);
                }
                const isVisible = $(col.nTh).css('display') !== 'none';
                addToggleItem(idx + 1, name, isVisible);
            });
            modal.modal('show');
            console.log("Modal show command sent.");
        } else {
            console.warn("Could not find DataTables columns for this table. Falling back to plain headers.");
            table.find('thead tr:first th').each(function (idx) {
                const isVisible = $(this).css('display') !== 'none';
                addToggleItem(idx + 1, $(this).text().trim() || 'Col ' + (idx + 1), isVisible);
            });
            modal.modal('show');
        }
    });

    function addToggleItem(idx, name, checked) {
        columnList.append(`
            <div class="column-item list-group-item border-0 px-3 py-2">
                <div class="form-check m-0">
                    <input class="form-check-input col-toggle-check" type="checkbox" id="col-check-${idx}" data-index="${idx}" ${checked ? 'checked' : ''}>
                    <label class="form-check-label w-100 ps-2" for="col-check-${idx}">${name}</label>
                </div>
            </div>
        `);
    }

    $(document).on('change', '.col-toggle-check', function () {
        const table = window.activeConfigTable;
        if (!table) return;
        const idx = parseInt($(this).data('index')) - 1;
        const show = $(this).is(':checked');
        const settings = getContext(table);
        if (settings) {
            applyVisibility(settings, idx, show);
        } else {
            table.find(`th:nth-child(${idx + 1}), td:nth-child(${idx + 1})`).css('display', show ? '' : 'none');
        }
        const hidden = [];
        $('.col-toggle-check:not(:checked)').each(function () { hidden.push($(this).data('index')); });
        localStorage.setItem(window.activeStorageKey, JSON.stringify(hidden));
        window.dispatchEvent(new Event('resize'));
    });

    setTimeout(() => {
        console.log("Page load fallback triggering...");
        $('.datatables-basic, .admin-table, table.table').each(function () {
            loadAndApply($(this));
        });
    }, 1500);

    console.groupEnd();
});
