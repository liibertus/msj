import AOS from 'aos';
import 'aos/dist/aos.css';
import Swiper from 'swiper';
import intlTelInput from 'intl-tel-input';
import 'intl-tel-input/styles';
import { Autoplay, Navigation } from 'swiper/modules';
import 'swiper/css';
import 'swiper/css/navigation';

window.AOS = AOS;

let isNavigating = false;
let navSequence = 0;

function updateDocumentShell(nextDocument, finalUrl) {
    const outlet = document.querySelector('[data-page-outlet]');
    const incomingOutlet = nextDocument.querySelector('[data-page-outlet]');
    if (!outlet || !incomingOutlet) return false;

    ['.site-header', '.flash-wrap', '.site-footer'].forEach((selector) => {
        const current = document.querySelector(selector);
        const incoming = nextDocument.querySelector(selector);
        if (current && incoming) current.replaceWith(incoming.cloneNode(true));
        else if (current && !incoming) current.remove();
        else if (!current && incoming && selector === '.flash-wrap') document.querySelector('[data-page-outlet]')?.before(incoming.cloneNode(true));
    });

    outlet.innerHTML = incomingOutlet.innerHTML;
    document.title = nextDocument.title;
    const selectors = ['meta[name="description"]', 'meta[name="robots"]', 'meta[property="og:type"]', 'meta[property="og:title"]', 'meta[property="og:description"]', 'meta[property="og:url"]', 'meta[property="og:image"]', 'link[rel="canonical"]', 'script#site-schema'];
    selectors.forEach((selector) => {
        const current = document.head.querySelector(selector);
        const incoming = nextDocument.head.querySelector(selector);
        if (current && incoming) current.replaceWith(incoming.cloneNode(true));
    });
    if (finalUrl) {
        const target = new URL(finalUrl, window.location.origin);
        if (target.origin === window.location.origin && target.pathname !== '/robots.txt') {
            if (window.location.href !== target.href) history.pushState({ spa: true }, '', target.href);
        }
    }
    document.dispatchEvent(new CustomEvent('msj:navigated'));
    return true;
}

function destroySwipers() {
    document.querySelectorAll('[data-swiper]').forEach((element) => {
        if (element.swiper && !element.swiper.destroyed) element.swiper.destroy(true, true);
    });
}

function initSwipers() {
    document.querySelectorAll('[data-swiper]').forEach((element) => {
        if (element.swiper && !element.swiper.destroyed) element.swiper.destroy(true, true);
        const slideCount = element.querySelectorAll('.swiper-slide').length;
        if (!slideCount) return;
        const isContinuousDestinations = element.dataset.swiper === 'destinations' && element.dataset.swiperMode === 'continuous';
        // A loop needs enough unique slides to move beyond the visible group without repeating a card in place.
        const canLoop = isContinuousDestinations ? slideCount >= 5 : slideCount > 1;
        const baseOptions = {
            modules: [Autoplay, Navigation],
            loop: canLoop,
            speed: isContinuousDestinations ? 6800 : 750,
            spaceBetween: 24,
            grabCursor: true,
            watchOverflow: true,
            autoplay: slideCount > 1 ? (isContinuousDestinations
                ? { delay: 0, disableOnInteraction: false, pauseOnMouseEnter: false }
                : { delay: 3600, disableOnInteraction: false, pauseOnMouseEnter: true }) : false,
            navigation: { nextEl: element.querySelector('.swiper-next'), prevEl: element.querySelector('.swiper-prev') },
            slidesPerView: 1,
            breakpoints: isContinuousDestinations ? {
                620: { slidesPerView: Math.min(slideCount, 2), spaceBetween: 18 },
                860: { slidesPerView: Math.min(slideCount, 3), spaceBetween: 20 },
                1120: { slidesPerView: Math.min(slideCount, 4), spaceBetween: 22 },
            } : {
                620: { slidesPerView: slideCount >= 3 ? 2 : 1, spaceBetween: 20 },
                980: { slidesPerView: slideCount >= 4 ? 3 : (slideCount >= 3 ? 2 : 1), spaceBetween: 24 },
            },
        };
        new Swiper(element, baseOptions);
    });
}


function initContactInputs() {
    document.querySelectorAll('[data-phone-input]').forEach((input) => {
        if (input.dataset.phoneInitialized === '1') return;
        const hiddenCode = document.getElementById(input.dataset.countryCodeTarget || 'phone_country_code');
        const form = input.closest('form');
        if (!hiddenCode || !form) return;

        const previousDialCode = String(hiddenCode.value || '+62').replace(/[^0-9]/g, '');
        const savedCountry = intlTelInput.getAllCountries().find((country) => country.dialCode === previousDialCode);
        const iti = intlTelInput(input, {
            initialCountry: savedCountry?.iso2 || 'id',
            separateDialCode: true,
            nationalMode: true,
            countrySearch: true,
            loadUtils: () => import('intl-tel-input/utils'),
        });

        const syncCountryCode = () => {
            const selectedCountry = iti.getSelectedCountry();
            hiddenCode.value = selectedCountry?.dialCode ? `+${selectedCountry.dialCode}` : '';
        };
        input.addEventListener('countrychange', syncCountryCode);
        // Keep the hidden calling code synchronized before the SPA form handler serializes FormData.
        form.addEventListener('submit', syncCountryCode, true);
        syncCountryCode();
        input.dataset.phoneInitialized = '1';
    });

    document.querySelectorAll('[data-check-in]').forEach((checkIn) => {
        if (checkIn.dataset.dateBound === '1') return;
        const checkOut = document.getElementById(checkIn.dataset.checkoutTarget || 'check_out');
        if (!checkOut) return;
        const updateCheckoutMin = () => {
            if (!checkIn.value) return;
            const nextDate = new Date(`${checkIn.value}T00:00:00`);
            nextDate.setDate(nextDate.getDate() + 1);
            const min = `${nextDate.getFullYear()}-${String(nextDate.getMonth() + 1).padStart(2, '0')}-${String(nextDate.getDate()).padStart(2, '0')}`;
            checkOut.min = min;
            if (checkOut.value && checkOut.value < min) checkOut.value = '';
        };
        checkIn.addEventListener('change', updateCheckoutMin);
        updateCheckoutMin();
        checkIn.dataset.dateBound = '1';
    });
}

