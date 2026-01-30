/**
 * 360° Product Viewer
 * Mobile-optimized vanilla JavaScript implementation
 *
 * Features:
 * - Mouse drag rotation
 * - Touch swipe rotation with momentum
 * - Pinch-to-zoom on mobile
 * - Scroll wheel zoom on desktop
 * - Image preloading with progress
 * - Fullscreen support
 * - Auto-rotation
 * - Keyboard navigation
 * - Mobile-responsive controls
 */

class Viewer360 {
    constructor(containerId, images, config = {}) {
        this.container = document.getElementById(containerId);
        if (!this.container) {
            console.error('Viewer360: Container not found');
            return;
        }

        this.images = images;
        this.config = {
            autoRotate: false,
            autoRotateSpeed: 5,
            enableZoom: true,
            maxZoom: 3,
            minZoom: 1,
            showControls: true,
            showFullscreen: true,
            sensitivity: 8,
            mobileSensitivity: 4,
            invertDrag: false,
            backgroundColor: 'transparent',
            loadingColor: '#ffffff',
            startFrame: 0,
            onProgress: null,
            onReady: null,
            onFrameChange: null,
            ...config
        };

        this.currentFrame = this.config.startFrame;
        this.totalFrames = images.length;
        this.zoom = 1;
        this.panX = 0;
        this.panY = 0;
        this.isDragging = false;
        this.startX = 0;
        this.startY = 0;
        this.lastX = 0;
        this.lastY = 0;
        this.loadedImages = [];
        this.isLoading = true;
        this.autoRotateInterval = null;
        this.velocity = 0;
        this.momentumInterval = null;
        this.isMobile = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
        this.initialPinchDistance = 0;
        this.lastPinchZoom = 1;

        this.init();
    }

    init() {
        this.createDOM();
        this.preloadImages();
        this.bindEvents();
    }

    createDOM() {
        this.container.innerHTML = '';
        this.container.style.cssText = `
            position: relative;
            width: 100%;
            height: 100%;
            overflow: hidden;
            background-color: ${this.config.backgroundColor};
            cursor: grab;
            user-select: none;
            -webkit-user-select: none;
            -webkit-touch-callout: none;
            touch-action: none;
        `;

        // Main image display
        this.imageEl = document.createElement('img');
        this.imageEl.style.cssText = `
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            max-width: 100%;
            max-height: 100%;
            width: auto;
            height: auto;
            object-fit: contain;
            pointer-events: none;
            will-change: transform;
        `;
        this.imageEl.draggable = false;
        this.container.appendChild(this.imageEl);

        // Loading overlay
        this.loadingEl = document.createElement('div');
        this.loadingEl.className = 'viewer360-loading';
        this.loadingEl.style.cssText = `
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background-color: #18181b;
            z-index: 10;
            transition: opacity 0.3s ease;
        `;
        this.loadingEl.innerHTML = `
            <div class="viewer360-spinner" style="
                width: 48px;
                height: 48px;
                border: 3px solid rgba(255,255,255,0.1);
                border-top-color: ${this.config.loadingColor};
                border-radius: 50%;
                animation: viewer360-spin 1s linear infinite;
            "></div>
            <p style="margin-top: 16px; font-size: 14px; color: #a1a1aa;">Loading images...</p>
            <div style="margin-top: 12px; width: 120px; height: 4px; background: rgba(255,255,255,0.1); border-radius: 2px; overflow: hidden;">
                <div class="viewer360-progress" style="width: 0%; height: 100%; background: ${this.config.loadingColor}; border-radius: 2px; transition: width 0.2s ease;"></div>
            </div>
            <p class="viewer360-percent" style="margin-top: 8px; font-size: 12px; color: #71717a;">0%</p>
        `;
        this.container.appendChild(this.loadingEl);

        // Add animations
        if (!document.getElementById('viewer360-styles')) {
            const style = document.createElement('style');
            style.id = 'viewer360-styles';
            style.textContent = `
                @keyframes viewer360-spin {
                    to { transform: rotate(360deg); }
                }
                .viewer360-controls button:hover {
                    background-color: rgba(255, 255, 255, 0.15) !important;
                }
                .viewer360-controls button:active {
                    transform: scale(0.95);
                }
                @media (max-width: 640px) {
                    .viewer360-controls {
                        bottom: 12px !important;
                        padding: 6px !important;
                        gap: 4px !important;
                    }
                    .viewer360-controls button {
                        width: 40px !important;
                        height: 40px !important;
                    }
                }
            `;
            document.head.appendChild(style);
        }

        // Controls
        if (this.config.showControls) {
            this.createControls();
        }

        // Mobile hint
        if (this.isMobile) {
            this.createMobileHint();
        }
    }

