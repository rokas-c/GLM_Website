# Gedimino lituanistinė mokykla

**GLM Starter** is a custom WordPress theme for Gediminas Lithuanian Cultural School in Mundelein, Illinois. The Lithuanian-language site helps families explore Saturday classes, register for the school year and follow news from the school community.

![Desktop homepage with the school crest on a Lithuanian tricolor background](docs/screenshots/home.jpg)

## On mobile

| Navigation | Programs and age groups | Community and quick links |
| :---: | :---: | :---: |
| ![Open menu on the school homepage](docs/screenshots/menu.jpg) | ![Lithuanian classes, age groups and Saturday hours](docs/screenshots/programos.jpg) | ![School community photo and links to registration, news and contact details](docs/screenshots/community.jpg) |

These screenshots come from a local WordPress installation using the theme’s starter content.

## Run locally

Use a fresh WordPress installation. The theme includes PHP templates, styles, images and starter content. WordPress supplies the dashboard and database. No front-end build is required.

> [!IMPORTANT]
> On the first administrator visit, the theme creates pages, assigns the home and news pages, and rebuilds the primary menu. It can replace existing contact and sponsor content and move the separate support page to drafts. Back up an existing site before activating the theme.

1. From the WordPress installation directory, run `git clone https://github.com/rokas-c/GLM_Website.git wp-content/themes/glm-starter`. Alternatively, extract the repository into `wp-content/themes/glm-starter/` with `style.css` directly inside that folder.
2. In **Appearance → Themes**, activate **GLM Starter**. Open the dashboard as an administrator to finish setting up the pages and menu.
3. Open the homepage. Check that **Registracija** opens the registration page and **Naujienos** opens the news archive. **Apie mus** redirects to **Istorija**.

## Updating the site

| To change | Where to edit |
| --- | --- |
| School year, homepage introduction and quick links | `front-page.php` |
| Programs, registration form link, sponsors and contact page | **Pages** in WordPress |
| News articles and featured images | **Posts** in WordPress. The archive uses `index.php` and individual articles use `single.php`. |
| Menu hierarchy | **Appearance → Menus** after initial setup |
| School name, footer contacts and social links | `header.php` and `footer.php` |
| Colors, typography and responsive layouts | `style.css`. The theme loads Fraunces and Work Sans from Google Fonts. |

The setup routines in `functions.php` track completed changes with the `glm_starter_content_version` option. Edit existing pages in WordPress after setup. Changing the starter text alone will not update them.

## Before publishing

- Check the school year on both the homepage and registration page. Verify the form link, contact details and payment information. The starter gallery and calendar pages still need content.
- The current `assets/navigation.js` is a macOS file alias. The mobile menu opens, but its nested links stay hidden. Restore the JavaScript source and check **Apie mus → Programos** and **Galerija → Kalendorius** on a phone.

## Photos and content

The school’s photographs and other content are used with permission. That permission does not extend to reuse by others.