function initDestinationLoadMore() {
    document.querySelectorAll('[data-destination-load-more]').forEach((button) => {
        if (button.dataset.loadMoreBound === '1') return;
        button.dataset.loadMoreBound = '1';

        button.addEventListener('click', async () => {
            if (button.disabled || button.dataset.loading === '1') return;

            const grid = document.querySelector(button.dataset.gridTarget || '#destination-card-grid');
            const status = document.querySelector(button.dataset.statusTarget || '#destination-load-more-status');
            if (!grid) return;

            const originalLabel = button.dataset.label || 'Load more destinations';
            const fallbackOffset = grid.querySelectorAll('.destination-grid-card').length;
            const offset = Number.parseInt(button.dataset.nextOffset || String(fallbackOffset), 10);
            const url = new URL(button.dataset.loadUrl, window.location.origin);
            url.searchParams.set('offset', String(Number.isFinite(offset) ? offset : fallbackOffset));

            button.disabled = true;
            button.dataset.loading = '1';
            button.classList.add('is-loading');
            button.innerHTML = 'Loading destinations <span aria-hidden="true">…</span>';
            if (status) status.textContent = 'Loading more destination guides…';

            try {
                const response = await fetch(url.toString(), {
                    method: 'GET',
                    credentials: 'same-origin',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                    },
                });
                const payload = await response.json();
                if (!response.ok) throw new Error(payload.message || 'Could not load more destinations.');

                if (payload.html) grid.insertAdjacentHTML('beforeend', payload.html);
                const visibleCount = grid.querySelectorAll('.destination-grid-card').length;
                button.dataset.nextOffset = String(payload.nextOffset ?? visibleCount);

                if (status) status.textContent = `Showing ${visibleCount} of ${payload.total} destination guides.`;
                if (!payload.hasMore || !payload.html) {
                    button.remove();
                } else {
                    button.disabled = false;
                    button.textContent = originalLabel;
                }

                if (window.AOS) AOS.refreshHard();
            } catch (error) {
                console.error('Destination load more failed.', error);
                button.disabled = false;
                button.textContent = originalLabel;
                if (status) status.textContent = 'We could not load more destinations. Please try again.';
            } finally {
                delete button.dataset.loading;
                button.classList.remove('is-loading');
            }
        });
    });
}

