@push('page-style')
<style>
    .filter-icon {
        cursor: pointer;
        padding: 2px;
        border-radius: 4px;
        transition: all 0.2s ease;
        color: #acb0b4;
        font-size: 0.8rem;
    }

    .filter-icon:hover {
        background-color: rgba(105, 108, 255, 0.1);
        color: #696cff;
    }

    .filter-icon.active {
        color: #696cff;
        background-color: rgba(105, 108, 255, 0.15);
    }

    /* Popover Styling */
    .filter-popover {
        border-radius: 12px !important;
        border: none !important;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1) !important;
        padding: 0 !important;
    }

    .filter-popover .popover-body {
        padding: 0 !important;
    }

    .popover-content {
        background: #fff;
        border-radius: 12px;
        overflow: hidden;
    }

    .popover-header-custom {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 16px;
        border-bottom: 1px solid #f0f2f4;
    }

    .popover-header-custom h6 {
        margin: 0;
        font-weight: 700;
        color: #384551;
        font-size: 0.9rem;
    }

    .popover-body-custom {
        padding: 16px;
    }

    .popover-footer-custom {
        padding: 12px 16px;
        border-top: 1px solid #f0f2f4;
        background: #fcfcfd;
    }

    .btn-apply-filter {
        background: linear-gradient(135deg, #696cff 0%, #4a4df2 100%);
        border: none;
        color: #fff;
        font-weight: 600;
        border-radius: 8px;
        padding: 8px 16px;
        transition: all 0.3s ease;
    }

    .btn-apply-filter:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(105, 108, 255, 0.2);
    }

    .filter-reset-link {
        font-size: 0.75rem;
        color: #8592a3;
        text-decoration: none;
        transition: color 0.2s;
    }

    .filter-reset-link:hover {
        color: #696cff;
    }

    /* Specialized for Date Filter */
    .date-quick-option {
        display: none;
    }

    .date-quick-label {
        display: inline-block;
        padding: 6px 12px;
        border: 1px solid #d9dade;
        border-radius: 20px;
        font-size: 0.75rem;
        cursor: pointer;
        transition: all 0.2s;
        margin-right: 5px;
        margin-bottom: 5px;
    }

    .date-quick-option:checked + .date-quick-label {
        background-color: #696cff;
        color: #fff;
        border-color: #696cff;
    }


    /* Reset Padding forced by DataTables for arrows */
    table.dataTable thead th, 
    table.dataTable thead td,
    table.dataTable thead > tr > th.sorting,
    table.dataTable thead > tr > th.sorting_asc,
    table.dataTable thead > tr > th.sorting_desc {
        padding-right: 12px !important;
    }
</style>
@endpush

<!-- Hidden Filter Templates -->
<div id="filter-templates" style="display: none;">
    <!-- Text Search Template -->
    <div class="text-filter-template">
        <div class="popover-content" style="width: 250px;">
            <div class="popover-header-custom">
                <h6 class="filter-title">Search</h6>
                <a href="javascript:void(0)" class="filter-reset-link reset-column-filter">Reset</a>
            </div>
            <div class="popover-body-custom">
                <div class="mb-0">
                    <input type="text" class="form-control form-control-sm column-search-input" placeholder="Enter keyword...">
                </div>
            </div>
            <div class="popover-footer-custom">
                <button class="btn btn-apply-filter w-100 btn-sm apply-column-filter">Apply Filter</button>
            </div>
        </div>
    </div>

    <!-- Select Filter Template -->
    <div class="select-filter-template">
        <div class="popover-content" style="width: 250px;">
            <div class="popover-header-custom">
                <h6 class="filter-title">Filter</h6>
                <a href="javascript:void(0)" class="filter-reset-link reset-column-filter">Reset</a>
            </div>
            <div class="popover-body-custom">
                <div class="mb-0">
                    <select class="form-select form-select-sm column-search-select">
                        <option value="">All</option>
                    </select>
                </div>
            </div>
            <div class="popover-footer-custom">
                <button class="btn btn-apply-filter w-100 btn-sm apply-column-filter">Apply Filter</button>
            </div>
        </div>
    </div>

    <!-- Date Filter Template -->
    <div class="date-filter-template">
        <div class="popover-content" style="width: 320px;">
            <div class="popover-header-custom">
                <h6 class="filter-title">Filter by Date</h6>
                <a href="javascript:void(0)" class="filter-reset-link reset-date-filter">Reset</a>
            </div>
            <div class="popover-body-custom">
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="small fw-semibold mb-1">From</label>
                        <input type="date" class="form-control form-control-sm popover-from-date">
                    </div>
                    <div class="col-6">
                        <label class="small fw-semibold mb-1">To</label>
                        <input type="date" class="form-control form-control-sm popover-to-date">
                    </div>
                </div>
                
                <!-- <div class="mb-3">
                    <label class="small fw-semibold d-block mb-2">Quick Select</label>
                    <div class="d-flex flex-wrap">
                        <input type="radio" name="quick_date_pick" id="qd_today" value="today" class="date-quick-option">
                        <label for="qd_today" class="date-quick-label">Today</label>

                        <input type="radio" name="quick_date_pick" id="qd_week" value="this_week" class="date-quick-option">
                        <label for="qd_week" class="date-quick-label">This Week</label>

                        <input type="radio" name="quick_date_pick" id="qd_month" value="this_month" class="date-quick-option">
                        <label for="qd_month" class="date-quick-label">This Month</label>
                    </div>
                </div>
 -->
                <!-- <div>
                    <label class="small fw-semibold d-block mb-2">Sort By</label>
                    <div class="form-check mb-1">
                        <input class="form-check-input date-sort-radio" type="radio" name="popover_date_sort" value="desc" id="ps_desc" checked>
                        <label class="form-check-label small" for="ps_desc">Latest to oldest</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input date-sort-radio" type="radio" name="popover_date_sort" value="asc" id="ps_asc">
                        <label class="form-check-label small" for="ps_asc">Oldest to latest</label>
                    </div>
                </div> -->
            </div>
            <div class="popover-footer-custom">
                <button class="btn btn-apply-filter w-100 btn-sm apply-date-filter">Apply Filter</button>
            </div>
        </div>
    </div>
