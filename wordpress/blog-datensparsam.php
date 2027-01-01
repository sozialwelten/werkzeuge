<?php
/**
 * Plugin Name: Blog datensparsam halten
 * Description: Schaltet das Emoji-Skript von WordPress ab, löscht Nachrichten im Fediverse-Eingang nach 30 Tagen und täglich vom ActivityPub-Plugin zwischengespeicherte Profile, die der Blog nicht braucht. Es bleiben Profile, die dem Blog folgen, denen er folgt, die er blockiert, die kommentiert haben oder die zu abonnierten Feeds gehören.
 * License: GPL-3.0-or-later
 */
defined( 'ABSPATH' ) || exit;

function fremdprofile_aufraeumen( $mindestalter = DAY_IN_SECONDS, $hoechstens = 5000 ) {
	global $wpdb;
	$behalten = array( 0 );
	foreach ( $wpdb->get_col( "SELECT meta_value FROM $wpdb->postmeta WHERE meta_value LIKE '%\"ap\\_actor\\_id\"%'" ) as $wert ) {
		if ( preg_match_all( '/"ap_actor_id";(?:i:|s:\d+:")(\d+)/', $wert, $treffer ) ) {
			$behalten = array_merge( $behalten, array_map( 'intval', $treffer[1] ) );
		}
	}
	$behalten = implode( ',', array_unique( $behalten ) );
	$grenze   = gmdate( 'Y-m-d H:i:s', time() - (int) $mindestalter );
	$alter    = $mindestalter ? "AND p.post_date_gmt < '$grenze'" : '';
	$gesamt   = 0;
	while ( $gesamt < $hoechstens ) {
		$ids = $wpdb->get_col(
			"SELECT p.ID FROM $wpdb->posts p WHERE p.post_type = 'ap_actor' $alter AND p.ID NOT IN ($behalten)
			AND NOT EXISTS (SELECT 1 FROM $wpdb->postmeta m WHERE m.post_id = p.ID AND (m.meta_key LIKE '\\_activitypub\\_follow%' OR m.meta_key LIKE '\\_activitypub\\_block%'))
			AND NOT EXISTS (SELECT 1 FROM $wpdb->term_relationships t WHERE t.object_id = p.ID)
			AND NOT EXISTS (SELECT 1 FROM $wpdb->commentmeta c WHERE c.meta_key = '_activitypub_remote_actor_id' AND c.meta_value = p.ID)
			AND NOT EXISTS (SELECT 1 FROM $wpdb->postmeta v WHERE v.meta_key = '_activitypub_remote_actor_id' AND v.meta_value = p.ID)
			LIMIT 1000"
		);
		if ( ! $ids ) {
			break;
		}
		$liste = implode( ',', array_map( 'intval', $ids ) );
		$wpdb->query( "DELETE FROM $wpdb->postmeta WHERE post_id IN ($liste)" );
		if ( ! $wpdb->query( "DELETE FROM $wpdb->posts WHERE post_type = 'ap_actor' AND ID IN ($liste)" ) ) {
			break;
		}
		$gesamt += count( $ids );
	}
	return $gesamt;
}

function fediverse_eingang_aufraeumen( $tage = 30 ) {
	global $wpdb;
	$grenze = gmdate( 'Y-m-d H:i:s', time() - $tage * DAY_IN_SECONDS );
	$ids    = $wpdb->get_col( "SELECT ID FROM $wpdb->posts WHERE post_type = 'ap_inbox' AND post_date_gmt < '$grenze' LIMIT 5000" );
	if ( $ids ) {
		$liste = implode( ',', array_map( 'intval', $ids ) );
		$wpdb->query( "DELETE FROM $wpdb->postmeta WHERE post_id IN ($liste)" );
		$wpdb->query( "DELETE FROM $wpdb->posts WHERE post_type = 'ap_inbox' AND ID IN ($liste)" );
	}
	return count( $ids );
}

add_action( 'fremdprofile_aufraeumen', function () {
	fediverse_eingang_aufraeumen();
	fremdprofile_aufraeumen();
} );
add_action( 'init', function () {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );
	remove_action( 'embed_head', 'print_emoji_detection_script' );
	remove_action( 'enqueue_embed_scripts', 'wp_enqueue_emoji_styles' );
	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	add_filter( 'emoji_svg_url', '__return_false' );
} );
add_action( 'init', function () {
	if ( ! wp_next_scheduled( 'fremdprofile_aufraeumen' ) ) {
		wp_schedule_event( time() + HOUR_IN_SECONDS, 'daily', 'fremdprofile_aufraeumen' );
	}
} );