function initGalleryLoadMore() {
    document.querySelectorAll('[data-gallery-load-more]').forEach((button) => {
        if (button.dataset.loadMoreBound === '1') return;
        button.dataset.loadMoreBound = '1';
        button.addEventListener('click', async () => {
            if (button.disabled || button.dataset.loading === '1') return;
            const grid = document.querySelector(button.dataset.gridTarget || '');
            if (!grid) return;
            const type = button.dataset.type || 'images';
            const status = document.getElementById(type === 'videos' ? 'gallery-videos-status' : 'gallery-images-status');
            const originalLabel = button.dataset.label || (type === 'videos' ? 'Load more videos' : 'Load more photos');
            const fallbackOffset = grid.children.length;
            const offset = Number.parseInt(button.dataset.nextOffset || String(fallbackOffset), 10);
            const url = new URL(button.dataset.loadUrl, window.location.origin);
            url.searchParams.set('type', type);
            url.searchParams.set('offset', String(Number.isFinite(offset) ? offset : fallbackOffset));
            button.disabled = true;
            button.dataset.loading = '1';
            button.classList.add('is-loading');
            button.textContent = type === 'videos' ? 'Loading videos…' : 'Loading photos…';
            if (status) status.textContent = type === 'videos' ? 'Loading more videos…' : 'Loading more photos…';
            try {
                const response = await fetch(url.toString(), { credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' } });
                const payload = await response.json();
                if (!response.ok) throw new Error(payload.message || 'Could not load more gallery media.');
                if (payload.html) grid.insertAdjacentHTML('beforeend', payload.html);
                const visibleCount = grid.children.length;
                button.dataset.nextOffset = String(payload.nextOffset ?? visibleCount);
                if (status) status.textContent = `Showing ${visibleCount} of ${payload.total} ${type === 'videos' ? 'videos' : 'photos'}.`;
                if (!payload.hasMore || !payload.html) button.remove();
                else { button.disabled = false; button.textContent = originalLabel; }
                if (window.AOS) AOS.refreshHard();
            } catch (error) {
                console.error('Gallery load more failed.', error);
                button.disabled = false;
                button.textContent = originalLabel;
                if (status) status.textContent = 'We could not load more media. Please try again.';
            } finally {
                delete button.dataset.loading;
                button.classList.remove('is-loading');
            }
        });
    });
}

function initConditionalAdminFields() {
    const refresh = (form) => {
        form.querySelectorAll('[data-admin-conditional-field]').forEach((field) => {
            const sourceName = field.dataset.dependsOn;
            const source = sourceName ? form.querySelector(`[name="${sourceName}"]`) : null;
            const shouldShow = source && String(source.value) === String(field.dataset.dependsValue || '');
            field.hidden = !shouldShow;
            field.querySelectorAll('input,select,textarea,button').forEach((control) => {
                if (control.type === 'file') control.disabled = !shouldShow;
            });
        });
    };
    document.querySelectorAll('.admin-form').forEach((form) => {
        if (form.dataset.conditionalFieldsBound === '1') { refresh(form); return; }
        form.dataset.conditionalFieldsBound = '1';
        form.addEventListener('change', (event) => {
            if (event.target.matches('[name="media_type"]')) refresh(form);
        });
        refresh(form);
    });
}

function initVideoUploads() {
    document.querySelectorAll('[data-video-upload]').forEach((component) => {
        if (component.dataset.videoUploadBound === '1') return;
        component.dataset.videoUploadBound = '1';
        const input = component.querySelector('[data-video-input]');
        const dropzone = component.querySelector('[data-video-dropzone]');
        const preview = component.querySelector('[data-new-video-preview]');
        const empty = component.querySelector('[data-new-video-empty]');
        const filename = component.querySelector('[data-video-filename]');
        const caption = component.querySelector('[data-new-video-caption]');
        const clear = component.querySelector('[data-video-clear]');
        let objectUrl = null;
        if (!input || !dropzone || !preview) return;
        const reset = () => {
            if (objectUrl) URL.revokeObjectURL(objectUrl);
            objectUrl = null;
            preview.pause(); preview.removeAttribute('src'); preview.load(); preview.hidden = true;
            if (empty) empty.hidden = false;
            if (filename) filename.textContent = 'No replacement selected — video is optional.';
            if (caption) caption.textContent = 'No new video selected. Nothing will be replaced.';
            if (clear) clear.hidden = true;
            dropzone.classList.remove('has-selected-file');
        };
        const selectFile = (file) => {
            if (!file) { reset(); return; }
            const supported = ['video/mp4', 'video/webm', 'video/quicktime', 'video/x-m4v'];
            const extensionOk = /\.(mp4|webm|mov|m4v)$/i.test(file.name || '');
            if ((file.type && !supported.includes(file.type)) && !extensionOk) {
                input.value = ''; reset();
                if (filename) filename.textContent = `${file.name} — unsupported video format`;
                if (caption) caption.textContent = 'Please choose an MP4, WebM or MOV video.';
                return;
            }
            if (objectUrl) URL.revokeObjectURL(objectUrl);
            objectUrl = URL.createObjectURL(file);
            preview.src = objectUrl; preview.hidden = false; preview.load();
            if (empty) empty.hidden = true;
            if (filename) filename.textContent = `${file.name} · ${formatFileSize(file.size)}`;
            if (caption) caption.textContent = 'Preview of the new video. It will replace the saved video only after you save the form.';
            if (clear) clear.hidden = false;
            dropzone.classList.add('has-selected-file');
        };
        input.addEventListener('change', () => selectFile(input.files?.[0] || null));
        dropzone.addEventListener('keydown', (event) => {
            if (!['Enter', ' '].includes(event.key) || event.target !== dropzone) return;
            event.preventDefault(); input.click();
        });
        ['dragenter', 'dragover'].forEach((eventName) => dropzone.addEventListener(eventName, (event) => { event.preventDefault(); dropzone.classList.add('is-dragging'); }));
        ['dragleave', 'dragend'].forEach((eventName) => dropzone.addEventListener(eventName, (event) => { event.preventDefault(); dropzone.classList.remove('is-dragging'); }));
        dropzone.addEventListener('drop', (event) => {
            event.preventDefault(); dropzone.classList.remove('is-dragging');
            const file = event.dataTransfer?.files?.[0]; if (!file) return;
            try { const transfer = new DataTransfer(); transfer.items.add(file); input.files = transfer.files; input.dispatchEvent(new Event('change', { bubbles: true })); }
            catch { if (filename) filename.textContent = 'Use the file picker to select the video in this browser.'; }
        });
        clear?.addEventListener('click', () => { input.value = ''; reset(); });
    });
}

function initFacilitiesFilters() {
    document.querySelectorAll('[data-facility-filters]').forEach((filters) => {
        if (filters.dataset.facilityFiltersBound === '1') return;
        filters.dataset.facilityFiltersBound = '1';
        const cards = Array.from(document.querySelectorAll('[data-facility-card]'));
        const emptyNotice = document.querySelector('[data-facility-empty-filter]');
        filters.querySelectorAll('[data-facility-filter]').forEach((button) => {
            button.addEventListener('click', () => {
                const category = button.dataset.facilityFilter || 'all';
                let visible = 0;
                cards.forEach((card) => {
                    const show = category === 'all' || card.dataset.facilityCategory === category;
                    card.hidden = !show;
                    if (show) visible += 1;
                });
                filters.querySelectorAll('[data-facility-filter]').forEach((item) => {
                    const active = item === button;
                    item.classList.toggle('is-active', active);
                    item.setAttribute('aria-pressed', String(active));
                });
                if (emptyNotice) emptyNotice.hidden = visible > 0;
                if (window.AOS) AOS.refreshHard();
            });
        });
    });
}


function detectSocialPlatform(url) {
    try {
        const host = new URL(url).hostname.toLowerCase().replace(/^www\./, '');
        const map = [
            [/^(?:[^.]+\.)?instagram\.com$/, 'instagram', 'Instagram', '◎'],
            [/^(?:[^.]+\.)?facebook\.com$|^fb\.com$/, 'facebook', 'Facebook', 'f'],
            [/^(?:[^.]+\.)?tiktok\.com$/, 'tiktok', 'TikTok', '♪'],
            [/^(?:[^.]+\.)?youtube\.com$|^youtu\.be$/, 'youtube', 'YouTube', '▶'],
            [/^(?:[^.]+\.)?x\.com$|^(?:[^.]+\.)?twitter\.com$/, 'x', 'X', '𝕏'],
            [/^wa\.me$|^(?:[^.]+\.)?whatsapp\.com$/, 'whatsapp', 'WhatsApp', '◔'],
            [/^(?:[^.]+\.)?linkedin\.com$/, 'linkedin', 'LinkedIn', 'in'],
            [/^(?:[^.]+\.)?pinterest\.com$/, 'pinterest', 'Pinterest', 'P'],
            [/^(?:[^.]+\.)?threads\.net$/, 'threads', 'Threads', '@'],
            [/^t\.me$|^telegram\.me$|^(?:[^.]+\.)?telegram\.org$/, 'telegram', 'Telegram', '➤'],
            [/^(?:[^.]+\.)?twitch\.tv$/, 'twitch', 'Twitch', '▣'],
            [/^(?:[^.]+\.)?discord\.com$|^discord\.gg$/, 'discord', 'Discord', '◉'],
            [/^(?:[^.]+\.)?snapchat\.com$/, 'snapchat', 'Snapchat', 'S'],
            [/^(?:[^.]+\.)?spotify\.com$/, 'spotify', 'Spotify', '≋'],
        ];
        for (const [pattern, platform, label, glyph] of map) if (pattern.test(host)) return { platform, label, glyph };
        return { platform: 'website', label: 'Website', glyph: '↗' };
    } catch {
        return { platform: 'website', label: 'Website', glyph: '↗' };
    }
}

function initSocialLinksEditor() {
    document.querySelectorAll('[data-social-repeater]').forEach((editor) => {
        if (editor.dataset.socialBound === '1') return;
        editor.dataset.socialBound = '1';
        const rows = editor.querySelector('[data-social-rows]');
        const template = editor.querySelector('[data-social-template]');
        const addButton = editor.querySelector('[data-social-add]');
        if (!rows || !template || !addButton) return;

        const refreshRow = (row) => {
            const input = row.querySelector('[data-social-url]');
            const preview = row.querySelector('[data-social-preview]');
            const glyph = row.querySelector('[data-social-glyph]');
            const label = row.querySelector('[data-social-label]');
            const detection = row.querySelector('[data-social-detection]');
            const detected = detectSocialPlatform(input?.value || '');
            if (preview) {
                preview.dataset.platform = detected.platform;
                preview.setAttribute('aria-label', `Detected platform: ${detected.label}`);
            }
            if (glyph) glyph.textContent = detected.glyph;
            if (label) label.textContent = detected.label;
            if (detection) detection.textContent = input?.value.trim() ? `Detected platform: ${detected.label}` : 'Platform will be detected when you enter a link.';
        };

        rows.querySelectorAll('[data-social-row]').forEach((row) => {
            refreshRow(row);
            row.querySelector('[data-social-url]')?.addEventListener('input', () => refreshRow(row));
        });

        addButton.addEventListener('click', () => {
            const current = rows.querySelectorAll('[data-social-row]').length;
            if (current >= 12) {
                addButton.disabled = true;
                addButton.textContent = 'Maximum 12 social links';
                return;
            }
            const index = Number.parseInt(editor.dataset.nextIndex || String(current), 10);
            editor.dataset.nextIndex = String(index + 1);
            rows.insertAdjacentHTML('beforeend', template.innerHTML.replaceAll('__INDEX__', String(index)));
            const row = rows.lastElementChild;
            if (row) {
                row.querySelector('[data-social-url]')?.addEventListener('input', () => refreshRow(row));
                row.querySelector('[data-social-url]')?.focus();
                refreshRow(row);
            }
            addButton.disabled = rows.querySelectorAll('[data-social-row]').length >= 12;
        });

        rows.addEventListener('click', (event) => {
            const removeButton = event.target.closest('[data-social-remove]');
            if (!removeButton) return;
            removeButton.closest('[data-social-row]')?.remove();
            addButton.disabled = rows.querySelectorAll('[data-social-row]').length >= 12;
            if (addButton.disabled) addButton.textContent = 'Maximum 12 social links';
            else addButton.innerHTML = '<span aria-hidden="true">＋</span> Add social link';
        });
    });
}


function initAdminRepeaters() {
    document.querySelectorAll('[data-admin-repeater]').forEach((editor) => {
        if (editor.dataset.repeaterInitialized === '1') return;
        editor.dataset.repeaterInitialized = '1';
        const rows = editor.querySelector('[data-repeater-rows]');
        const template = editor.querySelector('template[data-repeater-template]');
        const addButton = editor.querySelector('[data-repeater-add]');
        if (!rows || !template || !addButton) return;

        const updateState = () => {
            const count = rows.querySelectorAll('[data-repeater-row]').length;
            addButton.disabled = count >= 12;
            addButton.textContent = count >= 12 ? 'Maximum 12 conditions' : '＋ Add condition';
        };

        addButton.addEventListener('click', () => {
            const current = rows.querySelectorAll('[data-repeater-row]').length;
            if (current >= 12) return;
            const index = Number.parseInt(editor.dataset.nextIndex || String(current), 10);
            editor.dataset.nextIndex = String(index + 1);
            const html = template.innerHTML
                .replaceAll('__INDEX__', String(index))
                .replaceAll('__INDEX_LABEL__', String(index + 1));
            rows.insertAdjacentHTML('beforeend', html);
            rows.querySelector('[data-repeater-row]:last-child input')?.focus();
            updateState();
            balanceAdminFormGrids();
        });

        rows.addEventListener('click', (event) => {
            const removeButton = event.target.closest('[data-repeater-remove]');
            if (!removeButton) return;
            removeButton.closest('[data-repeater-row]')?.remove();
            updateState();
            balanceAdminFormGrids();
        });
        updateState();
    });
}

function initImageUploads() {
    document.querySelectorAll('[data-image-upload]').forEach((component) => {
        if (component.dataset.imageUploadBound === '1') return;
        component.dataset.imageUploadBound = '1';

        const input = component.querySelector('[data-image-input]');
        const dropzone = component.querySelector('[data-image-dropzone]');
        const browseButton = component.querySelector('[data-image-browse]');
        const clearButton = component.querySelector('[data-image-clear]');
        const currentPreview = component.querySelector('[data-current-image-preview]');
        const replacementPreview = component.querySelector('[data-new-image-preview]');
        const replacementEmpty = component.querySelector('[data-new-image-empty]');
        const filename = component.querySelector('[data-image-filename]');
        const replacementCaption = component.querySelector('[data-new-image-caption]');
        const fallbackImage = replacementEmpty?.querySelector('img')?.getAttribute('src')
            || currentPreview?.getAttribute('src')
            || '/images/mentawai-upload-placeholder.svg';
        let previewObjectUrl = null;

        if (!input || !dropzone) return;

        const resetReplacementPreview = () => {
            if (previewObjectUrl) {
                URL.revokeObjectURL(previewObjectUrl);
                previewObjectUrl = null;
            }
            if (replacementPreview) {
                replacementPreview.hidden = true;
                replacementPreview.removeAttribute('src');
            }
            if (replacementEmpty) replacementEmpty.hidden = false;
            if (filename) filename.textContent = 'No replacement selected — image is optional.';
            if (replacementCaption) replacementCaption.textContent = 'No new image selected. Nothing will be replaced.';
            if (clearButton) clearButton.hidden = true;
            dropzone.classList.remove('has-selected-file');
        };

        const handleSelectedFile = (file) => {
            if (!file) {
                resetReplacementPreview();
                return;
            }

            const supportedTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/avif'];
            if (file.type && !supportedTypes.includes(file.type)) {
                input.value = '';
                resetReplacementPreview();
                if (filename) filename.textContent = `${file.name} — unsupported image format`;
                if (replacementCaption) replacementCaption.textContent = 'Please choose a JPG, PNG, WebP or AVIF image.';
                return;
            }

            if (previewObjectUrl) URL.revokeObjectURL(previewObjectUrl);
            previewObjectUrl = URL.createObjectURL(file);
            if (replacementPreview) {
                replacementPreview.src = previewObjectUrl;
                replacementPreview.hidden = false;
            }
            if (replacementEmpty) replacementEmpty.hidden = true;
            if (filename) filename.textContent = `${file.name} · ${formatFileSize(file.size)}`;
            if (replacementCaption) replacementCaption.textContent = 'Preview of the new image. It will replace the current image only after you save the form.';
            if (clearButton) clearButton.hidden = false;
            dropzone.classList.add('has-selected-file');
        };

        browseButton?.addEventListener('click', (event) => {
            event.preventDefault();
            event.stopPropagation();
            input.click();
        });

        dropzone.addEventListener('click', (event) => {
            if (event.target.closest('button') || event.target === input) return;
            input.click();
        });
        dropzone.addEventListener('keydown', (event) => {
            if (event.target !== dropzone || !['Enter', ' '].includes(event.key)) return;
            event.preventDefault();
            input.click();
        });
        input.addEventListener('change', () => handleSelectedFile(input.files?.[0] || null));

        ['dragenter', 'dragover'].forEach((eventName) => {
            dropzone.addEventListener(eventName, (event) => {
                event.preventDefault();
                event.stopPropagation();
                dropzone.classList.add('is-dragging');
            });
        });
        ['dragleave', 'dragend'].forEach((eventName) => {
            dropzone.addEventListener(eventName, (event) => {
                event.preventDefault();
                dropzone.classList.remove('is-dragging');
            });
        });
        dropzone.addEventListener('drop', (event) => {
            event.preventDefault();
            event.stopPropagation();
            dropzone.classList.remove('is-dragging');
            const droppedFile = event.dataTransfer?.files?.[0];
            if (!droppedFile) return;

            try {
                const transfer = new DataTransfer();
                transfer.items.add(droppedFile);
                input.files = transfer.files;
                input.dispatchEvent(new Event('change', { bubbles: true }));
            } catch (error) {
                // File selection still works through the Browse button on browsers that restrict DataTransfer assignment.
                if (filename) filename.textContent = 'Use Browse images to select this file in your browser.';
            }
        });

        clearButton?.addEventListener('click', () => {
            input.value = '';
            resetReplacementPreview();
        });

        if (currentPreview) {
            currentPreview.addEventListener('error', () => {
                if (currentPreview.src !== new URL(fallbackImage, window.location.origin).href) {
                    currentPreview.src = fallbackImage;
                }
            }, { once: true });
        }
        if (replacementEmpty) {
            const emptyImage = replacementEmpty.querySelector('img');
            emptyImage?.addEventListener('error', () => {
                emptyImage.hidden = true;
                replacementEmpty.classList.add('image-preview-empty-no-art');
            }, { once: true });
        }
    });
}

function formatFileSize(bytes) {
    if (!Number.isFinite(bytes) || bytes < 0) return '';
    if (bytes < 1024) return `${bytes} B`;
    if (bytes < 1024 * 1024) return `${(bytes / 1024).toFixed(1)} KB`;
    return `${(bytes / (1024 * 1024)).toFixed(2)} MB`;
}

function balanceAdminFormGrids() {
    document.querySelectorAll('.admin-form .form-grid, .settings-admin-form .setting-form-grid').forEach((grid) => {
        const fields = [...grid.querySelectorAll(':scope > .form-field')];
        fields.forEach((field) => field.classList.remove('auto-full-field'));
        let pairRun = [];
        const completeRun = () => {
            if (pairRun.length % 2 === 1) pairRun[pairRun.length - 1]?.classList.add('auto-full-field');
            pairRun = [];
        };
        fields.forEach((field) => {
            if (field.classList.contains('form-field-full')) {
                completeRun();
            } else {
                pairRun.push(field);
            }
        });
        completeRun();
    });
}

function initPromotionPopup() {
    const modal = document.querySelector('[data-promotion-modal]');
    if (!modal || modal.dataset.popupInitialized === '1') return;
    modal.dataset.popupInitialized = '1';

    const storageKey = `msj-promotion-seen-${modal.dataset.promotionId || 'active'}`;
    try {
        if (window.sessionStorage.getItem(storageKey) === '1') return;
    } catch (error) {
        // If storage is unavailable, the popup still works for this page view.
    }

    window.setTimeout(() => {
        if (!modal.isConnected || modal.hidden) {
            if (!modal.isConnected) return;
        }
        try { window.sessionStorage.setItem(storageKey, '1'); } catch (error) { /* Storage can be disabled by privacy settings. */ }
        modal.hidden = false;
        modal.setAttribute('aria-hidden', 'false');
        window.requestAnimationFrame(() => modal.classList.add('is-open'));
    }, 650);
}

function closePromotionPopup(modal) {
    if (!modal) return;
    modal.classList.remove('is-open');
    modal.setAttribute('aria-hidden', 'true');
    window.setTimeout(() => {
        if (modal.isConnected) modal.hidden = true;
    }, 260);
}

document.addEventListener('click', (event) => {
    const closeButton = event.target.closest('[data-promotion-close]');
    if (!closeButton) return;
    const modal = closeButton.closest('[data-promotion-modal]');
    if (modal) closePromotionPopup(modal);
});

document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') return;
    const modal = document.querySelector('[data-promotion-modal].is-open');
    if (modal) closePromotionPopup(modal);
});

