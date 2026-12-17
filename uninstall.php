<?php
/**
 * Nettoyage à la désinstallation de l'extension.
 *
 * Ce fichier n'est exécuté que lorsque l'utilisateur supprime l'extension
 * depuis l'administration de WordPress.
 *
 * @package Mentions_Legales_Maroc
 */

// Sécurité : on vérifie que WordPress appelle bien la désinstallation.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

// Suppression de l'option qui contient tous les réglages.
delete_option( 'mlm_settings' );

// Nettoyage des caches de sites multiples, le cas échéant.
if ( is_multisite() ) {
	$sites = get_sites( array( 'fields' => 'ids' ) );

	foreach ( $sites as $site_id ) {
		switch_to_blog( (int) $site_id );
		delete_option( 'mlm_settings' );
		restore_current_blog();
	}
}
