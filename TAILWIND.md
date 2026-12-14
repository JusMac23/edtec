# Tailwind CSS build

This project uses Tailwind CSS v4.3 with a unified bundle at `public/assets/css/tailwind-site.css`, built from `css/tailwind-site.css`.

Tailwind scans all public, authentication, and CMS PHP templates (`*.php`, `admin/**/*.php`, `includes/**/*.php`) and maps Tailwind's `dark:` variant to the application's `data-theme="dark"` / `body.dark` switcher.

Run `npm run build:css` before deployment. During development, use `npm run watch:site-css` in a separate terminal.

The shared page-transition, scroll-reveal, spotlight, and theme-toggle selectors in `css/effects.css` are compiled alongside Tailwind utilities so JavaScript state hooks retain their behavior.