function initToastFeedback() {
    document.querySelectorAll('[data-toast]').forEach((toast) => {
        if (toast.dataset.toastBound === '1') return;
        toast.dataset.toastBound = '1';
        const duration = toast.classList.contains('site-toast-error') ? 10000 : 6500;
        window.setTimeout(() => {
            if (!toast.isConnected) return;
            toast.classList.add('is-leaving');
            window.setTimeout(() => toast.remove(), 260);
        }, duration);
    });
}

function initNavigationDropdowns() {
    document.querySelectorAll('[data-nav-dropdown]').forEach((dropdown) => {
        const toggle = dropdown.querySelector('[data-nav-dropdown-toggle]');
        if (!toggle || toggle.dataset.dropdownBound === '1') return;
        toggle.dataset.dropdownBound = '1';
        toggle.addEventListener('click', (event) => {
            event.preventDefault();
            const shouldOpen = !dropdown.classList.contains('is-open');
            document.querySelectorAll('[data-nav-dropdown].is-open').forEach((other) => {
                if (other === dropdown) return;
                other.classList.remove('is-open');
                other.querySelector('[data-nav-dropdown-toggle]')?.setAttribute('aria-expanded', 'false');
            });
            dropdown.classList.toggle('is-open', shouldOpen);
            toggle.setAttribute('aria-expanded', String(shouldOpen));
        });
        toggle.addEventListener('keydown', (event) => {
            if (event.key === 'ArrowDown') {
                event.preventDefault();
                dropdown.classList.add('is-open');
                toggle.setAttribute('aria-expanded', 'true');
                dropdown.querySelector('[data-nav-dropdown-menu] a')?.focus();
            }
        });
        dropdown.addEventListener('keydown', (event) => {
            if (event.key !== 'Escape') return;
            dropdown.classList.remove('is-open');
            toggle.setAttribute('aria-expanded', 'false');
            toggle.focus();
        });
    });
}

