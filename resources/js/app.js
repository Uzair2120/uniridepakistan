document.addEventListener('DOMContentLoaded', () => {
    initMobileNav();
    initSidebarDrawer();
    initCommandPalette();
    initDismissibleAlerts();
    initConfirmForms();
    initSubmitGuards();
    initCityUniversityDropdowns();
    initRepeatToggle();
    initLiveRideComposer();
    initRideChat();
    initBulkSelect();
    initScrollReveal();
    initCounters();
    initTabs();
    initShieldSimulator();
    initSavingsCalculator();
    initCampusDirectory();
});

function initMobileNav() {
    const toggles = document.querySelectorAll('[data-nav-toggle]');

    toggles.forEach((toggle) => {
        const targetSelector = toggle.getAttribute('data-nav-target');
        const menu = targetSelector
            ? document.querySelector(targetSelector)
            : document.querySelector('[data-nav-menu]');

        if (!menu) {
            return;
        }

        toggle.addEventListener('click', () => {
            const isHidden = menu.classList.contains('hidden');
            menu.classList.toggle('hidden', !isHidden);
            toggle.setAttribute('aria-expanded', isHidden ? 'true' : 'false');
        });
    });
}

function initSidebarDrawer() {
    const panel = document.querySelector('[data-sidebar-panel]');
    const backdrop = document.querySelector('[data-sidebar-backdrop]');
    const openers = document.querySelectorAll('[data-sidebar-open]');
    const closers = document.querySelectorAll('[data-sidebar-close]');

    if (!panel || !backdrop) {
        return;
    }

    const setOpen = (open) => {
        panel.classList.toggle('-translate-x-full', !open);
        backdrop.classList.toggle('hidden', !open);
        document.body.classList.toggle('overflow-hidden', open);
    };

    openers.forEach((btn) => btn.addEventListener('click', () => setOpen(true)));
    closers.forEach((btn) => btn.addEventListener('click', () => setOpen(false)));
    backdrop.addEventListener('click', () => setOpen(false));
}

function initCommandPalette() {
    const modal = document.querySelector('[data-cmd-modal]');
    if (!modal) {
        return;
    }

    const input = modal.querySelector('[data-cmd-input]');
    const items = Array.from(modal.querySelectorAll('[data-cmd-item]'));
    const emptyState = modal.querySelector('[data-cmd-empty]');
    const openers = document.querySelectorAll('[data-cmd-open]');
    const closers = modal.querySelectorAll('[data-cmd-close]');
    let activeIndex = 0;

    const visibleItems = () => items.filter((item) => !item.classList.contains('hidden'));

    const highlightActive = () => {
        const list = visibleItems();
        if (list.length === 0) {
            return;
        }
        activeIndex = Math.max(0, Math.min(activeIndex, list.length - 1));
        items.forEach((el) => {
            el.classList.remove('bg-teal-500/15', 'border-teal-400/40', 'text-white');
        });
        const current = list[activeIndex];
        if (current) {
            current.classList.add('bg-teal-500/15', 'border-teal-400/40', 'text-white');
            current.scrollIntoView({ block: 'nearest' });
        }
    };

    const filterItems = () => {
        const query = input instanceof HTMLInputElement ? input.value.trim().toLowerCase() : '';
        items.forEach((item) => {
            const keywords = (item.getAttribute('data-cmd-keywords') || item.textContent || '').toLowerCase();
            item.classList.toggle('hidden', query !== '' && !keywords.includes(query));
        });
        const list = visibleItems();
        if (emptyState) {
            emptyState.classList.toggle('hidden', list.length > 0);
        }
        activeIndex = 0;
        highlightActive();
    };

    const openPalette = () => {
        modal.classList.remove('hidden');
        if (input instanceof HTMLInputElement) {
            input.value = '';
            filterItems();
            window.requestAnimationFrame(() => input.focus());
        }
    };

    const closePalette = () => {
        modal.classList.add('hidden');
    };

    openers.forEach((btn) => btn.addEventListener('click', openPalette));
    closers.forEach((btn) => btn.addEventListener('click', closePalette));

    document.addEventListener('keydown', (event) => {
        if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k') {
            event.preventDefault();
            if (modal.classList.contains('hidden')) {
                openPalette();
            } else {
                closePalette();
            }
            return;
        }

        if (modal.classList.contains('hidden')) {
            return;
        }

        if (event.key === 'Escape') {
            event.preventDefault();
            closePalette();
            return;
        }

        const list = visibleItems();
        if (event.key === 'ArrowDown' && list.length > 0) {
            event.preventDefault();
            activeIndex = (activeIndex + 1) % list.length;
            highlightActive();
        } else if (event.key === 'ArrowUp' && list.length > 0) {
            event.preventDefault();
            activeIndex = (activeIndex - 1 + list.length) % list.length;
            highlightActive();
        } else if (event.key === 'Enter' && list[activeIndex] instanceof HTMLAnchorElement) {
            event.preventDefault();
            window.location.href = list[activeIndex].href;
        }
    });

    if (input instanceof HTMLInputElement) {
        input.addEventListener('input', filterItems);
    }
}