    createControls() {
        const controls = document.createElement('div');
        controls.className = 'viewer360-controls';
        controls.style.cssText = `
            position: absolute;
            bottom: 16px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 6px;
            padding: 8px;
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            z-index: 5;
        `;

        // Auto-rotate toggle
        const autoRotateBtn = this.createButton(
            `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
            </svg>`,
            'Auto-rotate (Space)',
            () => this.toggleAutoRotate()
        );
        controls.appendChild(autoRotateBtn);
        this.autoRotateBtn = autoRotateBtn;

        // Zoom buttons
        if (this.config.enableZoom) {
            controls.appendChild(this.createButton(
                `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35M11 8v6M8 11h6"/>
                </svg>`,
                'Zoom in (+)',
                () => this.zoomIn()
            ));

            controls.appendChild(this.createButton(
                `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35M8 11h6"/>
                </svg>`,
                'Zoom out (-)',
                () => this.zoomOut()
            ));
        }

        // Fullscreen button
        if (this.config.showFullscreen && document.fullscreenEnabled) {
            controls.appendChild(this.createButton(
                `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M8 3H5a2 2 0 00-2 2v3m18 0V5a2 2 0 00-2-2h-3m0 18h3a2 2 0 002-2v-3M3 16v3a2 2 0 002 2h3"/>
                </svg>`,
                'Fullscreen (F)',
                () => this.toggleFullscreen()
            ));
        }

        this.container.appendChild(controls);
        this.controlsEl = controls;
    }

    createButton(svg, title, onClick) {
        const btn = document.createElement('button');
        btn.innerHTML = svg;
        btn.title = title;
        btn.style.cssText = `
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: transparent;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            color: white;
            transition: all 0.15s ease;
        `;
        btn.addEventListener('click', onClick);
        return btn;
    }

    createMobileHint() {
        const hint = document.createElement('div');
        hint.style.cssText = `
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            padding: 16px 24px;
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(8px);
            border-radius: 12px;
            z-index: 15;
            pointer-events: none;
            opacity: 0;
            transition: opacity 0.3s ease;
        `;
        hint.innerHTML = `
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.5">
                <path d="M14 4l-4 4 4 4"/>
                <path d="M10 4l4 4-4 4"/>
            </svg>
            <span style="color: white; font-size: 13px;">Swipe to rotate</span>
        `;
        this.container.appendChild(hint);
        this.mobileHint = hint;
    }

    showMobileHint() {
        if (this.mobileHint && !this.hintShown) {
            this.hintShown = true;
            this.mobileHint.style.opacity = '1';
            setTimeout(() => {
                if (this.mobileHint) {
                    this.mobileHint.style.opacity = '0';
                    setTimeout(() => {
                        if (this.mobileHint) this.mobileHint.remove();
                    }, 300);
                }
            }, 2000);
        }
    }

    preloadImages() {
        let loaded = 0;
        const progressBar = this.loadingEl.querySelector('.viewer360-progress');
        const percentEl = this.loadingEl.querySelector('.viewer360-percent');

        this.images.forEach((src, index) => {
            const img = new Image();
            img.onload = () => {
                loaded++;
                const percent = Math.round((loaded / this.totalFrames) * 100);

                if (progressBar) progressBar.style.width = `${percent}%`;
                if (percentEl) percentEl.textContent = `${percent}%`;
                if (this.config.onProgress) this.config.onProgress(percent);

                if (loaded === this.totalFrames) {
                    this.onImagesLoaded();
                }
            };
            img.onerror = () => {
                console.error(`Failed to load image: ${src}`);
                loaded++;
                if (loaded === this.totalFrames) {
                    this.onImagesLoaded();
                }
            };
            img.src = src;
            this.loadedImages[index] = img;
        });
    }

    onImagesLoaded() {
        this.isLoading = false;
        this.loadingEl.style.opacity = '0';
        setTimeout(() => {
            this.loadingEl.style.display = 'none';
        }, 300);

        this.showFrame(this.currentFrame);

        if (this.isMobile) {
            setTimeout(() => this.showMobileHint(), 500);
        }

        if (this.config.autoRotate) {
            this.startAutoRotate();
        }

        if (this.config.onReady) {
            this.config.onReady();
        }
    }

    showFrame(index) {
        if (index < 0) index = this.totalFrames - 1;
        if (index >= this.totalFrames) index = 0;

        this.currentFrame = index;

        if (this.loadedImages[index]) {
            this.imageEl.src = this.loadedImages[index].src;
        }

        this.updateTransform();

        if (this.config.onFrameChange) {
            this.config.onFrameChange(index, this.totalFrames);
        }
    }

    updateTransform() {
        const scale = this.zoom;
        const translateX = this.panX;
        const translateY = this.panY;
        this.imageEl.style.transform = `translate(calc(-50% + ${translateX}px), calc(-50% + ${translateY}px)) scale(${scale})`;
    }

