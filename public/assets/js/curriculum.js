document.addEventListener('DOMContentLoaded', () => {
    const BASE_URL = window.BASE_URL || '';
    const CSRF_TOKEN = window.CSRF_TOKEN || document.getElementById('csrf_token')?.value || '';
    const modulesList = document.getElementById('modulesList');
    const createModuleForm = document.getElementById('createModuleForm');
    const createLessonForm = document.getElementById('createLessonForm');
    const expandAll = document.getElementById('expandAll');
    const collapseAll = document.getElementById('collapseAll');
    const scrollToAddModule = document.getElementById('scrollToAddModule');

    if (!modulesList || !BASE_URL) {
        return;
    }

    let lessonSortables = [];

    function ajaxFetch(url, options = {}) {
        const headers = options.headers || {};
        const defaultHeaders = {
            'X-Requested-With': 'XMLHttpRequest',
        };

        return fetch(url, {
            ...options,
            headers: {
                ...defaultHeaders,
                ...headers,
            },
            redirect: 'manual',
        }).then(async (res) => {
            const text = await res.text();
            try {
                return JSON.parse(text);
            } catch (error) {
                throw new Error('Invalid JSON response');
            }
        });
    }

    function updateLessonCounts() {
        document.querySelectorAll('.module-card').forEach((moduleCard) => {
            const moduleId = moduleCard.dataset.moduleId;
            const lessonList = moduleCard.querySelector('.lesson-list');
            const countSpan = moduleCard.querySelector('.badge');
            if (lessonList && countSpan) {
                const lessonCount = lessonList.querySelectorAll('.lesson-card').length;
                countSpan.textContent = `${lessonCount} lessons`;
            }
        });
    }

    function getModuleCard(moduleId) {
        return modulesList.querySelector(`.module-card[data-module-id="${moduleId}"]`);
    }

    function createLessonCard(lesson) {
        const card = document.createElement('div');
        card.className = 'list-group-item lesson-card d-flex align-items-center justify-content-between mb-2';
        card.dataset.lessonId = lesson.id;
        card.dataset.moduleId = lesson.section_id || 0;
        card.innerHTML = `
            <div>
                <div class="fw-semibold mb-1">${escapeHtml(lesson.title || 'Untitled Lesson')}</div>
                <div class="text-muted small">
                    ${escapeHtml(lesson.lesson_type || 'Text')} • ${escapeHtml((lesson.status || 'draft').charAt(0).toUpperCase() + (lesson.status || 'draft').slice(1))} • ${escapeHtml(lesson.duration || '—')}
                </div>
            </div>
            <div class="btn-group btn-group-sm" role="group">
                <a href="${BASE_URL}/instructor/curriculum/lesson/edit?lesson=${lesson.id}" class="btn btn-outline-primary">Edit</a>
                <button type="button" class="btn btn-outline-danger delete-lesson" data-lesson-id="${lesson.id}">Delete</button>
            </div>
        `;
        return card;
    }

    function createModuleCard(module) {
        const sectionLessons = [];
        const card = document.createElement('div');
        card.className = 'accordion-item module-card mb-3';
        card.dataset.moduleId = module.id;
        card.innerHTML = `
            <h2 class="accordion-header" id="moduleHeading${module.id}">
                <button class="accordion-button collapsed d-flex align-items-center justify-content-between" type="button" data-bs-toggle="collapse" data-bs-target="#moduleCollapse${module.id}" aria-expanded="false" aria-controls="moduleCollapse${module.id}">
                    <div class="d-flex align-items-center gap-3">
                        <span class="module-drag-handle text-muted"><i class="bi bi-arrows-move"></i></span>
                        <div>
                            <div class="fw-semibold" style="color:#0f172a;">${escapeHtml(module.title)}</div>
                            ${module.description ? `<div class="text-muted small">${escapeHtml(module.description)}</div>` : ''}
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-secondary">0 lessons</span>
                        <button type="button" class="btn btn-sm btn-outline-primary rename-module" data-module-id="${module.id}">Rename</button>
                        <button type="button" class="btn btn-sm btn-outline-danger delete-module" data-module-id="${module.id}">Delete</button>
                    </div>
                </button>
            </h2>
            <div id="moduleCollapse${module.id}" class="accordion-collapse collapse" aria-labelledby="moduleHeading${module.id}" data-bs-parent="#modulesList">
                <div class="accordion-body">
                    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                        <div class="text-muted small">Drag lessons within a module or between modules.</div>
                        <button type="button" class="btn btn-sm btn-primary add-lesson-module" data-module-id="${module.id}">Add Lesson</button>
                    </div>
                    <div class="list-group lesson-list" data-module-id="${module.id}">
                        <div class="list-group-item text-muted">No lessons in this module yet.</div>
                    </div>
                </div>
            </div>
        `;
        return card;
    }

    function ensureUnassignedModule() {
        let unassigned = getModuleCard(0);
        if (!unassigned) {
            const card = document.createElement('div');
            card.className = 'accordion-item module-card mb-3';
            card.dataset.moduleId = '0';
            card.innerHTML = `
                <h2 class="accordion-header" id="moduleHeadingUnassigned">
                    <button class="accordion-button collapsed d-flex align-items-center justify-content-between" type="button" data-bs-toggle="collapse" data-bs-target="#moduleCollapseUnassigned" aria-expanded="false" aria-controls="moduleCollapseUnassigned">
                        <div class="d-flex align-items-center gap-3">
                            <span class="module-drag-handle text-muted"><i class="bi bi-arrows-move"></i></span>
                            <div>
                                <div class="fw-semibold" style="color:#0f172a;">Unassigned Lessons</div>
                                <div class="text-muted small">Lessons without a module.</div>
                            </div>
                        </div>
                        <span class="badge bg-secondary">0 lessons</span>
                    </button>
                </h2>
                <div id="moduleCollapseUnassigned" class="accordion-collapse collapse" aria-labelledby="moduleHeadingUnassigned" data-bs-parent="#modulesList">
                    <div class="accordion-body">
                        <div class="list-group lesson-list" data-module-id="0"></div>
                    </div>
                </div>
            `;
            modulesList.appendChild(card);
            initLessonSortables();
            unassigned = card;
        }
        return unassigned;
    }

    function appendLesson(lesson) {
        const moduleId = lesson.section_id || 0;
        let moduleCard = getModuleCard(moduleId);
        if (!moduleCard) {
            moduleCard = ensureUnassignedModule();
        }
        const lessonList = moduleCard.querySelector('.lesson-list');
        if (!lessonList) return;
        const emptyNotice = lessonList.querySelector('.text-muted');
        if (emptyNotice) emptyNotice.remove();
        lessonList.appendChild(createLessonCard(lesson));
        updateLessonCounts();
        initLessonSortables();
    }

    function addModuleOption(module) {
        const lessonModuleSelect = document.getElementById('lessonModule');
        if (!lessonModuleSelect) return;
        const option = document.createElement('option');
        option.value = module.id;
        option.textContent = module.title;
        lessonModuleSelect.appendChild(option);
    }

    function escapeHtml(text) {
        return String(text || '').replace(/[&<>"]+/g, (m) => {
            return ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[m]);
        });
    }

    function cleanEmptyModules() {
        document.querySelectorAll('.module-card').forEach((card) => {
            const lessonList = card.querySelector('.lesson-list');
            if (lessonList && lessonList.children.length === 0) {
                const placeholder = document.createElement('div');
                placeholder.className = 'list-group-item text-muted';
                placeholder.textContent = 'No lessons in this module yet.';
                lessonList.appendChild(placeholder);
            }
        });
    }

    function openLessonFormForModule(moduleId) {
        const lessonModuleSelect = document.getElementById('lessonModule');
        if (lessonModuleSelect) {
            lessonModuleSelect.value = moduleId;
            lessonModuleSelect.focus();
        }
        document.getElementById('lessonTitle')?.focus();
        window.scrollTo({ top: createLessonForm.getBoundingClientRect().top + window.scrollY - 80, behavior: 'smooth' });
    }

    createModuleForm.addEventListener('submit', (event) => {
        event.preventDefault();
        const formData = new FormData(createModuleForm);
        if (!formData.get('title')?.toString().trim()) {
            alert('Please enter a module title.');
            return;
        }
        formData.set('_csrf', CSRF_TOKEN);
        ajaxFetch(`${BASE_URL}/instructor/curriculum/section/create`, {
            method: 'POST',
            body: formData,
        }).then((json) => {
            if (!json.success) {
                alert(json.message || 'Unable to create module.');
                return;
            }
            const module = json.module;
            const moduleCard = createModuleCard(module);
            modulesList.appendChild(moduleCard);
            addModuleOption(module);
            initLessonSortables();
            createModuleForm.reset();
            document.getElementById('moduleTitle')?.focus();
            updateLessonCounts();
        }).catch((error) => {
            console.error(error);
            alert('Error creating module.');
        });
    });

    createLessonForm.addEventListener('submit', (event) => {
        event.preventDefault();
        const formData = new FormData(createLessonForm);
        if (!formData.get('title')?.toString().trim()) {
            alert('Please enter a lesson title.');
            return;
        }
        formData.set('_csrf', CSRF_TOKEN);
        ajaxFetch(`${BASE_URL}/instructor/curriculum/lesson/create`, {
            method: 'POST',
            body: formData,
        }).then((json) => {
            if (!json.success) {
                alert(json.message || 'Unable to create lesson.');
                return;
            }
            if (!json.lesson) {
                alert('Lesson creation failed. Please try again.');
                return;
            }
            appendLesson(json.lesson);
            createLessonForm.reset();
            document.getElementById('lessonType')?.focus();
        }).catch((error) => {
            console.error(error);
            alert('Error creating lesson.');
        });
    });

    modulesList.addEventListener('click', (event) => {
        const target = event.target;
        const renameBtn = target.closest('.rename-module');
        const deleteBtn = target.closest('.delete-module');
        const addLessonBtn = target.closest('.add-lesson-module');
        const deleteLessonBtn = target.closest('.delete-lesson');

        if (renameBtn) {
            const moduleId = renameBtn.dataset.moduleId;
            const moduleCard = getModuleCard(moduleId);
            const currentTitle = moduleCard?.querySelector('.fw-semibold')?.textContent || '';
            const title = prompt('Rename module', currentTitle);
            if (!title || !title.trim()) return;
            const formData = new FormData();
            formData.append('_csrf', CSRF_TOKEN);
            formData.append('id', moduleId);
            formData.append('title', title.trim());
            ajaxFetch(`${BASE_URL}/instructor/curriculum/section/rename`, {
                method: 'POST',
                body: formData,
            }).then((json) => {
                if (!json.success) {
                    alert(json.message || 'Unable to rename module.');
                    return;
                }
                moduleCard.querySelector('.fw-semibold').textContent = title.trim();
                const selectOption = document.querySelector(`#lessonModule option[value="${moduleId}"]`);
                if (selectOption) selectOption.textContent = title.trim();
            }).catch((error) => {
                console.error(error);
                alert('Error renaming module.');
            });
            return;
        }

        if (deleteBtn) {
            const moduleId = deleteBtn.dataset.moduleId;
            if (!confirm('Delete module and all lessons?')) return;
            const formData = new FormData();
            formData.append('_csrf', CSRF_TOKEN);
            formData.append('id', moduleId);
            ajaxFetch(`${BASE_URL}/instructor/curriculum/section/delete`, {
                method: 'POST',
                body: formData,
            }).then((json) => {
                if (!json.success) {
                    alert(json.message || 'Unable to delete module.');
                    return;
                }
                const moduleCard = getModuleCard(moduleId);
                moduleCard?.remove();
                const selectOption = document.querySelector(`#lessonModule option[value="${moduleId}"]`);
                selectOption?.remove();
                cleanEmptyModules();
                updateLessonCounts();
            }).catch((error) => {
                console.error(error);
                alert('Error deleting module.');
            });
            return;
        }

        if (addLessonBtn) {
            const moduleId = addLessonBtn.dataset.moduleId;
            openLessonFormForModule(moduleId);
            return;
        }

        if (deleteLessonBtn && deleteLessonBtn.closest('.delete-lesson-form') === null) {
            event.preventDefault();
            const lessonId = deleteLessonBtn.dataset.lessonId;
            console.debug('Curriculum delete click', { lessonId });
            if (!confirm('Delete this lesson?')) return;
            const formData = new FormData();
            formData.append('_csrf', CSRF_TOKEN);
            formData.append('id', lessonId);
            formData.append('lesson_id', lessonId);
            ajaxFetch(`${BASE_URL}/instructor/curriculum/lesson/delete`, {
                method: 'POST',
                body: formData,
            }).then((json) => {
                if (!json.success) {
                    alert(json.message || 'Unable to delete lesson.');
                    return;
                }
                const lessonCard = modulesList.querySelector(`.lesson-card[data-lesson-id="${lessonId}"]`);
                lessonCard?.remove();
                cleanEmptyModules();
                updateLessonCounts();
            }).catch((error) => {
                console.error(error);
                alert('Error deleting lesson.');
            });
            return;
        }
    });

    modulesList.addEventListener('submit', (event) => {
        const form = event.target.closest('.delete-lesson-form');
        if (!form) return;

        event.preventDefault();
        const lessonId = form.querySelector('input[name="id"]')?.value || form.querySelector('.delete-lesson')?.dataset.lessonId;
        if (!lessonId) {
            alert('Invalid lesson.');
            return;
        }
        if (!confirm('Delete this lesson?')) return;

        const formData = new FormData(form);
        formData.set('_csrf', CSRF_TOKEN);

        ajaxFetch(`${BASE_URL}/instructor/curriculum/lesson/delete`, {
            method: 'POST',
            body: formData,
        }).then((json) => {
            if (!json.success) {
                alert(json.message || 'Unable to delete lesson.');
                return;
            }
            const lessonCard = modulesList.querySelector(`.lesson-card[data-lesson-id="${lessonId}"]`);
            lessonCard?.remove();
            cleanEmptyModules();
            updateLessonCounts();
        }).catch((error) => {
            console.error(error);
            alert('Error deleting lesson.');
        });
    });

    expandAll?.addEventListener('click', () => {
        document.querySelectorAll('.accordion-collapse').forEach((collapse) => {
            const bsCollapse = bootstrap.Collapse.getInstance(collapse);
            if (!bsCollapse) {
                new bootstrap.Collapse(collapse, { toggle: false }).show();
            } else {
                bsCollapse.show();
            }
        });
    });

    collapseAll?.addEventListener('click', () => {
        document.querySelectorAll('.accordion-collapse').forEach((collapse) => {
            const bsCollapse = bootstrap.Collapse.getInstance(collapse);
            if (!bsCollapse) {
                new bootstrap.Collapse(collapse, { toggle: false }).hide();
            } else {
                bsCollapse.hide();
            }
        });
    });

    scrollToAddModule?.addEventListener('click', () => {
        document.getElementById('moduleTitle')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
        document.getElementById('moduleTitle')?.focus();
    });

    function reorderLessons() {
        const sectionOrders = {};
        document.querySelectorAll('.lesson-list').forEach((list) => {
            sectionOrders[list.dataset.moduleId || 0] = Array.from(list.querySelectorAll('.lesson-card')).map((lesson) => lesson.dataset.lessonId);
        });
        ajaxFetch(`${BASE_URL}/instructor/curriculum/lessons/reorder`, {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({ _csrf: CSRF_TOKEN, section_orders: sectionOrders }),
        }).then((json) => {
            if (!json.success) {
                alert(json.message || 'Unable to reorder lessons.');
            } else {
                updateLessonCounts();
            }
        }).catch((error) => {
            console.error(error);
            alert('Error saving lesson order.');
        });
    }

    function initLessonSortables() {
        lessonSortables.forEach((sortable) => sortable.destroy());
        lessonSortables = [];
        document.querySelectorAll('.lesson-list').forEach((list) => {
            const sortable = new Sortable(list, {
                animation: 150,
                group: 'modules',
                handle: '.lesson-card',
                onEnd: reorderLessons,
            });
            lessonSortables.push(sortable);
        });
    }

    function reorderModules() {
        const order = Array.from(modulesList.querySelectorAll('.module-card')).map((card) => card.dataset.moduleId);
        ajaxFetch(`${BASE_URL}/instructor/curriculum/sections/reorder`, {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({ _csrf: CSRF_TOKEN, order }),
        }).then((json) => {
            if (!json.success) {
                alert(json.message || 'Unable to reorder modules.');
            }
        }).catch((error) => {
            console.error(error);
            alert('Error saving module order.');
        });
    }

    new Sortable(modulesList, {
        animation: 150,
        handle: '.module-drag-handle',
        onEnd: reorderModules,
    });

    initLessonSortables();

    function resetLessonForm() {
        createLessonForm.reset();
        const lessonModule = document.getElementById('lessonModule');
        if (lessonModule) lessonModule.value = '0';
    }

    function resetModuleForm() {
        createModuleForm.reset();
    }

    function resetBlockForm() {
        // no-op here for curriculum JS
    }

    function openBlockModal() {
        // no-op here for curriculum JS
    }

    function resetTaskForm() {
        // placeholder
    }

});
