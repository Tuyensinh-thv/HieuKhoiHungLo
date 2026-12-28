<?php
/**
 * Reusable Row 2 <th> cell for the "Chức năng" column in master_data grid tables.
 * Renders the column-visibility sliders toggle button and popover container
 * populated dynamically by public/assets/js/master-table-grid.js.
 */
?>
<th class="hv-col-actions hv-col-config-cell">
    <button type="button"
            class="hv-col-config-btn"
            aria-expanded="false"
            aria-haspopup="true"
            title="Cấu hình cột hiển thị">
        <i class="fas fa-sliders-h" aria-hidden="true"></i>
    </button>
    <div class="hv-col-popover" role="dialog" aria-label="Cấu hình cột hiển thị" hidden></div>
</th>
