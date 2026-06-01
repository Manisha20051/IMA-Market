{{-- ═══════════════════════════════════════════════════════════════
     VISUAL SEARCH MODAL — IMA MARKET
     Injected into layouts/app.blade.php via @include
     ═══════════════════════════════════════════════════════════════ --}}

{{-- ── Styles ── --}}
<style>
/* Modal overlay */
#vs-modal {
    position: fixed; inset: 0; z-index: 9000;
    background: rgba(0,0,0,0.85);
    backdrop-filter: blur(8px);
    display: none; align-items: center; justify-content: center;
    padding: 1rem;
    animation: fadeIn 0.2s ease;
}
#vs-modal.open { display: flex; }

/* Modal box */
#vs-box {
    background: linear-gradient(145deg, #0d1525, #0a1020);
    border: 1px solid rgba(0,212,255,0.2);
    border-radius: 20px;
    width: 100%; max-width: 520px;
    max-height: 90vh; overflow-y: auto;
    box-shadow: 0 32px 80px rgba(0,0,0,0.7), 0 0 0 1px rgba(0,212,255,0.1);
    animation: slideUp 0.25s ease;
}
@keyframes slideUp {
    from { opacity:0; transform: translateY(20px) scale(0.97); }
    to   { opacity:1; transform: translateY(0) scale(1); }
}

/* Drop zone */
#vs-dropzone {
    border: 2px dashed rgba(0,212,255,0.3);
    border-radius: 14px;
    padding: 2.5rem 1.5rem;
    text-align: center;
    cursor: pointer;
    transition: all 0.2s;
    background: rgba(0,212,255,0.02);
}
#vs-dropzone:hover, #vs-dropzone.drag-over {
    border-color: rgba(0,212,255,0.7);
    background: rgba(0,212,255,0.06);
}

/* Preview */
#vs-preview-img {
    width: 100%; max-height: 220px;
    object-fit: contain; border-radius: 12px;
    border: 1px solid rgba(255,255,255,0.08);
}

/* Camera view */
#vs-camera-view {
    width: 100%; border-radius: 12px;
    background: #000; aspect-ratio: 4/3;
    object-fit: cover;
}

/* Scan animation */
@keyframes scanLine {
    0%   { top: 0; }
    100% { top: 100%; }
}
.vs-scan-line {
    position: absolute; left: 0; right: 0; height: 2px;
    background: linear-gradient(90deg, transparent, #00d4ff, transparent);
    animation: scanLine 1.5s linear infinite;
    box-shadow: 0 0 8px #00d4ff;
}
@keyframes vsPulse {
    0%,100% { opacity:0.4; transform: scale(1); }
    50%      { opacity:1;   transform: scale(1.05); }
}
.vs-pulse { animation: vsPulse 1.2s ease-in-out infinite; }

/* Results grid */
#vs-results-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 0.75rem;
}
@media (min-width: 400px) {
    #vs-results-grid { grid-template-columns: repeat(3, 1fr); }
}

