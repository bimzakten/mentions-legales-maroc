<?php
/**
 * Intégration WooCommerce : emails, page de confirmation, champ ICE client.
 *
 * @package Mentions_Legales_Maroc
 */

// Sécurité : on interdit l'accès direct au fichier PHP.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Classe MLM_WooCommerce.
 *
 * Tout est conditionné à la présence de WooCommerce : sans lui, la classe
 * ne branche aucun hook et l'extension continue de fonctionner avec le
 * shortcode uniquement.
 */
class MLM_WooCommerce {

	/**
	 * Clé de la meta de commande qui stocke l'ICE du client.
	 *
	 * @var string
	 */
	const META_KEY = '_mlm_ice_client';

	/**
	 * Branche les hooks WooCommerce si WooCommerce est actif.
	 *
	 * @return void
	 */
	public static function init() {
		// WooCommerce absent : on s'arrête ici, sans erreur ni avertissement.
		if ( ! class_exists( 'WooCommerce' ) ) {
			return;
		}

		// Déclaration de compatibilité avec le stockage des commandes en tables dédiées (HPOS).
		add_action( 'before_woocommerce_init', array( __CLASS__, 'declare_hpos_compatibility' ) );

		$settings = MLM_Settings::get();

		// Affichage automatique dans les emails et sur la page de confirmation.
		if ( ! empty( $settings['afficher_woocommerce'] ) ) {
			add_action( 'woocommerce_email_after_order_table', array( __CLASS__, 'render_in_email' ), 20, 4 );
			add_action( 'woocommerce_thankyou', array( __CLASS__, 'render_on_thankyou' ), 20, 1 );
		}

		// Champ facultatif « ICE du client » à la commande.
		if ( ! empty( $settings['champ_ice_client'] ) ) {
			add_filter( 'woocommerce_checkout_fields', array( __CLASS__, 'add_checkout_field' ) );
			add_filter( 'woocommerce_checkout_posted_data', array( __CLASS__, 'sanitize_posted_ice' ) );
			add_action( 'woocommerce_checkout_create_order', array( __CLASS__, 'save_order_ice' ), 10, 2 );
			add_action( 'woocommerce_admin_order_data_after_billing_address', array( __CLASS__, 'render_admin_ice' ) );
		}
	}

	/**
	 * Déclare l'extension compatible avec les commandes stockées en tables dédiées.
	 *
	 * @return void
	 */
	public static function declare_hpos_compatibility() {
		if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', MLM_PLUGIN_FILE, true );
		}
	}

	/**
	 * Ajoute le champ « ICE du client » au formulaire de commande.
	 *
	 * @param array $fields Champs du formulaire de commande.
	 * @return array
	 */
	public static function add_checkout_field( $fields ) {
		$fields['billing']['billing_mlm_ice'] = array(
			'type'        => 'text',
			'label'       => __( 'ICE de votre entreprise (facultatif)', 'mentions-legales-maroc' ),
			'placeholder' => __( '15 chiffres', 'mentions-legales-maroc' ),
			'required'    => false,
			'class'       => array( 'form-row-wide' ),
			'priority'    => 120,
			'description' => __( 'Identifiant commun de l’entreprise, si vous commandez pour une entreprise.', 'mentions-legales-maroc' ),
		);

		return $fields;
	}

	/**
	 * Nettoie l'ICE envoyé par le formulaire de commande.
	 *
	 * On passe par les données déjà validées par WooCommerce plutôt que
	 * de lire $_POST directement : WooCommerce a vérifié son nonce avant.
	 *
	 * @param array $data Données du formulaire.
	 * @return array
	 */
	public static function sanitize_posted_ice( $data ) {
		if ( isset( $data['billing_mlm_ice'] ) ) {
			$data['billing_mlm_ice'] = preg_replace( '/[^0-9]/', '', (string) $data['billing_mlm_ice'] );
		}

		return $data;
	}

	/**
	 * Enregistre l'ICE du client avec la commande.
	 *
	 * @param WC_Order $order Commande en cours de création.
	 * @param array    $data  Données du formulaire.
	 * @return void
	 */
	public static function save_order_ice( $order, $data ) {
		if ( empty( $data['billing_mlm_ice'] ) ) {
			return;
		}

		$ice = preg_replace( '/[^0-9]/', '', (string) $data['billing_mlm_ice'] );

		if ( '' === $ice ) {
			return;
		}

		$order->update_meta_data( self::META_KEY, $ice );
	}

	/**
	 * Affiche l'ICE du client dans l'administration de la commande.
	 *
	 * @param WC_Order $order Commande.
	 * @return void
	 */
	public static function render_admin_ice( $order ) {
		$ice = $order->get_meta( self::META_KEY );

		if ( '' === $ice ) {
			return;
		}

		echo '<p><strong>' . esc_html__( 'ICE du client', 'mentions-legales-maroc' ) . ' :</strong> ' . esc_html( $ice ) . '</p>';
	}

	/**
	 * Ajoute le bloc de mentions dans les emails de commande.
	 *
	 * @param WC_Order $order         Commande.
	 * @param bool     $sent_to_admin Email envoyé à l'administrateur ?
	 * @param bool     $plain_text    Email en texte brut ?
	 * @param WC_Email $email         Objet email WooCommerce (non utilisé).
	 * @return void
	 */
	public static function render_in_email( $order, $sent_to_admin = false, $plain_text = false, $email = null ) {
		if ( ! $order instanceof WC_Order ) {
			return;
		}

		$ice = $order->get_meta( self::META_KEY );

		if ( $plain_text ) {
			$text = MLM_Renderer::get_plain_text( $ice );

			if ( '' !== $text ) {
				echo "\n" . esc_html( $text ) . "\n";
			}

			return;
		}

		// HTML déjà échappé par MLM_Renderer : on l'affiche tel quel.
		echo MLM_Renderer::get_block( array( 'ice_client' => $ice ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	/**
	 * Ajoute le bloc de mentions sur la page de confirmation de commande.
	 *
	 * @param int $order_id Identifiant de la commande.
	 * @return void
	 */
	public static function render_on_thankyou( $order_id ) {
		$order = wc_get_order( $order_id );

		if ( ! $order ) {
			return;
		}

		$ice = $order->get_meta( self::META_KEY );

		// HTML déjà échappé par MLM_Renderer : on l'affiche tel quel.
		echo MLM_Renderer::get_block( array( 'ice_client' => $ice ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}
