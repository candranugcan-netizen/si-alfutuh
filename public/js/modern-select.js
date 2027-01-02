(function () {
    'use strict';

    var activeInstance = null;

    var CHEVRON_SVG = '<svg class="ms-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"></polyline></svg>';
    var CHECK_SVG = '<svg class="ms-check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg>';

    function shouldSkip(select) {
        if (!select || select.tagName !== 'SELECT') return true;
        if (select.dataset.msEnhanced === '1') return true;
        if (select.hasAttribute('multiple')) return true;
        if (select.hasAttribute('data-no-enhance')) return true;
        if (select.classList.contains('select2-hidden-accessible')) return true;
        if (select.size && select.size > 1) return true;
        return false;
    }

    function closeActive() {
        if (activeInstance) {
            activeInstance.close();
        }
    }

    function enhanceSelect(select) {
        if (shouldSkip(select)) return;
        select.dataset.msEnhanced = '1';

        var isSm = select.classList.contains('form-control-sm') || select.classList.contains('form-select-sm') || select.classList.contains('custom-select-sm');
        var wrapper = document.createElement('div');
        wrapper.className = 'ms-wrapper';

        // Preserve inline max-width / width if set on original select
        if (select.style.maxWidth) {
            wrapper.style.maxWidth = select.style.maxWidth;
        }
        if (select.style.width && select.style.width !== '100%') {
            wrapper.style.width = select.style.width;
        }

        var trigger = document.createElement('button');
        trigger.type = 'button';
        trigger.className = 'ms-trigger' + (isSm ? ' ms-sm' : '');
        trigger.setAttribute('aria-haspopup', 'listbox');
        trigger.setAttribute('aria-expanded', 'false');

        var valueEl = document.createElement('span');
        valueEl.className = 'ms-value';
        trigger.appendChild(valueEl);
        trigger.insertAdjacentHTML('beforeend', CHEVRON_SVG);

        // Popup menu appended to body so it is never clipped by overflow:hidden cards/modals
        var menu = document.createElement('div');
        menu.className = 'ms-menu';
        menu.setAttribute('role', 'listbox');

        var searchWrap = document.createElement('div');
        searchWrap.className = 'ms-search-wrap';
        var searchInput = document.createElement('input');
        searchInput.type = 'search';
        searchInput.className = 'ms-search';
        searchInput.placeholder = 'Cari pilihan...';
        searchInput.setAttribute('aria-label', 'Cari pilihan dropdown');
        searchWrap.appendChild(searchInput);

        var optionsContainer = document.createElement('div');
        optionsContainer.className = 'ms-options';

        menu.appendChild(searchWrap);
        menu.appendChild(optionsContainer);

        select.parentNode.insertBefore(wrapper, select);
        wrapper.appendChild(select);
        wrapper.appendChild(trigger);
        select.classList.add('ms-native-hidden');
        select.tabIndex = -1;

        var isOpen = false;
        var focusedIndex = -1;

        function getOptionButtons() {
            return Array.prototype.slice.call(optionsContainer.querySelectorAll('.ms-option:not([hidden]):not(:disabled)'));
        }

        function updateTrigger() {
            var opt = select.options[select.selectedIndex];
            if (opt) {
                valueEl.textContent = opt.textContent.trim();
                valueEl.classList.toggle('ms-placeholder', opt.value === '' && select.required);
            } else {
                valueEl.textContent = 'Pilih...';
                valueEl.classList.add('ms-placeholder');
            }
            trigger.disabled = select.disabled;
        }

        function buildOptions() {
            optionsContainer.innerHTML = '';
            var totalOptions = select.options.length;
            searchWrap.style.display = totalOptions > 7 ? 'block' : 'none';

            Array.prototype.forEach.call(select.children, function (child) {
                if (child.tagName === 'OPTGROUP') {
                    var grpLabel = document.createElement('div');
                    grpLabel.className = 'ms-group-label';
                    grpLabel.textContent = child.label;
                    optionsContainer.appendChild(grpLabel);
                    Array.prototype.forEach.call(child.children, function (opt) {
                        optionsContainer.appendChild(createOptionBtn(opt));
                    });
                } else if (child.tagName === 'OPTION') {
                    optionsContainer.appendChild(createOptionBtn(child));
                }
            });

            if (totalOptions === 0) {
                var empty = document.createElement('div');
                empty.className = 'ms-empty';
                empty.textContent = 'Tidak ada pilihan';
                optionsContainer.appendChild(empty);
            }
        }

        function createOptionBtn(opt) {
            var btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'ms-option' + (opt.selected ? ' ms-selected' : '');
            btn.setAttribute('role', 'option');
            btn.setAttribute('aria-selected', opt.selected ? 'true' : 'false');
            btn.dataset.value = opt.value;
            btn.dataset.index = opt.index;
            if (opt.disabled) btn.disabled = true;

            var textSpan = document.createElement('span');
            textSpan.className = 'ms-option-text';
            textSpan.textContent = opt.textContent.trim();
            btn.appendChild(textSpan);
            btn.insertAdjacentHTML('beforeend', CHECK_SVG);

            btn.addEventListener('click', function (e) {
                e.stopPropagation();
                if (opt.disabled) return;
                selectOption(opt.index);
            });

            return btn;
        }

        function selectOption(index) {
            var changed = select.selectedIndex !== index;
            select.selectedIndex = index;
            updateTrigger();
            close();
            trigger.focus();

            if (changed) {
                var evt = document.createEvent('Event');
                evt.initEvent('change', true, true);
                select.dispatchEvent(evt);
            }
        }

        function positionMenu() {
            var rect = trigger.getBoundingClientRect();
            var viewportH = window.innerHeight || document.documentElement.clientHeight;
            var viewportW = window.innerWidth || document.documentElement.clientWidth;

            menu.style.minWidth = Math.max(rect.width, 160) + 'px';
            menu.style.maxWidth = Math.min(viewportW - 16, Math.max(rect.width, 320)) + 'px';

            var menuHeight = Math.min(menu.scrollHeight || 240, 280);
            var spaceBelow = viewportH - rect.bottom - 8;
            var spaceAbove = rect.top - 8;

            var top;
            if (spaceBelow < menuHeight && spaceAbove > spaceBelow) {
                top = Math.max(8, rect.top - menuHeight - 6);
            } else {
                top = Math.min(viewportH - menuHeight - 8, rect.bottom + 6);
            }

            var left = rect.left;
            if (left + menu.offsetWidth > viewportW - 8) {
                left = Math.max(8, viewportW - menu.offsetWidth - 8);
            }

            menu.style.top = top + 'px';
            menu.style.left = left + 'px';
        }

        function open() {
            if (trigger.disabled || isOpen) return;
            closeActive();

            buildOptions();
            searchInput.value = '';
            document.body.appendChild(menu);
            menu.classList.add('ms-visible');
            wrapper.classList.add('ms-open');
            trigger.setAttribute('aria-expanded', 'true');
            isOpen = true;
            activeInstance = instance;
            positionMenu();

            var selectedBtn = optionsContainer.querySelector('.ms-option.ms-selected');
            if (selectedBtn && selectedBtn.scrollIntoView) {
                selectedBtn.scrollIntoView({ block: 'nearest' });
            }

            if (searchWrap.style.display === 'block' && window.innerWidth >= 992) {
                setTimeout(function () { searchInput.focus(); }, 20);
            }
        }

        function close() {
            if (!isOpen) return;
            menu.classList.remove('ms-visible');
            wrapper.classList.remove('ms-open');
            trigger.setAttribute('aria-expanded', 'false');
            if (menu.parentNode) {
                menu.parentNode.removeChild(menu);
            }
            isOpen = false;
            focusedIndex = -1;
            if (activeInstance === instance) {
                activeInstance = null;
            }
        }

        function filterOptions() {
            var q = searchInput.value.trim().toLowerCase();
            var visibleCount = 0;
            var buttons = optionsContainer.querySelectorAll('.ms-option');
            buttons.forEach(function (btn) {
                var match = !q || btn.textContent.toLowerCase().indexOf(q) !== -1;
                btn.hidden = !match;
                if (match) visibleCount++;
            });

            var oldEmpty = optionsContainer.querySelector('.ms-empty-filter');
            if (oldEmpty) oldEmpty.remove();
            if (visibleCount === 0) {
                var empty = document.createElement('div');
                empty.className = 'ms-empty ms-empty-filter';
                empty.textContent = 'Tidak ditemukan';
                optionsContainer.appendChild(empty);
            }
            positionMenu();
        }

        function moveFocus(delta) {
            var list = getOptionButtons();
            if (!list.length) return;
            if (focusedIndex >= 0 && list[focusedIndex]) {
                list[focusedIndex].classList.remove('ms-focused');
            }
            focusedIndex = (focusedIndex + delta + list.length) % list.length;
            list[focusedIndex].classList.add('ms-focused');
            list[focusedIndex].scrollIntoView({ block: 'nearest' });
        }

        trigger.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            if (isOpen) {
                close();
            } else {
                open();
            }
        });

        trigger.addEventListener('keydown', function (e) {
            if (e.key === 'ArrowDown' || e.key === 'ArrowUp' || e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                if (!isOpen) open();
            } else if (e.key === 'Escape') {
                close();
            }
        });

        searchInput.addEventListener('input', filterOptions);
        searchInput.addEventListener('keydown', function (e) {
            if (e.key === 'ArrowDown') {
                e.preventDefault();
                moveFocus(1);
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                moveFocus(-1);
            } else if (e.key === 'Enter') {
                e.preventDefault();
                var list = getOptionButtons();
                if (focusedIndex >= 0 && list[focusedIndex]) {
                    list[focusedIndex].click();
                } else if (list.length === 1) {
                    list[0].click();
                }
            } else if (e.key === 'Escape') {
                e.preventDefault();
                close();
                trigger.focus();
            }
        });

        menu.addEventListener('click', function (e) {
            e.stopPropagation();
        });

        select.addEventListener('change', updateTrigger);
        if (select.form) {
            select.form.addEventListener('reset', function () {
                setTimeout(updateTrigger, 10);
            });
        }

        var instance = {
            open: open,
            close: close,
            update: updateTrigger,
            reposition: positionMenu,
            isSearchFocused: function () {
                return document.activeElement === searchInput;
            },
            hasFocusInside: function () {
                return menu.contains(document.activeElement) || document.activeElement === trigger;
            }
        };
        updateTrigger();

        // Watch for programmatic option updates / disabled changes
        if (window.MutationObserver) {
            var optObserver = new MutationObserver(function () {
                updateTrigger();
            });
            optObserver.observe(select, { childList: true, attributes: true, attributeFilter: ['disabled'] });
        }
    }

    function enhanceAll(root) {
        var scope = root || document;
        if (scope.querySelectorAll) {
            scope.querySelectorAll('select').forEach(enhanceSelect);
        }
    }

    document.addEventListener('click', function () {
        closeActive();
    });

    var lastWindowWidth = window.innerWidth || document.documentElement.clientWidth;

    window.addEventListener('resize', function () {
        if (!activeInstance) {
            lastWindowWidth = window.innerWidth || document.documentElement.clientWidth;
            return;
        }
        var currentWidth = window.innerWidth || document.documentElement.clientWidth;
        // On mobile, opening the virtual keyboard changes viewport height (not width).
        // Reposition instead of closing so the user can keep interacting with the dropdown.
        if (Math.abs(currentWidth - lastWindowWidth) < 20 || activeInstance.isSearchFocused()) {
            activeInstance.reposition();
            return;
        }
        lastWindowWidth = currentWidth;
        closeActive();
    });

    window.addEventListener('scroll', function (e) {
        if (!activeInstance) return;
        if (e.target && e.target.closest && e.target.closest('.ms-menu')) {
            return;
        }
        if (activeInstance.isSearchFocused() || window.innerWidth < 992) {
            activeInstance.reposition();
            return;
        }
        closeActive();
    }, true);

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && activeInstance) {
            closeActive();
        }
    });

    document.addEventListener('DOMContentLoaded', function () {
        enhanceAll(document);

        if (window.MutationObserver) {
            var bodyObserver = new MutationObserver(function (mutations) {
                mutations.forEach(function (m) {
                    m.addedNodes.forEach(function (node) {
                        if (node.nodeType === 1) {
                            if (node.tagName === 'SELECT') {
                                enhanceSelect(node);
                            } else if (node.querySelectorAll) {
                                enhanceAll(node);
                            }
                        }
                    });
                });
            });
            bodyObserver.observe(document.body, { childList: true, subtree: true });
        }
    });

    window.ModernSelect = { enhance: enhanceSelect, enhanceAll: enhanceAll };
})();
