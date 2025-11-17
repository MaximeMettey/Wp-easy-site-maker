# EasySite Builder - WordPress Visual Page Builder Theme

A premium WordPress theme with a powerful visual page builder similar to WIX. Create stunning websites with drag-and-drop blocks, live editing, and industry-specific presets.

## Features

### 🎨 Visual Page Builder
- **Drag & Drop Interface** - Move blocks around with ease
- **Live Editing** - Edit content directly on the page
- **Real-time Preview** - See changes as you make them
- **Intuitive Controls** - Add, edit, duplicate, and delete blocks instantly

### 📦 Rich Block Library
- **Hero Sections** - Eye-catching hero banners with customizable backgrounds
- **Features** - Showcase services with icons and descriptions
- **Gallery** - Beautiful image galleries with responsive layouts
- **Testimonials** - Customer reviews with ratings
- **Contact Forms** - Built-in contact forms with email integration
- **Pricing Tables** - Display pricing plans professionally
- **Call-to-Action** - Conversion-focused CTA sections
- **Text/Content** - Flexible content blocks with rich text editing

### 🏢 Industry Presets
Pre-designed templates for quick setup:
- **Plumber** - Professional plumbing services website
- **Repair Service** - General repair and maintenance
- **Auto Garage** - Auto repair and maintenance
- **E-Commerce** - Online store with product showcase
- **Taxi Service** - Transportation and booking
- **Restaurant** - Menu, gallery, and reservations

### 🛒 WooCommerce Integration
- Full WooCommerce compatibility
- Custom product layouts
- Responsive product grids
- Optimized checkout experience
- Cart integration

### 🎨 Customization Options
- **Color Settings** - Primary and secondary color customization
- **Typography** - Choose from multiple font families
- **Layout Control** - Adjustable container widths
- **Responsive Design** - Mobile-first approach
- **Custom Logo** - Upload your brand logo
- **Menu Management** - Multiple menu locations

## Installation

1. **Download the theme**
   ```bash
   git clone https://github.com/MaximeMettey/Wp-easy-site-maker.git
   ```

2. **Upload to WordPress**
   - Go to WordPress Admin > Appearance > Themes
   - Click "Add New" > "Upload Theme"
   - Choose the theme zip file
   - Click "Install Now" and then "Activate"

3. **Start Building**
   - Create a new page
   - Click "Visual Builder" in the admin bar or toolbar
   - Choose a preset or start adding blocks

## Usage

### Creating a New Page with Visual Builder

1. **Create a Page**
   - Go to Pages > Add New
   - Enter a page title

2. **Open Visual Builder**
   - Click the "Visual Builder" button in the admin bar
   - Or add `?esb_builder=1` to the page URL

3. **Add Blocks**
   - Click "Add Block" in the toolbar
   - Select a block type from the modal
   - The block will be added to your page

4. **Edit Content**
   - Click the edit button on any block
   - Edit text directly (inline editing)
   - Move blocks by dragging the move handle

5. **Apply a Preset**
   - Click "Apply Preset" in the toolbar
   - Choose from industry-specific templates
   - Customize the preset to match your needs

6. **Save Changes**
   - Click "Save Changes" to persist your edits
   - Click "Preview" to see the live page
   - Click "Exit Builder" to return to WordPress admin

### Block Controls

Each block has the following controls:
- **Edit** - Enable editing mode for the block
- **Duplicate** - Create a copy of the block
- **Delete** - Remove the block from the page
- **Move** - Drag to reorder blocks

### Customization

Access theme customization:
1. Go to Appearance > Customize
2. Navigate to theme sections:
   - **Theme Colors** - Set primary and secondary colors
   - **Typography** - Choose fonts for body and headings
   - **Layout Options** - Adjust container width
   - **Site Identity** - Upload logo and set site title

### Using Presets

Quick start with industry presets:
1. Go to Appearance > Site Presets
2. Browse available presets
3. Click "Apply This Preset"
4. A new page will be created with the preset template
5. Customize the content to match your business

## Block Types Reference

### Hero Block
Full-width hero section with:
- Title and subtitle
- Call-to-action button
- Background image or color
- Customizable text alignment and colors