async function shareJournalStory(button) {
    if (!button || button.dataset.sharing === '1') return;

    const shareUrl = button.dataset.shareUrl;
    const shareEndpoint = button.dataset.shareEndpoint;
    const shareTitle = button.dataset.shareTitle || document.title;
    const shareText = button.dataset.shareText || '';
    if (!shareUrl || !shareEndpoint) return;

    button.dataset.sharing = '1';
    button.disabled = true;
    let successMessage = '';

    try {
        // Call the native share sheet directly from the click gesture when the browser supports it.
        if (typeof navigator.share === 'function') {
            await navigator.share({ title: shareTitle, text: shareText, url: shareUrl });
            successMessage = 'Story shared.';
        } else if (navigator.clipboard && typeof navigator.clipboard.writeText === 'function') {
            await navigator.clipboard.writeText(shareUrl);
            successMessage = 'Story link copied. You can share it anywhere.';
        } else {
            window.prompt('Copy this story link to share it:', shareUrl);
            return;
        }

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
        const response = await fetch(shareEndpoint, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
        });

        if (!response.ok) throw new Error(`Share counter returned HTTP ${response.status}`);
        const payload = await response.json();
        const countLabel = button.querySelector('[data-share-count-label]');
        if (countLabel && Number.isFinite(Number(payload.shares_count))) {
            countLabel.textContent = String(payload.shares_count);
        }
        const count = countLabel?.textContent || '0';
        button.classList.add('is-shared');
        button.title = successMessage;
        button.setAttribute('aria-label', `${successMessage} ${shareTitle}; ${count} shares`);
        const feedback = button.querySelector('[data-share-feedback]');
        if (feedback) feedback.textContent = successMessage;
    } catch (error) {
        if (error?.name === 'AbortError') return;
        console.error('Unable to complete the story share action.', error);
        const feedback = button.querySelector('[data-share-feedback]');
        if (feedback) feedback.textContent = 'The share action may have completed, but its counter could not be updated.';
        if (successMessage) button.title = 'Share completed; counter update failed';
    } finally {
        button.disabled = false;
        delete button.dataset.sharing;
    }
}