function initDismissibleAlerts() {
    document.querySelectorAll('[data-alert-close]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const box = btn.closest('[data-alert-box]');
            if (box) {
                box.remove();
            }
        });
    });
}

function initConfirmForms() {
    document.addEventListener('submit', (event) => {
        const form = event.target;
        if (!(form instanceof HTMLFormElement)) {
            return;
        }

        const message = form.dataset.confirm;
        if (message && !window.confirm(message)) {
            event.preventDefault();
            event.stopImmediatePropagation();
        }
    });
}

function initSubmitGuards() {
    document.addEventListener('submit', (event) => {
        const form = event.target;
        if (!(form instanceof HTMLFormElement) || event.defaultPrevented) {
            return;
        }

        if (form.dataset.noDisable === 'true') {
            return;
        }

        const submitButtons = form.querySelectorAll('button[type="submit"], input[type="submit"]');
        submitButtons.forEach((button) => {
            if (button instanceof HTMLButtonElement || button instanceof HTMLInputElement) {
                button.disabled = true;
                button.classList.add('opacity-60', 'cursor-not-allowed');
            }
        });
    });
}

function initCityUniversityDropdowns() {
    const citySelects = document.querySelectorAll('[data-city-select]');

    citySelects.forEach((citySelect) => {
        if (!(citySelect instanceof HTMLSelectElement)) {
            return;
        }

        const targetId = citySelect.dataset.universityTarget;
        const universitySelect = targetId ? document.getElementById(targetId) : null;

        if (!(universitySelect instanceof HTMLSelectElement)) {
            return;
        }

        const allowEmpty = universitySelect.dataset.allowEmpty === 'true';
        const emptyLabel = universitySelect.dataset.emptyLabel || 'Select a university';
        const urlTemplate = citySelect.dataset.universitiesUrlTemplate || '/cities/__CITY__/universities';

        const populateUniversities = async (cityId, preselectId) => {
            universitySelect.innerHTML = '';

            const placeholder = document.createElement('option');
            placeholder.value = '';
            placeholder.textContent = cityId ? emptyLabel : (allowEmpty ? emptyLabel : 'Select city first');
            universitySelect.appendChild(placeholder);

            if (!cityId) {
                universitySelect.disabled = !allowEmpty;
                return;
            }

            universitySelect.disabled = true;

            try {
                const url = urlTemplate.replace('__CITY__', encodeURIComponent(cityId));
                const response = await fetch(url, {
                    headers: {
                        Accept: 'application/json',
                    },
                });

                if (!response.ok) {
                    universitySelect.disabled = false;
                    return;
                }

                const universities = await response.json();
                if (Array.isArray(universities)) {
                    universities.forEach((uni) => {
                        const option = document.createElement('option');
                        option.value = String(uni.id);
                        option.textContent = String(uni.name);
                        if (preselectId && String(uni.id) === String(preselectId)) {
                            option.selected = true;
                        }
                        universitySelect.appendChild(option);
                    });
                }
            } catch {
                // Keep placeholder option if network fails.
            } finally {
                universitySelect.disabled = false;
            }
        };

        citySelect.addEventListener('change', () => {
            populateUniversities(citySelect.value, '');
        });

        if (citySelect.value && universitySelect.options.length <= 1) {
            populateUniversities(citySelect.value, universitySelect.dataset.selected || '');
        }
    });
}

