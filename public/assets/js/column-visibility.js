/**
 * Dynamic Column Visibility & Reordering System - v33
 * Uses SortableJS for drag-and-drop, DOM manipulation for column reordering.
 * No dependency on DataTables ColReorder plugin.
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
        return 'col_config_v33_' + url + '_' + id;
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
        const order = [];

        $('#column-list .col-toggle-check').each(function() {
            const colId = $(this).data('column-id').toString();
            order.push(colId);
            if (!$(this).is(':checked')) {
                hidden.push(colId);
            }
        });

        localStorage.setItem(key, JSON.stringify({
            hidden: hidden,
            order: order,
            ts: Date.now()
        }));
    }

    /**
     * Apply column reordering and visibility to a DataTable
     */
    function applyColumnConfig(table, config) {
        const settings = getContext(table);
        if (!settings) return;

        const api = table.DataTable();
        const totalColumns = settings.aoColumns.length;

        // Build mapping: column ID -> original index
        const idToIndex = {};
        settings.aoColumns.forEach((col, idx) => {
            const id = getColumnIdentifier(col, idx);
            idToIndex[id] = idx;
        });

        // Build the new order array (original indices in new order)
        const newOrder = [];
        const addedIndices = new Set();

        // Map saved order IDs to indices
        if (config.order) {
            config.order.forEach(id => {
                const idx = idToIndex[id.toString()];
                if (idx !== undefined && !addedIndices.has(idx)) {
                    newOrder.push(idx);
                    addedIndices.add(idx);
                }
            });
        }

        // Fill in any missing columns at the end
        for (let i = 0; i < totalColumns; i++) {
            if (!addedIndices.has(i)) {
                newOrder.push(i);
                addedIndices.add(i);
            }
        }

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

        // Apply column reordering if order is different
        if (newOrder.length === totalColumns && !newOrder.every((val, idx) => val === idx)) {
            reorderColumnsDOM(table, newOrder);
        }

        api.columns.adjust();
    }

    /**
     * Reorder columns by manipulating DOM elements
     */
    function reorderColumnsDOM(table, newOrder) {
        const tableEl = table[0];
        const settings = getContext(table);
        if (!settings) return;

        // Get all rows that contain cells
        const allRows = [
            ...tableEl.querySelectorAll('thead tr'),
            ...tableEl.querySelectorAll('tbody tr')
        ];

        // Reorder cells in each row
        allRows.forEach(row => {
            const cells = Array.from(row.children);
            if (cells.length === newOrder.length) {
                // Create new order by moving cells
                newOrder.forEach((originalIdx, newIdx) => {
                    if (cells[originalIdx]) {
                        row.appendChild(cells[originalIdx]);
                    }
                });
            }
        });

        // Update DataTables internal column order mapping
        if (settings.aoColumns) {
            const oldColumns = settings.aoColumns.slice();
            newOrder.forEach((originalIdx, newIdx) => {
                settings.aoColumns[newIdx] = oldColumns[originalIdx];
            });
        }

        // Update aoSearchCols if present
        if (settings.aoSearchCols) {
            const oldSearchCols = settings.aoSearchCols.slice();
            newOrder.forEach((originalIdx, newIdx) => {
                settings.aoSearchCols[newIdx] = oldSearchCols[originalIdx];
            });
        }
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

    // Reapply column order after data reload for server-side tables
    $(document).on('draw.dt', function (e, settings) {
        const table = $(settings.nTable);
        const key = getStorageKey(table);
        const saved = localStorage.getItem(key);
        if (saved) {
            try {
                const config = JSON.parse(saved);
                if (config.order && config.order.length > 0) {
                    setTimeout(() => applyColumnOrderOnly(table, config), 50);
                }
            } catch (err) {}
        }
    });

    /**
     * Apply only column order (not visibility) - used after draw events
     */
    function applyColumnOrderOnly(table, config) {
        const settings = getContext(table);
        if (!settings) return;

        const totalColumns = settings.aoColumns.length;
        const idToIndex = {};
        settings.aoColumns.forEach((col, idx) => {
            const id = getColumnIdentifier(col, idx);
            idToIndex[id] = idx;
        });

        const newOrder = [];
        const addedIndices = new Set();

        if (config.order) {
            config.order.forEach(id => {
                const idx = idToIndex[id.toString()];
                if (idx !== undefined && !addedIndices.has(idx)) {
                    newOrder.push(idx);
                    addedIndices.add(idx);
                }
            });
        }

        for (let i = 0; i < totalColumns; i++) {
            if (!addedIndices.has(i)) {
                newOrder.push(i);
                addedIndices.add(i);
            }
        }

        if (newOrder.length === totalColumns && !newOrder.every((val, idx) => val === idx)) {
            reorderColumnsDOM(table, newOrder);
        }
    }

    // --- Sortable ---

    let sortableInstance = null;
    function initSortable() {
        const el = document.getElementById('column-list');
        if (!el || !window.Sortable) return;
        if (sortableInstance) sortableInstance.destroy();

        sortableInstance = new Sortable(el, {
            animation: 150,
            handle: '.drag-handle',
            ghostClass: 'sortable-ghost',
            chosenClass: 'sortable-chosen',
            onEnd: function() {
                const table = window.activeConfigTable;
                if (table) {
                    saveState(table);
                    loadState(table);
                }
            }
        });
    }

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
                        <i class="bx bx-menu drag-handle fs-4"></i>
                        <div class="form-check form-switch m-0 d-flex align-items-center justify-content-between flex-grow-1">
                            <label class="form-check-label cursor-pointer" for="col-check-${id}">${label}</label>
                            <input class="form-check-input col-toggle-check" type="checkbox" id="col-check-${id}" data-column-id="${id}" ${isVisible ? 'checked' : ''}>
                        </div>
                    </div>
                `);
            });

            modal.modal('show');
            setTimeout(initSortable, 200);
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
