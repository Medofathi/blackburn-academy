(function () {
    'use strict';

    const BASE_URL = (window.BASE_URL || '').replace(/\/$/, '');
    if (!BASE_URL) return;

    const cards = Array.from(document.querySelectorAll('[data-activity-block][data-interactive="1"]'));
    if (!cards.length) return;

    let hasUnsavedChanges = false;

    function setStatus(card, message, state = '') {
        const status = card.querySelector('[data-activity-status]');
        if (!status) return;
        status.classList.remove('is-success', 'is-error');
        if (state) status.classList.add(`is-${state}`);
        const icon = state === 'success' ? 'bi-cloud-check' : state === 'error' ? 'bi-exclamation-circle' : 'bi-pencil';
        status.innerHTML = `<i class="bi ${icon} me-1"></i>${escapeHtml(message)}`;
    }

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, (character) => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
        })[character]);
    }

    function collectResponses(card) {
        const responses = {};
        card.querySelectorAll('[data-response-key]').forEach((input) => {
            responses[input.dataset.responseKey] = input.type === 'checkbox' ? input.checked : input.value;
        });
        return responses;
    }

    function localCompletion(card) {
        const required = Array.from(card.querySelectorAll('[data-response-key][required]'));
        if (!required.length) return 100;
        const completed = required.filter((input) => input.type === 'checkbox' ? input.checked : input.value.trim() !== '').length;
        return Math.round((completed / required.length) * 100);
    }

    function renderCompletion(card, percent, complete = false) {
        const value = card.querySelector('.lesson-activity-completion-value');
        const progress = card.querySelector('[data-activity-progress-bar]');
        if (value) value.textContent = `${percent}%`;
        if (progress) progress.style.width = `${Math.max(0, Math.min(100, percent))}%`;
        card.classList.toggle('is-complete', Boolean(complete));
    }

    async function postJson(path, payload) {
        const response = await fetch(`${BASE_URL}${path}`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });
        let body;
        try {
            body = await response.json();
        } catch (error) {
            throw new Error('The server returned an invalid response.');
        }
        if (!response.ok || !body.success) {
            throw new Error(body.message || 'The activity could not be saved.');
        }
        return body;
    }

    function setButtonLoading(button, loading, label) {
        if (!button) return;
        if (loading) {
            button.dataset.originalHtml = button.innerHTML;
            button.disabled = true;
            button.innerHTML = `<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>${escapeHtml(label)}`;
        } else {
            button.disabled = false;
            if (button.dataset.originalHtml) button.innerHTML = button.dataset.originalHtml;
        }
    }

    cards.forEach((card) => {
        const form = card.querySelector('[data-activity-form]');
        const saveButton = card.querySelector('[data-activity-save]');
        const resetButton = card.querySelector('[data-activity-reset]');
        const csrf = card.querySelector('[data-activity-csrf]')?.value || '';
        const blockId = Number.parseInt(card.dataset.activityBlock || '0', 10);
        let dirty = false;

        if (!form || !blockId) return;

        form.addEventListener('input', () => {
            dirty = true;
            card.dataset.activityDirty = '1';
            hasUnsavedChanges = true;
            const percent = localCompletion(card);
            renderCompletion(card, percent, percent === 100);
            setStatus(card, 'Unsaved changes');
        });

        form.addEventListener('change', () => {
            dirty = true;
            card.dataset.activityDirty = '1';
            hasUnsavedChanges = true;
            const percent = localCompletion(card);
            renderCompletion(card, percent, percent === 100);
            setStatus(card, 'Unsaved changes');
        });

        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            setButtonLoading(saveButton, true, 'Saving');
            setStatus(card, 'Saving your responses…');
            try {
                const result = await postJson('/lesson/activity/save', {
                    _csrf: csrf,
                    block_id: blockId,
                    responses: collectResponses(card)
                });
                dirty = false;
                card.dataset.activityDirty = '0';
                hasUnsavedChanges = cards.some((item) => item.dataset.activityDirty === '1');
                renderCompletion(card, Number(result.completion_percent || 0), Boolean(result.is_complete));
                setStatus(card, result.message || 'Your activity has been saved.', 'success');
            } catch (error) {
                setStatus(card, error.message, 'error');
            } finally {
                setButtonLoading(saveButton, false, 'Save Activity');
            }
        });

        resetButton?.addEventListener('click', async () => {
            if (!window.confirm('Clear every saved answer in this activity?')) return;
            setButtonLoading(resetButton, true, 'Clearing');
            setStatus(card, 'Clearing saved answers…');
            try {
                const result = await postJson('/lesson/activity/reset', {
                    _csrf: csrf,
                    block_id: blockId
                });
                card.querySelectorAll('[data-response-key]').forEach((input) => {
                    if (input.type === 'checkbox') input.checked = false;
                    else input.value = '';
                });
                dirty = false;
                card.dataset.activityDirty = '0';
                hasUnsavedChanges = cards.some((item) => item.dataset.activityDirty === '1');
                renderCompletion(card, 0, false);
                setStatus(card, result.message || 'Your saved answers have been cleared.', 'success');
            } catch (error) {
                setStatus(card, error.message, 'error');
            } finally {
                setButtonLoading(resetButton, false, 'Clear Answers');
            }
        });

    });

    window.addEventListener('beforeunload', (event) => {
        if (!hasUnsavedChanges) return;
        event.preventDefault();
        event.returnValue = '';
    });
})();