    bindEvents() {
        // Mouse events
        this.container.addEventListener('mousedown', (e) => this.onDragStart(e));
        document.addEventListener('mousemove', (e) => this.onDragMove(e));
        document.addEventListener('mouseup', () => this.onDragEnd());

        // Touch events
        this.container.addEventListener('touchstart', (e) => this.onTouchStart(e), { passive: false });
        this.container.addEventListener('touchmove', (e) => this.onTouchMove(e), { passive: false });
        this.container.addEventListener('touchend', (e) => this.onTouchEnd(e));

        // Wheel zoom
        if (this.config.enableZoom) {
            this.container.addEventListener('wheel', (e) => this.onWheel(e), { passive: false });
        }

        // Keyboard
        document.addEventListener('keydown', (e) => this.onKeyDown(e));

        // Fullscreen change
        document.addEventListener('fullscreenchange', () => this.onFullscreenChange());
    }

    onDragStart(e) {
        if (this.isLoading) return;

        this.isDragging = true;
        this.startX = e.clientX;
        this.startY = e.clientY;
        this.lastX = e.clientX;
        this.lastY = e.clientY;
        this.container.style.cursor = 'grabbing';
        this.stopAutoRotate();
        this.stopMomentum();
    }

    onDragMove(e) {
        if (!this.isDragging) return;

        const deltaX = e.clientX - this.lastX;
        const deltaY = e.clientY - this.lastY;
        this.lastX = e.clientX;
        this.lastY = e.clientY;

        // Handle panning when zoomed
        if (this.zoom > 1) {
            this.panX += deltaX;
            this.panY += deltaY;
            this.constrainPan();
            this.updateTransform();
        } else {
            // Rotation
            const sensitivity = this.isMobile ? this.config.mobileSensitivity : this.config.sensitivity;
            const direction = this.config.invertDrag ? -1 : 1;
            const frameDelta = Math.round((deltaX / sensitivity) * direction);
            this.velocity = deltaX;

            if (frameDelta !== 0) {
                this.showFrame(this.currentFrame + frameDelta);
            }
        }
    }

    onDragEnd() {
        if (!this.isDragging) return;

        this.isDragging = false;
        this.container.style.cursor = 'grab';

        // Apply momentum for rotation
        if (this.zoom <= 1 && Math.abs(this.velocity) > 5) {
            this.applyMomentum();
        }
    }

    onTouchStart(e) {
        if (this.isLoading) return;

        if (e.touches.length === 2 && this.config.enableZoom) {
            // Pinch zoom start
            e.preventDefault();
            this.initialPinchDistance = this.getPinchDistance(e);
            this.lastPinchZoom = this.zoom;
        } else if (e.touches.length === 1) {
            e.preventDefault();
            this.isDragging = true;
            this.startX = e.touches[0].clientX;
            this.startY = e.touches[0].clientY;
            this.lastX = e.touches[0].clientX;
            this.lastY = e.touches[0].clientY;
            this.stopAutoRotate();
            this.stopMomentum();
        }
    }

    onTouchMove(e) {
        if (e.touches.length === 2 && this.config.enableZoom && this.initialPinchDistance > 0) {
            // Pinch zoom
            e.preventDefault();
            const currentDistance = this.getPinchDistance(e);
            const scale = currentDistance / this.initialPinchDistance;
            this.zoom = Math.max(this.config.minZoom, Math.min(this.lastPinchZoom * scale, this.config.maxZoom));
            this.constrainPan();
            this.updateTransform();
        } else if (this.isDragging && e.touches.length === 1) {
            e.preventDefault();

            const deltaX = e.touches[0].clientX - this.lastX;
            const deltaY = e.touches[0].clientY - this.lastY;
            this.lastX = e.touches[0].clientX;
            this.lastY = e.touches[0].clientY;

            if (this.zoom > 1) {
                // Panning
                this.panX += deltaX;
                this.panY += deltaY;
                this.constrainPan();
                this.updateTransform();
            } else {
                // Rotation
                const sensitivity = this.config.mobileSensitivity;
                const direction = this.config.invertDrag ? -1 : 1;
                const frameDelta = Math.round((deltaX / sensitivity) * direction);
                this.velocity = deltaX;

                if (frameDelta !== 0) {
                    this.showFrame(this.currentFrame + frameDelta);
                }
            }
        }
    }

    onTouchEnd(e) {
        if (e.touches.length === 0) {
            this.initialPinchDistance = 0;
            this.onDragEnd();
        }
    }

    getPinchDistance(e) {
        const dx = e.touches[0].clientX - e.touches[1].clientX;
        const dy = e.touches[0].clientY - e.touches[1].clientY;
        return Math.sqrt(dx * dx + dy * dy);
    }

