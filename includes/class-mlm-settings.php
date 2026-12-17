<?php
/**
 * Page de réglages et stockage des mentions légales.
 *
 * @package Mentions_Legales_Maroc
 */

// Sécurité : on interdit l'accès direct au fichier PHP.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Classe MLM_Settings.
 *
 * Tous les champs sont enregistrés dans une seule option (tableau),
 * ce qui évite de multiplier les lignes dans la table wp_options.
 */
class MLM_Settings {

	/**
	 * Nom de l'option en base de données.
	 *
	 * @var string
	 */
	const OPTION = 'mlm_settings';

	/**
	 * Groupe utilisé par settings_fields() et register_setting().
	 *
	 * @var string
	 */
	const GROUP = 'mlm_settings_group';

	/**
	 * Valeurs par défaut de tous les réglages.
	 *
	 * @return array
	 */
	public static function defaults() {
		return array(
			'raison_sociale'       => '',
			'ice'                  => '',
			'if'                   => '',
			'rc'                   => '',
			'patente'              => '',
			'tva'                  => '',
			'adresse'              => '',
			'ville'                => '',
			'telephone'            => '',
			'email'                => '',
			'titre_bloc'           => __( 'Mentions légales', 'mentions-legales-maroc' ),
			'afficher_titre'       => 1,
			'afficher_woocommerce' => 1,
			'champ_ice_client'     => 1,
		);
	}

	/**
	 * Retourne les réglages enregistrés, complétés par les valeurs par défaut.
	 *
	 * @param string $key Facultatif. Clé précise à récupérer.
	 * @return mixed Tableau complet, valeur d'une clé, ou chaîne vide.
	 */
	public static function get( $key = '' ) {
		$stored = get_option( self::OPTION, array() );

		if ( ! is_array( $stored ) ) {
			$stored = array();
		}

		$values = wp_parse_args( $stored, self::defaults() );

		if ( '' === $key ) {
			return $values;
		}

		return isset( $values[ $key ] ) ? $values[ $key ] : '';
	}

	/**
	 * Description des champs affichés sur la page de réglages.
	 *
	 * Chaque champ indique son libellé, son type HTML et une aide courte.
	 *
	 * @return array
	 */
	public static function get_fields() {
		return array(
			'raison_sociale'       => array(
				'label'       => __( 'Raison sociale', 'mentions-legales-maroc' ),
				'type'        => 'text',
				'description' => __( 'Nom commercial ou raison sociale tel qu’il doit apparaître sur la facture.', 'mentions-legales-maroc' ),
			),
			'ice'                  => array(
				'label'       => __( 'ICE', 'mentions-legales-maroc' ),
				'type'        => 'text',
				'description' => __( 'Identifiant commun de l’entreprise : 15 chiffres. Seuls les chiffres sont conservés.', 'mentions-legales-maroc' ),
			),
			'if'                   => array(
				'label'       => __( 'Identifiant fiscal (IF)', 'mentions-legales-maroc' ),
				'type'        => 'text',
				'description' => __( 'Numéro d’identification fiscale attribué par la Direction générale des impôts.', 'mentions-legales-maroc' ),
			),
			'rc'                   => array(
				'label'       => __( 'Registre du commerce (RC)', 'mentions-legales-maroc' ),
				'type'        => 'text',
				'description' => __( 'Numéro d’immatriculation au registre du commerce.', 'mentions-legales-maroc' ),
			),
			'patente'              => array(
				'label'       => __( 'Patente', 'mentions-legales-maroc' ),
				'type'        => 'text',
				'description' => __( 'Numéro d’article d’imposition à la taxe professionnelle.', 'mentions-legales-maroc' ),
			),
			'tva'                  => array(
				'label'       => __( 'Numéro de TVA', 'mentions-legales-maroc' ),
				'type'        => 'text',
				'description' => __( 'Numéro de TVA ou d’assujettissement, si vous en avez un.', 'mentions-legales-maroc' ),
			),
			'adresse'              => array(
				'label'       => __( 'Adresse', 'mentions-legales-maroc' ),
				'type'        => 'text',
				'description' => __( 'Adresse postale de l’entreprise.', 'mentions-legales-maroc' ),
			),
			'ville'                => array(
				'label'       => __( 'Ville', 'mentions-legales-maroc' ),
				'type'        => 'text',
				'description' => '',
			),
			'telephone'            => array(
				'label'       => __( 'Téléphone', 'mentions-legales-maroc' ),
				'type'        => 'tel',
				'description' => '',
			),
			'email'                => array(
				'label'       => __( 'Email', 'mentions-legales-maroc' ),
				'type'        => 'email',
				'description' => '',
			),
			'titre_bloc'           => array(
				'label'       => __( 'Titre du bloc', 'mentions-legales-maroc' ),
				'type'        => 'text',
				'description' => __( 'Titre affiché au-dessus des mentions. Laissez vide pour ne rien afficher.', 'mentions-legales-maroc' ),
			),
			'afficher_titre'       => array(
				'label'       => __( 'Afficher le titre', 'mentions-legales-maroc' ),
				'type'        => 'checkbox',
				'description' => __( 'Décochez pour afficher uniquement la liste des mentions.', 'mentions-legales-maroc' ),
			),
			'afficher_woocommerce' => array(
				'label'       => __( 'WooCommerce : affichage automatique', 'mentions-legales-maroc' ),
				'type'        => 'checkbox',
				'description' => __( 'Ajoute le bloc dans les emails de commande et sur la page de confirmation de commande. Nécessite WooCommerce.', 'mentions-legales-maroc' ),
			),
			'champ_ice_client'     => array(
				'label'       => __( 'WooCommerce : champ « ICE du client »', 'mentions-legales-maroc' ),
				'type'        => 'checkbox',
				'description' => __( 'Ajoute un champ facultatif à la commande et affiche l’ICE saisi dans le bloc. Utile pour les ventes entre entreprises.', 'mentions-legales-maroc' ),
			),
		);
	}

