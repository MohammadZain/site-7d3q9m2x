# Game Cure Studio WordPress Theme

A responsive classic WordPress theme for the Game Cure Studio 3D landing page. It includes the supplied studio logo and Google Play badge, a black-and-teal palette, square Google Play app icons, a custom home page, a privacy policy page linked in the footer, and collapsible tablet/mobile navigation. Embedded media, tables, and long text in WordPress page content adapt to narrow screens.
The theme serves the bundled `app-ads.txt` at the site root (`https://gamecurestudio.com/app-ads.txt`) through WordPress.

The public source repository is [site-7d3q9m2x](https://github.com/MohammadZain/site-7d3q9m2x). The theme checks its latest GitHub release and offers newer versions through the WordPress theme updater, with a short cache for release discovery.
The homepage hero and Games section copy are managed in **GC-Plugin**. When GCPlugin is active and a featured game is configured, the hero also displays that game's details. Featured photos are cropped to a square (1:1) in the hero. The homepage displays four manually maintained counters from GC-Plugin, animated on page load. The optional **Top Bar Buttons** settings replace the theme navigation with configurable text links, and the **Games** settings manage the homepage game cards. GC-Plugin-created WordPress pages and the Privacy Policy page use the theme's wide page layout and header/footer. Without saved game-card settings, the theme keeps its built-in game cards.

The homepage Games section displays four cards per row on wide screens, two per row on tablets, and one per row on mobile. GC-Plugin game cards display selected Android, iOS, and Steam availability as accessible platform icons.
The Studio section includes a **Full Story** button linking to `https://gamecurestudio.com/ourstory`.
With GC-Plugin active, the `/news/` archive uses a blog-style layout with a **Latest News** badge on the newest post, cover images, short descriptions, 10 items per page, numbered pagination, and matching full-article pages. News articles can include multiple images that are automatically spaced between paragraphs and resized to fit the article.
Use **Appearance → Themes → Check for theme updates** to bypass cached release data and force an immediate GitHub check.

## Install

1. Zip the `game-cure-studio` folder, or upload it to `wp-content/themes/` with your hosting File Manager.
2. In WordPress, open **Appearance → Themes** and activate **Game Cure Studio**.
3. Optionally add a custom logo or set a WordPress menu under **Appearance → Customize** or **Appearance → Menus**.
4. Visit the site homepage. The theme displays the studio landing page automatically.

The theme requires WordPress 6.0+ and PHP 7.4+. It has no plugin or database requirements beyond WordPress itself.

## Publishing an update

1. Update the `Version` value in `style.css`.
2. Commit and push the changes to the `main` branch.
3. Create and push a matching version tag, for example `git tag v1.0.1` followed by `git push origin v1.0.1`.
4. GitHub Actions verifies the tag, builds `game-cure-studio.zip`, and attaches it to a GitHub Release.
5. In WordPress, enable **Automatic updates** for the theme under **Appearance → Themes** to install future releases automatically. Otherwise, WordPress will show the update as available.
