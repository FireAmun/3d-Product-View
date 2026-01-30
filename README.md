# View360 - 360° Product Viewer SaaS

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel">
  <img src="https://img.shields.io/badge/Tailwind-3.x-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white" alt="Tailwind CSS">
  <img src="https://img.shields.io/badge/Alpine.js-3.x-8BC0D0?style=for-the-badge&logo=alpinedotjs&logoColor=white" alt="Alpine.js">
  <img src="https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP">
</p>

A modern SaaS application for creating interactive 360° product viewers. Upload product images, and View360 generates embeddable, shareable 360° spin views perfect for e-commerce, product showcases, and portfolios.

## ✨ Features

- **📸 Easy Image Upload** - Drag & drop multiple images with real-time progress tracking
- **🔄 360° Viewer** - Smooth, interactive product rotation with mouse/touch controls
- **📱 Mobile Optimized** - Pinch-to-zoom, momentum scrolling, and touch gestures
- **🔗 Shareable Links** - Public viewer URLs for each product
- **📋 Embed Code** - Ready-to-use iframe embed code for websites
- **⌨️ Keyboard Shortcuts** - Arrow keys, space, +/- for zoom, F for fullscreen
- **🌙 Dark Theme** - Modern, sleek UI with glassmorphism effects
- **⚡ Image Optimization** - Automatic WebP conversion and resizing
- **📊 View Analytics** - Track views and engagement per product

## 🚀 Quick Start

### Prerequisites

- PHP 8.2+
- Composer
- Node.js & npm
- SQLite (default) or MySQL

### Installation

```bash
# Clone the repository
git clone https://github.com/FireAmun/3d-Product-View.git
cd 3d-Product-View

# Install PHP dependencies
composer install

# Install Node dependencies
npm install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Run migrations
php artisan migrate

# Create storage symlinks
php artisan storage:link

# Build assets
npm run build

# Start the development server
php artisan serve
```

### Running the Queue Worker

For image processing to work, run the queue worker:

```bash
php artisan queue:work
```

## 🎮 Usage

1. **Register/Login** - Create an account or log in
2. **Create Product** - Enter product name and description
3. **Upload Images** - Upload 8-72 images taken around the product
4. **Generate Viewer** - Click "Generate 360° Viewer" to process images
5. **Share** - Copy the public link or embed code

### Keyboard Shortcuts (in Viewer)

| Key | Action |
|-----|--------|
| `←` `→` | Rotate left/right |
| `Space` | Toggle auto-rotate |
| `+` `-` | Zoom in/out |
| `F` | Toggle fullscreen |
| `?` | Show help |
| `Esc` | Exit fullscreen |

## 🛠️ Tech Stack

- **Backend**: Laravel 12.x
- **Frontend**: Blade, Tailwind CSS, Alpine.js
- **Database**: SQLite (dev) / MySQL (prod)
- **Queue**: Database driver
- **Storage**: Local (dev) / Cloudflare R2 (prod)
- **Image Processing**: Intervention Image

## 📁 Project Structure

```
├── app/
│   ├── Http/Controllers/
│   │   ├── DashboardController.php
│   │   ├── ProductController.php
│   │   └── ViewerController.php
│   ├── Jobs/
│   │   └── ProcessProductImages.php
│   ├── Models/
│   │   ├── Product.php
│   │   ├── ProductImage.php
│   │   └── ViewAnalytic.php
│   └── Policies/
│       └── ProductPolicy.php
├── config/
│   └── viewer.php          # 360° viewer settings
├── public/
│   └── js/viewer360.js     # Interactive viewer script
├── resources/views/
│   ├── dashboard.blade.php
│   ├── products/           # Product CRUD views
│   └── viewer/             # Public viewer pages
└── routes/
    └── web.php
```

## ⚙️ Configuration

### Viewer Settings (`config/viewer.php`)

```php
'image' => [
    'min_count' => 8,      // Minimum images for 360° view
    'max_count' => 72,     // Maximum images allowed
    'max_size' => 10240,   // Max file size in KB
],
'optimization' => [
    'max_width' => 1920,
    'max_height' => 1920,
    'quality' => 85,
    'convert_to_webp' => true,
],
```

### Cloudflare R2 (Production)

Add to `.env`:

```env
R2_ACCESS_KEY_ID=your_access_key
R2_SECRET_ACCESS_KEY=your_secret_key
R2_BUCKET=your_bucket_name
R2_ENDPOINT=https://your-account-id.r2.cloudflarestorage.com
R2_URL=https://your-cdn-domain.com
```

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

## 📄 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## 🙏 Acknowledgments

- [Laravel](https://laravel.com) - The PHP framework
- [Tailwind CSS](https://tailwindcss.com) - Utility-first CSS
- [Alpine.js](https://alpinejs.dev) - Lightweight JS framework
- [Intervention Image](https://image.intervention.io) - Image processing
