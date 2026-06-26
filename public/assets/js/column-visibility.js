/**
 * Dynamic Column Visibility System - v34
 * Handles column show/hide visibility.
 * Reordering functionality removed as requested.
 */

$(function () {
    const toggleBtn = $('#columnConfigToggleBtn');
    const modal = $('#columnConfigModal');
    const columnList = $('#column-list');

    if (toggleBtn.length) {
        toggleBtn.removeClass('d-none');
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
        return 'col_config_v34_' + url + '_' + id;
    }

    function getColumnIdentifier(col, idx) {
        let id = col.sName || (typeof col.data === 'string' ? col.data : null);
        if (!id || id === 'null') {
            id = 'col_' + idx;
        }
        return id.toString();
    }

    function saveState(table) {
        const settings = getContext(table);
        if (!settings) return;

        const key = getStorageKey(table);
        const hidden = [];

        $('#column-list .col-toggle-check').each(function() {
            const colId = $(this).data('column-id').toString();
            if (!$(this).is(':checked')) {
                hidden.push(colId);
            }
        });

        localStorage.setItem(key, JSON.stringify({
            hidden: hidden,
            ts: Date.now()
        }));
    }

    /**
     * Apply column visibility to a DataTable
     */
    function applyColumnConfig(table, config) {
        const settings = getContext(table);
        if (!settings) return;

        const api = table.DataTable();

        // Apply visibility first (using original indices)
        if (config.hidden) {
            settings.aoColumns.forEach((col, idx) => {
                const id = getColumnIdentifier(col, idx);
                const shouldBeVisible = !config.hidden.includes(id);
                const columnApi = api.column(idx);
                if (columnApi && typeof columnApi.visible === 'function') {
                    if (columnApi.visible() !== shouldBeVisible) {
                        columnApi.visible(shouldBeVisible, false);
                    }
                }
            });
        }

        api.columns.adjust();
    }

    function loadState(tableNode) {
        const table = $(tableNode);
        const settings = getContext(table);
        if (!settings) return;

        const key = getStorageKey(table);
        const saved = localStorage.getItem(key);
        if (!saved) return;

        try {
            const config = JSON.parse(saved);
            applyColumnConfig(table, config);
        } catch (e) {
            console.error("Column config load error:", e);
        }
    }

    // --- DataTables Hooks ---

    $(document).on('init.dt', function (e, settings) {
        setTimeout(() => loadState($(settings.nTable)), 300);
    });

    // --- Modal ---

    toggleBtn.on('click', function () {
        const table = $('.datatables-basic, .admin-table, table.table').filter(':visible').first();
        if (!table.length) return;

        window.activeConfigTable = table;
        columnList.empty();

        const settings = getContext(table);
        if (settings && settings.aoColumns) {
            const api = new $.fn.DataTable.Api(settings);
            settings.aoColumns.forEach((col, idx) => {
                const header = $(col.nTh);
                let label = header.text().trim() || col.sTitle || 'Column ' + (idx + 1);
                const id = getColumnIdentifier(col, idx);

                if (!label || label === "[object Object]" || label === "") {
                    if (header.find('input[type="checkbox"]').length) label = 'Selection';
                    else if (idx === 0) label = 'Index';
                    else label = 'Col ' + (idx + 1);
                }

                const isVisible = api.column(idx).visible();
                columnList.append(`
                    <div class="column-item list-group-item border-0 px-3 py-2 d-flex align-items-center">
                        <div class="form-check form-switch m-0 d-flex align-items-center justify-content-between flex-grow-1">
                            <label class="form-check-label cursor-pointer" for="col-check-${id}">${label}</label>
                            <input class="form-check-input col-toggle-check" type="checkbox" id="col-check-${id}" data-column-id="${id}" ${isVisible ? 'checked' : ''}>
                        </div>
                    </div>
                `);
            });

            modal.modal('show');
        }
    });

    $(document).on('change', '.col-toggle-check', function () {
        const table = window.activeConfigTable;
        if (table) {
            saveState(table);
            loadState(table);
        }
    });

    // Initial check for already initialized tables
    setTimeout(() => {
        $('.datatables-basic, .admin-table, table.table').each(function () {
            if ($.fn.DataTable.isDataTable(this)) {
                loadState(this);
            }
        });
    }, 1000);
});