function initRepeatToggle() {
    const toggle = document.querySelector('[data-repeat-toggle]');
    const fields = document.querySelector('[data-repeat-fields]');

    if (!(toggle instanceof HTMLInputElement) || !fields) {
        return;
    }

    const syncVisibility = () => {
        fields.classList.toggle('hidden', !toggle.checked);
    };

    toggle.addEventListener('change', syncVisibility);
    syncVisibility();
}

function initLiveRideComposer() {
    const composer = document.querySelector('[data-ride-composer]');
    if (!composer) {
        return;
    }

    const fromInput = composer.querySelector('#from_location');
    const toInput = composer.querySelector('#to_location');
    const dateInput = composer.querySelector('#ride_date');
    const timeInput = composer.querySelector('#ride_time');
    const seatsInput = composer.querySelector('#total_seats');
    const priceInput = composer.querySelector('#price_per_seat');
    const repeatToggle = composer.querySelector('[data-repeat-toggle]');
    const repeatWeeks = composer.querySelector('#repeat_weeks');
    const repeatDayBoxes = Array.from(composer.querySelectorAll('input[name="repeat_days[]"]'));
    const typeRadios = Array.from(composer.querySelectorAll('[data-ride-type-radio]'));
    const typeSelect = composer.querySelector('#ride_type');

    const previewFrom = composer.querySelector('[data-preview-from]');
    const previewTo = composer.querySelector('[data-preview-to]');
    const previewSeats = composer.querySelector('[data-preview-seats]');
    const previewPrice = composer.querySelector('[data-preview-price]');
    const previewTripTotal = composer.querySelector('[data-preview-trip-total]');
    const previewDaysCount = composer.querySelector('[data-preview-days-count]');
    const previewSeriesTotal = composer.querySelector('[data-preview-series-total]');

    const updatePreview = () => {
        const fromVal = fromInput instanceof HTMLInputElement && fromInput.value.trim()
            ? fromInput.value.trim()
            : 'Pickup Sector / Landmark';
        const toVal = toInput instanceof HTMLInputElement && toInput.value.trim()
            ? toInput.value.trim()
            : 'University Main Gate';
        const seats = Math.max(1, Math.min(6, Number(seatsInput instanceof HTMLInputElement ? seatsInput.value : 3) || 1));
        const price = Math.max(0, Number(priceInput instanceof HTMLInputElement ? priceInput.value : 0) || 0);
        const isRepeat = repeatToggle instanceof HTMLInputElement && repeatToggle.checked;
        const weeks = Number(repeatWeeks instanceof HTMLSelectElement ? repeatWeeks.value : 1) || 1;
        const checkedDays = repeatDayBoxes.filter((cb) => cb instanceof HTMLInputElement && cb.checked).length;
        const totalTrips = isRepeat ? Math.max(1, checkedDays * weeks) : 1;
        const perTripRecovery = seats * price;
        const totalRecovery = perTripRecovery * totalTrips;

        if (previewFrom) {
            previewFrom.textContent = fromVal;
        }
        if (previewTo) {
            previewTo.textContent = toVal;
        }
        if (previewSeats) {
            previewSeats.textContent = `${seats} ${seats === 1 ? 'seat' : 'seats'}`;
        }
        if (previewPrice) {
            previewPrice.textContent = price === 0 ? 'Free' : `PKR ${price.toLocaleString()}`;
        }
        if (previewTripTotal) {
            previewTripTotal.textContent = `PKR ${perTripRecovery.toLocaleString()}`;
        }
        if (previewDaysCount) {
            previewDaysCount.textContent = isRepeat
                ? `${totalTrips} scheduled ${totalTrips === 1 ? 'day' : 'days'} (${weeks}w)`
                : 'Single departure';
        }
        if (previewSeriesTotal) {
            previewSeriesTotal.textContent = `PKR ${totalRecovery.toLocaleString()}`;
        }
    };

    composer.querySelectorAll('[data-price-chip]').forEach((chip) => {
        chip.addEventListener('click', () => {
            if (priceInput instanceof HTMLInputElement) {
                priceInput.value = chip.getAttribute('data-price-chip') || '0';
                updatePreview();
            }
        });
    });

    composer.querySelectorAll('[data-seat-step]').forEach((btn) => {
        btn.addEventListener('click', () => {
            if (!(seatsInput instanceof HTMLInputElement)) {
                return;
            }
            const delta = Number(btn.getAttribute('data-seat-step') || '0');
            const next = Math.max(1, Math.min(6, (Number(seatsInput.value) || 1) + delta));
            seatsInput.value = String(next);
            updatePreview();
        });
    });

    typeRadios.forEach((radio) => {
        radio.addEventListener('change', () => {
            if (radio instanceof HTMLInputElement && radio.checked && typeSelect instanceof HTMLSelectElement) {
                typeSelect.value = radio.value;
            }
        });
    });

    [fromInput, toInput, dateInput, timeInput, seatsInput, priceInput, repeatToggle, repeatWeeks, ...repeatDayBoxes].forEach((el) => {
        if (el) {
            el.addEventListener('input', updatePreview);
            el.addEventListener('change', updatePreview);
        }
    });

    updatePreview();
}

