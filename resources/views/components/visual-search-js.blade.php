<script>
/* ═══════════════════════════════════════════════════════════════
   VISUAL SEARCH — IMA MARKET  (fixed v2)
   ═══════════════════════════════════════════════════════════════ */
(function () {
    'use strict';

    /* ── Config ──────────────────────────────────────────────────
       Use a relative URL so it works on localhost AND ngrok.
       Never use route() here — it bakes in APP_URL which may
       differ from the browser's current origin.
    ─────────────────────────────────────────────────────────────*/
    var SEARCH_PATH = '/visual-search';   // always relative

    /* ── State ── */
    var currentFile  = null;
    var selectedHint = null;
    var cameraStream = null;
    var facingMode   = 'environment';

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.vs-cat-hint').forEach(function (el) {
            el.addEventListener('click', function () {
                var hint = el.getAttribute('data-hint');
                selectedHint = (selectedHint === hint) ? null : hint;
                document.querySelectorAll('.vs-cat-hint').forEach(function (h) {
                    h.classList.toggle('vs-hint-active', h.getAttribute('data-hint') === selectedHint);
                });
            });
        });
    });

    /* ── Panel IDs ── */
    var PANELS = ['choose','camera','preview','loading','results','error'];

    /* ── Get fresh CSRF token from the DOM each time ── */
    function getCsrf() {
        var meta = document.querySelector('meta[name="csrf-token"]');
        return meta ? meta.getAttribute('content') : '';
    }

    /* ── Helpers ── */
    function showPanel(name) {
        PANELS.forEach(function(p) {
            var el = document.getElementById('vs-panel-' + p);
            if (el) el.style.display = (p === name) ? 'block' : 'none';
        });
    }

    function setProgress(pct, label) {
        var bar  = document.getElementById('vs-progress-bar');
        var step = document.getElementById('vs-loading-step');
        if (bar)  bar.style.width  = pct + '%';
        if (step) step.textContent = label || '';
    }

    function showError(msg) {
        console.error('[VisualSearch] Error:', msg);
        var el = document.getElementById('vs-error-msg');
        if (el) el.textContent = msg || 'Something went wrong. Please try again.';
        showPanel('error');
    }

    /* ── Open / Close modal ── */
    window.openVisualSearch = function () {
        var modal = document.getElementById('vs-modal');
        if (!modal) { console.error('[VisualSearch] Modal element #vs-modal not found'); return; }
        modal.classList.add('open');
        document.body.style.overflow = 'hidden';
        vsRetake();
    };

    window.closeVisualSearch = function () {
        var modal = document.getElementById('vs-modal');
        if (!modal) return;
        modal.classList.remove('open');
        document.body.style.overflow = '';
        vsStopCamera();
    };

    /* Close on backdrop click */
    document.addEventListener('DOMContentLoaded', function () {
        var modal = document.getElementById('vs-modal');
        if (modal) {
            modal.addEventListener('click', function (e) {
                if (e.target === modal) window.closeVisualSearch();
            });
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') window.closeVisualSearch();
    });

    /* ── File handling ── */
    window.vsHandleFile = function (file) {
        if (!file) return;
        console.log('[VisualSearch] File selected:', file.name, file.type, file.size);
        if (!file.type.startsWith('image/')) {
            showError('Please upload an image file (JPG, PNG, WEBP).');
            return;
        }
        if (file.size > 10 * 1024 * 1024) {
            showError('Image is too large. Maximum size is 10MB.');
            return;
        }
        currentFile = file;
        vsShowPreview(file);
    };

    window.vsHandleDrop = function (e) {
        e.preventDefault();
        var dz = document.getElementById('vs-dropzone');
        if (dz) dz.classList.remove('drag-over');
        var file = e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files[0];
        if (file) vsHandleFile(file);
    };

    function vsShowPreview(file) {
        var reader = new FileReader();
        reader.onload = function (e) {
            var img = document.getElementById('vs-preview-img');
            if (img) img.src = e.target.result;
            showPanel('preview');
        };
        reader.onerror = function () { showError('Could not read the image file.'); };
        reader.readAsDataURL(file);
    }

    /* ── Camera ── */
    window.vsOpenCamera = function () {
        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            showError('Camera is not supported in this browser. Please upload an image instead.');
            return;
        }
        showPanel('camera');
        vsStartCamera();
    };

    function vsStartCamera() {
        vsStopCamera();
        navigator.mediaDevices.getUserMedia({
            video: { facingMode: facingMode, width: { ideal: 1280 }, height: { ideal: 720 } },
            audio: false
        })
        .then(function (stream) {
            cameraStream = stream;
            var video = document.getElementById('vs-camera-view');
            if (video) { video.srcObject = stream; video.play(); }
        })
        .catch(function (err) {
            console.error('[VisualSearch] Camera error:', err.name, err.message);
            var msg = 'Camera access denied.';
            if (err.name === 'NotFoundError')    msg = 'No camera found on this device.';
            if (err.name === 'NotAllowedError')  msg = 'Camera permission denied. Please allow camera access.';
            if (err.name === 'NotReadableError') msg = 'Camera is in use by another application.';
            showError(msg);
        });
    }

    window.vsStopCamera = function () {
        if (cameraStream) {
            cameraStream.getTracks().forEach(function (t) { t.stop(); });
            cameraStream = null;
        }
        var video = document.getElementById('vs-camera-view');
        if (video) video.srcObject = null;
    };

    window.vsCloseCamera = function () { vsStopCamera(); showPanel('choose'); };

    window.vsSwitchCamera = function () {
        facingMode = (facingMode === 'environment') ? 'user' : 'environment';
        vsStartCamera();
    };

    window.vsCapture = function () {
        var video  = document.getElementById('vs-camera-view');
        var canvas = document.getElementById('vs-canvas');
        if (!video || !canvas) return;
        var w = video.videoWidth  || 640;
        var h = video.videoHeight || 480;
        canvas.width = w; canvas.height = h;
        canvas.getContext('2d').drawImage(video, 0, 0, w, h);
        vsStopCamera();
        canvas.toBlob(function (blob) {
            if (!blob) { showError('Failed to capture image.'); return; }
            currentFile = new File([blob], 'camera-capture.jpg', { type: 'image/jpeg' });
            vsShowPreview(currentFile);
        }, 'image/jpeg', 0.85);
    };

    /* ── Retake / reset ── */
    window.vsRetake = function () {
        currentFile = null;
        vsStopCamera();
        var fi = document.getElementById('vs-file-input');
        if (fi) fi.value = '';
        var img = document.getElementById('vs-preview-img');
        if (img) img.src = '';
        showPanel('choose');
    };

    /* ── Hint search ── */
    window.vsSearchByHint = function (hint) {
        window.closeVisualSearch();
        window.location.href = '/search?q=' + encodeURIComponent(hint);
    };

    /* ── Submit visual search ── */
    window.vsSubmitSearch = function () {
        if (!currentFile) { showError('No image selected.'); return; }

        showPanel('loading');
        setProgress(10, 'Compressing image...');

        vsCompressImage(currentFile, 800, 0.82, function (compressedBlob) {
            setProgress(25, 'Uploading image...');

            var formData = new FormData();
            /* Key must be "image" — matches controller validation */
            formData.append('image', compressedBlob, currentFile.name || 'image.jpg');
            formData.append('_token', getCsrf());
            if (selectedHint) formData.append('hint', selectedHint);

            console.log('[VisualSearch] Uploading to:', SEARCH_PATH);
            console.log('[VisualSearch] CSRF token:', getCsrf() ? 'present' : 'MISSING');
            console.log('[VisualSearch] File size after compress:', compressedBlob.size, 'bytes');

            /* Animate progress */
            var steps = [[40,'Detecting product category...'],[60,'Analyzing colors...'],[75,'Matching products...'],[88,'Ranking results...']];
            var si = 0;
            var timer = setInterval(function () {
                if (si < steps.length) { setProgress(steps[si][0], steps[si][1]); si++; }
                else clearInterval(timer);
            }, 700);

            fetch(SEARCH_PATH, {
                method: 'POST',
                headers: {
                    /* DO NOT set Content-Type — browser sets it with boundary for FormData */
                    'X-CSRF-TOKEN': getCsrf(),
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: formData,
                credentials: 'same-origin',  /* send session cookie */
            })
            .then(function (res) {
                clearInterval(timer);
                console.log('[VisualSearch] HTTP status:', res.status, res.statusText);

                /* Read body as text first so we can log it on parse failure */
                return res.text().then(function (text) {
                    console.log('[VisualSearch] Raw response (first 500 chars):', text.substring(0, 500));

                    if (res.status === 419) {
                        throw new Error('CSRF token mismatch (419). Please refresh the page and try again.');
                    }
                    if (res.status === 413) {
                        throw new Error('Image too large for server (413). Try a smaller image.');
                    }
                    if (res.status === 422) {
                        /* Validation error — parse JSON */
                        try {
                            var errData = JSON.parse(text);
                            throw new Error(errData.message || 'Validation failed: ' + JSON.stringify(errData.debug || {}));
                        } catch (parseErr) {
                            if (parseErr.message.startsWith('Validation')) throw parseErr;
                            throw new Error('Validation failed (422). Response: ' + text.substring(0, 200));
                        }
                    }
                    if (!res.ok) {
                        throw new Error('Server error ' + res.status + ': ' + text.substring(0, 300));
                    }

                    /* Parse JSON */
                    try {
                        return JSON.parse(text);
                    } catch (e) {
                        throw new Error('Invalid JSON response. Server returned: ' + text.substring(0, 300));
                    }
                });
            })
            .then(function (data) {
                setProgress(100, 'Done!');
                console.log('[VisualSearch] Success:', data.count, 'products, category:', data.category);

                setTimeout(function () {
                    if (data.success && data.low_confidence) {
                        showError(data.message || 'No visually similar products found. Try another image or select a category hint.');
                    } else if (data.success && data.products && data.products.length > 0) {
                        vsShowResults(data);
                    } else if (data.success) {
                        showError('No visually similar products found. Try a clearer photo or pick a category above.');
                    } else {
                        showError(data.message || 'Search returned no results.');
                    }
                }, 300);
            })
            .catch(function (err) {
                clearInterval(timer);
                console.error('[VisualSearch] Fetch error:', err.message);
                showError(err.message || 'Search failed. Please try again.');
            });
        });
    };

    /* ── Compress image using canvas ── */
    function vsCompressImage(file, maxDim, quality, callback) {
        /* If file is already small, skip compression */
        if (file.size < 200 * 1024) { callback(file); return; }

        var reader = new FileReader();
        reader.onload = function (e) {
            var img = new Image();
            img.onload = function () {
                var w = img.width, h = img.height;
                if (w > maxDim || h > maxDim) {
                    if (w > h) { h = Math.round(h * maxDim / w); w = maxDim; }
                    else       { w = Math.round(w * maxDim / h); h = maxDim; }
                }
                var canvas = document.createElement('canvas');
                canvas.width = w; canvas.height = h;
                canvas.getContext('2d').drawImage(img, 0, 0, w, h);
                canvas.toBlob(function (blob) {
                    console.log('[VisualSearch] Compressed:', file.size, '→', blob ? blob.size : 'null', 'bytes');
                    callback(blob || file);
                }, 'image/jpeg', quality);
            };
            img.onerror = function () { console.warn('[VisualSearch] Image load failed, using original'); callback(file); };
            img.src = e.target.result;
        };
        reader.onerror = function () { callback(file); };
        reader.readAsDataURL(file);
    }

    /* ── Render inline results ── */
    function vsShowResults(data) {
        var catEl   = document.getElementById('vs-result-category');
        var cntEl   = document.getElementById('vs-result-count');
        var chipsEl = document.getElementById('vs-detection-chips');
        var grid    = document.getElementById('vs-results-grid');
        var viewAll = document.getElementById('vs-view-all-btn');

        if (catEl) catEl.textContent = data.category || 'Matches';
        if (cntEl) {
            var conf = data.confidence_percent ? ' · ' + data.confidence_percent + '% match confidence' : '';
            cntEl.textContent = data.count + ' similar products' + conf;
        }
        if (chipsEl) {
            var chips = [];
            if (data.super_type) chips.push('<span class="vs-chip">' + vsEscape(data.super_type) + '</span>');
            (data.colors || []).forEach(function (c) { chips.push('<span class="vs-chip">' + vsEscape(c) + '</span>'); });
            chipsEl.innerHTML = chips.join('');
        }

        if (viewAll && data.signals && data.signals.length > 0) {
            viewAll.href = '/search?q=' + encodeURIComponent(data.signals.slice(0, 3).join(' '));
        }

        if (!grid) { showPanel('results'); return; }

        grid.innerHTML = data.products.slice(0, 9).map(function (p) {
            var discount = p.discount_percent > 0
                ? '<span class="vs-result-old">₹' + Math.round(p.original_price).toLocaleString('en-IN') + '</span>'
                : '';
            var promo = p.is_new_arrival
                ? '<span style="position:absolute;top:4px;left:4px;background:linear-gradient(135deg,#10b981,#059669);color:#fff;font-size:0.55rem;font-weight:800;padding:1px 5px;border-radius:3px;">NEW</span>'
                : (p.discount_percent > 0
                    ? '<span style="position:absolute;top:4px;left:4px;background:linear-gradient(135deg,#ef4444,#dc2626);color:#fff;font-size:0.55rem;font-weight:800;padding:1px 5px;border-radius:3px;">-' + p.discount_percent + '%</span>'
                    : '');
            var best = p.is_best_match ? '<span class="vs-match-badge">BEST MATCH</span>' : '';
            var pct = p.match_percent ? '<span class="vs-match-pct">' + p.match_percent + '%</span>' : '';
            var tagHtml = (p.tags || []).slice(0, 2).map(function (t) {
                return '<span class="vs-chip">' + vsEscape(t) + '</span>';
            }).join('');
            var catChip = p.category ? '<span class="vs-chip">' + vsEscape(p.category) + '</span>' : '';

            return '<a href="' + p.url + '" class="vs-result-card" onclick="closeVisualSearch()">'
                + '<div style="position:relative;">'
                + '<img src="' + p.thumbnail + '" alt="' + vsEscape(p.name) + '" loading="lazy" decoding="async" onerror="this.src=\'https://placehold.co/200x267/111827/374151?text=IMG\'">'
                + promo + best + pct
                + '</div>'
                + '<div class="vs-result-info">'
                + (p.brand ? '<p style="font-size:0.6rem;color:#6b7280;margin-bottom:1px;">' + vsEscape(p.brand) + '</p>' : '')
                + '<p class="vs-result-name">' + vsEscape(p.name) + '</p>'
                + '<div>' + catChip + tagHtml + '</div>'
                + '<div style="display:flex;align-items:center;flex-wrap:wrap;margin-top:2px;">'
                + '<span class="vs-result-price">₹' + Math.round(p.price).toLocaleString('en-IN') + '</span>'
                + discount
                + '</div>'
                + '</div>'
                + '</a>';
        }).join('');

        showPanel('results');
    }

    function vsEscape(str) {
        return String(str || '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

}());
</script>
