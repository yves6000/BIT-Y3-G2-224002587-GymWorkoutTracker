/**
 * Gym Workout Tracker — Vanilla JavaScript Enhancements
 * Handles mobile navigation, dynamic workout exercise rows, Fetch JSON API calls,
 * confirmation modals, form validation, and browser target persistence.
 */

(function () {
    'use strict';

    const baseMeta = document.querySelector('meta[name="app-base-url"]');
    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
    const BASE_URL = baseMeta ? baseMeta.getAttribute('content').replace(/\/$/, '') : '';
    const CSRF_TOKEN = csrfMeta ? csrfMeta.getAttribute('content') : '';

    function apiUrl(path) {
        const clean = '/' + String(path).replace(/^\/+/, '');
        return BASE_URL + clean;
    }

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    /* ----------------------------------------------------------------------
       1. Mobile Navigation Drawer
       ---------------------------------------------------------------------- */
    const mobileToggle = document.getElementById('mobileNavToggle');
    const mobileDrawer = document.getElementById('mobileNavDrawer') || document.getElementById('landingMobileNav');

    if (mobileToggle && mobileDrawer) {
        mobileToggle.addEventListener('click', function () {
            const isExpanded = mobileToggle.getAttribute('aria-expanded') === 'true';
            mobileToggle.setAttribute('aria-expanded', String(!isExpanded));
            mobileDrawer.hidden = isExpanded;
        });

        mobileDrawer.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                mobileDrawer.hidden = true;
                mobileToggle.setAttribute('aria-expanded', 'false');
            });
        });
    }

    /* ----------------------------------------------------------------------
       2. Confirmation Modal for Destructive / Role Forms
       ---------------------------------------------------------------------- */
    const confirmModal = document.getElementById('confirmModal');
    const confirmMessage = document.getElementById('confirmModalMessage');
    const confirmCancel = document.getElementById('confirmModalCancel');
    const confirmAccept = document.getElementById('confirmModalAccept');
    let pendingConfirmForm = null;

    function closeConfirmModal() {
        if (!confirmModal) return;
        confirmModal.hidden = true;
        confirmModal.setAttribute('aria-hidden', 'true');
        pendingConfirmForm = null;
    }

    document.addEventListener('submit', function (event) {
        const form = event.target;
        if (!(form instanceof HTMLFormElement)) return;
        const message = form.getAttribute('data-confirm');
        if (!message || form.dataset.confirmed === 'true') return;

        event.preventDefault();
        if (!confirmModal || !confirmMessage) {
            if (window.confirm(message)) {
                form.dataset.confirmed = 'true';
                form.submit();
            }
            return;
        }

        pendingConfirmForm = form;
        confirmMessage.textContent = message;
        confirmModal.hidden = false;
        confirmModal.setAttribute('aria-hidden', 'false');
    });

    if (confirmCancel) {
        confirmCancel.addEventListener('click', closeConfirmModal);
    }

    if (confirmAccept) {
        confirmAccept.addEventListener('click', function () {
            if (pendingConfirmForm) {
                pendingConfirmForm.dataset.confirmed = 'true';
                pendingConfirmForm.submit();
            }
            closeConfirmModal();
        });
    }

    if (confirmModal) {
        confirmModal.addEventListener('click', function (event) {
            if (event.target === confirmModal) {
                closeConfirmModal();
            }
        });
    }

    /* ----------------------------------------------------------------------
       3. Exercise Detail Modal (Fetch API -> /api/exercises.php?id=...)
       ---------------------------------------------------------------------- */
    const exerciseModal = document.getElementById('exerciseModal');
    const exerciseModalBadge = document.getElementById('exerciseModalBadge');
    const exerciseModalTitle = document.getElementById('exerciseModalTitle');
    const exerciseModalDesc = document.getElementById('exerciseModalDesc');
    const exerciseModalClose = document.getElementById('exerciseModalClose');
    const exerciseModalOk = document.getElementById('exerciseModalOk');

    function closeExerciseModal() {
        if (!exerciseModal) return;
        exerciseModal.hidden = true;
        exerciseModal.setAttribute('aria-hidden', 'true');
    }

    async function openExerciseDetail(exerciseId) {
        if (!exerciseModal) return;
        exerciseModalTitle.textContent = 'Loading exercise...';
        exerciseModalBadge.textContent = 'Please wait';
        exerciseModalDesc.textContent = '';
        exerciseModal.hidden = false;
        exerciseModal.setAttribute('aria-hidden', 'false');

        try {
            const response = await fetch(apiUrl('/api/exercises.php?id=' + encodeURIComponent(exerciseId)), {
                headers: { Accept: 'application/json' },
            });
            const payload = await response.json();
            if (!response.ok || !payload.success || !payload.data) {
                throw new Error(payload.error || 'Unable to fetch exercise details.');
            }
            exerciseModalBadge.textContent = payload.data.muscle_group;
            exerciseModalTitle.textContent = payload.data.name;
            exerciseModalDesc.textContent = payload.data.description;
        } catch (err) {
            exerciseModalBadge.textContent = 'Error';
            exerciseModalTitle.textContent = 'Exercise Unavailable';
            exerciseModalDesc.textContent = err.message || 'Could not load exercise information.';
        }
    }

    document.addEventListener('click', function (event) {
        const trigger = event.target.closest('[data-exercise-modal]');
        if (!trigger) return;
        const exerciseId = trigger.getAttribute('data-exercise-modal');
        if (exerciseId) {
            openExerciseDetail(exerciseId);
        }
    });

    if (exerciseModalClose) exerciseModalClose.addEventListener('click', closeExerciseModal);
    if (exerciseModalOk) exerciseModalOk.addEventListener('click', closeExerciseModal);
    if (exerciseModal) {
        exerciseModal.addEventListener('click', function (event) {
            if (event.target === exerciseModal) closeExerciseModal();
        });
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeConfirmModal();
            closeExerciseModal();
        }
    });

    /* ----------------------------------------------------------------------
       4. Live Exercise Search & Filtering via Fetch API
       ---------------------------------------------------------------------- */
    const liveFilterForm = document.querySelector('[data-live-exercises]');
    if (liveFilterForm) {
        const mode = liveFilterForm.getAttribute('data-live-exercises');
        const searchInput = document.getElementById('exerciseSearchInput');
        const muscleSelect = document.getElementById('exerciseMuscleFilter');
        const countLabel = document.getElementById('exerciseVisibleCount');
        const exerciseGrid = document.getElementById('exerciseGrid');
        const adminTableBody = document.getElementById('adminExerciseTableBody');
        let debounceTimer = null;

        async function fetchFilteredExercises() {
            const q = searchInput ? searchInput.value.trim() : '';
            const muscle = muscleSelect ? muscleSelect.value.trim() : '';
            const params = new URLSearchParams();
            if (q) params.set('q', q);
            if (muscle) params.set('muscle_group', muscle);

            try {
                const res = await fetch(apiUrl('/api/exercises.php?' + params.toString()), {
                    headers: { Accept: 'application/json' },
                });
                const payload = await res.json();
                if (!res.ok || !payload.success) return;

                const items = Array.isArray(payload.data) ? payload.data : [];
                if (countLabel) countLabel.textContent = String(items.length);

                if (mode === 'member' && exerciseGrid) {
                    if (items.length === 0) {
                        exerciseGrid.innerHTML =
                            '<div class="card empty-state-card grid-span-all">' +
                            '<h3>No exercises match your filters</h3>' +
                            '<p class="muted-text">Try clearing your search or selecting a different muscle group.</p>' +
                            '</div>';
                    } else {
                        exerciseGrid.innerHTML = items
                            .map(function (ex) {
                                return (
                                    '<article class="card exercise-card">' +
                                    '  <div class="exercise-card-top">' +
                                    '    <span class="badge badge-green">' + escapeHtml(ex.muscle_group) + '</span>' +
                                    '  </div>' +
                                    '  <h3 class="card-title">' + escapeHtml(ex.name) + '</h3>' +
                                    '  <p class="card-desc">' + escapeHtml(ex.description) + '</p>' +
                                    '  <div class="exercise-card-footer">' +
                                    '    <button type="button" class="btn btn-sm btn-secondary-outline" data-exercise-modal="' +
                                    Number(ex.exercise_id) +
                                    '">View Details</button>' +
                                    '  </div>' +
                                    '</article>'
                                );
                            })
                            .join('');
                    }
                } else if (mode === 'admin' && adminTableBody) {
                    if (items.length === 0) {
                        adminTableBody.innerHTML =
                            '<tr><td colspan="5" class="text-center muted-text">No exercises found matching your criteria.</td></tr>';
                    } else {
                        adminTableBody.innerHTML = items
                            .map(function (ex) {
                                const shortDesc =
                                    ex.description.length > 95
                                        ? ex.description.slice(0, 94) + '…'
                                        : ex.description;
                                return (
                                    '<tr>' +
                                    '  <td>#' + Number(ex.exercise_id) + '</td>' +
                                    '  <td><strong>' + escapeHtml(ex.name) + '</strong></td>' +
                                    '  <td><span class="badge badge-green">' + escapeHtml(ex.muscle_group) + '</span></td>' +
                                    '  <td class="cell-notes">' + escapeHtml(shortDesc) + '</td>' +
                                    '  <td class="text-right nowrap">' +
                                    '    <div class="table-actions">' +
                                    '      <a href="' + escapeHtml(apiUrl('/admin/exercises/edit?id=' + Number(ex.exercise_id))) + '" class="btn btn-sm btn-secondary-outline">Edit</a>' +
                                    '      <form method="POST" action="' + escapeHtml(apiUrl('/admin/exercises/delete')) + '" class="inline-form" data-confirm="Delete exercise \'' + escapeHtml(ex.name) + '\'? Exercises already used in member workouts cannot be deleted.">' +
                                    '        <input type="hidden" name="csrf_token" value="' + escapeHtml(CSRF_TOKEN) + '">' +
                                    '        <input type="hidden" name="exercise_id" value="' + Number(ex.exercise_id) + '">' +
                                    '        <button type="submit" class="btn btn-sm btn-danger-outline">Delete</button>' +
                                    '      </form>' +
                                    '    </div>' +
                                    '  </td>' +
                                    '</tr>'
                                );
                            })
                            .join('');
                    }
                }
            } catch (e) {
                // Keep server-rendered state if network error occurs
            }
        }

        if (searchInput) {
            searchInput.addEventListener('input', function () {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(fetchFilteredExercises, 220);
            });
        }

        if (muscleSelect) {
            muscleSelect.addEventListener('change', fetchFilteredExercises);
        }
    }

    /* ----------------------------------------------------------------------
       5. Dynamic Workout Form (Add/Remove Exercise Rows + API Description Preview)
       ---------------------------------------------------------------------- */
    const workoutForm = document.getElementById('workoutForm');
    const rowsContainer = document.getElementById('exerciseRowsContainer');
    const addRowBtn = document.getElementById('addExerciseRowBtn');
    const rowTemplate = document.getElementById('exerciseRowTemplate');
    const exerciseCache = new Map();

    async function loadExerciseCatalogOnce() {
        if (exerciseCache.size > 0) return;
        try {
            const res = await fetch(apiUrl('/api/exercises.php'), {
                headers: { Accept: 'application/json' },
            });
            const payload = await res.json();
            if (res.ok && payload.success && Array.isArray(payload.data)) {
                payload.data.forEach(function (ex) {
                    exerciseCache.set(String(ex.exercise_id), ex);
                });
            }
        } catch (e) {
            // Non-blocking enhancement
        }
    }

    function updateRowPreview(selectEl) {
        const row = selectEl.closest('[data-exercise-row]');
        if (!row) return;
        const hint = row.querySelector('[data-exercise-preview]');
        if (!hint) return;

        const id = selectEl.value;
        if (!id) {
            hint.textContent = '';
            return;
        }

        const cached = exerciseCache.get(String(id));
        if (cached) {
            hint.textContent = cached.muscle_group + ' — ' + cached.description;
        } else {
            const selectedOption = selectEl.options[selectEl.selectedIndex];
            const muscle = selectedOption ? selectedOption.getAttribute('data-muscle') : '';
            hint.textContent = muscle ? 'Target muscle group: ' + muscle : '';
        }
    }

    function refreshRemoveButtons() {
        if (!rowsContainer) return;
        const rows = rowsContainer.querySelectorAll('[data-exercise-row]');
        rows.forEach(function (row) {
            const btn = row.querySelector('.remove-exercise-row');
            if (btn) {
                btn.disabled = rows.length <= 1;
            }
        });
    }

    if (workoutForm && rowsContainer && addRowBtn && rowTemplate) {
        loadExerciseCatalogOnce().then(function () {
            rowsContainer.querySelectorAll('.exercise-select').forEach(updateRowPreview);
        });

        refreshRemoveButtons();

        addRowBtn.addEventListener('click', function () {
            const fragment = rowTemplate.content.cloneNode(true);
            rowsContainer.appendChild(fragment);
            refreshRemoveButtons();
        });

        rowsContainer.addEventListener('click', function (event) {
            const btn = event.target.closest('.remove-exercise-row');
            if (!btn) return;
            const rows = rowsContainer.querySelectorAll('[data-exercise-row]');
            if (rows.length <= 1) return;
            const row = btn.closest('[data-exercise-row]');
            if (row) {
                row.remove();
                refreshRemoveButtons();
            }
        });

        rowsContainer.addEventListener('change', function (event) {
            if (event.target.classList.contains('exercise-select')) {
                updateRowPreview(event.target);
            }
        });
    }

    /* ----------------------------------------------------------------------
       6. Client-Side Form Validation Enhancements
       ---------------------------------------------------------------------- */
    document.querySelectorAll('form[data-validate-form]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            const passwordInput = form.querySelector('input[name="password"], input[name="new_password"]');
            const confirmInput = form.querySelector('input[name="confirm_password"]');

            if (passwordInput && confirmInput && passwordInput.value !== confirmInput.value) {
                event.preventDefault();
                confirmInput.setCustomValidity('Passwords do not match.');
                confirmInput.reportValidity();
                return;
            } else if (confirmInput) {
                confirmInput.setCustomValidity('');
            }

            if (!form.checkValidity()) {
                event.preventDefault();
                form.reportValidity();
            }
        });

        const confirmInput = form.querySelector('input[name="confirm_password"]');
        if (confirmInput) {
            confirmInput.addEventListener('input', function () {
                confirmInput.setCustomValidity('');
            });
        }
    });

    /* ----------------------------------------------------------------------
       7. Goal Target LocalStorage Sync (Transparent Browser Preference)
       ---------------------------------------------------------------------- */
    const goalForm = document.getElementById('goalTargetForm');
    if (goalForm) {
        goalForm.addEventListener('submit', function () {
            const weekly = document.getElementById('weekly_target');
            const monthly = document.getElementById('monthly_target');
            if (weekly && monthly) {
                try {
                    localStorage.setItem(
                        'gym_tracker_goal_targets',
                        JSON.stringify({
                            weekly: Number(weekly.value) || 4,
                            monthly: Number(monthly.value) || 16,
                        })
                    );
                } catch (e) {
                    // Ignore storage errors
                }
            }
        });
    }
})();
