# Tailwind CSS build

This project uses Tailwind CSS v4.3 with two deliberately separate bundles:

- `css/tailwind-site.css` builds the public and CMS bundle at `public/assets/css/tailwind-site.css`.
- `css/tailwind-auth.css` builds the authentication bundle at `public/assets/css/tailwind-auth.css`.

The split prevents the authentication page's global body and form rules from affecting public or CMS screens. Both entries explicitly scan PHP templates and map Tailwind's `dark:` variant to the application's existing `data-theme="dark"` switcher.

Run `npm run build:css` before deployment. During development, use `npm run watch:site-css` or `npm run watch:auth-css` in a separate terminal.

The existing effects and authentication selectors are compiled by Tailwind as component CSS. They remain selector-based because their JavaScript state hooks, pseudo-elements, and attribute-driven effects cannot be represented safely as standalone utility classes without changing markup and behavior.