function initRideChat() {
    const container = document.querySelector('[data-chat-container]');
    if (!container) {
        return;
    }

    const list = container.querySelector('[data-chat-messages]');
    const emptyNotice = container.querySelector('[data-chat-empty]');
    const statusBanner = container.querySelector('[data-chat-closed-banner]');
    const form = document.querySelector('[data-chat-form]');
    const bodyInput = form ? form.querySelector('textarea[name="body"]') : null;
    const errorBox = form ? form.querySelector('[data-chat-error]') : null;
    const pollUrl = container.getAttribute('data-poll-url') || '';
    const bookingId = container.getAttribute('data-booking-id');
    const currentUserId = Number(container.getAttribute('data-current-user-id') || '0');
    let lastId = Number(container.getAttribute('data-last-id') || '0');
    let isClosed = container.getAttribute('data-closed') === 'true';
    let isPolling = false;
    let isSending = false;

    const scrollToBottom = () => {
        if (list) {
            list.scrollTop = list.scrollHeight;
        }
    };

    const appendMessage = (msg) => {
        if (!list) {
            return;
        }

        const msgId = Number(msg.id);
        if (list.querySelector(`[data-message-id="${msgId}"]`)) {
            return;
        }

        if (emptyNotice) {
            emptyNotice.classList.add('hidden');
        }

        const isOwn = Number(msg.sender_id) === currentUserId;
        const wrapper = document.createElement('div');
        wrapper.setAttribute('data-message-id', String(msgId));
        wrapper.className = isOwn ? 'flex justify-end animate-fade-up' : 'flex justify-start animate-fade-up';

        const bubble = document.createElement('div');
        bubble.className = isOwn
            ? 'max-w-[82%] rounded-2xl rounded-br-sm bg-brand-gradient px-4 py-2.5 text-white shadow-sm'
            : 'max-w-[82%] rounded-2xl rounded-bl-sm border border-slate-200 bg-white px-4 py-2.5 text-slate-900 shadow-xs';

        const header = document.createElement('div');
        header.className = isOwn
            ? 'mb-1 flex items-center gap-2 text-[11px] text-teal-100'
            : 'mb-1 flex items-center gap-2 text-[11px] text-slate-500';

        const author = document.createElement('span');
        author.className = 'font-semibold';
        author.textContent = String(msg.sender_name || '');

        const time = document.createElement('span');
        time.textContent = String(msg.created_at_formatted || '');

        header.appendChild(author);
        header.appendChild(time);

        const body = document.createElement('p');
        body.className = 'whitespace-pre-wrap break-words text-sm leading-relaxed';
        body.textContent = String(msg.body || '');

        bubble.appendChild(header);
        bubble.appendChild(body);
        wrapper.appendChild(bubble);

        const existingNodes = list.querySelectorAll('[data-message-id]');
        let insertBeforeNode = null;
        for (const node of existingNodes) {
            if (Number(node.getAttribute('data-message-id') || '0') > msgId) {
                insertBeforeNode = node;
                break;
            }
        }

        if (insertBeforeNode) {
            list.insertBefore(wrapper, insertBeforeNode);
        } else {
            list.appendChild(wrapper);
        }
    };

    const setClosedState = () => {
        isClosed = true;
        if (statusBanner) {
            statusBanner.classList.remove('hidden');
        }
        if (form) {
            form.classList.add('hidden');
        }
    };

    const pollMessages = async () => {
        if (!pollUrl || isClosed || isPolling || document.visibilityState !== 'visible') {
            return;
        }

        isPolling = true;
        try {
            const separator = pollUrl.includes('?') ? '&' : '?';
            const response = await fetch(`${pollUrl}${separator}after=${encodeURIComponent(String(lastId))}`, {
                credentials: 'same-origin',
                cache: 'no-store',
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            if (!response.ok) {
                return;
            }

            const data = await response.json();
            if (Array.isArray(data.messages) && data.messages.length > 0) {
                data.messages.forEach((msg) => {
                    appendMessage(msg);
                    if (Number(msg.id) > lastId) {
                        lastId = Number(msg.id);
                    }
                });
                container.setAttribute('data-last-id', String(lastId));
                scrollToBottom();
            }

            if (data.closed) {
                setClosedState();
            }
        } catch {
            // Silently ignore transient polling errors.
        } finally {
            isPolling = false;
        }
    };

    scrollToBottom();

    if (form instanceof HTMLFormElement && bodyInput instanceof HTMLTextAreaElement) {
        bodyInput.addEventListener('keydown', (event) => {
            if (event.key === 'Enter' && !event.shiftKey) {
                event.preventDefault();
                form.requestSubmit();
            }
        });

        form.addEventListener('submit', async (event) => {
            event.preventDefault();

            if (isSending) {
                return;
            }

            const trimmed = bodyInput.value.trim();
            if (!trimmed) {
                return;
            }

            if (errorBox) {
                errorBox.textContent = '';
                errorBox.classList.add('hidden');
            }

            const csrfMeta = document.querySelector('meta[name="csrf-token"]');
            const csrfToken = csrfMeta ? csrfMeta.getAttribute('content') || '' : '';
            const submitBtn = form.querySelector('button[type="submit"]');
            const postUrl = form.getAttribute('action') || form.action;

            isSending = true;
            if (submitBtn instanceof HTMLButtonElement) {
                submitBtn.disabled = true;
                submitBtn.classList.add('opacity-60', 'cursor-not-allowed');
            }

            try {
                const response = await fetch(postUrl, {
                    method: 'POST',
                    credentials: 'same-origin',
                    cache: 'no-store',
                    headers: {
                        Accept: 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: JSON.stringify({
                        body: trimmed,
                        booking_id: bookingId ? Number(bookingId) : null,
                    }),
                });

                const payload = await response.json().catch(() => ({}));

                if (!response.ok) {
                    const message = payload.errors?.body?.[0] || payload.message || 'Unable to send message.';
                    if (errorBox) {
                        errorBox.textContent = String(message);
                        errorBox.classList.remove('hidden');
                    }
                    return;
                }

                if (payload.message) {
                    appendMessage(payload.message);
                }

                bodyInput.value = '';
                scrollToBottom();
                bodyInput.focus();
                pollMessages();
            } catch {
                if (errorBox) {
                    errorBox.textContent = 'Network error while sending message.';
                    errorBox.classList.remove('hidden');
                }
            } finally {
                isSending = false;
                if (submitBtn instanceof HTMLButtonElement) {
                    submitBtn.disabled = false;
                    submitBtn.classList.remove('opacity-60', 'cursor-not-allowed');
                }
            }
        });
    }

    if (!isClosed && pollUrl) {
        window.setInterval(pollMessages, 2000);
        window.addEventListener('focus', pollMessages);
        document.addEventListener('visibilitychange', () => {
            if (document.visibilityState === 'visible') {
                pollMessages();
            }
        });
    }
}

function initBulkSelect() {
    const containers = document.querySelectorAll('[data-bulk-container]');

    containers.forEach((container) => {
        const selectAll = container.querySelector('[data-select-all]');
        const items = Array.from(container.querySelectorAll('[data-bulk-item]'));
        const groupToggles = Array.from(container.querySelectorAll('[data-bulk-group]'));
        const submitBtn = container.querySelector('[data-bulk-submit]');
        const countLabel = container.querySelector('[data-bulk-count]');

        if (items.length === 0) {
            return;
        }

        const syncState = () => {
            const checkedCount = items.filter((cb) => cb instanceof HTMLInputElement && cb.checked).length;

            if (countLabel) {
                countLabel.textContent = `${checkedCount} selected`;
            }

            if (submitBtn instanceof HTMLButtonElement) {
                submitBtn.disabled = checkedCount === 0;
                submitBtn.classList.toggle('opacity-50', checkedCount === 0);
                submitBtn.classList.toggle('cursor-not-allowed', checkedCount === 0);
            }

            if (selectAll instanceof HTMLInputElement) {
                selectAll.checked = checkedCount > 0 && checkedCount === items.length;
                selectAll.indeterminate = checkedCount > 0 && checkedCount < items.length;
            }

            groupToggles.forEach((groupToggle) => {
                if (!(groupToggle instanceof HTMLInputElement)) {
                    return;
                }
                const groupKey = groupToggle.dataset.bulkGroup;
                const groupItems = items.filter((cb) => cb instanceof HTMLInputElement && cb.dataset.bulkMember === groupKey);
                const groupChecked = groupItems.filter((cb) => cb.checked).length;
                groupToggle.checked = groupItems.length > 0 && groupChecked === groupItems.length;
                groupToggle.indeterminate = groupChecked > 0 && groupChecked < groupItems.length;
            });
        };

        if (selectAll instanceof HTMLInputElement) {
            selectAll.addEventListener('change', () => {
                items.forEach((cb) => {
                    if (cb instanceof HTMLInputElement) {
                        cb.checked = selectAll.checked;
                    }
                });
                syncState();
            });
        }

        groupToggles.forEach((groupToggle) => {
            if (!(groupToggle instanceof HTMLInputElement)) {
                return;
            }
            groupToggle.addEventListener('change', () => {
                const groupKey = groupToggle.dataset.bulkGroup;
                items.forEach((cb) => {
                    if (cb instanceof HTMLInputElement && cb.dataset.bulkMember === groupKey) {
                        cb.checked = groupToggle.checked;
                    }
                });
                syncState();
            });
        });

        items.forEach((cb) => {
            cb.addEventListener('change', syncState);
        });

        syncState();
    });
}

function initScrollReveal() {
    const revealItems = document.querySelectorAll('[data-reveal]');
    if (revealItems.length === 0 || !('IntersectionObserver' in window)) {
        return;
    }

    document.documentElement.classList.add('js-reveal-ready');

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.08, rootMargin: '0px 0px -30px 0px' }
    );

    revealItems.forEach((item) => observer.observe(item));
}

function initCounters() {
    const counters = document.querySelectorAll('[data-counter]');
    if (counters.length === 0 || !('IntersectionObserver' in window)) {
        return;
    }

    const animateCounter = (el) => {
        const target = Number(el.getAttribute('data-counter') || '0');
        const suffix = el.getAttribute('data-counter-suffix') || '';
        const prefix = el.getAttribute('data-counter-prefix') || '';

        if (!Number.isFinite(target) || target <= 0) {
            return;
        }

        const duration = 1100;
        const start = performance.now();

        const tick = (now) => {
            const elapsed = Math.min(1, (now - start) / duration);
            const eased = 1 - Math.pow(1 - elapsed, 3);
            const current = Math.round(target * eased);
            el.textContent = `${prefix}${current.toLocaleString()}${suffix}`;
            if (elapsed < 1) {
                window.requestAnimationFrame(tick);
            }
        };

        window.requestAnimationFrame(tick);
    };

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    animateCounter(entry.target);
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.3 }
    );

    counters.forEach((counter) => observer.observe(counter));
}

