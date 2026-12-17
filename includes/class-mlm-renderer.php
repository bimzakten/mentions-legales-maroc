<?php
/**
 * Rendu du bloc de mentions légales et shortcode.
 *
 * @package Mentions_Legales_Maroc
 */

// Sécurité : on interdit l'accès direct au fichier PHP.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Classe MLM_Renderer.
 *
 * Construit le HTML du bloc de mentions à partir des réglages, puis
 * l'expose via le shortcode [mentions_legales].
 */
class MLM_Renderer {

	/**
	 * Enregistre le shortcode.
	 *
	 * @return void
	 */
	public static function init() {
		add_shortcode( 'mentions_legales', array( __CLASS__, 'shortcode' ) );
	}

	/**
	 * Liste des mentions à afficher, dans l'ordre.
	 *
	 * Les champs vides sont ignorés : si l'utilisateur n'a pas renseigné
	 * son numéro de patente, la ligne n'apparaît pas du tout.
	 *
	 * @param string $ice_client ICE du client, facultatif (vente entre entreprises).
	 * @return array Tableau libellé => valeur.
	 */
	public static function get_lines( $ice_client = '' ) {
		$settings = MLM_Settings::get();
		$lines    = array();

		if ( ! empty( $settings['raison_sociale'] ) ) {
			$lines[ __( 'Raison sociale', 'mentions-legales-maroc' ) ] = $settings['raison_sociale'];
		}

		$adresse = trim( $settings['adresse'] . ' ' . $settings['ville'] );
		if ( '' !== $adresse ) {
			$lines[ __( 'Adresse', 'mentions-legales-maroc' ) ] = $adresse;
		}

		if ( ! empty( $settings['ice'] ) ) {
			$lines[ __( 'ICE', 'mentions-legales-maroc' ) ] = $settings['ice'];
		}

		if ( ! empty( $settings['if'] ) ) {
			$lines[ __( 'Identifiant fiscal (IF)', 'mentions-legales-maroc' ) ] = $settings['if'];
		}

		if ( ! empty( $settings['rc'] ) ) {
			$lines[ __( 'Registre du commerce (RC)', 'mentions-legales-maroc' ) ] = $settings['rc'];
		}

		if ( ! empty( $settings['patente'] ) ) {
			$lines[ __( 'Patente', 'mentions-legales-maroc' ) ] = $settings['patente'];
		}

		if ( ! empty( $settings['tva'] ) ) {
			$lines[ __( 'Numéro de TVA', 'mentions-legales-maroc' ) ] = $settings['tva'];
		}

		if ( ! empty( $settings['telephone'] ) ) {
			$lines[ __( 'Téléphone', 'mentions-legales-maroc' ) ] = $settings['telephone'];
		}

		if ( ! empty( $settings['email'] ) ) {
			$lines[ __( 'Email', 'mentions-legales-maroc' ) ] = $settings['email'];
		}

		$ice_client = trim( (string) $ice_client );
		if ( '' !== $ice_client ) {
			$lines[ __( 'ICE du client', 'mentions-legales-maroc' ) ] = $ice_client;
		}

		return $lines;
	}

	/**
	 * Construit le HTML du bloc.
	 *
	 * @param array $args {
	 *     @type string $titre      Titre à utiliser. Vide = titre des réglages.
	 *     @type bool   $sans_titre Masque le titre.
	 *     @type string $ice_client ICE du client, facultatif.
	 *     @type string $classe     Classe CSS supplémentaire.
	 * }
	 * @return string HTML échappé, ou chaîne vide si aucune mention n'est enregistrée.
	 */
	public static function get_block( $args = array() ) {
		$args = wp_parse_args(
			$args,
			array(
				'titre'      => '',
				'sans_titre' => false,
				'ice_client' => '',
				'classe'     => '',
			)
		);

		$lines = self::get_lines( $args['ice_client'] );

		// Rien n'est renseigné : on n'affiche pas de bloc vide.
		if ( empty( $lines ) ) {
			return '';
		}

		$settings = MLM_Settings::get();

		// Titre : celui du shortcode s'il est fourni, sinon celui des réglages.
		$titre = '' !== $args['titre'] ? $args['titre'] : $settings['titre_bloc'];

		if ( $args['sans_titre'] || empty( $settings['afficher_titre'] ) ) {
			$titre = '';
		}

		$classes = 'mlm-mentions';
		if ( ! empty( $args['classe'] ) ) {
			$classes .= ' ' . $args['classe'];
		}

		$html  = '<div class="' . esc_attr( $classes ) . '">';
		$html .= '<dl class="mlm-mentions__liste">';

		if ( '' !== $titre ) {
			$html .= '<dt class="mlm-mentions__titre"><strong>' . esc_html( $titre ) . '</strong></dt><dd></dd>';
		}

		foreach ( $lines as $label => $value ) {
			$html .= '<dt>' . esc_html( $label ) . '</dt><dd>' . esc_html( $value ) . '</dd>';
		}

		$html .= '</dl>';
		$html .= '</div>';

		return $html;
	}

	/**
	 * Version texte brut du bloc, pour les emails en texte simple.
	 *
	 * @param string $ice_client ICE du client, facultatif.
	 * @return string
	 */
	public static function get_plain_text( $ice_client = '' ) {
		$lines = self::get_lines( $ice_client );

		if ( empty( $lines ) ) {
			return '';
		}

		$output = '';
		foreach ( $lines as $label => $value ) {
			$output .= $label . ' : ' . $value . "\n";
		}

		return $output;
	}

	/**
	 * Callback du shortcode [mentions_legales].
	 *
	 * @param array $atts Attributs du shortcode.
	 * @return string
	 */
	public static function shortcode( $atts ) {
		$atts = shortcode_atts(
			array(
				'titre'      => '',
				'sans_titre' => '',
				'ice_client' => '',
				'classe'     => '',
			),
			$atts,
			'mentions_legales'
		);

		$sans_titre = in_array( strtolower( (string) $atts['sans_titre'] ), array( '1', 'oui', 'yes', 'true' ), true );

		return self::get_block(
			array(
				'titre'      => sanitize_text_field( $atts['titre'] ),
				'sans_titre' => $sans_titre,
				'ice_client' => sanitize_text_field( $atts['ice_client'] ),
				'classe'     => sanitize_html_class( $atts['classe'] ),
			)
		);
	}
}