</div>

@push('page-script')
<script>
    /**
     * Initializes column-wise popover filters for DataTables
     * @param {Object} tableInstance - The DataTable instance
     */
    function initColumnFilters(tableInstance) {
        $('.filter-icon').each(function() {
            var $icon = $(this);
            
            // PREVENT SORTING: Bind directly to the icon to stop propagation 
            // before it reaches the DataTables listener on the parent <th>
            $icon.on('click', function(e) {
                e.stopPropagation();
                e.preventDefault();
            });
            var type = $icon.data('filter');
            var initialColIndex = $icon.data('column'); // Fallback index
            var title = $icon.data('title');
            var templateSelector = type === 'date' ? '.date-filter-template' : (type === 'select' ? '.select-filter-template' : '.text-filter-template');
            var $template = $('#filter-templates').find(templateSelector).clone();

            if (type === 'text') {
                $template.find('.filter-title').text('Search ' + title);
            } else if (type === 'select') {
                $template.find('.filter-title').text('Filter ' + title);
                var options = $icon.data('options');
                if (options) {
                    var $select = $template.find('.column-search-select');
                    $.each(options, function(key, val) {
                        $select.append($('<option></option>').attr('value', key).text(val));
                    });
                }
            }

            var popover = new bootstrap.Popover(this, {
                html: true,
                content: $template[0],
                container: 'body',
                placement: 'bottom',
                trigger: 'click',
                customClass: 'filter-popover'
            });

            // Handle popover show
            $icon.on('shown.bs.popover', function() {
                var $popoverBody = $('.filter-popover').last();
                
                // Get the current index of the column, in case it was reordered
                var colIndex = tableInstance.column($icon.closest('th')).index();
                if (colIndex === undefined) colIndex = initialColIndex;
                
                if (type === 'text' || type === 'select') {
                    // Set current search value
                    var currentSearch = tableInstance.column(colIndex).search();
                    var $input = type === 'select' ? $popoverBody.find('.column-search-select') : $popoverBody.find('.column-search-input');
                    $input.val(currentSearch);

                    // Handle Apply for Text/Select
                    $popoverBody.find('.apply-column-filter').off('click').on('click', function() {
                        var val = $input.val();
                        tableInstance.column(colIndex).search(val).draw();
                        if (val) {
                            $icon.addClass('active');
                        } else {
                            $icon.removeClass('active');
                        }
                        popover.hide();
                    });

                    // Handle Reset for Text/Select
                    $popoverBody.find('.reset-column-filter').off('click').on('click', function() {
                        $input.val('');
                        tableInstance.column(colIndex).search('').draw();
                        $icon.removeClass('active');
                        popover.hide();
                    });
                } else if (type === 'date') {
                    // Handle quick date selects
                    $popoverBody.find('input[name="quick_date_pick"]').on('change', function() {
                        var val = $(this).val();
                        var start = '', end = '';
                        var now = new Date();
                        
                        if (val === 'today') {
                            start = end = now.toISOString().split('T')[0];
                        } else if (val === 'this_week') {
                            var day = now.getDay(),
                                diff = now.getDate() - day + (day == 0 ? -6 : 1);
                            var first = new Date(now.setDate(diff));
                            start = first.toISOString().split('T')[0];
                            end = new Date().toISOString().split('T')[0];
                        } else if (val === 'this_month') {
                            start = new Date(now.getFullYear(), now.getMonth(), 1).toISOString().split('T')[0];
                            end = new Date().toISOString().split('T')[0];
                        }
                        
                        $popoverBody.find('.popover-from-date').val(start);
                        $popoverBody.find('.popover-to-date').val(end);
                    });

                    // Handle Apply for Date
                    $popoverBody.find('.apply-date-filter').off('click').on('click', function() {
                        var start = $popoverBody.find('.popover-from-date').val();
                        var end = $popoverBody.find('.popover-to-date').val();
                        var sort = $popoverBody.find('input[name="popover_date_sort"]:checked').val();
                        var dateField = $icon.data('date-field');

                        // Sync to global hidden inputs
                        if (dateField) {
                            $('#date_field').val(dateField);
                        }
                        $('#from_date').val(start);
                        $('#to_date').val(end);
                        
                        // Set sort order
                        tableInstance.order([colIndex, sort]).draw();
                        
                        if (start || end) {
                            $icon.addClass('active');
                        } else {
                            $icon.removeClass('active');
                        }
                        popover.hide();
                    });

                    // Handle Reset for Date
                    $popoverBody.find('.reset-date-filter').off('click').on('click', function() {
                        $('#from_date').val('');
                        $('#to_date').val('');
                        tableInstance.draw();
                        $icon.removeClass('active');
                        popover.hide();
                    });
                }
                
                // Focus first input
                $popoverBody.find('input').first().focus();
            });
        });

        // Close other popovers when opening a new one
        $(document).on('click', function (e) {
            $('[data-bs-toggle="popover"],[data-original-title],[data-filter]').each(function () {
                if (!$(this).is(e.target) && $(this).has(e.target).length === 0 && $('.popover').has(e.target).length === 0) {
                    (bootstrap.Popover.getInstance(this) || {hide: function(){}}).hide();
                }
            });
        });
    }
</script>
@endpush