function initTabs() {
    const tabGroups = document.querySelectorAll('[data-tabs]');

    tabGroups.forEach((group) => {
        const triggers = Array.from(group.querySelectorAll('[data-tab-target]'));
        const panels = Array.from(group.querySelectorAll('[data-tab-panel]'));
        const isDark = group.getAttribute('data-tabs-theme') === 'dark';

        triggers.forEach((trigger) => {
            trigger.addEventListener('click', () => {
                const target = trigger.getAttribute('data-tab-target');

                triggers.forEach((btn) => {
                    const active = btn === trigger;
                    if (isDark) {
                        btn.classList.toggle('bg-brand-gradient', active);
                        btn.classList.toggle('text-white', active);
                        btn.classList.toggle('shadow-lg', active);
                        btn.classList.toggle('text-slate-400', !active);
                    } else {
                        btn.classList.toggle('bg-teal-600', active);
                        btn.classList.toggle('text-white', active);
                        btn.classList.toggle('shadow-sm', active);
                        btn.classList.toggle('text-slate-600', !active);
                    }
                    btn.setAttribute('aria-selected', active ? 'true' : 'false');
                });

                panels.forEach((panel) => {
                    const match = panel.getAttribute('data-tab-panel') === target;
                    panel.classList.toggle('hidden', !match);
                });
            });
        });
    });
}

