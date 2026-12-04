# Hotel React frontend
Author Pradeep Prajapati

This React + Vite website reads its editable content from the separate
WordPress installation in `../wordpress`. The visual layout stays in React;
WordPress supplies copy, room/experience records, images, FAQs and selected
appearance settings.

## Run locally

1. Activate **Hotel CMS Starter** under WordPress Dashboard > Plugins.
2. Start Apache/MySQL in XAMPP.
3. From this folder, run:

   ```powershell
   npm install
   npm run dev
   ```

4. Open http://localhost:3000.

Vite proxies `/wp-api` to the current WordPress path
`/jewelary/wordpress/wp-json`. If the WordPress folder changes, update the
rewrite path in `vite.config.js`.

## WordPress editing map

- **Settings > Hotel Website**: brand, homepage hero/intro copy, hero and
  gallery image URLs, footer tagline, fonts, and theme colors.
- **Hotel Rooms**: room name/title, description, excerpt, featured image, and
  room details (type, size, capacity, features).
- **Experiences**: title, description, excerpt, and featured image.
- **Hotel FAQs**: question in the title and answer in the content editor.
- **Pages > About / Contact**: page title, body copy, and featured image.
- **Inquiries**: requests submitted through the Contact form. Email
  notifications go to the WordPress administration email; configure WordPress
  mail/SMTP if local email delivery is unavailable.
- **Media > Add New**: upload images, then select them as featured images or
  copy their URLs into Hotel Website settings.

Room, experience and FAQ records must be published before the public REST API
returns them. If WordPress is unavailable, the frontend shows a connection
notice and uses preview content for the room/experience sections.

For production, set `VITE_WORDPRESS_API_URL` to the public WordPress REST API
base (ending in `/wp-json/wp/v2`) and define the exact frontend origin as
`HOTEL_FRONTEND_ORIGIN` in `wp-config.php` to allow REST requests from that
origin. The Vite proxy is for local development only.
