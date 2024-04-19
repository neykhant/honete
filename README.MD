# Installation

- Install the wordpress in [LocalWP](https://localwp.com/) by downloading [this blue print](https://drive.google.com/drive/folders/1yBcV8aBw4QXZFc_x7LEvuW0ANoUlQ5Rc?usp=sharing) and copy it to `~/Library/Application Support/Local by Flywheel/blueprints` (mac) or `%AppData%\Local by Flywheel\blueprints` (window). Then, setup the new wordpress website using blueprint. These plugins are included.
  - Advanced Custom Fields PRO - Licensed
  - Advanced Editor Tools 
  - Search & Filter Pro
  - Rank Math SEO with AI Best SEO Tools
  - SVG Support
  - Wordfence Security
  - WP All Import - ACF Add-On
  - WP All Import Pro
  - WP Mail SMTP
  - WP Migrate - Licensed
  - WP Rocket
  - WPForms - Licensed
  - WPForms Multilingual
  - WPML Multilingual CMS
  - WPML String Translation
  - Yoast Duplicate Post

# Development 

1. Start the website in local
2. Run `npm install`
3. Run `npm watch`

# Deployment 

## These steps only need to do in first time deployment

1. Setup the wordpress default in the server and configure the database.
2. Install WP Migrate with license key and allow push from it 
3. Push it directly from the most updated LocalWP setup. Please select like below.
   - [x] Database and keep as default
   - [x] Media Folder
   - [ ] Theme (Don't select it, as we will git pull from the server)
   - [x] Plugins
4. After that, please go to `<WODPRESS_DIRECTORY>/wp-content/themes` and git pull your projects
5. Build the CSS and Javascript in your computer and upload to `<WODPRESS_DIRECTORY>/wp-content/themes/<THEME>` 

## Follow these steps for continous updates and deployment 

1. Git pull from `<WODPRESS_DIRECTORY>/wp-content/themes/<THEME>` 
2. Build the CSS and Javascript in your computer and upload to `<WODPRESS_DIRECTORY>/wp-content/themes/<THEME>` 

# Live Checklist

- [ ] All payments must be linked with client accounts.
- [ ] Under `Settings > Reading` and uncheck `Discourage search engines from indexing this site` 
- [ ] Update the theme name to be client website name.
- [ ] Update the theme folder client to be client name and reactivate it Dashboard.
- [ ] Replace the screenshot with client logo.
- [ ] Update the backend login url to be `letadminin`. Can use `WPS Hide Login`. 
- [ ] Update the backend login logo to client logo. Use `resources/php/update-dashboard-logo.php` and change the `background-image`.
- [ ] Enable `WP Rocket` if there is optimization in Project Quotation.
- [ ] Enable `Wordfence` and configure it. 
- [ ] Enable Rank MATH SEO.