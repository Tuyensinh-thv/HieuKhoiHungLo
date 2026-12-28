/**
 * HVU Master Data Grid Engine
 * Supports:
 *  - Column visibility configurator persisted to localStorage (hv_grid_cols_<gridKey>)
 *  - Client-side multi-column filtering (Vietnamese-aware), sorting, & dynamic TT numbering
 *  - Server-side GET filter submission (Enter / funnel click / select change) & reset
 *  - Bulk checkbox selection synced to #selected-count & #bulk-actions
 */
(function () {
    'use strict';

    function normalizeVi(str) {
        if (str === null || str === undefined) return '';
        return String(str)
            .toLowerCase()
            .replace(/đ/g, 'd')
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/\s+/g, ' ')
            .trim();
    }

    function isRowVisible(row) {
        return row.style.display !== 'none' && !row.classList.contains('hidden');
    }

    function getCellFilterValue(cell) {
        if (!cell) return '';
        if (cell.dataset.filterValue !== undefined) {
            return cell.dataset.filterValue;
        }
        return cell.textContent || '';
    }

    function getCellSortValue(cell) {
        if (!cell) return '';
        if (cell.dataset.sortValue !== undefined) {
            return cell.dataset.sortValue;
        }
        return (cell.textContent || '').trim();
    }

    function parseNumericValue(raw) {
        if (raw === '' || raw === null || raw === undefined) return NaN;
        const cleaned = String(raw).replace(/\s+/g, '').replace(/,/g, '');
        if (!/^-?\d+(\.\d+)?$/.test(cleaned)) return NaN;
        return Number(cleaned);
    }

    function updateActiveFilterStyles(filterRow) {
        if (!filterRow) return;
        filterRow.querySelectorAll('.hv-filter-input').forEach((input) => {
            const hasVal = input.value.trim() !== '';
            input.classList.toggle('is-filtered', hasVal);
        });
        filterRow.querySelectorAll('.hv-filter-select').forEach((select) => {
            const hasVal = select.value !== '';
            select.dataset.active = hasVal ? 'true' : 'false';
            select.classList.toggle('is-filtered', hasVal);
        });
    }

    function initColumnVisibility(table, container) {
        const gridKey = table.dataset.gridKey || 'default';
        const storageKey = 'hv_grid_cols_' + gridKey;
        const titleRow = table.querySelector('thead tr.hv-grid-head-titles');
        const filterRow = table.querySelector('thead tr.hv-grid-head-filters');
        const configCell = table.querySelector('.hv-col-config-cell');
        if (!titleRow || !configCell) return { updateEmptyColspan: function () {} };

        const configBtn = configCell.querySelector('.hv-col-config-btn');
        const popover = configCell.querySelector('.hv-col-popover');
        if (!configBtn || !popover) return { updateEmptyColspan: function () {} };

        const toggleableCols = Array.from(titleRow.querySelectorAll('th[data-col-key]')).filter(
            (th) => th.dataset.colLocked !== 'true'
        );

        let hiddenCols = [];
        try {
            const saved = JSON.parse(localStorage.getItem(storageKey) || '[]');
            if (Array.isArray(saved)) hiddenCols = saved;
        } catch (e) {
            hiddenCols = [];
        }

        function saveHiddenCols() {
            try {
                if (hiddenCols.length === 0) {
                    localStorage.removeItem(storageKey);
                } else {
                    localStorage.setItem(storageKey, JSON.stringify(hiddenCols));
                }
            } catch (e) {
                // Ignore storage quota errors
            }
        }

        function updateEmptyColspan() {
            const visibleCount = Array.from(titleRow.children).filter(
                (th) => !th.classList.contains('hv-col-hidden')
            ).length;
            const span = Math.max(visibleCount, 1);
            table.querySelectorAll('td[data-hv-empty-cell], tr.hv-no-match-row td').forEach((td) => {
                td.colSpan = span;
            });
        }

        function applyVisibility() {
            const hiddenSet = new Set(hiddenCols);
            toggleableCols.forEach((th) => {
                const key = th.dataset.colKey;
                const hide = hiddenSet.has(key);
                th.classList.toggle('hv-col-hidden', hide);

                if (filterRow) {
                    filterRow.querySelectorAll(`th[data-col-key="${CSS.escape(key)}"]`).forEach((fth) => {
                        fth.classList.toggle('hv-col-hidden', hide);
                    });
                }

                table.querySelectorAll(`tbody td[data-col-key="${CSS.escape(key)}"]`).forEach((td) => {
                    td.classList.toggle('hv-col-hidden', hide);
                });
            });
            updateEmptyColspan();
        }

        function renderPopover() {
            const hiddenSet = new Set(hiddenCols);
            popover.innerHTML = '';

            const header = document.createElement('div');
            header.className = 'hv-col-popover-header';
            header.textContent = 'Cấu hình cột hiển thị';
            popover.appendChild(header);

            const list = document.createElement('div');
            list.className = 'hv-col-popover-list';

            toggleableCols.forEach((th) => {
                const key = th.dataset.colKey;
                const labelText = th.dataset.colLabel || th.textContent.trim();

                const item = document.createElement('label');
                item.className = 'hv-col-popover-item';

                const cb = document.createElement('input');
                cb.type = 'checkbox';
                cb.checked = !hiddenSet.has(key);
                cb.dataset.colKey = key;

                cb.addEventListener('change', function () {
                    if (cb.checked) {
                        hiddenCols = hiddenCols.filter((k) => k !== key);
                    } else if (!hiddenCols.includes(key)) {
                        hiddenCols.push(key);
                    }
                    saveHiddenCols();
                    applyVisibility();
                });

                const span = document.createElement('span');
                span.textContent = labelText;

                item.appendChild(cb);
                item.appendChild(span);
                list.appendChild(item);
            });

            popover.appendChild(list);

            const footer = document.createElement('div');
            footer.className = 'hv-col-popover-footer';

            const resetBtn = document.createElement('button');
            resetBtn.type = 'button';
            resetBtn.className = 'hv-col-reset-btn';
            resetBtn.textContent = 'Khôi phục mặc định';
            resetBtn.addEventListener('click', function () {
                hiddenCols = [];
                saveHiddenCols();
                applyVisibility();
                renderPopover();
            });

            footer.appendChild(resetBtn);
            popover.appendChild(footer);
        }

        function positionPopover() {
            const btnRect = configBtn.getBoundingClientRect();
            const popWidth = Math.max(popover.offsetWidth || 230, 220);
            const popHeight = popover.offsetHeight || 260;

            let left = btnRect.right - popWidth;
            if (left < 8) left = 8;
            if (left + popWidth > window.innerWidth - 8) {
                left = window.innerWidth - popWidth - 8;
            }

            let top = btnRect.bottom + 4;
            if (top + popHeight > window.innerHeight - 12 && btnRect.top - popHeight - 4 > 8) {
                top = btnRect.top - popHeight - 4;
            }

            popover.style.left = left + 'px';
            popover.style.top = top + 'px';
        }

        function closePopover() {
            popover.hidden = true;
            configBtn.setAttribute('aria-expanded', 'false');
        }

        function openPopover() {
            // Close any other open popovers first
            document.querySelectorAll('.hv-col-popover:not([hidden])').forEach((other) => {
                if (other !== popover) {
                    other.hidden = true;
                    const otherBtn = other.closest('.hv-col-config-cell')?.querySelector('.hv-col-config-btn');
                    if (otherBtn) otherBtn.setAttribute('aria-expanded', 'false');
                }
            });
            renderPopover();
            popover.hidden = false;
            configBtn.setAttribute('aria-expanded', 'true');
            positionPopover();
        }

        configBtn.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            if (popover.hidden) {
                openPopover();
            } else {
                closePopover();
            }
        });

        popover.addEventListener('click', function (e) {
            e.stopPropagation();
        });

        document.addEventListener('click', function (e) {
            if (!popover.hidden && !configCell.contains(e.target)) {
                closePopover();
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && !popover.hidden) {
                closePopover();
            }
        });

        window.addEventListener('resize', function () {
            if (!popover.hidden) positionPopover();
        });

        const scrollParent = container.querySelector('.hv-grid-scroll');
        if (scrollParent) {
            scrollParent.addEventListener('scroll', function () {
                if (!popover.hidden) positionPopover();
            });
        }

        renderPopover();
        applyVisibility();

        return { updateEmptyColspan };
    }

    function initBulkCheckboxes(table, scopeRoot) {
        const selectAll = table.querySelector('.hv-select-all, #select-all');
        const bulkActions = scopeRoot.querySelector('#bulk-actions') || document.getElementById('bulk-actions');
        const selectedCountEl = scopeRoot.querySelector('#selected-count') || document.getElementById('selected-count');

        function getRowCheckboxes() {
            return Array.from(table.querySelectorAll('tbody .hv-row-checkbox, tbody .item-checkbox'));
        }

        function getVisibleRowCheckboxes() {
            return getRowCheckboxes().filter((cb) => {
                const tr = cb.closest('tr');
                return tr && isRowVisible(tr);
            });
        }

        function sync() {
            const visibleCheckboxes = getVisibleRowCheckboxes();
            const checkedCount = visibleCheckboxes.filter((cb) => cb.checked).length;

            if (selectedCountEl) {
                selectedCountEl.textContent = String(checkedCount);
            }
            if (bulkActions) {
                bulkActions.classList.toggle('hidden', checkedCount === 0);
            }
            if (selectAll) {
                if (visibleCheckboxes.length === 0) {
                    selectAll.checked = false;
                    selectAll.indeterminate = false;
                } else {
                    selectAll.checked = checkedCount === visibleCheckboxes.length;
                    selectAll.indeterminate = checkedCount > 0 && checkedCount < visibleCheckboxes.length;
                }
            }
        }

        function clearHiddenSelections() {
            getRowCheckboxes().forEach((cb) => {
                const tr = cb.closest('tr');
                if (!tr || !isRowVisible(tr)) {
                    cb.checked = false;
                }
            });
            sync();
        }

        if (selectAll) {
            selectAll.addEventListener('change', function () {
                const checked = selectAll.checked;
                getVisibleRowCheckboxes().forEach((cb) => {
                    cb.checked = checked;
                });
                sync();
            });
        }

        table.addEventListener('change', function (e) {
            if (e.target && (e.target.classList.contains('hv-row-checkbox') || e.target.classList.contains('item-checkbox'))) {
                sync();
            }
        });

        sync();

        return { sync, clearHiddenSelections };
    }

    function updateSortIcons(titleRow, activeTh, dir) {
        titleRow.querySelectorAll('th[data-sort-key]').forEach((th) => {
            const isTarget = th === activeTh;
            th.dataset.sortDir = isTarget ? dir : 'none';
            const icon = th.querySelector('.hv-sort-icon');
            if (!icon) return;

            icon.classList.toggle('is-active', isTarget && (dir === 'asc' || dir === 'desc'));

            if (icon.tagName === 'I') {
                icon.classList.remove('fa-sort', 'fa-sort-up', 'fa-sort-down');
                if (!isTarget) {
                    icon.classList.add('fa-sort');
                } else if (dir === 'asc') {
                    icon.classList.add('fa-sort-up');
                } else {
                    icon.classList.add('fa-sort-down');
                }
            } else {
                icon.textContent = !isTarget ? '⇅' : dir === 'asc' ? '↑' : '↓';
            }
        });
    }

    function initClientMode(table, bulkCtrl, colCtrl) {
        const titleRow = table.querySelector('thead tr.hv-grid-head-titles');
        const filterRow = table.querySelector('thead tr.hv-grid-head-filters');
        const tbody = table.querySelector('tbody');
        if (!tbody) return;

        function getDataRows() {
            return Array.from(tbody.querySelectorAll('tr')).filter(
                (tr) => !tr.classList.contains('hv-empty-row') && !tr.classList.contains('hv-no-match-row')
            );
        }

        function ensureNoMatchRow() {
            let noMatch = tbody.querySelector('tr.hv-no-match-row');
            if (!noMatch) {
                noMatch = document.createElement('tr');
                noMatch.className = 'hv-no-match-row hidden';
                const td = document.createElement('td');
                td.textContent = 'Không tìm thấy dữ liệu phù hợp với bộ lọc.';
                noMatch.appendChild(td);
                tbody.appendChild(noMatch);
                colCtrl.updateEmptyColspan();
            }
            return noMatch;
        }

        function reindexTT() {
            let seq = 1;
            getDataRows().forEach((tr) => {
                if (!isRowVisible(tr)) return;
                const ttCell = tr.querySelector('.hv-cell-tt');
                if (ttCell) {
                    ttCell.textContent = String(seq++);
                } else {
                    seq++;
                }
            });
        }

        function applyFilters() {
            const rows = getDataRows();
            if (!filterRow || rows.length === 0) {
                reindexTT();
                return;
            }

            const activeFilters = [];
            filterRow.querySelectorAll('[data-filter-key]').forEach((el) => {
                const val = el.value.trim();
                if (val !== '') {
                    activeFilters.push({
                        key: el.dataset.filterKey,
                        raw: val.toLowerCase(),
                        norm: normalizeVi(val),
                        isSelect: el.tagName === 'SELECT',
                        matchMode: el.dataset.filterMatch || (el.tagName === 'SELECT' ? 'exact' : 'contains')
                    });
                }
            });

            updateActiveFilterStyles(filterRow);

            let visibleCount = 0;
            rows.forEach((tr) => {
                let matched = true;
                for (let i = 0; i < activeFilters.length; i++) {
                    const f = activeFilters[i];
                    const cell = tr.querySelector(`td[data-col-key="${CSS.escape(f.key)}"]`);
                    const cellRaw = getCellFilterValue(cell).trim();
                    const cellLower = cellRaw.toLowerCase();
                    const cellNorm = normalizeVi(cellRaw);

                    if (f.matchMode === 'exact') {
                        if (cellLower !== f.raw && cellNorm !== f.norm) {
                            matched = false;
                            break;
                        }
                    } else {
                        if (!cellLower.includes(f.raw) && !cellNorm.includes(f.norm)) {
                            matched = false;
                            break;
                        }
                    }
                }

                tr.style.display = matched ? '' : 'none';
                if (matched) visibleCount++;
            });

            const noMatch = ensureNoMatchRow();
            noMatch.classList.toggle('hidden', visibleCount > 0);

            reindexTT();
            if (bulkCtrl) bulkCtrl.clearHiddenSelections();
        }

        function sortRows(th) {
            const sortKey = th.dataset.sortKey;
            if (!sortKey) return;

            const currentDir = th.dataset.sortDir === 'asc' ? 'asc' : (th.dataset.sortDir === 'desc' ? 'desc' : 'none');
            const nextDir = currentDir === 'asc' ? 'desc' : 'asc';
            const sortType = th.dataset.sortType || 'auto';

            const rows = getDataRows();
            rows.sort((rowA, rowB) => {
                const cellA = rowA.querySelector(`td[data-col-key="${CSS.escape(sortKey)}"]`);
                const cellB = rowB.querySelector(`td[data-col-key="${CSS.escape(sortKey)}"]`);
                const valA = getCellSortValue(cellA);
                const valB = getCellSortValue(cellB);

                const emptyA = valA === '' || valA === '--';
                const emptyB = valB === '' || valB === '--';
                if (emptyA && emptyB) return 0;
                if (emptyA) return 1;
                if (emptyB) return -1;

                let cmp = 0;
                if (sortType === 'number' || sortType === 'auto') {
                    const numA = parseNumericValue(valA);
                    const numB = parseNumericValue(valB);
                    if (!Number.isNaN(numA) && !Number.isNaN(numB)) {
                        cmp = numA - numB;
                    } else if (sortType === 'number') {
                        cmp = valA.localeCompare(valB, 'vi', { numeric: true, sensitivity: 'base' });
                    } else {
                        cmp = valA.localeCompare(valB, 'vi', { numeric: true, sensitivity: 'base' });
                    }
                } else {
                    cmp = valA.localeCompare(valB, 'vi', { numeric: true, sensitivity: 'base' });
                }

                return nextDir === 'asc' ? cmp : -cmp;
            });

            rows.forEach((tr) => tbody.appendChild(tr));
            const noMatch = tbody.querySelector('tr.hv-no-match-row');
            if (noMatch) tbody.appendChild(noMatch);

            updateSortIcons(titleRow, th, nextDir);
            reindexTT();
        }

        if (filterRow) {
            filterRow.querySelectorAll('.hv-filter-input').forEach((input) => {
                input.addEventListener('input', applyFilters);
                input.addEventListener('keydown', function (e) {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        applyFilters();
                    }
                });
            });

            filterRow.querySelectorAll('.hv-filter-select').forEach((select) => {
                select.addEventListener('change', applyFilters);
            });

            filterRow.querySelectorAll('.hv-filter-icon-btn').forEach((btn) => {
                btn.addEventListener('click', function () {
                    const input = btn.closest('.hv-filter-input-wrap')?.querySelector('.hv-filter-input');
                    if (input) input.focus();
                    applyFilters();
                });
            });
        }

        if (titleRow) {
            titleRow.querySelectorAll('th[data-sort-key]').forEach((th) => {
                const trigger = th.querySelector('.hv-sort-btn') || th;
                trigger.addEventListener('click', function (e) {
                    if (e.target.closest('a[href]')) return;
                    e.preventDefault();
                    sortRows(th);
                });
            });
        }

        const clearBtn = table.querySelector('.hv-clear-filters');
        if (clearBtn && filterRow) {
            clearBtn.addEventListener('click', function (e) {
                e.preventDefault();
                filterRow.querySelectorAll('.hv-filter-input').forEach((input) => {
                    input.value = '';
                });
                filterRow.querySelectorAll('.hv-filter-select').forEach((select) => {
                    select.value = '';
                });
                applyFilters();
            });
        }

        const refreshBtn = table.querySelector('.hv-refresh-btn');
        if (refreshBtn) {
            refreshBtn.addEventListener('click', function (e) {
                e.preventDefault();
                window.location.reload();
            });
        }

        updateActiveFilterStyles(filterRow);
        reindexTT();
    }

    function initServerMode(table) {
        const filterRow = table.querySelector('thead tr.hv-grid-head-filters');
        const baseUrl = table.dataset.resetUrl || window.location.pathname;

        function submitServerFilters() {
            const url = new URL(baseUrl, window.location.origin);
            const currentParams = new URLSearchParams(window.location.search);

            // Preserve active sort & page-size params
            if (currentParams.get('sort')) url.searchParams.set('sort', currentParams.get('sort'));
            if (currentParams.get('dir')) url.searchParams.set('dir', currentParams.get('dir'));
            if (currentParams.get('limit')) url.searchParams.set('limit', currentParams.get('limit'));

            if (filterRow) {
                filterRow.querySelectorAll('[data-filter-key]').forEach((el) => {
                    const key = el.dataset.filterKey;
                    const val = el.value.trim();
                    if (key && val !== '') {
                        url.searchParams.set(key, val);
                    }
                });
            }

            url.searchParams.set('page', '1');
            window.location.href = url.toString();
        }

        if (filterRow) {
            updateActiveFilterStyles(filterRow);

            filterRow.querySelectorAll('.hv-filter-input').forEach((input) => {
                input.addEventListener('keydown', function (e) {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        submitServerFilters();
                    }
                });
            });

            filterRow.querySelectorAll('.hv-filter-icon-btn').forEach((btn) => {
                btn.addEventListener('click', function (e) {
                    e.preventDefault();
                    submitServerFilters();
                });
            });

            filterRow.querySelectorAll('.hv-filter-select').forEach((select) => {
                select.addEventListener('change', function () {
                    updateActiveFilterStyles(filterRow);
                    submitServerFilters();
                });
            });
        }

        const clearBtn = table.querySelector('.hv-clear-filters');
        if (clearBtn) {
            clearBtn.addEventListener('click', function (e) {
                e.preventDefault();
                window.location.href = clearBtn.dataset.resetUrl || baseUrl;
            });
        }

        const refreshBtn = table.querySelector('.hv-refresh-btn');
        if (refreshBtn) {
            refreshBtn.addEventListener('click', function (e) {
                e.preventDefault();
                window.location.reload();
            });
        }
    }

    function initTable(table) {
        if (!table || table.dataset.hvGridInit === '1') return;
        table.dataset.hvGridInit = '1';

        const container = table.closest('.hv-grid-wrapper') || table.parentElement;
        const scopeRoot = table.closest('form') || container || document;
        const mode = table.dataset.gridMode || 'client';

        const colCtrl = initColumnVisibility(table, container);
        const bulkCtrl = initBulkCheckboxes(table, scopeRoot);

        if (mode === 'server') {
            initServerMode(table);
        } else {
            initClientMode(table, bulkCtrl, colCtrl);
        }
    }

    function initAll() {
        document.querySelectorAll('table.hv-grid-table').forEach(initTable);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initAll);
    } else {
        initAll();
    }

    window.HvuMasterGrid = {
        initAll: initAll,
        initTable: initTable,
        normalizeVi: normalizeVi
    };
})();
