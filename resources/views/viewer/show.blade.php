<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>{{ $product->name }} - 360° View</title>
    <meta name="description" content="Interactive 360° view of {{ $product->name }}">

    {{-- Open Graph --}}
    <meta property="og:title" content="{{ $product->name }} - 360° View">
    <meta property="og:description" content="Interactive 360° product viewer">
    <meta property="og:type" content="website">
    @if($product->images->first())
        <meta property="og:image" content="{{ $product->images->first()->viewer_url }}">
    @endif

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            height: 100%;
            overflow: hidden;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: #18181b;
            color: #fff;
        }

        .viewer-wrapper {
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .viewer-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 24px;
            background: rgba(24, 24, 27, 0.95);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            z-index: 10;
        }

        .viewer-header h1 {
            font-size: 18px;
            font-weight: 600;
            color: #fff;
        }

        .viewer-header .brand {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: #71717a;
        }

        .viewer-header .brand svg {
            width: 18px;
            height: 18px;
            color: #3b82f6;
        }

        .viewer-container {
            flex: 1;
            position: relative;
            overflow: hidden;
        }

        .help-btn {
            position: fixed;
            bottom: 80px;
            right: 16px;
            width: 40px;
            height: 40px;
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: #a1a1aa;
            transition: all 0.2s ease;
            z-index: 20;
        }

        .help-btn:hover {
            background: rgba(0, 0, 0, 0.8);
            color: #fff;
        }

        .help-modal {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(4px);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 100;
            padding: 24px;
        }

        .help-modal.active {
            display: flex;
        }

        .help-content {
            background: #27272a;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            padding: 24px;
            max-width: 360px;
            width: 100%;
        }

        .help-content h2 {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .help-content .close-btn {
            background: none;
            border: none;
            color: #71717a;
            cursor: pointer;
            padding: 4px;
        }

        .help-content .close-btn:hover {
            color: #fff;
        }

        .shortcuts-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .shortcut-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .shortcut-item:last-child {
            border-bottom: none;
        }

        .shortcut-item .action {
            color: #a1a1aa;
            font-size: 14px;
        }

        .shortcut-item .keys {
            display: flex;
            gap: 4px;
        }

        .shortcut-item kbd {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 28px;
            height: 24px;
            padding: 0 8px;
            background: #3f3f46;
            border: 1px solid #52525b;
            border-radius: 6px;
            font-family: inherit;
            font-size: 12px;
            color: #e4e4e7;
        }

        .frame-counter {
            position: fixed;
            bottom: 16px;
            left: 16px;
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(8px);
            padding: 8px 12px;
            border-radius: 8px;
            font-size: 12px;
            color: #71717a;
            z-index: 20;
        }

        @media (max-width: 640px) {
            .viewer-header {
                padding: 12px 16px;
            }

            .viewer-header h1 {
                font-size: 16px;
            }

            .help-btn {
                bottom: 100px;
                right: 12px;
            }
        }
    </style>
</head>
<body>
    <div class="viewer-wrapper">
        {{-- Header --}}
        <header class="viewer-header">
            <h1>{{ $product->name }}</h1>
            <div class="brand">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                    <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                    <line x1="12" y1="22.08" x2="12" y2="12"></line>
                </svg>
                360° Viewer
            </div>
        </header>

        {{-- Viewer --}}
        <div class="viewer-container" id="viewer-container"></div>

        {{-- Frame Counter --}}
        <div class="frame-counter" id="frame-counter">1 / {{ $product->images->count() }}</div>

        {{-- Help Button --}}
        <button class="help-btn" onclick="toggleHelp()" title="Keyboard shortcuts">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10"></circle>
                <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path>
                <line x1="12" y1="17" x2="12.01" y2="17"></line>
            </svg>
        </button>

        {{-- Help Modal --}}
        <div class="help-modal" id="help-modal" onclick="if(event.target === this) toggleHelp()">
            <div class="help-content">
                <h2>
                    Keyboard Shortcuts
                    <button class="close-btn" onclick="toggleHelp()">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                    </button>
                </h2>
                <div class="shortcuts-list">
                    <div class="shortcut-item">
                        <span class="action">Rotate left</span>
                        <div class="keys"><kbd>←</kbd></div>
                    </div>
                    <div class="shortcut-item">
                        <span class="action">Rotate right</span>
                        <div class="keys"><kbd>→</kbd></div>
                    </div>
                    <div class="shortcut-item">
                        <span class="action">Auto-rotate</span>
                        <div class="keys"><kbd>Space</kbd></div>
                    </div>
                    <div class="shortcut-item">
                        <span class="action">Zoom in</span>
                        <div class="keys"><kbd>+</kbd></div>
                    </div>
                    <div class="shortcut-item">
                        <span class="action">Zoom out</span>
                        <div class="keys"><kbd>-</kbd></div>
                    </div>
                    <div class="shortcut-item">
                        <span class="action">Fullscreen</span>
                        <div class="keys"><kbd>F</kbd></div>
                    </div>
                    <div class="shortcut-item">
                        <span class="action">Reset zoom</span>
                        <div class="keys"><kbd>Esc</kbd></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/viewer360.js') }}"></script>
    <script>
        const images = @json($product->images->pluck('viewer_url'));
        const config = @json($product->viewer_config ?? []);

        const viewer = new Viewer360('viewer-container', images, {
            ...config,
            backgroundColor: '#18181b',
            onFrameChange: (current, total) => {
                document.getElementById('frame-counter').textContent = `${current + 1} / ${total}`;
            }
        });

        function toggleHelp() {
            const modal = document.getElementById('help-modal');
            modal.classList.toggle('active');
        }

        // Close help modal with Escape
        document.addEventListener('keydown', (e) => {
            if (e.key === '?' || (e.key === '/' && e.shiftKey)) {
                e.preventDefault();
                toggleHelp();
            }
        });
    </script>
</body>
</html>
