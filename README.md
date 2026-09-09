# __theme_uri_dash__ - Complete Structure Guide

**A modern WordPress theme using Timber & Twig template**

---

## 📂 Complete File Structure

```
ekinosite/
├── 📄 functions.php               # Theme initialization & setup
├── 📄 style.css                   # Theme metadata & styles
├── 📄 screenshot.png              # Theme preview image
│
├── 📁 PHP Templates (Entry Points)
│   ├── index.php                  # Blog posts listing
│   ├── page.php                   # Default page template
│   ├── single.php                 # Single post
│   ├── archive.php                # Archives (category, tag, date)
│   ├── 404.php                    # Error page
│   ├── header.php                 # Legacy header (minimal)
│   ├── footer.php                 # Legacy footer (minimal)
│   └── template-full-width.php    # Custom full-width page template
│
├── 📁 views/                      # Twig templates
│   ├── 📁 layouts/               # Page layouts
│   │   ├── base.twig             # Standard layout
│   │   └── full-width.twig       # Full-width layout
│   │
│   ├── 📁 pages/                 # Page templates
│   │   ├── index.twig            # Blog listing view
│   │   ├── page.twig             # Page view
│   │   ├── single.twig           # Post view
│   │   ├── archive.twig          # Archive view
│   │   ├── 404.twig              # 404 error view
│   │   └── page-full-width.twig  # Full-width page view
│   │
│   └── 📁 partials/              # Reusable components
│       ├── header.twig           # Site header
│       └── footer.twig           # Site footer
│
└── 📁 assets/                    # Static files
    ├── css/
    │   └── main.css
    └── ts/
        └── main.ts
```

## 🎯 Key Concepts

### **PHP Template = Controller**

- Prepares data
- No HTML output
- Calls Timber::render()

### **Twig Template = View**

- Displays HTML
- No PHP logic
- Uses data from controller

### **Layout = Structure**

- HTML skeleton
- Defines blocks
- Reusable structure

### **Partial = Component**

- Small reusable piece
- Included in layouts/templates
- DRY principle

---

## 📊 Data Flow

```
WordPress
    ↓
PHP Template (e.g., page.php)
    ↓
Timber::get_post() ← Gets data from WordPress
    ↓
$context['post'] ← Data prepared
    ↓
Timber::render('pages/page.twig', $context) ← Renders template
    ↓
page.twig extends layouts/base.twig
    ↓
base.twig includes partials/header.twig
    ↓
HTML Output ← Sent to browser
```
