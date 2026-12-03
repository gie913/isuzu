/**
 * Antigravity Admin Global Helpers
 */

(function (window, document) {
    'use strict';

    /**
     * Convert any string into a clean, URL-friendly slug.
     * Handles accents/diacritics, special characters, whitespace, and dashes.
     *
     * @param {string} text
     * @return {string}
     */
    function slugify(text) {
        if (!text) return '';
        return text
            .toString()
            .normalize('NFD') // Normalize unicode
            .replace(/[\u0300-\u036f]/g, '') // Strip accents
            .toLowerCase()
            .trim()
            .replace(/[^a-z0-9\s-]/g, '') // Remove invalid chars
            .replace(/[\s_-]+/g, '-') // Swap spaces and underscores with -
            .replace(/^-+|-+$/g, ''); // Trim leading/trailing dashes
    }

    /**
     * Bind a source text input (e.g. name or title) to generate a slug in target input on blur.
     *
     * @param {string|HTMLInputElement} source - Selector or DOM element for source (default: '#name' or '#title')
     * @param {string|HTMLInputElement} target - Selector or DOM element for target slug (default: '#slug')
     * @param {boolean} [force=false] - Whether to overwrite target if target already has user input
     */
    function initSluggable(source, target, force) {
        const sourceEl = typeof source === 'string' ? document.querySelector(source) : source;
        const targetEl = typeof target === 'string' ? document.querySelector(target) : target;

        if (!sourceEl || !targetEl) return;

        sourceEl.addEventListener('blur', function () {
            const rawVal = sourceEl.value || '';
            if (!rawVal.trim()) return;

            // Only update target if force is true or target is currently empty
            if (force || !targetEl.value || targetEl.value.trim() === '') {
                targetEl.value = slugify(rawVal);
                targetEl.dispatchEvent(new Event('input', { bubbles: true }));
                targetEl.dispatchEvent(new Event('change', { bubbles: true }));
            }
        });
    }

    /**
     * Create description for meta by stripping HTML tags and truncating to maxLength (default 150 chars).
     *
     * @param {string} text - Raw description text or HTML content
     * @param {number} [maxLength=150] - Maximum characters (default: 150)
     * @return {string}
     */
    function createMetaDescription(text, maxLength) {
        if (!text) return '';
        const limit = typeof maxLength === 'number' && maxLength > 0 ? maxLength : 150;
        
        let cleaned = text.toString();
        // Decode HTML entities if DOM is available
        if (typeof document !== 'undefined') {
            const temp = document.createElement('div');
            temp.innerHTML = cleaned;
            cleaned = temp.textContent || temp.innerText || '';
        } else {
            cleaned = cleaned.replace(/<[^>]*>/g, '');
        }

        // Normalize multiple spaces/newlines to single spaces and trim
        cleaned = cleaned.replace(/\s+/g, ' ').trim();
        return cleaned.substring(0, limit);
    }

    /**
     * Bind a description element (standard textarea or WYSIWYG editor) on blur to populate meta_description.
     * Strips HTML tags and truncates to maximum maxLength (default 150 chars).
     *
     * @param {string|HTMLElement} [sourceSelector='#description']
     * @param {string|HTMLInputElement} [targetSelector='#meta_description']
     * @param {number} [maxLength=150]
     * @param {boolean} [force=false]
     */
    function initMetaDescriptionSync(sourceSelector, targetSelector, maxLength, force) {
        const source = sourceSelector || '#description';
        const target = targetSelector || '#meta_description';
        const limit = typeof maxLength === 'number' && maxLength > 0 ? maxLength : 150;

        const sourceEl = typeof source === 'string' ? document.querySelector(source) : source;
        const targetEl = typeof target === 'string' ? document.querySelector(target) : target;

        if (!sourceEl || !targetEl) return;

        function getSourceValue() {
            // Check Summernote if attached via jQuery
            if (window.jQuery && typeof window.jQuery(sourceEl).summernote === 'function') {
                try {
                    if (window.jQuery(sourceEl).summernote('isEmpty') === false) {
                        return window.jQuery(sourceEl).summernote('code') || '';
                    }
                } catch (e) {}
            }
            // Check TinyMCE if editor instance exists for this element id
            if (window.tinymce && sourceEl.id) {
                const editor = window.tinymce.get(sourceEl.id);
                if (editor) {
                    return editor.getContent() || '';
                }
            }
            // Check Quill if attached
            if (sourceEl.__quill || (window.Quill && sourceEl._quill)) {
                const q = sourceEl.__quill || sourceEl._quill;
                return q.root ? q.root.innerHTML : '';
            }
            // Fallback to standard value or innerHTML / textContent
            return sourceEl.value !== undefined ? sourceEl.value : (sourceEl.innerHTML || '');
        }

        function syncToMeta() {
            const rawVal = getSourceValue();
            if (!rawVal || !rawVal.trim()) return;

            // Update if force is true or target is currently empty
            if (force || !targetEl.value || targetEl.value.trim() === '') {
                targetEl.value = createMetaDescription(rawVal, limit);
                targetEl.dispatchEvent(new Event('input', { bubbles: true }));
                targetEl.dispatchEvent(new Event('change', { bubbles: true }));
            }
        }

        // Standard DOM blur
        sourceEl.addEventListener('blur', syncToMeta);

        // If Summernote is used, bind summernote.blur
        if (window.jQuery) {
            window.jQuery(sourceEl).on('summernote.blur', syncToMeta);
        }

        // If TinyMCE is present, listen when editor initializes
        if (window.tinymce && sourceEl.id) {
            const mceEditor = window.tinymce.get(sourceEl.id);
            if (mceEditor) {
                mceEditor.on('blur', syncToMeta);
            } else if (typeof window.tinymce.on === 'function') {
                window.tinymce.on('AddEditor', function (e) {
                    if (e.editor && e.editor.id === sourceEl.id) {
                        e.editor.on('blur', syncToMeta);
                    }
                });
            }
        }
    }

    /**
     * Get current local datetime formatted for HTML5 datetime-local input (YYYY-MM-DDTHH:mm).
     *
     * @return {string}
     */
    function getCurrentDateTimeLocal() {
        const now = new Date();
        const year = now.getFullYear();
        const month = String(now.getMonth() + 1).padStart(2, '0');
        const day = String(now.getDate()).padStart(2, '0');
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        return `${year}-${month}-${day}T${hours}:${minutes}`;
    }

    /**
     * Bind is_published toggle switch with published_at datetime picker.
     * When is_published is turned ON, shows published_at field container (if any) and sets published_at to now if empty.
     * When turned OFF, hides published_at field container (if any).
     *
     * @param {string|HTMLInputElement} [toggleSelector='#is_published']
     * @param {string|HTMLInputElement} [dateTimeSelector='#published_at']
     * @param {string|HTMLElement} [containerSelector='#field_published_at']
     */
    function initPublishedToggle(toggleSelector, dateTimeSelector, containerSelector) {
        const toggle = typeof toggleSelector === 'string' ? document.querySelector(toggleSelector) : toggleSelector;
        const dateTimeInput = typeof dateTimeSelector === 'string' ? document.querySelector(dateTimeSelector) : dateTimeSelector;
        const container = containerSelector ? (typeof containerSelector === 'string' ? document.querySelector(containerSelector) : containerSelector) : (dateTimeInput ? dateTimeInput.closest('.field') : null);

        if (!toggle) return;

        function updateState() {
            const isChecked = toggle.checked;
            if (container) {
                container.style.display = isChecked ? '' : 'none';
            }
            if (dateTimeInput) {
                if (isChecked) {
                    if (!dateTimeInput.value) {
                        dateTimeInput.value = getCurrentDateTimeLocal();
                    }
                }
            }
        }

        toggle.addEventListener('change', updateState);
        updateState();
    }

    /**
     * Format a number or numeric string to Indonesian Rupiah delimiter (dot as thousands separator).
     * Non-numeric characters (except digits) are removed.
     * Example: 1000000 -> "1.000.000"
     *
     * @param {string|number} value
     * @return {string}
     */
    function formatRupiah(value) {
        if (value === null || value === undefined) return '';
        const cleanNumber = value.toString().replace(/[^0-9]/g, '');
        if (!cleanNumber) return '';
        return cleanNumber.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    /**
     * Parse formatted Indonesian money string back to plain integer/number.
     * Example: "1.000.000" -> 1000000
     *
     * @param {string|number} value
     * @return {number}
     */
    function unformatRupiah(value) {
        if (!value) return 0;
        const clean = value.toString().replace(/[^0-9]/g, '');
        return clean ? parseInt(clean, 10) : 0;
    }

    /**
     * Bind an input element to automatically format its value with Indonesian money delimiter on keyup/input.
     * Preserves cursor position as user types.
     *
     * @param {string|HTMLInputElement} targetInput - Selector or DOM input element
     */
    function initMoneyInput(targetInput) {
        const inputEl = typeof targetInput === 'string' ? document.querySelector(targetInput) : targetInput;
        if (!inputEl) return;

        function handleFormat(e) {
            const rawVal = inputEl.value;
            if (!rawVal) return;

            // Preserve cursor position relative to end
            const cursorPosition = inputEl.selectionStart;
            const originalLength = rawVal.length;

            const formatted = formatRupiah(rawVal);
            inputEl.value = formatted;

            // Adjust cursor position
            const newLength = formatted.length;
            const diff = newLength - originalLength;
            let newCursor = cursorPosition + diff;
            if (newCursor < 0) newCursor = 0;
            if (newCursor > newLength) newCursor = newLength;

            try {
                inputEl.setSelectionRange(newCursor, newCursor);
            } catch (err) {
                // Ignore for unsupported inputs
            }
        }

        inputEl.addEventListener('keyup', handleFormat);
        inputEl.addEventListener('input', handleFormat);

        // Format initial value if already present (e.g., edit page or old input)
        if (inputEl.value) {
            inputEl.value = formatRupiah(inputEl.value);
        }

        // Clean formatting on parent form submit so backend receives raw numeric value
        const form = inputEl.closest('form');
        if (form && !inputEl._moneySubmitBound) {
            form.addEventListener('submit', function () {
                if (inputEl.value) {
                    inputEl.value = inputEl.value.replace(/\./g, '');
                }
            });
            inputEl._moneySubmitBound = true;
        }
    }

    /**
     * Initialize GLightbox on elements matching selector (default: '.glightbox').
     *
     * @param {string} [selector='.glightbox']
     * @param {Object} [options={}]
     * @return {Object|null}
     */
    function initGLightbox(selector, options) {
        if (typeof GLightbox === 'undefined') return null;
        selector = selector || '.glightbox';
        const opts = Object.assign({
            selector: selector,
            touchNavigation: true,
            loop: true,
            autoplayVideos: true
        }, options || {});
        return GLightbox(opts);
    }

    /**
     * Render an image HTML string with GLightbox wrapper.
     * Useful for client-side rendering (e.g. DataTables, AJAX lists, etc.).
     *
     * @param {string} url Image source URL
     * @param {number|string} [width=80]
     * @param {number|string} [height=80]
     * @param {Object} [options={}]
     * @return {string}
     */
    function showImage(url, width, height, options) {
        if (!url) return '';
        width = width || 80;
        height = height || 80;
        options = options || {};

        const wCss = typeof width === 'number' ? width + 'px' : width;
        const hCss = typeof height === 'number' ? height + 'px' : height;
        const alt = options.alt || 'Image';
        const title = options.title || alt;
        const gallery = options.gallery ? ` data-gallery="${options.gallery}"` : '';
        const desc = options.description ? ` data-description="${options.description}"` : '';
        const wrapperClass = 'glightbox' + (options.wrapper_class ? ' ' + options.wrapper_class : '');
        const imgClass = options.class ? ` class="${options.class}"` : '';
        const fit = options.fit || 'cover';
        const radius = options.radius || '6px';
        const border = options.border || '1px solid var(--border, #e2e8f0)';

        // Auto-refresh/init GLightbox after DOM insertion
        setTimeout(function () {
            if (typeof GLightbox !== 'undefined') {
                initGLightbox();
            }
        }, 100);

        return `<a href="${url}" class="${wrapperClass}"${gallery} data-title="${title}"${desc} style="display:inline-block; line-height:0; text-decoration:none;"><img src="${url}" alt="${alt}"${imgClass} style="width:${wCss}; height:${hCss}; object-fit:${fit}; border-radius:${radius}; border:${border}; cursor:pointer; vertical-align:middle;"></a>`;
    }

    // Export globally
    window.AppHelper = window.AppHelper || {};
    window.AppHelper.slugify = slugify;
    window.AppHelper.initSluggable = initSluggable;
    window.AppHelper.createMetaDescription = createMetaDescription;
    window.AppHelper.initMetaDescriptionSync = initMetaDescriptionSync;
    window.AppHelper.getCurrentDateTimeLocal = getCurrentDateTimeLocal;
    window.AppHelper.initPublishedToggle = initPublishedToggle;
    window.AppHelper.formatRupiah = formatRupiah;
    window.AppHelper.unformatRupiah = unformatRupiah;
    window.AppHelper.initMoneyInput = initMoneyInput;
    window.AppHelper.initGLightbox = initGLightbox;
    window.AppHelper.showImage = showImage;

    // Direct global helper shortcuts for ease of use across anywhere in script tags or inline handlers
    window.createMetaDescription = createMetaDescription;
    window.initMetaDescriptionSync = initMetaDescriptionSync;
    window.formatRupiah = formatRupiah;
    window.unformatRupiah = unformatRupiah;
    window.initMoneyInput = initMoneyInput;
    window.initGLightbox = initGLightbox;
    window.showImage = showImage;

    // Auto-bind on DOM ready if elements are found
    document.addEventListener('DOMContentLoaded', function () {
        const sourceEl = document.querySelector('#name') || document.querySelector('#title');
        const slugEl = document.querySelector('#slug');
        if (sourceEl && slugEl) {
            initSluggable(sourceEl, slugEl, false);
        }

        const descEl = document.querySelector('#description');
        const metaDescEl = document.querySelector('#meta_description');
        if (descEl && metaDescEl) {
            initMetaDescriptionSync(descEl, metaDescEl, 150, false);
        }

        const publishedToggle = document.querySelector('#is_published');
        const publishedAt = document.querySelector('#published_at');
        if (publishedToggle && publishedAt) {
            initPublishedToggle(publishedToggle, publishedAt);
        }

        // Auto-bind any inputs with data-type="currency" or id="price" / class="money-input"
        const moneyInputs = document.querySelectorAll('input[data-type="currency"], input.money-input, #price');
        moneyInputs.forEach(function (input) {
            initMoneyInput(input);
        });

        // Auto-initialize GLightbox if library is present
        if (typeof GLightbox !== 'undefined') {
            initGLightbox();
        }
    });

})(window, document);