document.addEventListener('click', (event) => {
    const shareButton = event.target.closest('[data-journal-share]');
    if (!shareButton) return;
    event.preventDefault();
    void shareJournalStory(shareButton);
});

function initPageInteractions() {
    initNavigationDropdowns();
    const menuButton = document.querySelector('[data-menu-toggle]');
    const menuPanel = document.querySelector('[data-menu-panel]');
    if (menuButton && menuPanel && !menuButton.dataset.bound) {
        menuButton.dataset.bound = '1';
        menuButton.addEventListener('click', () => {
            const opened = menuPanel.classList.toggle('is-open');
            menuButton.setAttribute('aria-expanded', String(opened));
        });
    }
    document.querySelectorAll('[data-slug-source]').forEach((source) => {
        const target = document.querySelector(`[data-slug-target="${source.dataset.slugSource}"]`);
        if (!target || source.dataset.slugBound) return;
        source.dataset.slugBound = '1';
        source.addEventListener('input', () => {
            if (target.dataset.edited === '1') return;
            target.value = source.value.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
        });
        target.addEventListener('input', () => { target.dataset.edited = '1'; });
    });
    initToastFeedback();
    initContactInputs();
    initDestinationLoadMore();
    initGalleryLoadMore();
    initConditionalAdminFields();
    initVideoUploads();
    initFacilitiesFilters();
    initSocialLinksEditor();
    initAdminRepeaters();
    initImageUploads();
    balanceAdminFormGrids();
    initPromotionPopup();
    if (window.AOS) AOS.refreshHard();
    initSwipers();
}

