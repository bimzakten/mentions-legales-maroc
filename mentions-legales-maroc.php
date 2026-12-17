<?php
/**
 * Plugin Name:       Mentions légales Maroc pour factures
 * Plugin URI:        https://github.com/bimzakten/mentions-legales-maroc
 * Description:       Affiche les mentions légales marocaines (raison sociale, ICE, IF, RC, patente, TVA) sur vos factures : shortcode [mentions_legales] et affichage automatique dans WooCommerce.
 * Version:           1.0.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Bimz Akten
 * Author URI:        https://github.com/bimzakten
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       mentions-legales-maroc
 * Domain Path:       /languages
 *
 * @package Mentions_Legales_Maroc
 */

// Sécurité : on interdit l'accès direct au fichier PHP.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Version de l'extension.
define( 'MLM_VERSION', '1.0.0' );
// Chemin du fichier principal (utile pour les hooks et la compatibilité WooCommerce).
define( 'MLM_PLUGIN_FILE', __FILE__ );
// Chemin du dossier de l'extension, avec slash final.
define( 'MLM_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
// Nom de l'option unique qui stocke tous les réglages.
define( 'MLM_OPTION_NAME', 'mlm_settings' );

// Chargement des classes internes.
require_once MLM_PLUGIN_DIR . 'includes/class-mlm-settings.php';
require_once MLM_PLUGIN_DIR . 'includes/class-mlm-renderer.php';
require_once MLM_PLUGIN_DIR . 'includes/class-mlm-woocommerce.php';

/**
 * Démarre l'extension une fois tous les autres plugins chargés.
 *
 * On attend `plugins_loaded` pour que WooCommerce (chargé après nous,
 * par ordre alphabétique) ait déjà déclaré sa classe : c'est ce qui permet
 * de détecter sa présence sans provoquer d'erreur.
 *
 * @return void
 */
function mlm_bootstrap() {
	// Les traductions sont chargées automatiquement par WordPress :
	// l'en-tête « Domain Path: /languages » suffit pour les fichiers .mo fournis
	// avec l'extension, et les traductions de wordpress.org sont chargées à la demande.

	// Page de réglages dans l'administration.
	MLM_Settings::init();

	// Shortcode [mentions_legales].
	MLM_Renderer::init();

	// Intégration WooCommerce : ne fait rien si WooCommerce est absent.
	MLM_WooCommerce::init();
}
add_action( 'plugins_loaded', 'mlm_bootstrap', 20 );
