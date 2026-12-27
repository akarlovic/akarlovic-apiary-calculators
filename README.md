=== Akarlovic – Apiary Calculators ===
Contributors: akarlovic64
Tags: beekeeping, honey, calculator, apiculture, multilingual
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 2.4.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Ten multilingual beekeeping calculators for production, profitability, feeding, transport, equipment and more.

== Description ==

Akarlovic – Apiary Calculators provides ten interactive calculators for beekeepers. Calculations run locally in the visitor's browser, with responsive layouts and eleven shortcodes.

Supported languages: Croatian, English, German, Slovenian, Italian, Serbian (Cyrillic), Bosnian, Macedonian, Hungarian and Ukrainian.

* `[pcelarstvo_isplativost]` – Beekeeping profitability
* `[pcelarstvo_cijena_meda]` – Minimum honey selling price
* `[pcelarstvo_sirup]` – Sugar syrup preparation
* `[pcelarstvo_selidba]` – Apiary transport costs
* `[pcelarstvo_zimske_zalihe]` – Winter food reserve estimates
* `[pcelarstvo_varoa]` – Varroa infestation in adult bee samples
* `[pcelarstvo_ulaganje]` – Apiary establishment investment
* `[pcelarstvo_amortizacija]` – Equipment depreciation
* `[pcelarstvo_vlaga_meda]` – Estimated moisture of blended honey
* `[pcelarstvo_proizvodi]` – Bee product revenue
* `[pcelarstvo_kalkulatori]` – All ten calculators

The default language follows the WordPress site language (English fallback). Administrators can override the language for both calculators and plugin settings and can allow visitors to change the calculator language. Developer credit and the developer website link are optional and disabled by default. Financial calculations use euros. Default inputs are illustrative; results are estimates, not veterinary, tax or legal advice.

= Hrvatski opis =

Deset besplatnih interaktivnih pčelarskih kalkulatora na deset jezika. Izračunajte isplativost proizvodnje, minimalnu cijenu meda, vrijednost vlastitog rada, troškove selidbe, ulaganja, amortizaciju, omjer sirupa, zimske zalihe, infestaciju varoom, vlagu meda i prihode od pčelinjih proizvoda.

Postavke su dostupne u izborniku Beekeeping Tools. Potpis autora i poveznica na njegovu stranicu mogu se dobrovoljno uključiti; zadano su isključeni. Početne vrijednosti su ilustrativne.

= Author and support =

* Author: Antun Karlovic
* Website: https://pcelarstvo.hr
* Email: antun.karlovic@gmail.com
* GitHub profile: https://github.com/akarlovic

= Source code =

All editable PHP, JavaScript, CSS and JSON source files are included in the plugin. No build tools or compilation are required.

= External services and privacy =

Calculator inputs are processed in the browser and are not submitted by the plugin to a remote service. The plugin stores administrator preferences in WordPress. It does not set calculator cookies.

Updates use the native WordPress update system. The plugin does not contact a private update server. Updates require publication in the official plugin directory.

== Installation ==

1. Upload the plugin ZIP through Plugins > Add New > Upload Plugin, or extract the plugin directory into wp-content/plugins/.
2. Activate the plugin.
3. If upgrading from the old plugin, deactivate it before activating this renamed version. Open Beekeeping Tools in the WordPress administration menu and save your preferences.
4. Add a Shortcode block to a page or post and paste one of the shortcodes above.
5. Preview the page and verify the calculations before publishing.

== Frequently Asked Questions ==

= Can visitors change the language? =

Yes, if the administrator enables the language selector.

= Can I use several calculators on one page? =

Yes. Use individual shortcodes or the combined shortcode.

= Are the results official recommendations? =

No. They are illustrative calculations based on user inputs. Winter reserves and Varroa results require appropriate professional interpretation. Honey moisture estimates do not establish legal compliance or food safety.

= How do automatic updates work? =

Manage automatic updates exclusively in the native WordPress Plugins menu. Manual updates: https://wordpress.org/plugins/. Updates are available after publication in the directory, subject to WordPress and hosting policies.

= Does the plugin collect calculator inputs? =

No. Calculations run in the browser. See External services and privacy for information about update requests.

== Changelog ==

= 2.4.1 =
* Cleaned production package; editable source is included and no build tools are required.


= 2.4.0 =
* Renamed plugin and text domain.
* Made public developer credit and website link opt-in.
* Preserved calculator formulas, shortcodes and existing language preferences.
* Added source and license documentation.

= 2.3.5 =
* Updated the public plugin name and attribution to Beekeeping Online for international users.
* Preserved existing shortcodes and plugin identifiers.

= 2.3.4 =
* Added WordPress 7.2 compatibility header based on developer-reported testing of version 2.3.1.


= 2.3.3 =
* Removed the duplicate automatic update control and synchronization code.
* Automatic updates are managed exclusively in the WordPress Plugins menu.

= 2.3.2 =
* Added explicit translation domain and escaped shortcode copy controls.

= 2.3.1 =
* Removed private update server integration.
* Added native WordPress automatic update setting and translated update notice.

= 2.3.0 =
* English plugin and menu names.
* Automatic site language detection and multilingual plugin administration.
* Existing explicit language settings are preserved.

= 2.2.2 =
* Added copy buttons and accessible confirmation messages for all eleven shortcodes in the administration screen.

= 2.2.1 =
* Added WordPress-format readme.txt documentation.
* Updated release and asset version identifiers.

= 2.2.0 =
* Added annual work hours and hourly rate to calculate own labor value.
* Added a separate road toll cost to the transport calculator.
* Revised hive, bee colony and equipment investment labels.

= 2.1.0 =
* Added Serbian Cyrillic, Bosnian, Macedonian, Hungarian and Ukrainian.
* Made portal attribution permanent and included the WordPress site name.

= 2.0.0 =
* Added five-language support and a dedicated administration menu.
* Added private update checking and optional automatic installation.

= 1.0.0 =
* Initial release with ten calculators and eleven shortcodes.

== Upgrade Notice ==

= 2.4.0 =
Deactivate the old plugin before installing and activating the renamed plugin. Existing shortcodes and language preferences are retained. Public credits are off until enabled.

= 2.3.1 =
Uses native WordPress updates only. Review the automatic update setting after upgrading.

= 2.3.0 =
Adds automatic site language detection and translated plugin settings. Select Automatic to replace an existing explicit language preference.

= 2.2.2 =
Adds one-click shortcode copying. Existing settings and shortcodes are unchanged.

= 2.2.1 =
Adds standard plugin documentation. Existing calculator shortcodes and settings are unchanged.