async function fetchAndSwap(url, options = {}) {
    if (isNavigating) return;
    const sequence = ++navSequence;
    isNavigating = true;
    document.documentElement.classList.add('is-loading');
    try {
        const response = await fetch(url, {
            method: options.method || 'GET',
            body: options.body || undefined,
            credentials: 'same-origin',
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html', ...(options.headers || {}) },
        });
        const html = await response.text();
        if (sequence !== navSequence) return;
        const parsed = new DOMParser().parseFromString(html, 'text/html');
        const nextUrl = response.url || url;
        destroySwipers();
        const swapped = updateDocumentShell(parsed, options.push === false ? null : nextUrl);
        if (!swapped) {
            window.location.assign(nextUrl);
            return;
        }
        initPageInteractions();
        if (options.scroll !== false) window.scrollTo({ top: 0, behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' });
        if (window.location.hash) {
            const target = document.querySelector(window.location.hash);
            if (target) target.scrollIntoView({ block: 'start' });
        }
        const landedUrl = new URL(window.location.href);
        const focusedComment = landedUrl.searchParams.get('focus_comment');
        const focusEngagement = landedUrl.searchParams.get('focus_engagement');
        const focusedTarget = focusedComment ? document.getElementById(`comment-${focusedComment}`) : (focusEngagement ? document.getElementById('engagement') : null);
        if (focusedTarget) {
            window.setTimeout(() => focusedTarget.scrollIntoView({ block: 'center', behavior: 'smooth' }), 80);
            const cleanUrl = `${landedUrl.pathname}${landedUrl.hash || (focusedComment ? `#comment-${focusedComment}` : '#engagement')}`;
            history.replaceState({ spa: true }, '', cleanUrl);
        }
    } catch (error) {
        console.error('SPA navigation failed; falling back to standard navigation.', error);
        window.location.assign(url);
    } finally {
        if (sequence === navSequence) {
            isNavigating = false;
            document.documentElement.classList.remove('is-loading');
        }
    }
}

function isInternalHtmlLink(anchor) {
    if (!anchor || anchor.hasAttribute('download') || (anchor.target && anchor.target !== '_self')) return false;
    const raw = anchor.getAttribute('href') || '';
    if (!raw || raw.startsWith('#') || /^(mailto:|tel:|javascript:|blob:|data:)/i.test(raw)) return false;
    let target;
    try { target = new URL(anchor.href, window.location.href); } catch { return false; }
    if (target.origin !== window.location.origin) return false;
    if (/\.(xml|txt|png|jpe?g|webp|svg|pdf|zip|ico|webmanifest)$/i.test(target.pathname)) return false;
    if (anchor.dataset.noSpa === 'true') return false;
    return true;
}

document.addEventListener('click', (event) => {
    if (event.target.closest('[data-nav-dropdown]')) return;
    document.querySelectorAll('[data-nav-dropdown].is-open').forEach((dropdown) => {
        dropdown.classList.remove('is-open');
        dropdown.querySelector('[data-nav-dropdown-toggle]')?.setAttribute('aria-expanded', 'false');
    });
});

document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') return;
    document.querySelectorAll('[data-nav-dropdown].is-open').forEach((dropdown) => {
        dropdown.classList.remove('is-open');
        dropdown.querySelector('[data-nav-dropdown-toggle]')?.setAttribute('aria-expanded', 'false');
    });
});

document.addEventListener('click', (event) => {
    const dismiss = event.target.closest('[data-dismiss-flash]');
    if (dismiss) { const toast = dismiss.closest('[data-toast]'); if (toast) { toast.classList.add('is-leaving'); window.setTimeout(() => toast.remove(), 220); } else dismiss.closest('.flash-message')?.remove(); return; }
    const anchor = event.target.closest('a[href]');
    if (!anchor || event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
    if (!isInternalHtmlLink(anchor)) return;
    event.preventDefault();
    const menu = document.querySelector('[data-menu-panel]');
    menu?.classList.remove('is-open');
    document.querySelector('[data-menu-toggle]')?.setAttribute('aria-expanded', 'false');
    document.querySelectorAll('[data-nav-dropdown].is-open').forEach((dropdown) => { dropdown.classList.remove('is-open'); dropdown.querySelector('[data-nav-dropdown-toggle]')?.setAttribute('aria-expanded', 'false'); });
    fetchAndSwap(anchor.href);
});

document.addEventListener('submit', async (event) => {
    const form = event.target.closest('form[data-whatsapp-submit]');
    if (!form) return;

    // This form has its own JSON submission flow; prevent the generic SPA form handler from also firing.
    event.preventDefault();
    event.stopImmediatePropagation();
    if (form.dataset.submitting === '1') return;

    const submitButton = form.querySelector('button[type="submit"]');
    const feedback = form.querySelector('[data-form-feedback]');
    const whatsappWindow = window.open('about:blank', '_blank');

    const clearClientErrors = () => {
        form.querySelectorAll('[data-whatsapp-error]').forEach((node) => node.remove());
        form.querySelectorAll('[aria-invalid="true"]').forEach((node) => node.removeAttribute('aria-invalid'));
    };
    const showFeedback = (message, isError = false) => {
        if (!feedback) return;
        feedback.hidden = false;
        feedback.textContent = message;
        feedback.classList.add('form-feedback-notice');
        feedback.classList.toggle('form-feedback-error', isError);
        feedback.classList.toggle('form-feedback-success', !isError);
        feedback.setAttribute('role', isError ? 'alert' : 'status');
        feedback.style.color = '';
    };

    clearClientErrors();
    if (feedback) {
        feedback.hidden = true;
        feedback.textContent = '';
        feedback.removeAttribute('role');
        feedback.classList.remove('form-feedback-notice', 'form-feedback-error', 'form-feedback-success');
        feedback.style.color = '';
    }

    form.dataset.submitting = '1';
    if (submitButton) {
        submitButton.disabled = true;
        submitButton.dataset.originalText = submitButton.textContent;
        submitButton.textContent = 'Sending inquiry…';
    }

    try {
        const response = await fetch(form.action, {
            method: 'POST',
            body: new FormData(form),
            credentials: 'same-origin',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
            },
        });
        const payload = await response.json();

        if (!response.ok) {
            if (whatsappWindow && !whatsappWindow.closed) whatsappWindow.close();
            const errors = payload.errors || {};
            const errorEntries = Object.entries(errors);
            errorEntries.forEach(([name, messages]) => {
                let field = form.elements.namedItem(name);
                if (name === 'phone_country_code') field = form.elements.namedItem('phone_number');
                if (field && field.length && !field.tagName) field = field[0];
                const fieldContainer = field?.closest('.form-field');
                const error = document.createElement('span');
                error.className = 'field-error';
                error.dataset.whatsappError = '1';
                error.textContent = Array.isArray(messages) ? messages[0] : String(messages);
                if (fieldContainer) {
                    field?.setAttribute?.('aria-invalid', 'true');
                    fieldContainer.appendChild(error);
                }
            });
            const firstError = errorEntries[0]?.[1];
            const summary = Array.isArray(firstError) ? firstError[0] : (firstError || payload.message || 'Please review the form and try again.');
            showFeedback(summary, true);
            return;
        }

        const whatsappUrl = payload.whatsapp_url;
        if (typeof whatsappUrl !== 'string' || !whatsappUrl.startsWith('https://wa.me/')) {
            if (whatsappWindow && !whatsappWindow.closed) whatsappWindow.close();
            showFeedback('Your inquiry was saved, but the WhatsApp link could not be prepared. Please contact us directly.', true);
            return;
        }

        if (whatsappWindow && !whatsappWindow.closed) {
            whatsappWindow.location.href = whatsappUrl;
        } else {
            // If the browser blocks pop-ups, continue in the current tab after the inquiry is safely saved.
            window.location.assign(whatsappUrl);
            return;
        }

        showFeedback(payload.message || 'Your inquiry has been saved. WhatsApp is opening with the trip details ready to send. Please tap Send in WhatsApp to deliver it to our team.');
    } catch (error) {
        console.error('WhatsApp inquiry submission failed.', error);
        if (whatsappWindow && !whatsappWindow.closed) whatsappWindow.close();
        showFeedback('We could not submit your inquiry. Please check your connection and try again.', true);
    } finally {
        delete form.dataset.submitting;
        if (submitButton) {
            submitButton.disabled = false;
            if (submitButton.dataset.originalText) submitButton.textContent = submitButton.dataset.originalText;
            delete submitButton.dataset.originalText;
        }
    }
});