	/**
	 * Branche les hooks d'administration.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'add_menu' ) );
		add_action( 'admin_init', array( __CLASS__, 'register' ) );
	}

	/**
	 * Enregistre l'option, son groupe et sa fonction d'assainissement.
	 *
	 * @return void
	 */
	public static function register() {
		register_setting(
			self::GROUP,
			self::OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( __CLASS__, 'sanitize' ),
				'default'           => self::defaults(),
			)
		);
	}

	/**
	 * Ajoute la page « Réglages > Mentions légales Maroc ».
	 *
	 * @return void
	 */
	public static function add_menu() {
		add_options_page(
			__( 'Mentions légales Maroc', 'mentions-legales-maroc' ),
			__( 'Mentions légales Maroc', 'mentions-legales-maroc' ),
			'manage_options',
			'mlm-settings',
			array( __CLASS__, 'render_page' )
		);
	}

	/**
	 * Nettoie les valeurs envoyées par le formulaire.
	 *
	 * WordPress vérifie le nonce et la capacité de l'utilisateur avant
	 * d'appeler cette méthode (settings_fields + options.php).
	 *
	 * @param mixed $input Valeurs brutes du formulaire.
	 * @return array
	 */
	public static function sanitize( $input ) {
		$fields   = self::get_fields();
		$defaults = self::defaults();
		$output   = array();

		if ( ! is_array( $input ) ) {
			$input = array();
		}

		foreach ( $fields as $key => $field ) {
			$value = isset( $input[ $key ] ) ? $input[ $key ] : '';

			if ( 'checkbox' === $field['type'] ) {
				// Une case décochée n'est pas envoyée : on enregistre 0.
				$output[ $key ] = empty( $value ) ? 0 : 1;
				continue;
			}

			if ( 'email' === $field['type'] ) {
				$output[ $key ] = sanitize_email( (string) $value );
				continue;
			}

			$value = sanitize_text_field( (string) $value );

			if ( 'ice' === $key ) {
				// L'ICE est composé de 15 chiffres : on retire tout le reste.
				$value = preg_replace( '/[^0-9]/', '', $value );
			}

			$output[ $key ] = $value;
		}

		// On complète avec les valeurs par défaut pour ne jamais casser le rendu.
		return wp_parse_args( $output, $defaults );
	}

	/**
	 * Affiche la page de réglages.
	 *
	 * @return void
	 */
	public static function render_page() {
		// Deuxième barrière : seuls les administrateurs peuvent voir la page.
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$values = self::get();
		$fields = self::get_fields();
		?>
		<div class="wrap">
			<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>

			<p>
				<?php esc_html_e( 'Ces informations sont affichées par le shortcode [mentions_legales] et, si WooCommerce est actif, dans les emails de commande et sur la page de confirmation.', 'mentions-legales-maroc' ); ?>
			</p>

			<form method="post" action="options.php">
				<?php
				// Affiche le nonce, le champ action et le nom du groupe d'options.
				settings_fields( self::GROUP );
				?>
				<table class="form-table" role="presentation">
					<tbody>
					<?php foreach ( $fields as $key => $field ) : ?>
						<tr>
							<th scope="row">
								<label for="mlm-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $field['label'] ); ?></label>
							</th>
							<td>
								<?php if ( 'checkbox' === $field['type'] ) : ?>
									<input
										type="checkbox"
										id="mlm-<?php echo esc_attr( $key ); ?>"
										name="<?php echo esc_attr( self::OPTION ); ?>[<?php echo esc_attr( $key ); ?>]"
										value="1"
										<?php checked( ! empty( $values[ $key ] ) ); ?>
									/>
								<?php else : ?>
									<input
										type="<?php echo esc_attr( $field['type'] ); ?>"
										class="regular-text"
										id="mlm-<?php echo esc_attr( $key ); ?>"
										name="<?php echo esc_attr( self::OPTION ); ?>[<?php echo esc_attr( $key ); ?>]"
										value="<?php echo esc_attr( isset( $values[ $key ] ) ? $values[ $key ] : '' ); ?>"
									/>
								<?php endif; ?>

								<?php if ( ! empty( $field['description'] ) ) : ?>
									<p class="description"><?php echo esc_html( $field['description'] ); ?></p>
								<?php endif; ?>
							</td>
						</tr>
					<?php endforeach; ?>
					</tbody>
				</table>

				<?php submit_button(); ?>
			</form>

			<hr />
			<h2><?php esc_html_e( 'Utilisation', 'mentions-legales-maroc' ); ?></h2>
			<p>
				<?php esc_html_e( 'Placez ce shortcode dans une page, une facture ou un modèle d’email :', 'mentions-legales-maroc' ); ?>
				<code>[mentions_legales]</code>
			</p>
			<p><?php esc_html_e( 'Attributs facultatifs :', 'mentions-legales-maroc' ); ?></p>
			<ul>
				<li><code>titre="..."</code> <?php esc_html_e( 'remplace le titre du bloc.', 'mentions-legales-maroc' ); ?></li>
				<li><code>sans_titre="1"</code> <?php esc_html_e( 'masque le titre pour cet affichage.', 'mentions-legales-maroc' ); ?></li>
				<li><code>ice_client="..."</code> <?php esc_html_e( 'ajoute l’ICE du client (vente entre entreprises).', 'mentions-legales-maroc' ); ?></li>
				<li><code>classe="..."</code> <?php esc_html_e( 'ajoute une classe CSS au bloc.', 'mentions-legales-maroc' ); ?></li>
			</ul>
		</div>
		<?php
	}
}
