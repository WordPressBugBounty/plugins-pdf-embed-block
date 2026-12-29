=== PDF Embed Block – share documents right inside your posts ===
Contributors: bplugins, abuhayat, taninrahman, freemius
Donate link: https://www.buymeacoffee.com/abuhayat
Tags: block, pdf, embed pdf, display pdf, pdf embedder
Requires at least: 6.5
Tested up to: 7.2
Stable tag: 1.3.5
Requires PHP: 7.1
License: GPLv3 or later
License URI: http://www.gnu.org/licenses/gpl-3.0.html

Easily embed PDF files in your WordPress posts and pages with the PDF Embed Block plugin.

== Description ==

Embedding a PDF through the Gutenberg block editor is now a breeze, thanks to the PDF Embed Block plugin. Tackling the once daunting task of PDF integration is made seamless, allowing you to effortlessly embed your PDF files directly into the block editor, ensuring a smooth and consistent experience across all browsers. This plugin leverages the robust capabilities of the Adobe PDF Viewer API to bring you a powerful and user-friendly solution.

Whether you're a content creator, educator, or business professional, the PDF Embed Block plugin empowers you to enhance your WordPress posts and pages with rich, interactive PDF content. Say goodbye to the challenges of PDF integration and embrace the simplicity and efficiency of this plugin, making your web experience both dynamic and engaging.


