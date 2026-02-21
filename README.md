# Referral Page Template

This is a modern, responsive "Refer a Friend" page built with HTML, CSS, and Vanilla JavaScript.

## Features

- **Glassmorphism Design**: Premium UI with blur effects and gradients.
- **Responsive**: Adapts to mobile and desktop screens.
- **Copy to Clipboard**: One-click copying of the referral link with toast notification.
- **Social Sharing**: Pre-configured buttons for WhatsApp, Twitter, Facebook, and Email.

## Customization

### 1. Update Referral Link and Text

To change the referral link, edit `index.html`:

```html
<input
  type="text"
  value="https://yourdomain.com/invite/code123"
  id="referralLink"
  readonly
/>
```

To change the default sharing message, update `script.js`:

```javascript
const shareText = "Your custom message here...";
```

### 2. Colors

You can easily change the color scheme by modifying the CSS variables in `style.css`:

```css
:root {
  --primary-color: #6366f1; /* Your brand primary color */
  --secondary-color: #a855f7; /* Your brand secondary color */
  /* ... */
}
```

### 3. Icons

This template uses Font Awesome (via CDN). You can find more icons at [fontawesome.com/icons](https://fontawesome.com/icons).

## Deployment

Since this is a static site, you can host it anywhere (GitHub Pages, Netlify, Vercel) or on your local XAMPP server by placing the folder in `htdocs`.
