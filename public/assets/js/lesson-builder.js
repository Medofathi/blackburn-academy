/**
 * Lesson Builder
 * Manages lesson blocks and provides a visual builder for interactive activity tables.
 */
(function () {
    'use strict';

    if (!window.BASE_URL) {
        console.warn('Lesson builder: BASE_URL is not defined.');
        return;
    }

    const byId = (id) => document.getElementById(id);
    const BASE_URL = window.BASE_URL;
    const lessonIdInput = byId('lesson_id');
    const csrfInput = byId('csrf_token');
    const blocksList = byId('blocksList');
    const addBlockBtn = byId('addBlockBtn');
    const addActivityTableBtn = byId('addActivityTableBtn');
    const refreshBlocksBtn = byId('refreshBlocks');
    const saveBlockBtn = byId('saveBlock');
    const blockFormError = byId('blockFormError');
    const addBlockModal = byId('addBlockModal');
    const blockType = byId('blockType');
    const genericSettingsField = byId('genericSettingsField');
    const activityTableDesigner = byId('activityTableDesigner');
    const activityColumnsList = byId('activityColumnsList');
    const activityRowsList = byId('activityRowsList');
    const activityTablePreview = byId('activityTablePreview');

    if (!lessonIdInput || !blocksList || !addBlockBtn || !addBlockModal) {
        return;
    }

    const lessonId = Number.parseInt(lessonIdInput.value, 10);
    const csrf = csrfInput ? csrfInput.value : '';
    const blockModal = window.bootstrap ? new bootstrap.Modal(addBlockModal) : null;
    let blockSortable = null;
    let contentEditor = null;
    let idSequence = 0;

    const defaultActivity = () => ({
        version: 1,
        seed_key: '',
        placement_heading: '',
        prompt_header: 'Question',
        columns: [
            {
                id: nextStableId('column'),
                label: 'Your answer',
                type: 'textarea',
                required: true,
                placeholder: 'Add your response',
                width: 'md'
            }
        ],
        rows: [
            {
                id: nextStableId('row'),
                prompt: 'Add your first question or checklist item',
                help: ''
            }
        ],
        save_button: { label: 'Save Activity', style: 'success', icon: 'bi-check2-circle' },
        reset_button: { enabled: true, label: 'Clear Answers', style: 'outline-secondary', icon: 'bi-arrow-counterclockwise' },
        show_completion: true,
        success_message: 'Your activity has been saved.'
    });

    let activityState = defaultActivity();

    function nextStableId(prefix) {
        idSequence += 1;
        return `${prefix}_${Date.now().toString(36)}_${idSequence}`;
    }

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, (character) => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#39;'
        })[character]);
    }

    function toBoolean(value) {
        return value === true || value === 1 || value === '1' || value === 'true' || value === 'on';
    }

    function normalizeActivitySettings(settings) {
        const source = settings && typeof settings === 'object' ? settings : {};
        const defaults = defaultActivity();
        const columns = Array.isArray(source.columns) ? source.columns.slice(0, 8) : defaults.columns;
        const rows = Array.isArray(source.rows) ? source.rows.slice(0, 30) : defaults.rows;
        const usedColumns = new Set();
        const usedRows = new Set();

        const stable = (candidate, prefix, used) => {
            let id = String(candidate || '').toLowerCase().replace(/[^a-z0-9_-]+/g, '_').replace(/^[_-]+|[_-]+$/g, '').slice(0, 64);
            if (!id) id = nextStableId(prefix);
            const base = id;
            let suffix = 2;
            while (used.has(id)) id = `${base.slice(0, 58)}_${suffix++}`;
            used.add(id);
            return id;
        };

        return {
            version: 1,
            seed_key: String(source.seed_key || '').toLowerCase().replace(/[^a-z0-9_-]+/g, '-').replace(/^[-_]+|[-_]+$/g, '').slice(0, 80),
            placement_heading: String(source.placement_heading || '').slice(0, 120),
            prompt_header: String(source.prompt_header || defaults.prompt_header).slice(0, 120),
            columns: (columns.length ? columns : defaults.columns).map((column, index) => ({
                id: stable(column.id || column.label, `column_${index + 1}`, usedColumns),
                label: String(column.label || `Column ${index + 1}`).slice(0, 120),
                type: ['text', 'textarea', 'checkbox'].includes(column.type) ? column.type : 'text',
                required: toBoolean(column.required),
                placeholder: String(column.placeholder || '').slice(0, 160),
                width: ['sm', 'md', 'lg', 'auto'].includes(column.width) ? column.width : 'md'
            })),
            rows: (rows.length ? rows : defaults.rows).map((row, index) => ({
                id: stable(row.id || row.prompt, `row_${index + 1}`, usedRows),
                prompt: String(row.prompt || `Item ${index + 1}`).slice(0, 120),
                help: String(row.help || '').slice(0, 240)
            })),
            save_button: {
                label: String(source.save_button?.label || defaults.save_button.label).slice(0, 80),
                style: ['success', 'primary', 'warning', 'dark'].includes(source.save_button?.style) ? source.save_button.style : 'success',
                icon: 'bi-check2-circle'
            },
            reset_button: {
                enabled: source.reset_button?.enabled === undefined ? true : toBoolean(source.reset_button.enabled),
                label: String(source.reset_button?.label || defaults.reset_button.label).slice(0, 80),
                style: ['outline-secondary', 'outline-danger', 'secondary'].includes(source.reset_button?.style) ? source.reset_button.style : 'outline-secondary',
                icon: 'bi-arrow-counterclockwise'
            },
            show_completion: source.show_completion === undefined ? true : toBoolean(source.show_completion),
            success_message: String(source.success_message || defaults.success_message).slice(0, 200)
        };
    }

    async function requestJson(url, options = {}) {
        const response = await fetch(url, options);
        let payload = null;
        try {
            payload = await response.json();
        } catch (error) {
            throw new Error('The server returned an invalid response.');
        }
        if (!response.ok || !payload.success) {
            throw new Error(payload.message || 'The request could not be completed.');
        }
        return payload;
    }

    async function loadBlocks() {
        blocksList.innerHTML = '<div class="text-muted">Loading blocks...</div>';
        try {
            const payload = await requestJson(`${BASE_URL}/instructor/lesson/${lessonId}/blocks`);
            renderBlocks(payload.blocks || []);
            initSortable();
        } catch (error) {
            blocksList.innerHTML = `<div class="alert alert-danger mb-0">${escapeHtml(error.message)}</div>`;
        }
    }

    function renderBlocks(blocks) {
        blocksList.innerHTML = '';
        if (!blocks.length) {
            blocksList.innerHTML = '<div class="text-muted">No blocks yet. Use “Add Block” or “Add Interactive Table” to create the first block.</div>';
            return;
        }

        blocks.forEach((block) => {
            const settings = block.settings && typeof block.settings === 'object' ? block.settings : {};
            const isActivity = block.type === 'activity_table';
            const summary = isActivity
                ? `${Array.isArray(settings.rows) ? settings.rows.length : 0} rows × ${Array.isArray(settings.columns) ? settings.columns.length : 0} response columns`
                : String(block.content || '').replace(/<[^>]*>/g, '').slice(0, 180);
            const item = document.createElement('div');
            item.className = 'list-group-item block-item d-flex justify-content-between align-items-start mb-2';
            item.dataset.id = block.id;
            item.innerHTML = `
                <div class="d-flex align-items-start gap-3" style="min-width:0;flex:1;">
                    <button type="button" class="block-drag-handle activity-icon-btn mt-1" aria-label="Drag to reorder"><i class="bi bi-grip-vertical"></i></button>
                    <div style="min-width:0;flex:1;">
                        <div class="d-flex align-items-center flex-wrap gap-2 mb-1">
                            <strong style="color:#f0f6fc;">${escapeHtml(block.title || `[${block.type}]`)}</strong>
                            <span class="badge ${isActivity ? 'text-bg-success' : 'text-bg-secondary'}">${isActivity ? 'Interactive Table' : escapeHtml(block.type)}</span>
                            <span class="badge ${block.status === 'published' ? 'text-bg-primary' : 'text-bg-warning'}">${escapeHtml(block.status || 'draft')}</span>
                        </div>
                        <div style="color:#8b949e;font-size:.86rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">${escapeHtml(summary || 'No preview content')}</div>
                    </div>
                </div>
                <div style="margin-left:10px;display:flex;gap:6px;flex-wrap:wrap;justify-content:flex-end;">
                    <button type="button" class="btn btn-sm" data-action="edit" style="background:rgba(37,99,235,.12);color:#60a5fa;border-radius:6px;border:none;"><i class="bi bi-pencil me-1"></i>Edit</button>
                    <button type="button" class="btn btn-sm" data-action="duplicate" style="background:rgba(255,255,255,.05);color:#c9d1d9;border-radius:6px;border:none;"><i class="bi bi-copy me-1"></i>Duplicate</button>
                    <button type="button" class="btn btn-sm" data-action="delete" style="background:rgba(239,68,68,.12);color:#f87171;border-radius:6px;border:none;"><i class="bi bi-trash"></i></button>
                </div>`;
            blocksList.appendChild(item);
        });
    }

    function initSortable() {
        if (!window.Sortable || !blocksList.querySelector('.block-item')) return;
        if (blockSortable) blockSortable.destroy();
        blockSortable = new Sortable(blocksList, {
            animation: 150,
            handle: '.block-drag-handle',
            ghostClass: 'sortable-ghost',
            onEnd: reorderBlocks
        });
    }

    async function reorderBlocks() {
        const ordered = Array.from(blocksList.querySelectorAll('.block-item')).map((item) => item.dataset.id);
        try {
            await requestJson(`${BASE_URL}/instructor/lesson/${lessonId}/blocks/reorder`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ _csrf: csrf, ordered })
            });
        } catch (error) {
            showError(error.message);
            loadBlocks();
        }
    }

    function showError(message) {
        if (!blockFormError) return;
        blockFormError.textContent = message;
        blockFormError.style.display = 'block';
        blockFormError.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    function clearError() {
        if (!blockFormError) return;
        blockFormError.textContent = '';
        blockFormError.style.display = 'none';
    }

    function populateBlockForm(block) {
        byId('block_id').value = block.id || '';
        blockType.value = block.type || 'content';
        byId('blockTitle').value = block.title || '';
        byId('blockContent').value = block.content || '';
        byId('blockVideoUrl').value = block.video_url || '';
        byId('blockImage').value = block.image || '';
        byId('blockFilePath').value = block.file_path || '';
        byId('blockIcon').value = block.icon || '';
        byId('blockStatus').value = block.status || 'draft';
        byId('blockSettings').value = block.settings ? JSON.stringify(block.settings, null, 2) : '';
        activityState = normalizeActivitySettings(block.settings || {});
        syncActivityMetaToControls();
        toggleActivityDesigner();
        renderActivityDesigner();
        if (contentEditor) contentEditor.setData(block.content || '');
    }

    function resetBlockForm(type = 'content') {
        byId('block_id').value = '';
        blockType.value = type;
        byId('blockTitle').value = '';
        byId('blockContent').value = '';
        byId('blockVideoUrl').value = '';
        byId('blockImage').value = '';
        byId('blockFilePath').value = '';
        byId('blockIcon').value = type === 'activity_table' ? 'bi-table' : '';
        byId('blockStatus').value = 'draft';
        byId('blockSettings').value = '';
        activityState = defaultActivity();
        syncActivityMetaToControls();
        toggleActivityDesigner();
        renderActivityDesigner();
        clearError();
        if (contentEditor) contentEditor.setData('');
    }

    function toggleActivityDesigner() {
        const active = blockType.value === 'activity_table';
        activityTableDesigner.style.display = active ? 'block' : 'none';
        genericSettingsField.style.display = active ? 'none' : 'block';
        byId('blockContent').closest('.col-12').querySelector('label').textContent = active ? 'Instructions Above the Table' : 'Content';
    }

    function syncActivityMetaToControls() {
        byId('activityPromptHeader').value = activityState.prompt_header;
        byId('activitySuccessMessage').value = activityState.success_message;
        byId('activitySaveLabel').value = activityState.save_button.label;
        byId('activitySaveStyle').value = activityState.save_button.style;
        byId('activityResetLabel').value = activityState.reset_button.label;
        byId('activityResetStyle').value = activityState.reset_button.style;
        byId('activityResetEnabled').checked = activityState.reset_button.enabled;
        byId('activityShowCompletion').checked = activityState.show_completion;
    }

    function syncActivityMetaFromControls() {
        activityState.prompt_header = byId('activityPromptHeader').value.trim().slice(0, 120) || 'Question';
        activityState.success_message = byId('activitySuccessMessage').value.trim().slice(0, 200) || 'Your activity has been saved.';
        activityState.save_button.label = byId('activitySaveLabel').value.trim().slice(0, 80) || 'Save Activity';
        activityState.save_button.style = byId('activitySaveStyle').value;
        activityState.reset_button.label = byId('activityResetLabel').value.trim().slice(0, 80) || 'Clear Answers';
        activityState.reset_button.style = byId('activityResetStyle').value;
        activityState.reset_button.enabled = byId('activityResetEnabled').checked;
        activityState.show_completion = byId('activityShowCompletion').checked;
    }

    function renderActivityDesigner() {
        if (!activityColumnsList || !activityRowsList) return;
        renderActivityColumns();
        renderActivityRows();
        renderActivityPreview();
    }

    function renderActivityColumns() {
        activityColumnsList.innerHTML = activityState.columns.map((column, index) => `
            <div class="activity-config-card" data-index="${index}">
                <span class="activity-config-number">${index + 1}</span>
                <input class="activity-mini-input" data-field="label" maxlength="120" value="${escapeHtml(column.label)}" placeholder="Column heading" aria-label="Column heading">
                <select class="activity-mini-input" data-field="type" aria-label="Input type">
                    <option value="text" ${column.type === 'text' ? 'selected' : ''}>Short text</option>
                    <option value="textarea" ${column.type === 'textarea' ? 'selected' : ''}>Long text</option>
                    <option value="checkbox" ${column.type === 'checkbox' ? 'selected' : ''}>Checkbox</option>
                </select>
                <input class="activity-mini-input" data-field="placeholder" maxlength="160" value="${escapeHtml(column.placeholder)}" placeholder="Placeholder" ${column.type === 'checkbox' ? 'disabled' : ''} aria-label="Placeholder">
                <label class="activity-required"><input type="checkbox" data-field="required" ${column.required ? 'checked' : ''}> Required</label>
                <div class="d-flex gap-1">
                    <button type="button" class="activity-icon-btn" data-column-action="up" title="Move left" ${index === 0 ? 'disabled' : ''}><i class="bi bi-arrow-left"></i></button>
                    <button type="button" class="activity-icon-btn" data-column-action="down" title="Move right" ${index === activityState.columns.length - 1 ? 'disabled' : ''}><i class="bi bi-arrow-right"></i></button>
                    <button type="button" class="activity-icon-btn danger" data-column-action="remove" title="Remove column" ${activityState.columns.length === 1 ? 'disabled' : ''}><i class="bi bi-trash"></i></button>
                </div>
            </div>`).join('');
    }

    function renderActivityRows() {
        activityRowsList.innerHTML = activityState.rows.map((row, index) => `
            <div class="activity-config-card activity-row-card" data-index="${index}">
                <span class="activity-config-number">${index + 1}</span>
                <input class="activity-mini-input" data-field="prompt" maxlength="120" value="${escapeHtml(row.prompt)}" placeholder="Question or checklist item" aria-label="Row question">
                <input class="activity-mini-input" data-field="help" maxlength="240" value="${escapeHtml(row.help)}" placeholder="Optional help text" aria-label="Row help text">
                <div class="d-flex gap-1">
                    <button type="button" class="activity-icon-btn" data-row-action="up" title="Move up" ${index === 0 ? 'disabled' : ''}><i class="bi bi-arrow-up"></i></button>
                    <button type="button" class="activity-icon-btn" data-row-action="down" title="Move down" ${index === activityState.rows.length - 1 ? 'disabled' : ''}><i class="bi bi-arrow-down"></i></button>
                    <button type="button" class="activity-icon-btn danger" data-row-action="remove" title="Remove row" ${activityState.rows.length === 1 ? 'disabled' : ''}><i class="bi bi-trash"></i></button>
                </div>
            </div>`).join('');
    }

    function renderActivityPreview() {
        syncActivityMetaFromControls();
        const headings = activityState.columns.map((column) => `<th>${escapeHtml(column.label)}${column.required ? ' <span class="text-danger">*</span>' : ''}</th>`).join('');
        const rows = activityState.rows.map((row) => {
            const cells = activityState.columns.map((column) => {
                if (column.type === 'checkbox') return '<td><div class="preview-check"></div></td>';
                return `<td><div class="preview-field">${escapeHtml(column.placeholder || (column.type === 'textarea' ? 'Long written response' : 'Written response'))}</div></td>`;
            }).join('');
            return `<tr><td>${escapeHtml(row.prompt)}${row.help ? `<small class="d-block text-muted mt-1">${escapeHtml(row.help)}</small>` : ''}</td>${cells}</tr>`;
        }).join('');

        activityTablePreview.innerHTML = `
            <table><thead><tr><th>${escapeHtml(activityState.prompt_header)}</th>${headings}</tr></thead><tbody>${rows}</tbody></table>
            <div class="d-flex align-items-center gap-2 flex-wrap p-3">
                <button type="button" class="btn btn-${escapeHtml(activityState.save_button.style)}"><i class="bi ${escapeHtml(activityState.save_button.icon)} me-1"></i>${escapeHtml(activityState.save_button.label)}</button>
                ${activityState.reset_button.enabled ? `<button type="button" class="btn btn-${escapeHtml(activityState.reset_button.style)}"><i class="bi ${escapeHtml(activityState.reset_button.icon)} me-1"></i>${escapeHtml(activityState.reset_button.label)}</button>` : ''}
                ${activityState.show_completion ? '<span class="text-muted small ms-auto">0% required fields completed</span>' : ''}
            </div>`;
    }

    function moveItem(items, index, direction) {
        const target = index + direction;
        if (target < 0 || target >= items.length) return;
        [items[index], items[target]] = [items[target], items[index]];
    }

    async function editBlock(id) {
        clearError();
        try {
            const payload = await requestJson(`${BASE_URL}/instructor/lesson/block/${id}`);
            populateBlockForm(payload.block);
            byId('addBlockModal').querySelector('.modal-title').textContent = payload.block.type === 'activity_table' ? 'Edit Interactive Activity Table' : 'Edit Block';
            blockModal?.show();
            setTimeout(initContentEditor, 120);
        } catch (error) {
            alert(error.message);
        }
    }

    async function saveBlock() {
        clearError();
        const blockId = byId('block_id').value;
        let settings;
        if (blockType.value === 'activity_table') {
            syncActivityMetaFromControls();
            if (!activityState.columns.length || !activityState.rows.length) {
                showError('Add at least one response column and one row.');
                return;
            }
            settings = activityState;
        } else {
            const rawSettings = byId('blockSettings').value.trim();
            if (rawSettings) {
                try {
                    settings = JSON.parse(rawSettings);
                } catch (error) {
                    showError('Settings must be valid JSON.');
                    return;
                }
            } else {
                settings = {};
            }
        }

        const content = contentEditor ? contentEditor.getData().trim() : byId('blockContent').value.trim();
        const payload = {
            _csrf: csrf,
            type: blockType.value,
            title: byId('blockTitle').value.trim(),
            content,
            video_url: byId('blockVideoUrl').value.trim(),
            image: byId('blockImage').value.trim(),
            file_path: byId('blockFilePath').value.trim(),
            icon: byId('blockIcon').value.trim(),
            status: byId('blockStatus').value,
            settings
        };

        if (!payload.title && !payload.content) {
            showError('Add a title or instructions before saving.');
            return;
        }

        const url = blockId
            ? `${BASE_URL}/instructor/lesson/block/${blockId}/update`
            : `${BASE_URL}/instructor/lesson/${lessonId}/blocks`;

        saveBlockBtn.disabled = true;
        saveBlockBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Saving';
        try {
            await requestJson(url, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });
            blockModal?.hide();
            resetBlockForm();
            await loadBlocks();
        } catch (error) {
            showError(error.message);
        } finally {
            saveBlockBtn.disabled = false;
            saveBlockBtn.innerHTML = '<i class="bi bi-save me-1"></i>Save Block';
        }
    }

    async function deleteBlock(id) {
        if (!window.confirm('Delete this block and any saved learner responses?')) return;
        try {
            await requestJson(`${BASE_URL}/instructor/lesson/block/${id}/delete`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ _csrf: csrf })
            });
            await loadBlocks();
        } catch (error) {
            alert(error.message);
        }
    }

    async function duplicateBlock(id) {
        try {
            await requestJson(`${BASE_URL}/instructor/lesson/block/${id}/duplicate`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ _csrf: csrf })
            });
            await loadBlocks();
        } catch (error) {
            alert(error.message);
        }
    }

    function initContentEditor() {
        const field = byId('blockContent');
        if (!field || !window.ClassicEditor) return;
        if (contentEditor) {
            contentEditor.setData(field.value || '');
            return;
        }
        window.ClassicEditor.create(field, {
            toolbar: {
                items: ['heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', '|', 'blockQuote', 'insertTable', '|', 'undo', 'redo']
            }
        }).then((editor) => {
            contentEditor = editor;
        }).catch((error) => console.warn('Block content editor could not be started.', error));
    }

    blocksList.addEventListener('click', (event) => {
        const button = event.target.closest('button[data-action]');
        if (!button) return;
        const id = button.closest('.block-item')?.dataset.id;
        if (!id) return;
        if (button.dataset.action === 'edit') editBlock(id);
        if (button.dataset.action === 'duplicate') duplicateBlock(id);
        if (button.dataset.action === 'delete') deleteBlock(id);
    });

    activityColumnsList?.addEventListener('input', (event) => {
        const card = event.target.closest('[data-index]');
        if (!card) return;
        const index = Number.parseInt(card.dataset.index, 10);
        const field = event.target.dataset.field;
        const column = activityState.columns[index];
        if (!column || !field) return;
        column[field] = field === 'required' ? event.target.checked : event.target.value;
        renderActivityPreview();
    });

    activityColumnsList?.addEventListener('change', (event) => {
        if (event.target.dataset.field === 'type') {
            const card = event.target.closest('[data-index]');
            const index = Number.parseInt(card.dataset.index, 10);
            activityState.columns[index].type = event.target.value;
            if (event.target.value === 'checkbox') activityState.columns[index].placeholder = '';
            renderActivityColumns();
            renderActivityPreview();
        }
    });

    activityColumnsList?.addEventListener('click', (event) => {
        const button = event.target.closest('[data-column-action]');
        if (!button) return;
        const index = Number.parseInt(button.closest('[data-index]').dataset.index, 10);
        if (button.dataset.columnAction === 'up') moveItem(activityState.columns, index, -1);
        if (button.dataset.columnAction === 'down') moveItem(activityState.columns, index, 1);
        if (button.dataset.columnAction === 'remove' && activityState.columns.length > 1) activityState.columns.splice(index, 1);
        renderActivityDesigner();
    });

    activityRowsList?.addEventListener('input', (event) => {
        const card = event.target.closest('[data-index]');
        if (!card) return;
        const index = Number.parseInt(card.dataset.index, 10);
        const field = event.target.dataset.field;
        const row = activityState.rows[index];
        if (!row || !field) return;
        row[field] = event.target.value;
        renderActivityPreview();
    });

    activityRowsList?.addEventListener('click', (event) => {
        const button = event.target.closest('[data-row-action]');
        if (!button) return;
        const index = Number.parseInt(button.closest('[data-index]').dataset.index, 10);
        if (button.dataset.rowAction === 'up') moveItem(activityState.rows, index, -1);
        if (button.dataset.rowAction === 'down') moveItem(activityState.rows, index, 1);
        if (button.dataset.rowAction === 'remove' && activityState.rows.length > 1) activityState.rows.splice(index, 1);
        renderActivityDesigner();
    });

    byId('addActivityColumn')?.addEventListener('click', () => {
        if (activityState.columns.length >= 8) {
            showError('You can add up to 8 response columns.');
            return;
        }
        activityState.columns.push({ id: nextStableId('column'), label: `Column ${activityState.columns.length + 1}`, type: 'text', required: false, placeholder: 'Add your response', width: 'md' });
        renderActivityDesigner();
    });

    byId('addActivityRow')?.addEventListener('click', () => {
        if (activityState.rows.length >= 30) {
            showError('You can add up to 30 rows.');
            return;
        }
        activityState.rows.push({ id: nextStableId('row'), prompt: `Item ${activityState.rows.length + 1}`, help: '' });
        renderActivityDesigner();
    });

    ['activityPromptHeader', 'activitySuccessMessage', 'activitySaveLabel', 'activitySaveStyle', 'activityResetLabel', 'activityResetStyle', 'activityResetEnabled', 'activityShowCompletion'].forEach((id) => {
        byId(id)?.addEventListener('input', renderActivityPreview);
        byId(id)?.addEventListener('change', renderActivityPreview);
    });

    blockType.addEventListener('change', () => {
        toggleActivityDesigner();
        if (blockType.value === 'activity_table') renderActivityDesigner();
    });

    addBlockBtn.addEventListener('click', () => {
        resetBlockForm('content');
        addBlockModal.querySelector('.modal-title').textContent = 'Add Block';
        blockModal?.show();
        setTimeout(initContentEditor, 120);
    });

    addActivityTableBtn?.addEventListener('click', () => {
        resetBlockForm('activity_table');
        byId('blockTitle').value = 'Interactive Activity';
        byId('blockStatus').value = 'published';
        addBlockModal.querySelector('.modal-title').textContent = 'Add Interactive Activity Table';
        blockModal?.show();
        setTimeout(initContentEditor, 120);
    });

    saveBlockBtn?.addEventListener('click', saveBlock);
    refreshBlocksBtn?.addEventListener('click', loadBlocks);

    addBlockModal.addEventListener('shown.bs.modal', () => {
        toggleActivityDesigner();
        if (blockType.value === 'activity_table') renderActivityDesigner();
    });

    resetBlockForm();
    loadBlocks();
})();