function initShieldSimulator() {
    const simulators = document.querySelectorAll('[data-shield-sim]');

    simulators.forEach((sim) => {
        const femaleBtn = sim.querySelector('[data-shield-mode="female"]');
        const maleBtn = sim.querySelector('[data-shield-mode="male"]');
        const femaleView = sim.querySelector('[data-shield-view="female"]');
        const maleView = sim.querySelector('[data-shield-view="male"]');

        if (!femaleBtn || !maleBtn || !femaleView || !maleView) {
            return;
        }

        const setMode = (mode) => {
            const isFemale = mode === 'female';
            femaleView.classList.toggle('hidden', !isFemale);
            maleView.classList.toggle('hidden', isFemale);

            femaleBtn.classList.toggle('bg-pink-500/25', isFemale);
            femaleBtn.classList.toggle('border-pink-400/50', isFemale);
            femaleBtn.classList.toggle('text-pink-200', isFemale);
            femaleBtn.classList.toggle('text-slate-400', !isFemale);
            femaleBtn.classList.toggle('border-white/10', !isFemale);

            maleBtn.classList.toggle('bg-red-500/25', !isFemale);
            maleBtn.classList.toggle('border-red-400/50', !isFemale);
            maleBtn.classList.toggle('text-red-200', !isFemale);
            maleBtn.classList.toggle('text-slate-400', isFemale);
            maleBtn.classList.toggle('border-white/10', isFemale);
        };

        femaleBtn.addEventListener('click', () => setMode('female'));
        maleBtn.addEventListener('click', () => setMode('male'));
    });
}

