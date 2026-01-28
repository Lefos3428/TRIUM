# Copilot Instructions – TRIUM Band Website

## Project Overview
Simple, dependency-free website for a pop rock/acoustic cover band (TRIUM). Vanilla HTML5/CSS3/JavaScript with emphasis on fast performance and responsive design. Color scheme: red (#ff2a2a) and black (#000000/#111).

## Architecture
- **index.html**: Single-page structure with 5 main sections (header, hero, about, music, contact)
- **public/css/style.css**: All styling; uses CSS Grid for music cards, Flexbox for navigation
- **public/js/script.js**: Minimal – only handles contact form submission with alert feedback
- **public/images/**: Group logo (trium.jpg) and other assets

## Key Patterns & Conventions

### CSS Organization
- **Reset at top**: Universal reset with `box-sizing: border-box`
- **Color constants**: Red (`#ff2a2a`) for accents, black (`#000000`/`#111`) for backgrounds
- **Responsive approach**: `auto-fit` grid with `minmax(250px,1fr)` for music cards
- **Navigation styling**: Red background on hover with color inversion (`#111` text on red)

### JavaScript Workflow
- **Event handling**: Simple `addEventListener` for form submission
- **No external libraries**: Use vanilla DOM methods (no jQuery, no framework)
- **Form validation**: HTML5 `required` attributes; JavaScript prevents default and resets form

### HTML Structure
- Semantic sections with `id` attributes for anchor navigation
- Audio controls use `<audio>` HTML5 element (placeholders need `src` attributes)
- Images referenced via relative paths (e.g., `public/images/trium.jpg`)

## Important Integration Points
1. **Google Fonts**: Roboto loaded from CDN in `<head>` – verify connection when debugging layout
2. **Hero background image**: External Unsplash image with dark overlay (`rgba(0,0,0,0.6)`)
3. **Contact form**: No backend integration yet – currently client-side only (alert feedback)

## Development Notes
- Maintain French copy in all user-facing text (h2, p, placeholders, footer)
- Music section expects 3+ cards; grid scales automatically
- Hover effects use `transition: 0.3s` for consistency
- Mobile responsive via max-width containers and flex/grid wrapping

## When Adding Features
- New sections: Follow section padding (60px 20px), max-width 1200px pattern
- Form fields: Apply `.contact input` / `.contact button` classes for styling
- Interactive elements: Attach listeners in `script.js` without frameworks
- Images: Store in `public/images/` and use relative paths
