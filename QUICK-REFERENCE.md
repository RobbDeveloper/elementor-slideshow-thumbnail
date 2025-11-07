# 🚀 Quick Reference Card
# Elementor Thumbnail Slideshow Widget

## ⚡ Quick Setup (2 Minutes)

1. **Upload Plugin**: Upload all files to `/wp-content/plugins/elementor-thumbnail-slideshow/`
2. **Activate**: WordPress Admin → Plugins → Activate "Elementor Thumbnail Slideshow Widget"
3. **Add Widget**: Edit page with Elementor → Search "Thumbnail Slideshow" → Add to page
4. **Add Images**: Click "Add Images" → Select 5+ images → Insert Gallery
5. **Done!** Preview and adjust settings as needed

---

## 📁 File Structure

```
elementor-thumbnail-slideshow/
├── elementor-thumbnail-slideshow.php    ← Main plugin file (REQUIRED)
├── thumbnail-slideshow-widget.php       ← Widget class (REQUIRED)
├── thumbnail-slideshow-script.js        ← JavaScript (REQUIRED)
├── thumbnail-slideshow-style.css        ← CSS styles (REQUIRED)
├── README.md                            ← Full documentation
├── INSTALLATION-GUIDE.md                ← Step-by-step install guide
├── acf-integration-examples.php         ← ACF integration examples (optional)
└── advanced-customization.php           ← Hooks & filters reference (optional)
```

---

## 🎨 Key Features at a Glance

| Feature | Location | Default |
|---------|----------|---------|
| Aspect Ratio | Content → Slideshow Settings | 16:9 |
| Thumbnails Count | Content → Thumbnail Settings | 4 |
| Autoplay | Content → Slideshow Settings | OFF |
| Lightbox | Content → Lightbox Settings | ON |
| Arrows | Content → Navigation | ON |
| Bullets | Content → Navigation | ON |

---

## 🔧 Common Settings

### Perfect for Most Uses
```
Aspect Ratio: 16:9
Thumbnails: 4 (desktop), 3 (tablet), 2 (mobile)
Autoplay: OFF
Transition Speed: 500ms
Infinite Loop: ON
Lightbox: ON
```

### E-commerce Products
```
Aspect Ratio: 1:1 (square)
Thumbnails: 5 (desktop), 4 (tablet), 3 (mobile)
Lightbox: ON (disable download)
```

### Portfolio/Photography
```
Aspect Ratio: 3:2
Thumbnails: 4
Lightbox: ON (all features enabled)
Transition Speed: 800ms (slower, artistic)
```

---

## 🎯 Responsive Settings

| Device | Thumbnails | Bullets | Aspect Ratio |
|--------|-----------|---------|--------------|
| Desktop | 4-5 | 7-9 | 16:9 or 3:2 |
| Tablet | 3-4 | 5-7 | 16:9 or 4:3 |
| Mobile | 2-3 | 5 | 1:1 or 4:3 |

---

## 🔌 ACF Quick Setup

```php
// 1. Create ACF Gallery Field
acf_add_local_field_group([
    'key' => 'group_gallery',
    'title' => 'Gallery',
    'fields' => [
        [
            'key' => 'field_gallery',
            'name' => 'my_gallery',
            'type' => 'gallery',
        ],
    ],
    'location' => [
        [['param' => 'post_type', 'operator' => '==', 'value' => 'post']],
    ],
]);

// 2. In Elementor widget:
// Click Dynamic Tags → ACF → Gallery Field → Select "my_gallery"
```

---

## 🎨 Style Quick Tips

### Circular Bullets
```
Border Radius: 50% (all sides)
Width: 10px
Height: 10px
```

### Pill-Shaped Active Bullet
```
Border Radius: 50% (all sides)
Normal Width: 10px
Active Width: 20px
```

### Glassmorphism Arrows
```
Background: rgba(255, 255, 255, 0.1)
+ Use backdrop-filter in custom CSS
```

### Soft Shadow Effect
```
Box Shadow:
X: 0px
Y: 4px
Blur: 20px
Spread: 0px
Color: rgba(0, 0, 0, 0.1)
```

---

## ⌨️ Keyboard Shortcuts

| Key | Action |
|-----|--------|
| ← | Previous slide |
| → | Next slide |
| Space | Toggle autoplay (if enabled) |

---

## 🐛 Quick Troubleshooting

| Issue | Quick Fix |
|-------|-----------|
| Widget not showing | Check Elementor is installed & active |
| Images not loading | Verify images in Media Library |
| Lightbox not working | Enable in Lightbox Settings |
| Responsive issues | Set responsive values for each device |
| Performance lag | Optimize images (WebP, max 1920px) |

---

## 📊 Recommended Image Specs

| Use Case | Size | Format | Quality |
|----------|------|--------|---------|
| Main Slide | 1920x1080 | WebP/JPG | 80-85% |
| Thumbnails | 400x300 | WebP/JPG | 75-80% |
| Lightbox | 2560x1440 | WebP/JPG | 85-90% |

---

## 🔗 Quick Links

- **Full Documentation**: [README.md](README.md)
- **Installation Guide**: [INSTALLATION-GUIDE.md](INSTALLATION-GUIDE.md)
- **ACF Examples**: [acf-integration-examples.php](acf-integration-examples.php)
- **Advanced Customization**: [advanced-customization.php](advanced-customization.php)

---

## 💡 Pro Tips

1. **Performance**: Limit to 10-15 images per slideshow
2. **UX**: Keep autoplay OFF unless absolutely needed
3. **Mobile**: Reduce thumbnail count on small screens
4. **Accessibility**: Keep arrows and bullets enabled
5. **Loading**: Use WebP format for 30% smaller files
6. **SEO**: Add descriptive alt text to images
7. **Lightbox**: Disable download for copyrighted images
8. **Transitions**: 500ms is the sweet spot for speed

---

## 🎯 Common Use Cases

| Use Case | Aspect Ratio | Thumbnails | Lightbox |
|----------|--------------|------------|----------|
| Product Gallery | 1:1 | 5 | ON |
| Portfolio | 3:2 | 4 | ON |
| Real Estate | 16:9 | 4 | ON |
| Before/After | 16:9 | 2 | ON |
| Team Photos | 4:3 | 5 | OFF |

---

## 🚀 Advanced Features

- ✅ Responsive controls for every setting
- ✅ Dynamic tags support (Elementor Pro)
- ✅ ACF Gallery integration
- ✅ WooCommerce compatibility
- ✅ Custom icon library support
- ✅ Touch/swipe gestures
- ✅ Keyboard navigation
- ✅ RTL language support
- ✅ Infinite loop option
- ✅ Customizable lightbox controls

---

## 📞 Need Help?

1. Check [INSTALLATION-GUIDE.md](INSTALLATION-GUIDE.md) for detailed setup
2. Review [README.md](README.md) for full documentation
3. Browse [acf-integration-examples.php](acf-integration-examples.php) for code examples
4. Explore [advanced-customization.php](advanced-customization.php) for hooks/filters

---

**Made with ❤️ for Elementor**

*Version 1.0.0*
