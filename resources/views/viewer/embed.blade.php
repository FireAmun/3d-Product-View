<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>{{ $product->name }} - 360° View</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            height: 100%;
            overflow: hidden;
            background: #18181b;
        }

        #viewer-container {
            width: 100%;
            height: 100%;
        }
    </style>
</head>
<body>
    <div id="viewer-container"></div>

    <script src="{{ asset('js/viewer360.js') }}"></script>
    <script>
        const images = @json($product->images->pluck('viewer_url'));
        const config = @json($product->viewer_config ?? []);

        new Viewer360('viewer-container', images, {
            ...config,
            backgroundColor: '#18181b',
            showControls: true,
            showFullscreen: false // Fullscreen doesn't work well in iframes
        });
    </script>
</body>
</html>
