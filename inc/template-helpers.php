<?php
/**
 * Small helper functions used across templates.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Render the wordmark — uses custom logo if set, otherwise SVG fallback.
 */
function sf_wordmark( $variant = 'light' ) {
	if ( has_custom_logo() ) {
		the_custom_logo();
		return;
	}
	$color = ( 'dark' === $variant ) ? '#0E0E0E' : '#F4EFE6';
	?>
	<a class="sf-wordmark" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Standalone Films home">
		<span class="sf-wordmark__main" style="color: <?php echo esc_attr( $color ); ?>">Standalone</span>
		<span class="sf-wordmark__sub">films</span>
	</a>
	<?php
}

/**
 * Get a film's video URL (custom field) or empty string.
 */
function sf_film_video( $post_id = null ) {
	return (string) get_post_meta( $post_id ?: get_the_ID(), '_sf_video_url', true );
}

/**
 * Get a film's poster URL (custom field) — falls back to featured image.
 */
function sf_film_poster( $post_id = null, $size = 'sf-still' ) {
	$post_id = $post_id ?: get_the_ID();
	$url     = (string) get_post_meta( $post_id, '_sf_poster_url', true );
	if ( $url ) {
		return $url;
	}
	if ( has_post_thumbnail( $post_id ) ) {
		return get_the_post_thumbnail_url( $post_id, $size );
	}
	return '';
}

function sf_film_meta( $post_id = null ) {
	$post_id = $post_id ?: get_the_ID();
	return [
		'year'     => get_post_meta( $post_id, '_sf_year', true ),
		'runtime'  => get_post_meta( $post_id, '_sf_runtime', true ),
		'director' => get_post_meta( $post_id, '_sf_director', true ),
	];
}

/**
 * Render a single film card with hover-video preview.
 */
function sf_render_film_card( $post_id = null, $extra_class = '' ) {
	$post_id = $post_id ?: get_the_ID();
	$video   = sf_film_video( $post_id );
	$poster  = sf_film_poster( $post_id );
	$meta    = sf_film_meta( $post_id );
	$cats    = get_the_terms( $post_id, 'film_category' );
	$cat     = ( $cats && ! is_wp_error( $cats ) ) ? $cats[0]->name : '';
	$href    = get_permalink( $post_id );
	$title   = get_the_title( $post_id );
	?>
	<a class="sf-film-card <?php echo esc_attr( $extra_class ); ?>" href="<?php echo esc_url( $href ); ?>" data-tilt>
		<div class="sf-film-card__media">
			<?php if ( $poster ) : ?>
				<img class="sf-film-card__poster" src="<?php echo esc_url( $poster ); ?>" alt="<?php echo esc_attr( $title ); ?>" loading="lazy" decoding="async">
			<?php else : ?>
				<div class="sf-film-card__placeholder" aria-hidden="true"></div>
			<?php endif; ?>
			<?php if ( $video ) : ?>
				<video class="sf-film-card__video" muted loop playsinline preload="none" data-src="<?php echo esc_url( $video ); ?>"></video>
			<?php endif; ?>
			<span class="sf-film-card__watch" aria-hidden="true">Watch</span>
		</div>
		<div class="sf-film-card__meta">
			<div class="sf-film-card__line">
				<?php if ( $cat ) : ?>
					<span class="sf-film-card__cat"><?php echo esc_html( $cat ); ?></span>
				<?php endif; ?>
				<?php if ( ! empty( $meta['year'] ) ) : ?>
					<span class="sf-film-card__year"><?php echo esc_html( $meta['year'] ); ?></span>
				<?php endif; ?>
				<?php if ( ! empty( $meta['runtime'] ) ) : ?>
					<span class="sf-film-card__runtime"><?php echo esc_html( $meta['runtime'] ); ?></span>
				<?php endif; ?>
			</div>
			<h3 class="sf-film-card__title"><?php echo esc_html( $title ); ?></h3>
		</div>
	</a>
	<?php
}

/**
 * Default primary nav fallback when no menu is assigned.
 */
function sf_default_primary_menu() {
	$items = [
		'/'         => 'Home',
		'/about/'   => 'About',
		'/films/'   => 'Films',
		'/services/'=> 'Services',
		'/contact/' => 'Contact',
	];
	echo '<ul class="sf-nav__list">';
	foreach ( $items as $url => $label ) {
		printf(
			'<li class="sf-nav__item"><a class="sf-nav__link" href="%s">%s</a></li>',
			esc_url( home_url( $url ) ),
			esc_html( $label )
		);
	}
	echo '</ul>';
}
