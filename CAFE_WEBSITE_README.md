# Café Lumière - Elegant Cafe Website

A complete, elegant multi-page cafe website built with Laravel 12, Tailwind CSS, and GSAP animations.

## Features

### Pages
1. **Landing Page** (`/`) - Elegant hero section with featured items and call-to-action
2. **Menu Page** (`/menu`) - Categorized menu items (Coffee, Pastries, Breakfast, Lunch)
3. **About Us** (`/about`) - Cafe story, mission, values, and team members
4. **Location** (`/location`) - Address, hours, map placeholder, and directions
5. **Contact** (`/contact`) - Contact form with validation and FAQ section

### Design Features
- **Elegant Color Scheme**: Warm browns (amber), cream, and gold accents
- **Typography**: Playfair Display (serif) for headings, Instrument Sans for body
- **Responsive Design**: Mobile-first approach, works on all screen sizes
- **Smooth Animations**: GSAP-powered scroll animations and transitions
- **Interactive Elements**: Hover effects, mobile menu, form validation

### Technology Stack
- **Backend**: Laravel 12 with Blade templating
- **Styling**: Tailwind CSS v4
- **Animations**: GSAP with ScrollTrigger
- **JavaScript**: ES6+ with Vite bundling
- **Fonts**: Google Fonts (Playfair Display, Instrument Sans)

## File Structure

```
resources/
├── views/
│   ├── layouts/
│   │   └── app.blade.php           # Main layout template
│   ├── components/
│   │   ├── navigation.blade.php    # Navigation bar
│   │   └── footer.blade.php        # Footer
│   └── pages/
│       ├── home.blade.php          # Landing page
│       ├── menu.blade.php          # Menu page
│       ├── about.blade.php         # About page
│       ├── location.blade.php      # Location page
│       └── contact.blade.php       # Contact page
├── js/
│   └── app.js                      # Main JavaScript file (GSAP animations)
└── css/
    └── app.css                     # Custom CSS styles

app/Http/Controllers/
└── PageController.php              # Handles all page views

routes/
└── web.php                         # Route definitions
```

## Routes

- `GET /` - Home page
- `GET /menu` - Menu page
- `GET /about` - About page
- `GET /location` - Location page
- `GET /contact` - Contact page

## JavaScript Features

### Animations
- Hero section fade-in on page load
- Scroll-triggered animations for all sections
- Card hover effects with scaling
- Mobile menu slide-in animation
- Smooth scrolling for anchor links

### Form Validation
- Contact form with client-side validation
- Email format validation
- Required field checking
- Success/error notifications

## Running the Application

1. **Start the Laravel server**:
   ```bash
   php artisan serve
   ```

2. **Build frontend assets** (if not already built):
   ```bash
   npm run build
   ```

3. **Or run Vite dev server for development**:
   ```bash
   npm run dev
   ```

4. Visit `http://localhost:8000` in your browser

## Menu Items

The menu includes sample items organized in 4 categories:
- **Coffee & Espresso**: 6 items (Cappuccino, Latte, Americano, etc.)
- **Pastries**: 6 items (Croissants, Muffins, Scones, etc.)
- **Breakfast**: 5 items (Avocado Toast, Eggs Benedict, etc.)
- **Lunch**: 5 items (Sandwiches, Salads, Soups)

All menu items are defined in `PageController::menu()` and can be easily customized.

## Customization

### Colors
Edit Tailwind color classes in the Blade templates. Main colors used:
- `amber-900` (dark brown)
- `amber-50` (light cream)
- `stone-50` (neutral background)

### Content
- **Cafe Name**: "Café Lumière" - can be changed in all Blade files
- **Contact Info**: Update in `footer.blade.php` and `contact.blade.php`
- **Menu Items**: Edit the array in `PageController::menu()`
- **About Content**: Modify `about.blade.php`

### Animations
All GSAP animations are in `resources/js/app.js` and can be adjusted:
- Duration
- Delays
- Easing functions
- Trigger points

## Browser Support

- Modern browsers (Chrome, Firefox, Safari, Edge)
- Mobile responsive (iOS Safari, Chrome Mobile)
- Requires JavaScript for animations

## Notes

- The contact form currently shows a success message but doesn't submit to a backend (add a route and controller method to handle actual submissions)
- The map is a placeholder - integrate with Google Maps API for a real map
- All content is sample content and should be replaced with actual cafe information
- The design is fully responsive and works on all screen sizes

## Next Steps

1. Add actual contact form submission handling
2. Integrate real map with Google Maps API
3. Add image galleries (replace SVG placeholders)
4. Implement online ordering system (if needed)
5. Add SEO meta tags
6. Set up analytics tracking
7. Add testimonials section
8. Implement newsletter signup

Enjoy your elegant cafe website! ☕