function initSavingsCalculator() {
    const calcs = document.querySelectorAll('[data-savings-calc]');
    calcs.forEach((calc) => {
        const distanceInput = calc.querySelector('[data-calc-distance]');
        const daysInput = calc.querySelector('[data-calc-days]');
        const seatsInput = calc.querySelector('[data-calc-seats]');
        const distanceVal = calc.querySelector('[data-calc-distance-val]');
        const daysVal = calc.querySelector('[data-calc-days-val]');
        const seatsVal = calc.querySelector('[data-calc-seats-val]');
        const soloCostEl = calc.querySelector('[data-calc-solo]');
        const cabCostEl = calc.querySelector('[data-calc-cab]');
        const sharedCostEl = calc.querySelector('[data-calc-shared]');
        const savingsEl = calc.querySelector('[data-calc-savings]');
        const co2El = calc.querySelector('[data-calc-co2]');

        const update = () => {
            const kmOneWay = Number(distanceInput instanceof HTMLInputElement ? distanceInput.value : 18);
            const daysPerMonth = Number(daysInput instanceof HTMLInputElement ? daysInput.value : 20);
            const riders = Number(seatsInput instanceof HTMLInputElement ? seatsInput.value : 3);

            const soloMonthly = Math.round(kmOneWay * 2 * 24 * daysPerMonth);
            const cabMonthly = Math.round(kmOneWay * 2 * 46 * daysPerMonth);
            const perPersonMonthly = Math.round(soloMonthly / (riders + 1));
            const driverRecovered = soloMonthly - perPersonMonthly;
            const co2SavedKg = Math.round(kmOneWay * 2 * daysPerMonth * 0.14 * riders);

            if (distanceVal) {
                distanceVal.textContent = `${kmOneWay} km`;
            }
            if (daysVal) {
                daysVal.textContent = `${daysPerMonth} days`;
            }
            if (seatsVal) {
                seatsVal.textContent = `${riders} ${riders === 1 ? 'co-rider' : 'co-riders'}`;
            }
            if (soloCostEl) {
                soloCostEl.textContent = `PKR ${soloMonthly.toLocaleString()}`;
            }
            if (cabCostEl) {
                cabCostEl.textContent = `PKR ${cabMonthly.toLocaleString()}`;
            }
            if (sharedCostEl) {
                sharedCostEl.textContent = `PKR ${perPersonMonthly.toLocaleString()}`;
            }
            if (savingsEl) {
                savingsEl.textContent = `PKR ${driverRecovered.toLocaleString()}`;
            }
            if (co2El) {
                co2El.textContent = `${co2SavedKg} kg CO₂`;
            }
        };

        [distanceInput, daysInput, seatsInput].forEach((input) => {
            if (input) {
                input.addEventListener('input', update);
            }
        });

        update();
    });
}

