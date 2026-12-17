=== Mentions légales Maroc pour factures ===
Contributors: bimzakten
Tags: facture, maroc, ice, woocommerce, mentions-legales
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Displays Moroccan legal mentions (company name, ICE, IF, RC, patente, VAT) on your invoices, with a shortcode and WooCommerce support.

== Description ==

This plugin displays a block of Moroccan legal mentions that you can place on your invoices, quotes, or any page of your site. The user interface is in French, since that is the language used by Moroccan businesses for invoicing.

Fields available in the settings:

* Company name
* Address and city
* ICE (identifiant commun de l'entreprise)
* Tax identifier (IF)
* Trade register number (RC)
* Patente (business tax article number)
* VAT number
* Phone and email
* Block title, shown or hidden

= Two ways to use it =

1. The shortcode `[mentions_legales]` prints the block wherever you place it: invoice page, email template, post. Optional attributes: `titre="..."`, `sans_titre="1"`, `ice_client="..."`, `classe="..."`.

2. When WooCommerce is active, the block is added automatically to order emails and to the order confirmation page. An optional "customer ICE" field can be added to the checkout form; it is saved with the order and printed in the block. Each automatic display can be turned off in the settings.

Without WooCommerce the plugin works normally: the shortcode stays available and no error is shown.

= Legal basis (Morocco) =

The mentions follow the Moroccan rules. References are to the Code général des impôts (CGI):

* **Article 145-III**: mandatory mentions on invoices (seller identity, tax identifier and business tax article number, date of the transaction, customer name and address, prices and quantities, VAT amount).
* **Article 145-III-4°**: the invoice must show "les nom, prénoms ou raison sociale et adresse des acheteurs ou clients et leur identifiant commun de l'entreprise" (the customer's name or company name, address and ICE). This wording comes from article 8 of finance law no. 68-17 for the 2018 budget year and applies to transactions of financial years opened on or after 1 January 2019.
* **Article 145-VIII**: taxpayers must mention their ICE on the invoices or equivalent documents they issue to their customers, and on their tax returns. This paragraph was added by article 8 of finance law no. 70-15 for the 2016 budget year; the tax administration (DGI) set 1 July 2016 as the effective date of the ICE mention on invoices (circular note of 14 January 2016).
* **Article 198 ter**: a breach of article 145-VIII is subject to a fine of 100 dirhams per omission or inaccuracy.
* **Article 99-A**: the standard VAT rate is 20%.
* **Code de commerce (law no. 15-95), article 49**: any person registered in the trade register must show the number and place of registration on their invoices.

Two practical notes:

* A private individual has no ICE, so the "customer ICE" line only appears when an ICE was entered.
* The plugin does not calculate VAT. It prints identifiers and your VAT number; amounts and rates remain handled by WooCommerce or by your invoicing software.

This plugin is a data entry and display tool. It does not replace advice from an accountant, and the quoted texts may change.

= Privacy =

The plugin stores no personal data beyond the fields you enter yourself in the settings, kept in your site's options table. It makes no external network requests, sends nothing to a third party, and adds no telemetry.

== Installation ==

1. In the WordPress admin, go to Plugins > Add New, upload the ZIP file and activate the plugin.
2. Open Settings > Mentions légales Maroc and fill in your details (company name, ICE, IF, RC, patente, VAT, address, contact).
3. Place the shortcode `[mentions_legales]` in the page or template that should display the mentions.
4. If you use WooCommerce, check the two WooCommerce options at the bottom of the settings page.

Manual installation: copy the plugin folder into `wp-content/plugins/`, then activate it from the Plugins screen.

== Frequently Asked Questions ==

= Where do I find my ICE? =

The ICE is a 15-digit number assigned to a business. It appears on your administrative and tax documents, including the returns filed with the tax administration.

= Is the customer ICE mandatory? =

Article 145-III-4° of the CGI asks for the customer's ICE on the invoice. A private individual has none: leave the field empty and the line will not appear. The checkout field remains optional.

= What happens when a field is empty? =

Empty fields are skipped. If no field is filled in, no block is printed at all, so no empty box appears on your pages.

= Does the plugin work without WooCommerce? =

Yes. The shortcode works on any WordPress site. WooCommerce code is only loaded when WooCommerce is active.

= Does the plugin calculate VAT? =

No. It prints your identifiers and your VAT number. Amounts and rates remain handled by WooCommerce or your invoicing software.

= Can I change the block title? =

Yes. The title is set in the settings ("Titre du bloc") and can be replaced per use with the `titre="..."` attribute, or hidden with `sans_titre="1"`.

= Where is my data stored? =

Only in your WordPress database, in the `mlm_settings` option. Nothing is sent outside.

== Changelog ==

= 1.0.0 =
* Initial release.
* Settings page "Settings > Mentions légales Maroc" (company name, ICE, IF, RC, patente, VAT, address, city, phone, email).
* Shortcode `[mentions_legales]` with `titre`, `sans_titre`, `ice_client` and `classe` attributes.
* Automatic display in WooCommerce order emails and on the order confirmation page, can be turned off.
* Optional "customer ICE" checkout field, saved with the order, can be turned off.
* Compatible with WooCommerce orders stored in custom tables (HPOS).

== Upgrade Notice ==

= 1.0.0 =
First public release.