function showConfirmDialog(message) {
    return new Promise((resolve) => {
        const backdrop = document.createElement('div');
        backdrop.className = 'site-confirm-backdrop';
        backdrop.setAttribute('data-confirm-backdrop', '1');
        const dialog = document.createElement('section');
        dialog.className = 'site-confirm-dialog';
        dialog.setAttribute('role', 'alertdialog');
        dialog.setAttribute('aria-modal', 'true');
        dialog.setAttribute('aria-labelledby', 'site-confirm-title');
        const icon = document.createElement('span');
        icon.className = 'site-confirm-icon';
        icon.setAttribute('aria-hidden', 'true');
        icon.textContent = '?';
        const title = document.createElement('h2');
        title.id = 'site-confirm-title';
        title.textContent = 'Please confirm';
        const copy = document.createElement('p');
        copy.textContent = message;
        const actions = document.createElement('div');
        actions.className = 'site-confirm-actions';
        const cancel = document.createElement('button');
        cancel.type = 'button';
        cancel.className = 'button button-outline';
        cancel.textContent = 'Cancel';
        const confirm = document.createElement('button');
        confirm.type = 'button';
        confirm.className = 'button button-dark';
        confirm.textContent = 'Continue';
        actions.append(cancel, confirm);
        dialog.append(icon, title, copy, actions);
        backdrop.append(dialog);
        document.body.append(backdrop);
        document.body.classList.add('has-confirm-dialog');
        let finished = false;
        const finish = (value) => {
            if (finished) return;
            finished = true;
            backdrop.classList.add('is-leaving');
            document.removeEventListener('keydown', handleKeydown);
            window.setTimeout(() => backdrop.remove(), 180);
            document.body.classList.remove('has-confirm-dialog');
            resolve(value);
        };
        const handleKeydown = (event) => {
            if (event.key === 'Escape') finish(false);
            if (event.key === 'Tab') {
                const focused = document.activeElement;
                if (event.shiftKey && focused === cancel) { event.preventDefault(); confirm.focus(); }
                else if (!event.shiftKey && focused === confirm) { event.preventDefault(); cancel.focus(); }
            }
        };
        cancel.addEventListener('click', () => finish(false));
        confirm.addEventListener('click', () => finish(true));
        backdrop.addEventListener('click', (event) => { if (event.target === backdrop) finish(false); });
        document.addEventListener('keydown', handleKeydown);
        cancel.focus();
    });
}

document.addEventListener('submit', (event) => {
    const form = event.target.closest('form[data-spa]');
    if (!form) return;
    if (form.dataset.confirm && form.dataset.confirmed !== '1') {
        event.preventDefault();
        if (form.dataset.confirming === '1') return;
        form.dataset.confirming = '1';
        showConfirmDialog(form.dataset.confirm).then((confirmed) => {
            delete form.dataset.confirming;
            if (!confirmed) return;
            form.dataset.confirmed = '1';
            form.requestSubmit();
        });
        return;
    }
    if (form.dataset.confirmed === '1') delete form.dataset.confirmed;
    event.preventDefault();
    const methodField = form.querySelector('input[name="_method"]');
    const method = (methodField?.value || form.method || 'GET').toUpperCase();
    const data = new FormData(form);
    let action = form.action || window.location.href;
    if (method === 'GET') {
        const target = new URL(action, window.location.href);
        for (const [key, value] of data.entries()) if (typeof value === 'string' && value !== '') target.searchParams.set(key, value);
        action = target.toString();
    }
    fetchAndSwap(action, { method: method === 'GET' ? 'GET' : 'POST', body: method === 'GET' ? undefined : data, push: true });
});

window.addEventListener('popstate', () => fetchAndSwap(window.location.href, { push: false, scroll: true }));
document.addEventListener('DOMContentLoaded', () => {
    if (window.AOS) AOS.init({ duration: 700, once: true, offset: 50, easing: 'ease-out-cubic', disable: () => window.matchMedia('(prefers-reduced-motion: reduce)').matches });
    initPageInteractions();
});
document.addEventListener('msj:navigated', () => { if (window.AOS) AOS.refreshHard(); initPageInteractions(); });
