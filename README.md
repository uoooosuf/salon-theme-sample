# Salon theme sample

A sample WordPress theme for a fictional salon. It is not a client project. Built in December 2026 with Claude as a coding assistant.

| Tool | Where to look |
|---|---|
| Tailwind CSS | `front-page.php`, `tailwind.config.js`, `src/tailwind.css` |
| Sass | `src/scss/` (variables, mixins and the booking form styles) |
| ACF Pro | `acf-json/` and `inc/content.php` (services and questions as repeaters) |
| Gravity Forms | `inc/forms.php` (date check, then send the booking to a CRM) |
| HTML email | `email/appointment-reminder.html` (Mailchimp tags, Outlook button) |
| Schema markup | `inc/schema.php` |

## Run it

1. `npm install`, then `npm run build`.
2. Zip the folder without `node_modules` and install it as a theme on a test site.
3. Set a static front page. With ACF Pro active, sync the "Home page" field group.
4. In Gravity Forms, make a form with fields whose Admin Labels are `name`, `email`, `phone`, `service` and `date`. Set the date format to `yyyy-mm-dd`.
5. In `wp-config.php`, set `SALON_FORM_ID` and, if you have one, `SALON_CRM_WEBHOOK`.

## Tested

The date check, CRM message, error note and schema were tested with stand-in WordPress functions, and the page and email were viewed at desktop and phone width. Not yet tested on a live WordPress site with the paid plugins, or in Outlook.
