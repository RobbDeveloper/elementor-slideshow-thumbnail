# Installation and Setup Guide
# Elementor Thumbnail Slideshow Widget

## 📋 Table of Contents
1. [Prerequisites](#prerequisites)
2. [Installation Methods](#installation-methods)
3. [Initial Setup](#initial-setup)
4. [Widget Configuration](#widget-configuration)
5. [ACF Integration](#acf-integration)
6. [Troubleshooting](#troubleshooting)

---

## Prerequisites

Before installing the Thumbnail Slideshow Widget, ensure your WordPress environment meets these requirements:

### Required:
- ✅ WordPress 5.8 or higher
- ✅ PHP 7.4 or higher
- ✅ Elementor 3.0.0 or higher

### Optional (for advanced features):
- 🔵 Elementor Pro 3.0.0+ (for Dynamic Tags)
- 🔵 Advanced Custom Fields (ACF) Pro (for ACF Gallery fields)
- 🔵 WooCommerce (for product gallery integration)

---

## Installation Methods

### Method 1: Manual Installation (Recommended for Developers)

#### Step 1: Prepare the Files
1. Download all plugin files
2. Create a folder structure:
```
elementor-thumbnail-slideshow/
├── elementor-thumbnail-slideshow.php (main plugin file)
├── thumbnail-slideshow-widget.php (widget class)
├── thumbnail-slideshow-script.js (JavaScript)
├── thumbnail-slideshow-style.css (CSS)
├── README.md (documentation)
├── acf-integration-examples.php (optional examples)
└── advanced-customization.php (optional examples)
```

#### Step 2: Upload to WordPress
1. Connect to your server via FTP or File Manager
2. Navigate to: `/wp-content/plugins/`
3. Upload the entire `elementor-thumbnail-slideshow` folder
4. Ensure all files maintain their structure

#### Step 3: Activate the Plugin
1. Log in to WordPress Admin
2. Go to: **Plugins → Installed Plugins**
3. Find: "Elementor Thumbnail Slideshow Widget"
4. Click: **Activate**

### Method 2: ZIP Upload

#### Step 1: Create ZIP File
1. Place all plugin files in a folder named `elementor-thumbnail-slideshow`
2. Compress the folder into `elementor-thumbnail-slideshow.zip`
3. Ensure the folder name is inside the ZIP (not just the files)

Correct structure inside ZIP:
```
elementor-thumbnail-slideshow.zip
└── elementor-thumbnail-slideshow/
    ├── widgets/
        └── thumbnail-slideshow-widget.php
    ├── elementor-thumbnail-slideshow.php
    └── assets/
        ├── js/
            └── thumbnail-slideshow-script.js
        └── css/
            └── thumbnail-slideshow-style.css
    
```

#### Step 2: Upload via WordPress
1. Go to: **Plugins → Add New**
2. Click: **Upload Plugin** (top of page)
3. Click: **Choose File**
4. Select: `elementor-thumbnail-slideshow.zip`
5. Click: **Install Now**
6. Click: **Activate Plugin**

---

## Initial Setup

### Verify Installation

#### Check 1: Plugin Active
1. Go to: **Plugins → Installed Plugins**
2. Verify: "Elementor Thumbnail Slideshow Widget" shows as **Active**

#### Check 2: Widget Available
1. Edit any page with Elementor
2. In the widgets panel, search: "Thumbnail Slideshow"
3. Widget should appear in search results

#### Check 3: No Errors
1. Check for admin notices at the top of any WordPress admin page
2. If you see warnings about Elementor version, update Elementor
3. If you see PHP version warnings, contact your host

### First Widget Setup

#### Quick Start (5 Minutes)

1. **Edit a Page**
   - Go to: **Pages → Add New** or edit existing page
   - Click: **Edit with Elementor**

2. **Add the Widget**
   - Search: "Thumbnail Slideshow"
   - Drag widget to desired location

3. **Add Images**
   - In the left sidebar, find: **Gallery** section
   - Click: **Add Images**
   - Select 3-5 images from Media Library
   - Click: **Insert Gallery**

4. **Basic Settings**
   - **Aspect Ratio**: Choose "16:9" (recommended for most uses)
   - **Number of Thumbnails**: Set to 4
   - **Show Arrows**: Toggle ON
   - **Show Pagination Bullets**: Toggle ON

5. **Preview**
   - Click: **Preview** (bottom left)
   - Test slideshow functionality
   - Click: **Update** to save

**Congratulations!** Your first slideshow is live! 🎉

---

## Widget Configuration

### Content Tab Settings

#### Gallery Section
```
┌─────────────────────────────────┐
│ Gallery                         │
├─────────────────────────────────┤
│ [Add Images Button]             │
│                                 │
│ Dynamic Tags Icon (Pro only)    │
└─────────────────────────────────┘
```

**What to do:**
- Click "Add Images" to select from Media Library
- Click Dynamic Tags icon (if Pro) to use ACF/other dynamic sources

#### Slideshow Settings
```
┌─────────────────────────────────┐
│ Slideshow Settings              │
├─────────────────────────────────┤
│ Aspect Ratio: [16:9 ▼]         │
│ Autoplay: [Toggle]              │
│ Autoplay Speed: [5000ms]        │
│ Transition Speed: [500ms]       │
│ Infinite Loop: [Toggle ON]      │
└─────────────────────────────────┘
```

**Recommended Settings:**
- **Aspect Ratio**: 16:9 (most versatile)
- **Autoplay**: OFF (better UX, let users control)
- **Autoplay Speed**: 5000ms (5 seconds if enabled)
- **Transition Speed**: 500ms (smooth but not slow)
- **Infinite Loop**: ON (continuous browsing)

#### Thumbnail Settings
```
┌─────────────────────────────────┐
│ Thumbnail Settings              │
├─────────────────────────────────┤
│ Desktop Thumbnails: [4]         │
│ Tablet Thumbnails: [3]          │
│ Mobile Thumbnails: [2]          │
│ Spacing: [10px]                 │
└─────────────────────────────────┘
```

**Best Practices:**
- Desktop: 4-5 thumbnails
- Tablet: 3-4 thumbnails
- Mobile: 2-3 thumbnails
- Spacing: 10-15px for clean look

#### Lightbox Settings
```
┌─────────────────────────────────┐
│ Lightbox Settings               │
├─────────────────────────────────┤
│ Enable Lightbox: [Toggle ON]    │
│ Download Button: [Toggle]       │
│ Share Button: [Toggle]          │
│ Zoom Button: [Toggle ON]        │
│ Fullscreen Button: [Toggle ON]  │
└─────────────────────────────────┘
```

**Privacy Tip:**
Disable download button for private/watermarked images

#### Navigation Settings
```
┌─────────────────────────────────┐
│ Navigation Settings             │
├─────────────────────────────────┤
│ Show Arrows: [Toggle ON]        │
│ Previous Icon: [< Icon]         │
│ Next Icon: [> Icon]             │
│ Show Bullets: [Toggle ON]       │
│ Max Bullets: [7]                │
└─────────────────────────────────┘
```

### Style Tab Settings

#### Main Slide Styling
- **Border Radius**: Add rounded corners
- **Box Shadow**: Add depth

#### Thumbnails Styling
Three states to customize:
1. **Normal**: Default appearance (60% opacity recommended)
2. **Hover**: Mouse over effect (80% opacity)
3. **Active**: Currently selected (100% opacity, colored border)

#### Arrows Styling
- **Size**: 20px recommended for desktop
- **Position**: 10px from edge typically
- **Colors**: White with semi-transparent background
- **Padding**: 10px all around

#### Bullets Styling
- **Size**: 10x10px circles (default)
- **Colors**: White with transparency
- **Active Width**: 20px for pill effect

---

## ACF Integration

### Step 1: Install ACF Pro
1. Purchase and download ACF Pro
2. Install via **Plugins → Add New → Upload Plugin**
3. Activate and enter license key

### Step 2: Create Gallery Field

```php
// In theme's functions.php or custom plugin
add_action('acf/init', function() {
    acf_add_local_field_group([
        'key' => 'group_product_gallery',
        'title' => 'Product Gallery',
        'fields' => [
            [
                'key' => 'field_gallery',
                'label' => 'Gallery Images',
                'name' => 'product_gallery',
                'type' => 'gallery',
                'return_format' => 'array',
            ],
        ],
        'location' => [
            [
                [
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'post', // or 'product', 'page', etc.
                ],
            ],
        ],
    ]);
});
```

### Step 3: Connect to Widget

1. Edit page with Elementor
2. Add Thumbnail Slideshow widget
3. In Gallery section, click **Dynamic Tags icon**
4. Select: **ACF → Gallery Field**
5. Choose your ACF gallery field
6. Save and preview

---

## Troubleshooting

### Issue: Widget Not Appearing

**Possible Causes:**
1. ❌ Elementor not installed/activated
2. ❌ Plugin not activated
3. ❌ Cache not cleared

**Solutions:**
```
✅ Go to Plugins, ensure Elementor is active
✅ Go to Plugins, ensure Thumbnail Slideshow is active
✅ Clear browser cache (Ctrl+Shift+Delete)
✅ Clear WordPress cache (if using caching plugin)
✅ Refresh Elementor (Settings → Regenerate CSS)
```

### Issue: Images Not Displaying

**Possible Causes:**
1. ❌ No images selected
2. ❌ Images deleted from Media Library
3. ❌ JavaScript errors

**Solutions:**
```
✅ Check Gallery section has images
✅ Verify images exist in Media Library
✅ Open browser console (F12), check for JavaScript errors
✅ Try different images
✅ Check file permissions on uploads folder
```

### Issue: Lightbox Not Opening

**Possible Causes:**
1. ❌ Lightbox disabled in settings
2. ❌ Elementor version too old
3. ❌ JavaScript conflict

**Solutions:**
```
✅ Enable Lightbox in widget settings
✅ Update Elementor to latest version
✅ Disable other plugins to test for conflicts
✅ Check browser console for errors
```

### Issue: Responsive Not Working

**Possible Causes:**
1. ❌ Responsive settings not configured
2. ❌ CSS cache not cleared
3. ❌ Theme override

**Solutions:**
```
✅ Configure responsive settings for each device
✅ Clear Elementor CSS cache
✅ Clear browser cache
✅ Test on actual mobile device, not just browser resize
```

### Issue: Thumbnails Not Updating

**Possible Causes:**
1. ❌ JavaScript not loading
2. ❌ jQuery conflict

**Solutions:**
```
✅ Open browser console, check for errors
✅ Ensure jQuery is loaded (check page source)
✅ Try disabling other plugins temporarily
```

### Issue: Performance Problems

**Symptoms:**
- Slow page loading
- Laggy animations
- Browser freezing

**Solutions:**
```
✅ Optimize images (use WebP format, max 1920px wide)
✅ Limit number of images to 10-15
✅ Enable lazy loading
✅ Use image CDN
✅ Reduce autoplay speed
✅ Increase transition speed (faster = less lag)
```

---

## Getting Help

If you're still experiencing issues:

1. **Check System Status**
   - WordPress version
   - PHP version
   - Elementor version
   - Active plugins list

2. **Browser Console**
   - Press F12
   - Go to Console tab
   - Look for red errors
   - Copy error messages

3. **Contact Support**
   Include:
   - WordPress version
   - PHP version
   - Elementor version
   - Description of issue
   - Steps to reproduce
   - Screenshots
   - Console errors

---

## Next Steps

After successful installation:

1. ✅ Read the full [README.md](README.md)
2. ✅ Explore [ACF Integration Examples](acf-integration-examples.php)
3. ✅ Check [Advanced Customization](advanced-customization.php)
4. ✅ Experiment with different settings
5. ✅ Create your first production slideshow!

---

**Need more help?** Visit the documentation or contact support.

**Happy sliding! 🎉**