    constrainPan() {
        const maxPan = (this.zoom - 1) * 100;
        this.panX = Math.max(-maxPan, Math.min(maxPan, this.panX));
        this.panY = Math.max(-maxPan, Math.min(maxPan, this.panY));
    }

    applyMomentum() {
        const friction = 0.95;
        const minVelocity = 0.5;

        this.momentumInterval = setInterval(() => {
            this.velocity *= friction;

            if (Math.abs(this.velocity) < minVelocity) {
                this.stopMomentum();
                return;
            }

            const sensitivity = this.isMobile ? this.config.mobileSensitivity : this.config.sensitivity;
            const direction = this.config.invertDrag ? -1 : 1;
            const frameDelta = Math.round((this.velocity / sensitivity) * direction);

            if (frameDelta !== 0) {
                this.showFrame(this.currentFrame + frameDelta);
            }
        }, 16);
    }

    stopMomentum() {
        if (this.momentumInterval) {
            clearInterval(this.momentumInterval);
            this.momentumInterval = null;
        }
        this.velocity = 0;
    }

    onWheel(e) {
        e.preventDefault();

        if (e.deltaY < 0) {
            this.zoomIn();
        } else {
            this.zoomOut();
        }
    }

    onKeyDown(e) {
        // Only respond if viewer is focused or fullscreen
        if (document.activeElement !== document.body && !document.fullscreenElement) return;

        switch (e.key) {
            case 'ArrowLeft':
                e.preventDefault();
                this.showFrame(this.currentFrame - 1);
                break;
            case 'ArrowRight':
                e.preventDefault();
                this.showFrame(this.currentFrame + 1);
                break;
            case '+':
            case '=':
                this.zoomIn();
                break;
            case '-':
            case '_':
                this.zoomOut();
                break;
            case ' ':
                e.preventDefault();
                this.toggleAutoRotate();
                break;
            case 'f':
            case 'F':
                this.toggleFullscreen();
                break;
            case 'Escape':
                if (this.zoom > 1) {
                    this.resetZoom();
                }
                break;
        }
    }

    onFullscreenChange() {
        if (document.fullscreenElement) {
            this.container.style.backgroundColor = '#18181b';
        } else {
            this.container.style.backgroundColor = this.config.backgroundColor;
        }
    }

    zoomIn() {
        this.zoom = Math.min(this.zoom + 0.5, this.config.maxZoom);
        this.constrainPan();
        this.updateTransform();
    }

    zoomOut() {
        this.zoom = Math.max(this.zoom - 0.5, this.config.minZoom);
        if (this.zoom === 1) {
            this.panX = 0;
            this.panY = 0;
        }
        this.constrainPan();
        this.updateTransform();
    }

    resetZoom() {
        this.zoom = 1;
        this.panX = 0;
        this.panY = 0;
        this.updateTransform();
    }

    startAutoRotate() {
        if (this.autoRotateInterval) return;

        const fps = this.config.autoRotateSpeed;
        this.autoRotateInterval = setInterval(() => {
            this.showFrame(this.currentFrame + 1);
        }, 1000 / fps);

        if (this.autoRotateBtn) {
            this.autoRotateBtn.style.backgroundColor = 'rgba(255, 255, 255, 0.2)';
        }
    }

    stopAutoRotate() {
        if (this.autoRotateInterval) {
            clearInterval(this.autoRotateInterval);
            this.autoRotateInterval = null;
        }

        if (this.autoRotateBtn) {
            this.autoRotateBtn.style.backgroundColor = 'transparent';
        }
    }

    toggleAutoRotate() {
        if (this.autoRotateInterval) {
            this.stopAutoRotate();
        } else {
            this.startAutoRotate();
        }
    }

    toggleFullscreen() {
        if (!document.fullscreenEnabled) return;

        if (document.fullscreenElement) {
            document.exitFullscreen();
        } else {
            this.container.requestFullscreen();
        }
    }

    // Public API
    goToFrame(index) {
        this.showFrame(index);
    }

    nextFrame() {
        this.showFrame(this.currentFrame + 1);
    }

    prevFrame() {
        this.showFrame(this.currentFrame - 1);
    }

    setZoom(value) {
        this.zoom = Math.max(this.config.minZoom, Math.min(value, this.config.maxZoom));
        this.constrainPan();
        this.updateTransform();
    }

    getCurrentFrame() {
        return this.currentFrame;
    }

    getTotalFrames() {
        return this.totalFrames;
    }

    destroy() {
        this.stopAutoRotate();
        this.stopMomentum();
        this.container.innerHTML = '';
    }
}

// Export for module systems
if (typeof module !== 'undefined' && module.exports) {
    module.exports = Viewer360;
}
