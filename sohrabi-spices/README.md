# Sohrabi Spices - WordPress + WooCommerce Theme

## Overview

**Sohrabi Spices** is a minimal, premium, conversion-focused WordPress theme specifically designed for the "ادویه‌سرای سهرابی" (Sohrabi Spices) online store. The theme follows RTL-first design principles and prioritizes performance, accessibility, and user experience.

## Design Philosophy

> **در ویترین، کاربر را جذب کن؛ در صفحه محصول، قانعش کن؛ در سبد خرید، مطمئنش کن؛ و در Checkout، فقط اجازه بده خرید را تمام کند.**

Translation: *In the showcase, attract the user; on the product page, convince them; in the shopping cart, reassure them; and at checkout, just let them complete the purchase.*

## Key Features

### 🎨 Design System
- Minimal, warm, premium color palette
- Consistent typography scale with Vazirmatn font
- Modular spacing system
- Subtle shadows and border radius
- RTL-first approach

### 🛒 WooCommerce Integration
- Custom cart page with focused layout
- Distraction-free checkout experience
- Product cards optimized for conversion
- Trust badges and security indicators
- Mobile-responsive shopping experience

### ⚡ Performance
- Minimal JavaScript (no jQuery dependency)
- Optimized CSS with CSS custom properties
- Lazy loading images
- Preconnect to external resources
- Clean HTML output

### ♿ Accessibility
- Skip links for keyboard navigation
- ARIA labels and roles
- Focus states
- Screen reader support
- Reduced motion support

### 📱 Responsive Design
- Mobile-first approach
- Adaptive layouts for all screen sizes
- Touch-friendly controls
- Consistent experience across devices

## Installation

### Requirements
- WordPress 6.0 or higher
- PHP 7.4 or higher
- WooCommerce plugin

### Steps

1. **Upload Theme**
   ```bash
   # Copy the theme folder to your WordPress installation
   cp -r sohrabi-spices /path/to/wordpress/wp-content/themes/
   ```

2. **Activate Theme**
   - Go to WordPress Admin → Appearance → Themes
   - Find "Sohrabi Spices" and click "Activate"

3. **Install WooCommerce**
   - Go to Plugins → Add New
   - Search for "WooCommerce"
   - Install and activate

4. **Configure Settings**
   - Set up WooCommerce pages (Shop, Cart, Checkout, My Account)
   - Configure payment gateways
   - Set up shipping zones
   - Add products

5. **Customize**
   - Go to Appearance → Customize
   - Upload your logo
   - Configure colors and typography
   - Set up menus

## File Structure

```
sohrabi-spices/
├── assets/
│   ├── css/
│   │   ├── base/           # Base styles and reset
│   │   ├── components/     # Reusable components
│   │   │   ├── header.css
│   │   │   ├── product-card.css
│   │   │   ├── buttons.css
│   │   │   └── forms.css
│   │   ├── layout/         # Layout utilities
│   │   └── pages/          # Page-specific styles
│   │       └── cart-checkout.css
│   ├── js/
│   │   └── main.js         # Main JavaScript file
│   ├── fonts/              # Custom fonts
│   └── images/             # Theme images
├── inc/
│   ├── setup.php           # Theme setup functions
│   ├── enqueue.php         # Scripts and styles enqueuing
│   ├── woocommerce.php     # WooCommerce integration
│   ├── performance.php     # Performance optimizations
│   └── accessibility.php   # Accessibility features
├── parts/
│   ├── header.php          # Regular header
│   ├── transaction-header.php  # Cart/Checkout header
│   └── footer.php          # Footer
├── templates/              # Template parts
├── woocommerce/            # WooCommerce overrides
│   ├── cart/
│   │   └── cart.php        # Custom cart page
│   └── checkout/
│       └── form-checkout.php  # Custom checkout
├── front-page.php          # Homepage template
├── header.php              # Main header
├── footer.php              # Main footer
├── index.php               # Main template
├── functions.php           # Main functions file
├── style.css               # Main stylesheet with theme info
└── theme.json              # Block editor settings
```

## Color Palette

| Token | Value | Usage |
|-------|-------|-------|
| `--color-primary` | #8B4513 | Primary actions, links |
| `--color-primary-hover` | #A0522D | Hover states |
| `--color-background` | #FAFAFA | Page background |
| `--color-surface` | #FFFFFF | Cards, surfaces |
| `--color-text` | #1A1A1A | Primary text |
| `--color-text-secondary` | #666666 | Secondary text |
| `--color-success` | #2E7D32 | Success states |
| `--color-error` | #D32F2F | Error states |

## Typography

Using **Vazirmatn** font family with the following scale:

- `--font-size-xs`: 12px
- `--font-size-sm`: 14px
- `--font-size-base`: 16px
- `--font-size-lg`: 18px
- `--font-size-xl`: 20px
- `--font-size-2xl`: 24px
- `--font-size-3xl`: 30px

## Containers

| Container | Width | Usage |
|-----------|-------|-------|
| `--container-shop` | 1280px | Shop pages |
| `--container-content` | 1100px | Content areas |
| `--container-product` | 1200px | Product pages |
| `--container-cart` | 900px | Cart page |
| `--container-checkout` | 900px | Checkout page |

## Two UX Environments

### Shopping Experience
- Home
- Shop
- Category
- Product
- Blog

Features: Navigation, search, categories, marketing elements

### Transaction Experience
- Cart
- Checkout
- Order Received

Features: Simplified header, no distractions, focused layout

## Development Guidelines

### CSS Architecture
- Use CSS custom properties for all design tokens
- Component-based organization
- Mobile-first responsive design
- RTL support built-in

### JavaScript
- Vanilla JS only (no jQuery)
- Minimal dependencies
- Async loading
- Event delegation where possible

### PHP
- Follow WordPress coding standards
- Proper escaping and sanitization
- Translation-ready strings
- Nonce verification for forms

## Performance Best Practices

1. **Images**
   - Use WebP format when possible
   - Implement lazy loading
   - Specify width and height attributes

2. **CSS**
   - Minimize specificity
   - Use CSS custom properties
   - Avoid !important

3. **JavaScript**
   - Defer non-critical scripts
   - Use event delegation
   - Minimize DOM manipulation

4. **Fonts**
   - Preconnect to Google Fonts
   - Use font-display: swap
   - Limit font weights

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers (iOS Safari, Chrome Mobile)

## Accessibility Checklist

- [x] Skip links
- [x] Keyboard navigation
- [x] Focus states
- [x] ARIA labels
- [x] Semantic HTML
- [x] Color contrast
- [x] Alt text for images
- [x] Form labels
- [x] Error messages

## Customization

### Child Theme

To customize the theme, create a child theme:

```css
/* style.css in child theme */
/*
Theme Name: Sohrabi Spices Child
Template: sohrabi-spices
*/
```

### Custom Colors

Override CSS custom properties in your child theme or Customizer:

```css
:root {
    --color-primary: #your-color;
}
```

## Support

For issues and feature requests, please contact the development team.

## License

GNU General Public License v2 or later

---

**Built with ❤️ for Sohrabi Spices**
