<?php
/**
 * Seed mock film entries — runs on theme activation.
 *
 * Each film stores:
 *   _sf_video_url : direct mp4 (Mixkit free CDN)
 *   _sf_poster_url: still image (Pexels CDN)
 *   _sf_year      : release year
 *   _sf_runtime   : runtime label
 *   _sf_director  : director attribution
 *
 * Templates use `sf_film_video()` / `sf_film_poster()` from template-helpers.php.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'after_switch_theme', 'sf_seed_films', 30 );

function sf_seed_films() {
	$films = [
		[
			'slug'     => 'last-light',
			'title'    => 'Last Light',
			'excerpt'  => 'A cinematographer chases a sunset across three borders to keep a promise she made to a man she barely knew.',
			'cat'      => 'short-film',
			'video'    => 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerEscapes.mp4',
			'poster'   => 'https://images.pexels.com/photos/1933316/pexels-photo-1933316.jpeg?auto=compress&cs=tinysrgb&w=1600',
			'year'     => '2025',
			'runtime'  => '14 MIN',
			'director' => 'Standalone Films',
		],
		[
			'slug'     => 'periphery',
			'title'    => 'Periphery',
			'excerpt'  => 'Two strangers share a five-minute cab ride in a city that never quite finishes itself.',
			'cat'      => 'short-film',
			'video'    => 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerBlazes.mp4',
			'poster'   => 'https://images.pexels.com/photos/2387873/pexels-photo-2387873.jpeg?auto=compress&cs=tinysrgb&w=1600',
			'year'     => '2025',
			'runtime'  => '7 MIN',
			'director' => 'Standalone Films',
		],
		[
			'slug'     => 'after-hours',
			'title'    => 'After Hours',
			'excerpt'  => 'A nightshift anthology — eight cities, eight stories, one hour each, no daylight allowed.',
			'cat'      => 'series',
			'video'    => 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerMeltdowns.mp4',
			'poster'   => 'https://images.pexels.com/photos/1563356/pexels-photo-1563356.jpeg?auto=compress&cs=tinysrgb&w=1600',
			'year'     => 'IN DEV',
			'runtime'  => '8 EP · 60 MIN',
			'director' => 'Standalone Films',
		],
		[
			'slug'     => 'the-quiet-frame',
			'title'    => 'The Quiet Frame',
			'excerpt'  => 'A studio reel — the work that sits between the work. Texture, grain, breath.',
			'cat'      => 'reel',
			'video'    => 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/TearsOfSteel.mp4',
			'poster'   => 'https://images.pexels.com/photos/1024967/pexels-photo-1024967.jpeg?auto=compress&cs=tinysrgb&w=1600',
			'year'     => '2025',
			'runtime'  => '2 MIN',
			'director' => 'Standalone Films',
		],
		[
			'slug'     => 'northbound',
			'title'    => 'Northbound',
			'excerpt'  => 'A father and son drive a truck across a thousand miles of frozen highway with a secret in the back.',
			'cat'      => 'feature',
			'video'    => 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerJoyrides.mp4',
			'poster'   => 'https://images.pexels.com/photos/1366919/pexels-photo-1366919.jpeg?auto=compress&cs=tinysrgb&w=1600',
			'year'     => 'IN DEV',
			'runtime'  => '108 MIN',
			'director' => 'Standalone Films',
		],
		[
			'slug'     => 'static',
			'title'    => 'Static',
			'excerpt'  => 'A short visual study — light, motion, and the small architecture of a single ordinary morning.',
			'cat'      => 'reel',
			'video'    => 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerFun.mp4',
			'poster'   => 'https://images.pexels.com/photos/1762851/pexels-photo-1762851.jpeg?auto=compress&cs=tinysrgb&w=1600',
			'year'     => '2024',
			'runtime'  => '90 SEC',
			'director' => 'Standalone Films',
		],
	];

	foreach ( $films as $f ) {
		$existing = get_page_by_path( $f['slug'], OBJECT, 'film' );
		if ( $existing ) {
			$id = $existing->ID;
		} else {
			$id = wp_insert_post( [
				'post_type'    => 'film',
				'post_status'  => 'publish',
				'post_title'   => $f['title'],
				'post_name'    => $f['slug'],
				'post_excerpt' => $f['excerpt'],
				'post_content' => $f['excerpt'] . "\n\n" . 'Directed by ' . $f['director'] . '. ' . $f['year'] . '. ' . $f['runtime'] . '.',
			] );
		}
		if ( is_wp_error( $id ) || ! $id ) {
			continue;
		}

		update_post_meta( $id, '_sf_video_url', $f['video'] );
		update_post_meta( $id, '_sf_poster_url', $f['poster'] );
		update_post_meta( $id, '_sf_year', $f['year'] );
		update_post_meta( $id, '_sf_runtime', $f['runtime'] );
		update_post_meta( $id, '_sf_director', $f['director'] );

		$term = get_term_by( 'slug', $f['cat'], 'film_category' );
		if ( $term ) {
			wp_set_object_terms( $id, [ (int) $term->term_id ], 'film_category', false );
		}
	}
}