### Features Block
Display services or features:
- Multiple columns (1-4)
- Icons (Dashicons)
- Titles and descriptions
- Responsive grid layout

### Gallery Block
Image gallery with:
- Configurable columns
- Responsive layout
- Lightbox support
- Hover effects

### Testimonials Block
Customer reviews featuring:
- Star ratings
- Customer names
- Testimonial text
- Grid layout

### Contact Block
Contact form with:
- Name, email, and message fields
- Contact information display
- Email integration
- AJAX submission

### Pricing Block
Pricing tables with:
- Multiple plans
- Feature lists
- Call-to-action buttons
- Highlighted plans

### CTA Block
Call-to-action sections:
- Eye-catching design
- Custom background colors
- Large buttons
- Centered content

### Text Block
Flexible content block:
- Rich text editing
- Full HTML support
- Customizable styling

## WooCommerce Setup

1. **Install WooCommerce**
   - Install and activate WooCommerce plugin
   - Run the setup wizard

2. **Theme Integration**
   - The theme automatically detects WooCommerce
   - Custom styling is applied automatically
   - Cart icon appears in the header

3. **Product Display**
   - Products display in a responsive grid (3 columns)
   - Custom product cards with hover effects
   - Optimized single product pages

## Customization Examples

### Change Primary Color
```php
// In Customizer: Appearance > Customize > Theme Colors
// Or add to child theme:
add_filter('theme_mod_esb_primary_color', function() {
    return '#ff6b6b';
});
```

### Add Custom Block Type
```php
// In child theme's functions.php:
add_filter('esb_block_types', function($types) {
    $types['custom'] = array(
        'label' => 'Custom Block',
        'icon'  => 'dashicons-star-filled'
    );
    return $types;
});
```

## File Structure

```
easysite-builder/
├── assets/
│   ├── css/
│   │   ├── admin.css
│   │   ├── builder.css
│   │   └── woocommerce.css
│   └── js/
│       ├── admin.js
│       ├── builder.js
│       ├── main.js
│       └── sortable.min.js
├── includes/
│   ├── class-esb-blocks.php
│   ├── class-esb-customizer.php
│   ├── class-esb-presets.php
│   ├── class-esb-visual-builder.php
│   ├── class-esb-woocommerce.php
│   ├── ajax-handlers.php
│   └── template-functions.php
├── template-parts/
│   ├── content.php
│   └── content-none.php
├── footer.php
├── functions.php
├── header.php
├── index.php
├── page.php
├── sidebar.php
├── style.css
└── README.md
```

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers (iOS Safari, Chrome Mobile)

## Requirements

- WordPress 5.8 or higher
- PHP 7.4 or higher
- MySQL 5.6 or higher
- WooCommerce 5.0+ (optional, for e-commerce features)

## Support

For issues, questions, or feature requests:
- GitHub Issues: https://github.com/MaximeMettey/Wp-easy-site-maker/issues
- Documentation: View this README

## Credits

- **Sortable.js** - Drag and drop library (https://sortablejs.github.io/Sortable/)
- **Dashicons** - WordPress icon font
- **WooCommerce** - E-commerce integration

## License

This theme is licensed under the GNU General Public License v2 or later.

## Changelog

### Version 1.0.0
- Initial release
- Visual page builder with drag-and-drop
- 11 block types
- 6 industry presets
- WooCommerce integration
- Theme customizer options
- Responsive design
- Live editing capabilities

## Developer Notes

### Hooks & Filters

```php
// Add custom block types
add_filter('esb_block_types', 'my_custom_blocks');

// Modify block rendering
add_filter('esb_render_block', 'my_block_renderer', 10, 3);

// Customize presets
add_filter('esb_presets', 'my_custom_presets');
```

### Creating Child Themes

```css
/*
Theme Name: EasySite Builder Child
Template: easysite-builder
*/
@import url('../easysite-builder/style.css');

/* Your custom styles */
```

## Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

## Author

**EasySite Team**
- GitHub: [@MaximeMettey](https://github.com/MaximeMettey)

---

**Happy Building! 🚀**