/* Result card */
.vs-result-card {
    background: rgba(255,255,255,0.03);
    border: 1px solid rgba(255,255,255,0.07);
    border-radius: 10px; overflow: hidden;
    transition: all 0.2s; cursor: pointer; text-decoration: none;
    display: block;
}
.vs-result-card:hover {
    border-color: rgba(0,212,255,0.3);
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(0,0,0,0.4);
}
.vs-result-card img {
    width: 100%; aspect-ratio: 3/4; object-fit: cover;
}
.vs-result-info { padding: 0.5rem; }
.vs-result-name {
    font-size: 0.7rem; color: #e2e8f0; font-weight: 500;
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}
.vs-result-price {
    font-size: 0.75rem; font-weight: 700; color: #00d4ff; margin-top: 2px;
}
.vs-result-old {
    font-size: 0.65rem; color: #6b7280; text-decoration: line-through; margin-left: 4px;
}
.vs-match-badge {
    position: absolute; top: 6px; right: 6px;
    background: linear-gradient(135deg, #fbbf24, #f59e0b);
    color: #000; font-size: 0.55rem; font-weight: 800;
    padding: 2px 6px; border-radius: 4px; z-index: 2;
}
.vs-match-pct {
    position: absolute; bottom: 6px; right: 6px;
    background: rgba(0,0,0,0.75); color: #00d4ff;
    font-size: 0.6rem; font-weight: 700; padding: 2px 5px; border-radius: 4px;
}
.vs-chip { display: inline-block; padding: 1px 6px; border-radius: 4px; background: rgba(0,212,255,0.12); color: #7dd3fc; font-size: 0.55rem; margin: 1px 2px 0 0; }
.vs-hint-active { border-color: rgba(0,212,255,0.6) !important; color: #00d4ff !important; background: rgba(0,212,255,0.12) !important; }
#vs-detection-chips { display: flex; flex-wrap: wrap; gap: 4px; margin-top: 6px; }
</style>

{{-- ── Modal HTML ── --}}
<div id="vs-modal" role="dialog" aria-modal="true" aria-label="Visual Search">
    <div id="vs-box">

        {{-- Header --}}
        <div style="display:flex; align-items:center; justify-content:space-between; padding:1.25rem 1.5rem; border-bottom:1px solid rgba(255,255,255,0.07);">
            <div style="display:flex; align-items:center; gap:0.75rem;">
                <div style="width:36px;height:36px;border-radius:10px;background:linear-gradient(135deg,#00d4ff,#0066ff);display:flex;align-items:center;justify-content:center;">
                    <svg style="width:18px;height:18px;color:#000;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <div>
                    <p style="color:#fff;font-weight:700;font-size:0.95rem;">Search by Image</p>
                    <p style="color:#6b7280;font-size:0.72rem;">Upload or take a photo to find similar products</p>
                </div>
            </div>
            <button onclick="closeVisualSearch()" style="color:#6b7280;background:rgba(255,255,255,0.05);border:none;border-radius:8px;padding:6px;cursor:pointer;transition:all 0.2s;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='#6b7280'">
                <svg style="width:20px;height:20px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Body --}}
        <div style="padding:1.5rem;">

            {{-- ── PANEL: Upload / Camera choice ── --}}
            <div id="vs-panel-choose">
                {{-- Drop zone --}}
                <div id="vs-dropzone" onclick="document.getElementById('vs-file-input').click()"
                     ondragover="event.preventDefault(); this.classList.add('drag-over')"
                     ondragleave="this.classList.remove('drag-over')"
                     ondrop="vsHandleDrop(event)">
                    <div style="width:56px;height:56px;border-radius:50%;background:rgba(0,212,255,0.1);border:1px solid rgba(0,212,255,0.2);display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;">
                        <svg style="width:28px;height:28px;color:#00d4ff;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <p style="color:#e2e8f0;font-weight:600;font-size:0.9rem;margin-bottom:0.4rem;">Drop image here or click to upload</p>
                    <p style="color:#6b7280;font-size:0.75rem;">JPG, PNG, WEBP up to 10MB</p>
                </div>
                <input type="file" id="vs-file-input" accept="image/*" style="display:none;" onchange="vsHandleFile(this.files[0])">

                {{-- Divider --}}
                <div style="display:flex;align-items:center;gap:1rem;margin:1.25rem 0;">
                    <div style="flex:1;height:1px;background:rgba(255,255,255,0.07);"></div>
                    <span style="color:#4b5563;font-size:0.75rem;font-weight:500;">OR</span>
                    <div style="flex:1;height:1px;background:rgba(255,255,255,0.07);"></div>
                </div>

                {{-- Camera button --}}
                <button onclick="vsOpenCamera()"
                        style="width:100%;padding:0.85rem;border-radius:12px;border:1px solid rgba(0,212,255,0.25);background:rgba(0,212,255,0.05);color:#00d4ff;font-weight:600;font-size:0.875rem;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:0.6rem;transition:all 0.2s;"
                        onmouseover="this.style.background='rgba(0,212,255,0.1)'"
                        onmouseout="this.style.background='rgba(0,212,255,0.05)'">
                    <svg style="width:20px;height:20px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    Open Camera
                </button>

                {{-- Category hint (improves camera capture accuracy) --}}
                <div style="margin-top:1.25rem;">
                    <p style="color:#4b5563;font-size:0.7rem;margin-bottom:0.6rem;text-align:center;">What are you looking for? (optional)</p>
                    <div id="vs-category-hints" style="display:flex;flex-wrap:wrap;gap:0.4rem;justify-content:center;">
                        @foreach(['top' => 'Top', 'kurti' => 'Kurti', 'dress' => 'Dress', 'shoes' => 'Shoes', 'watch' => 'Watch', 'hoodie' => 'Hoodie', 'jeans' => 'Jeans', 'electronics' => 'Tech'] as $key => $label)
                        <span class="vs-cat-hint" data-hint="{{ $key }}" style="padding:3px 10px;border-radius:999px;border:1px solid rgba(255,255,255,0.1);color:#94a3b8;font-size:0.7rem;cursor:pointer;">{{ $label }}</span>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- ── PANEL: Camera live view ── --}}
            <div id="vs-panel-camera" style="display:none;">
                <div style="position:relative;border-radius:12px;overflow:hidden;background:#000;">
                    <video id="vs-camera-view" autoplay playsinline muted></video>
                    {{-- Corner guides --}}
                    <div style="position:absolute;inset:0;pointer-events:none;">
                        <div style="position:absolute;top:12px;left:12px;width:28px;height:28px;border-top:2px solid #00d4ff;border-left:2px solid #00d4ff;border-radius:3px 0 0 0;"></div>
                        <div style="position:absolute;top:12px;right:12px;width:28px;height:28px;border-top:2px solid #00d4ff;border-right:2px solid #00d4ff;border-radius:0 3px 0 0;"></div>
                        <div style="position:absolute;bottom:12px;left:12px;width:28px;height:28px;border-bottom:2px solid #00d4ff;border-left:2px solid #00d4ff;border-radius:0 0 0 3px;"></div>
                        <div style="position:absolute;bottom:12px;right:12px;width:28px;height:28px;border-bottom:2px solid #00d4ff;border-right:2px solid #00d4ff;border-radius:0 0 3px 0;"></div>
                    </div>
                </div>
                <canvas id="vs-canvas" style="display:none;"></canvas>

                <div style="display:flex;align-items:center;justify-content:space-between;margin-top:1rem;gap:0.75rem;">
                    <button onclick="vsCloseCamera()"
                            style="flex:1;padding:0.7rem;border-radius:10px;border:1px solid rgba(255,255,255,0.1);background:rgba(255,255,255,0.04);color:#94a3b8;font-size:0.85rem;font-weight:600;cursor:pointer;">
                        Cancel
                    </button>
                    <button onclick="vsSwitchCamera()"
                            style="padding:0.7rem 1rem;border-radius:10px;border:1px solid rgba(0,212,255,0.2);background:rgba(0,212,255,0.05);color:#00d4ff;cursor:pointer;"
                            title="Switch camera">
                        <svg style="width:18px;height:18px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                    </button>
                    <button onclick="vsCapture()"
                            style="flex:2;padding:0.7rem;border-radius:10px;border:none;background:linear-gradient(135deg,#00d4ff,#0066ff);color:#000;font-weight:700;font-size:0.9rem;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:0.5rem;">
                        <svg style="width:18px;height:18px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="3" stroke-width="2"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                        </svg>
                        Capture
                    </button>
                </div>
            </div>

            {{-- ── PANEL: Preview + confirm ── --}}
            <div id="vs-panel-preview" style="display:none;">
                <div style="position:relative;border-radius:12px;overflow:hidden;background:#111;">
                    <img id="vs-preview-img" src="" alt="Preview">
                    <div style="position:absolute;inset:0;pointer-events:none;overflow:hidden;">
                        <div class="vs-scan-line"></div>
                    </div>
                </div>
                <div style="display:flex;gap:0.75rem;margin-top:1rem;">
                    <button onclick="vsRetake()"
                            style="flex:1;padding:0.75rem;border-radius:10px;border:1px solid rgba(255,255,255,0.1);background:rgba(255,255,255,0.04);color:#94a3b8;font-weight:600;font-size:0.875rem;cursor:pointer;">
                        ← Retake
                    </button>
                    <button onclick="vsSubmitSearch()"
                            style="flex:2;padding:0.75rem;border-radius:10px;border:none;background:linear-gradient(135deg,#00d4ff,#0066ff);color:#000;font-weight:700;font-size:0.9rem;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:0.5rem;">
                        <svg style="width:18px;height:18px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        Search Similar Products
                    </button>
                </div>
            </div>

            {{-- ── PANEL: Loading / scanning ── --}}
            <div id="vs-panel-loading" style="display:none;text-align:center;padding:2rem 1rem;">
                <div style="position:relative;width:80px;height:80px;margin:0 auto 1.5rem;">
                    <div class="vs-pulse" style="width:80px;height:80px;border-radius:50%;background:rgba(0,212,255,0.1);border:2px solid rgba(0,212,255,0.3);display:flex;align-items:center;justify-content:center;">
                        <svg style="width:36px;height:36px;color:#00d4ff;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                </div>
                <p style="color:#fff;font-weight:700;font-size:1rem;margin-bottom:0.5rem;">Analyzing Image...</p>
                <p id="vs-loading-step" style="color:#6b7280;font-size:0.8rem;">Detecting product category</p>
                <div style="margin-top:1.5rem;height:3px;background:rgba(255,255,255,0.06);border-radius:2px;overflow:hidden;">
                    <div id="vs-progress-bar" style="height:100%;width:0%;background:linear-gradient(90deg,#00d4ff,#0066ff);border-radius:2px;transition:width 0.4s ease;"></div>
                </div>
            </div>

            {{-- ── PANEL: Inline results ── --}}
            <div id="vs-panel-results" style="display:none;">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1rem;">
                    <div>
                        <p id="vs-result-category" style="color:#00d4ff;font-weight:700;font-size:0.9rem;"></p>
                        <p id="vs-result-count" style="color:#6b7280;font-size:0.75rem;"></p>
                        <div id="vs-detection-chips"></div>
                    </div>
                    <div style="display:flex;gap:0.5rem;">
                        <button onclick="vsRetake()"
                                style="padding:6px 12px;border-radius:8px;border:1px solid rgba(255,255,255,0.1);background:rgba(255,255,255,0.04);color:#94a3b8;font-size:0.75rem;cursor:pointer;">
                            New Search
                        </button>
                        <a id="vs-view-all-btn" href="#"
                           style="padding:6px 12px;border-radius:8px;border:none;background:linear-gradient(135deg,#00d4ff,#0066ff);color:#000;font-size:0.75rem;font-weight:700;text-decoration:none;display:inline-flex;align-items:center;">
                            View All →
                        </a>
                    </div>
                </div>
                <div id="vs-results-grid"></div>
            </div>

            {{-- ── PANEL: Error ── --}}
            <div id="vs-panel-error" style="display:none;text-align:center;padding:1.5rem 1rem;">
                <div style="width:56px;height:56px;border-radius:50%;background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.3);display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;">
                    <svg style="width:28px;height:28px;color:#f87171;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <p id="vs-error-msg" style="color:#fca5a5;font-size:0.875rem;margin-bottom:1rem;"></p>
                <button onclick="vsRetake()"
                        style="padding:0.6rem 1.5rem;border-radius:10px;border:none;background:linear-gradient(135deg,#00d4ff,#0066ff);color:#000;font-weight:700;font-size:0.875rem;cursor:pointer;">
                    Try Again
                </button>
            </div>

        </div>{{-- /body --}}
    </div>{{-- /vs-box --}}
</div>{{-- /vs-modal --}}