[**Live Demo**](https://bplugins.com/products/pdf-embed-block/#demos) | [**Try The Pro**](https://bplugins.com/products/pdf-embed-block/pricing)


= Free Features =
- **PDF Embed Block** – Easily embed PDF files in posts and pages.
- **Global Viewer Settings Profile** – Configure site-wide default viewer settings (Download, Print, Fullscreen) from the dedicated Settings page.
- **Viewer Toolbar Controls** – Show or hide Download PDF, Print PDF, and Fullscreen Mode toggles.
- **Responsive Width Control** – Adjust the width of the PDF viewer.
- **Height Control** – Set the viewer height when using Sized Container mode.
- **File Name Support** – Automatically display or edit the PDF file name.
- **Gutenberg Block Support** – Fully compatible with the WordPress block editor.
- **Shortcode Support** – Use the embed via shortcode as well.
- **Cross-Browser Compatibility** – Works smoothly across modern browsers.
- **Lightweight & Easy to Use** – Simple interface and quick setup.


= Premium Features =
- **Multiple Document Viewer Blocks** – Display PDF, Word, Excel, Google Docs, Slides and more with different viewer styles.
- **Enhanced Layout Customization** – Control padding, margin, border, and shadow.
- **More Display Styles** – Choose from multiple modern document viewer layouts.
- **Better Presentation Options** – Improve how documents appear inside your pages.
- **Includes All Free Features** – Everything available in the free version is included.


= How to use =
- First, install the PDF Embed Block plugin
- Get a free Adobe PDF Embed API client ID (API key) from [Adobe's website](https://documentcloud.adobe.com/dc-integration-creation-app-cdn/main.html?api=pdf-embed-api). **The plugin needs this key: no PDF is displayed without it.**
- Add the PDF Embed Block from the block category called "Widgets" in the Gutenberg editor.
- Paste the client ID in the block and click "Save Key". An administrator does this once, and it works for every PDF on your site.
- Upload a PDF, choose one from the Media Library, or paste its link.
- You can change block settings from the right-side settings sidebar.
- Enjoy!

* For installation help click on Installation Tab


== External Services ==

PDF Embed Block shows PDFs with Adobe's viewer, so it needs the Adobe service below. The other services are used only in your WordPress admin area. Links to our documentation, demos, pricing and support open only when you click them.

= Adobe PDF Embed API =

* **Service:** Adobe – `https://documentcloud.adobe.com`
* **What it does:** Provides the viewer that shows your PDFs. It needs a free API key (client ID) from Adobe.
* **When:** Only after an administrator saves an API key, and only where a PDF is selected in the block. Adobe's script then loads when someone opens a page that shows the PDF, and when you open that PDF's block in an editor.
* **What data is sent:** The visitor's browser loads the script from Adobe and passes it your client ID, the PDF's web address, its file name and its media ID. Adobe receives the visitor's IP address and browser details. [Adobe says](https://developer.adobe.com/document-services/docs/overview/pdf-embed-api/gettingstarted/) it also collects the address of the page, the device type, the embed mode, the PDF's size and number of pages, and loading times, and that the content of the PDF is not sent to its servers.
* **Terms of Use:** [https://www.adobe.com/legal/terms.html](https://www.adobe.com/legal/terms.html)
* **Privacy Policy:** [https://www.adobe.com/privacy/policy.html](https://www.adobe.com/privacy/policy.html)

= PDFs on other websites =

If you paste a link to a PDF on another website, the visitor's browser loads the file from that website, which receives the visitor's IP address and browser details. That website's own terms and privacy policy apply.

= Freemius =

* **Service:** Freemius – `https://wp.freemius.com` and `https://checkout.freemius.com`
* **What it does:** Handles optional usage data and the checkout for the Pro version.
* **When the opt-in screen opens:** it appears once after activation. Nothing is sent to Freemius until you choose.
* **If you click "Allow & Continue":** Freemius receives your first and last name, email address, site name and address, site language, admin address, a random site ID, and the WordPress, PHP and plugin versions.
* **If you click "Skip":** none of this data is sent.
* **If you click a purchase button:** the Freemius checkout page opens in a new tab. Its address contains only the plan, the number of sites and the billing period.
* **Terms of Service:** [https://freemius.com/terms/](https://freemius.com/terms/)
* **Privacy Policy:** [https://freemius.com/privacy/](https://freemius.com/privacy/)

= bPlugins API =

* **Service:** bPlugins – `https://api.bplugins.com`
* **What it does:** Passes the opt-in data between your site and Freemius.
* **When:** Only if you opted in: when the opt-in finishes, when the plugin is activated or deactivated, and when you change your choices with the Opt In / Opt Out link on the Plugins screen.
* **What data is sent:** The Freemius ID and keys created when you opted in. On activation, also your site name and address, language, random site ID, and the WordPress, PHP and plugin versions. On deactivation, your site address, the random site ID and the fact that the plugin is inactive. When you change your choices, your site address and the new choice.
* **Terms of Service:** [https://bplugins.com/terms-of-service/](https://bplugins.com/terms-of-service/)
* **Privacy Policy:** [https://bplugins.com/privacy-policy/](https://bplugins.com/privacy-policy/)

= WordPress.org =

* **Service:** WordPress.org – `https://ps.w.org`
* **What it does:** Provides this plugin's own icon.
* **When:** Only when an administrator opens PDF Embeds > Help & Demos.
* **What data is sent:** The administrator's browser downloads the image, so WordPress.org receives the IP address and browser details.
* **Privacy Policy:** [https://wordpress.org/about/privacy/](https://wordpress.org/about/privacy/)


== Source Code ==

You can find the source code, report bugs, and contribute to the development of this plugin on our GitHub repository: 
[**PDF Embed Block on GitHub**](https://github.com/bPlugins/pdf-embed-block-wp)

The files in the `build` folder are made from the `src` folder of that repository. The tag with the same version number as this plugin holds the exact source of this version.

= How to build =

You need Git, Node.js 22.19 or later, and npm. The plugin and bpl-tools must be in the same parent folder.

1. Download the plugin's source (replace [version] with the plugin's version number): `git clone --branch v[version] https://github.com/bPlugins/pdf-embed-block-wp.git pdf-embed-block`
2. Download bpl-tools next to it: `git clone --branch v3.2.1 https://github.com/bPlugins/bpl-tools.git`
3. Install the packages of bpl-tools: `cd bpl-tools && npm ci`
4. Install the packages of the plugin and build it: `cd ../pdf-embed-block && npm ci && npm run build`. This also creates `pdf-embed-block.zip` in the plugin's folder

= bpl-tools =

* Version: 3.2.1 (commit 93af000)
* Source / GitHub: https://github.com/bPlugins/bpl-tools/tree/v3.2.1
* License: GPL-2.0-or-later – https://www.gnu.org/licenses/gpl-2.0.html
* Purpose: Shared utility library providing admin dashboard components and common Gutenberg editor controls.
* External services: none. The parts used in this plugin make no requests of their own.

= Freemius Lite SDK =

* Version: 2.3.5, included unchanged in `vendor/freemius-lite`
* Source / GitHub: https://github.com/bPlugins/freemius-lite-sdk/tree/v2.3.5
* License: GPL-2.0-or-later – https://www.gnu.org/licenses/gpl-2.0.html
* Purpose: Shows the optional opt-in screen. Its build steps are in its own readme.
* External services: Freemius and the bPlugins API, only after you opt in. See External Services above.


= Feedback =
- Did you like this plugin? Dislike it? Do you have a feature request? [Please share your feedback with us](mailto:support@bplugins.com 'Send feedback')


### Check out the Parent Plugin of this plugin-

[**bBlocks**](https://bblockswp.com) – A blocks collection and page building tool for Gutenberg.


### Check out our other WordPress Plugins-

[**Html5 Video Player**](https://bplugins.com/products/html5-video-player/) – Display videos as single and playlist in multiple skins.

[**PDF Poster**](https://bplugins.com/products/pdf-poster/) – Display/Embed PDF files with different styles.

[**Html5 Audio Player**](https://bplugins.com/products/html5-audio-player/) – Listen audios with awesome visuals.

[**Panorama**](https://bplugins.com/products/panorama/) – Displays panoramic images/videos easily on your WordPress site.

[**3D Viewer**](https://bplugins.com/products/3d-viewer/) – Embed 3D models and 3D products with interaction.

[**Advanced Post Block**](https://bplugins.com/products/advanced-post-block/) – Show posts and custom posts in different layouts.


== Installation ==

= Required: a free Adobe API key =
This plugin shows PDFs with the Adobe PDF Embed API, so you must register with Adobe for a free client ID (API key). No PDF is displayed without it.

1. Install and activate the plugin in one of the ways below
2. Get a free Adobe PDF Embed API client ID from [Adobe's website](https://documentcloud.adobe.com/dc-integration-creation-app-cdn/main.html?api=pdf-embed-api). Adobe asks for your website's domain: enter the domain where the PDFs will be shown
3. Add the **PDF Embed** block to a page or post, paste the client ID in the block and click **Save Key**. You must be an administrator, and you only need to do this once

= From Gutenberg Editor: =
1. Go to the WordPress Block/Gutenberg Editor
2. Search For **PDF Embed**
3. Click on the **PDF Embed** to add the block

= Download & Upload: =
1. Download the **PDF Embed Block** plugin (*.zip file*)
2. In your admin area, go to the Plugins menu and click on **Add New**
3. Click on **Upload Plugin** and choose the **`pdf-embed-block.zip`** file and click on **Install Now**
4. Activate the plugin and Enjoy!

= Manually: =
1. Download and upload the **PDF Embed Block** plugin to the **`/wp-content/plugins/`** directory
2. Activate the plugin through the Plugins menu in WordPress


== Frequently Asked Questions ==

= Do I need an Adobe API key? =

Yes. The plugin needs a free Adobe PDF Embed API client ID, and no PDF is displayed without it. [Get one from Adobe](https://documentcloud.adobe.com/dc-integration-creation-app-cdn/main.html?api=pdf-embed-api), then paste it in the block.

= Is PDF Embed Block free? =

Yes, PDF Embed Block is a free Gutenberg block plugin.

= Does it work with any WordPress theme? =

Yes, it will work with any standard WordPress theme.

= Can I change block settings? =

Yes, you can change block settings from the Gutenberg block editor's right sidebar.

= How many times can I reuse a block? =

You can use unlimited times as you want.

= Where can I get support? =

You can post your questions on the [support forum here](https://wordpress.org/support/plugin/pdf-embed-block/)


== Screenshots ==

1. Add Block
2. Settings Configuration
3. Preview - ( PDF Embed )
4. Preview - ( 3D Flipbook Viewer )
5. Preview - ( Sleek PDF Viewer )
6. Preview - ( Native PDF Viewer )
7. Preview - ( Mozilla PDF Viewer )
8. Preview - ( Doc Embedder )
9. Preview - ( Word Viewer )
10. Preview - ( Excel Embedder )
11. Preview - ( Excel Viewer )
12. Preview - ( Google Docs Viewer )
13. Preview - ( Google Sheets )
14. Preview - ( Google Slides )
15. Preview - ( Powerpoint Embedder )
16. Preview - ( Powerpoint Viewer )
17. Shortcode Generator


== Changelog ==

= 1.3.5 - 29 Dec, 2026 =
* **Security:** Block sizes, alignment and PDF links are now checked before they are used, so a user with limited access can no longer change how a page looks.
* **Privacy:** Adobe's viewer script now loads only after you save an API key and select a PDF.
* **Privacy:** The Welcome, Pricing, Feature Comparison and Our Plugins pages no longer load images or data from our servers.
* **Added:** A note on the Settings page, and steps in the readme, for the free Adobe API key that the plugin needs.
* **Added:** A full list of the external services the plugin uses, and its build steps, in the readme.
* **Improved:** The block editor script is much smaller, so the editor loads faster.
* **Improved:** Updated Freemius Lite SDK to 2.3.5. The free version no longer deactivates the Pro version.
* **Changed:** Blocks saved with the Pro-only Lightbox or Full Window mode, or with custom spacing, border or shadow, now show the standard viewer.
* **Fixed:** The block crashed on the Widgets screen.
* **Fixed:** The shortcode caused a fatal error when its ID was missing or its post was empty.
* **Fixed:** One block with broken data stopped every PDF on the page from loading.
* **Removed:** The promotional banner on the WordPress Dashboard.
* **Tested:** Compatible with WordPress 7.2.

= 1.3.3 - 08 Aug, 2026 =
* **Added:** Global PDF Viewer Settings Profile to configure default Download, Print, and Fullscreen options site-wide.
* **Added:** Dedicated Settings submenu page under the PDF Embeds menu in WP Admin.
* **Improved:** Unlocked Show Download PDF, Show Print PDF, and Show Fullscreen Mode options for all free users.

= 1.3.2 - 13 Jul, 2026 =
* **Added:** Elementor getting started instructions.

= 1.3.1 - 14 June, 2026 =
* **Updated:** Modernized the admin settings dashboard layout.

= 1.3.0 - 03 June, 2026 =
* **Feature:** Added "Delete Data on Uninstall" setting in the admin settings dashboard to safely clear custom post data and API keys on plugin deletion.
* **Updated:** Redesigned the shortcode copy-to-clipboard UI column in the print CPT admin table for a better user experience.
* **Improved:** Enhanced block editor canvas compatibility. The PDF viewer now loads and renders correctly inside Gutenberg's isolated editor canvas iframe.
* **Improved:** Unlocked previously locked pro fields in the Gutenberg editor and introduced a clean, non-intrusive notices UI to display premium feature requirements.
* **Fixed:** Resolved block focus loss and selection issues inside Gutenberg by preventing the PDF iframe from stealing focus, ensuring the block settings panel remains open.
* **Fixed:** Resolved the "DivId is not present in HTML document" console error caused by character sanitization mismatches with the Adobe PDF Embed SDK.

= 1.2.5 - 13 Apr, 2026 =
* **Fixed:** Minor bug fixes and general optimizations for smoother performance.

= 1.2.4 - 31 Mar, 2026 =
* **Fixed:** PDF Embed issue where viewer appeared blank if "PDF File Name" was not set.
* **Improved:** Eliminated Mozilla Viewer security and CORS errors by switching to a locally hosted PDF.js implementation.

= 1.2.3 - 24 Mar, 2026 =
* Resolved an issue where the free version incorrectly prompted for a premium license key during automatic updates.

= 1.2.2 - 15 Mar, 2026 =
* Update admin dashboard

= 1.2.1 - 14 Mar, 2026 =
* Added ‘Get All Features’ popover for Pro blocks

= 1.2.0 - 08 Mar, 2026 =
* Added 13 new document viewer blocks.
* Added advanced viewer options (Download, Print, Fullscreen).
* Added layout customization options (Padding, Margin, Border, Shadow).
* Improved dashboard and block UI.
* Performance improvements.

= 1.0.2 =
* Fix issue

= 1.0.1 =
* API key settings

= 1.0.0 =
* Initial Release.