<!-- Column Config Modal -->
<div class="modal fade" id="columnConfigModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 12px;">
            <div class="modal-header bg-primary text-white py-3 border-0" style="border-top-left-radius: 12px; border-top-right-radius: 12px;">
                <h5 class="modal-title text-white mb-0 fw-bold">Select Columns</h5>
                <!-- <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button> -->
            </div>
            <div class="modal-body p-0">
                <div id="column-list" class="list-group list-group-flush sortable-list">
                    <!-- Column items will be dynamicly injected here -->
                </div>
            </div>
            <style>
                .sortable-ghost {
                    opacity: 0.4;
                    background-color: #f8f9ff !important;
                }
                .sortable-chosen {
                    background-color: #f0f2f4 !important;
                }
                .drag-handle {
                    cursor: move !important;
                    color: #d9dee3;
                    padding-right: 10px;
                    transition: all 0.2s ease;
                }
                .drag-handle:hover {
                    transform: scale(1.2);
                    color: #696cff !important;
                }
                .drag-handle:active {
                    cursor: grabbing;
                }
                .column-item:hover .drag-handle {
                    color: #696cff;
                }
            </style>
            <div class="modal-footer border-0 p-3">
                <button type="button" class="btn btn-outline-secondary w-100 rounded-3" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Floating Action Button -->
<button type="button" class="column-config-btn d-none" id="columnConfigToggleBtn" title="Table Columns">
    <i class="bx bx-cog"></i>
</button>