function initCampusDirectory() {
    const wrapper = document.querySelector('[data-campus-directory]');
    if (!wrapper) {
        return;
    }

    const searchInput = wrapper.querySelector('[data-campus-search]');
    const provinceButtons = Array.from(wrapper.querySelectorAll('[data-province-filter]'));
    const cards = Array.from(wrapper.querySelectorAll('[data-city-card]'));
    const emptyState = wrapper.querySelector('[data-campus-empty]');
    const isDark = wrapper.getAttribute('data-directory-theme') === 'dark';
    let activeProvince = 'all';

    const applyFilter = () => {
        const term = searchInput instanceof HTMLInputElement ? searchInput.value.trim().toLowerCase() : '';
        let visibleCount = 0;

        cards.forEach((card) => {
            const province = (card.getAttribute('data-province') || '').toLowerCase();
            const haystack = (card.getAttribute('data-search-text') || '').toLowerCase();

            const provinceMatch = activeProvince === 'all' || province === activeProvince;
            const searchMatch = term === '' || haystack.includes(term);
            const show = provinceMatch && searchMatch;

            card.classList.toggle('hidden', !show);
            if (show) {
                visibleCount++;
            }
        });

        if (emptyState) {
            emptyState.classList.toggle('hidden', visibleCount > 0);
        }
    };

    if (searchInput instanceof HTMLInputElement) {
        searchInput.addEventListener('input', applyFilter);
    }

    provinceButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            activeProvince = (btn.getAttribute('data-province-filter') || 'all').toLowerCase();
            provinceButtons.forEach((other) => {
                const isSelected = other === btn;
                if (isDark) {
                    other.classList.toggle('bg-brand-gradient', isSelected);
                    other.classList.toggle('text-white', isSelected);
                    other.classList.toggle('border-transparent', isSelected);
                    other.classList.toggle('bg-white/5', !isSelected);
                    other.classList.toggle('text-slate-300', !isSelected);
                    other.classList.toggle('border-white/10', !isSelected);
                } else {
                    other.classList.toggle('bg-teal-600', isSelected);
                    other.classList.toggle('text-white', isSelected);
                    other.classList.toggle('border-teal-600', isSelected);
                    other.classList.toggle('bg-white', !isSelected);
                    other.classList.toggle('text-slate-700', !isSelected);
                }
            });
            applyFilter();
        });
    });
}
