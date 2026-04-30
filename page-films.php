<?php
/**
 * Template Name: Films
 *
 * Lists all films with category filtering.
 */
get_header();

$active = isset( $_GET['cat'] ) ? sanitize_text_field( wp_unslash( $_GET['cat'] ) ) : '';

$args = [
	'post_type'      => 'film',
	'posts_per_page' => 24,
	'paged'          => max( 1, get_query_var( 'paged' ) ),
];
if ( $active ) {
	$args['tax_query'] = [
		[
			'taxonomy' => 'film_category',
			'field'    => 'slug',
			'terms'    => $active,
		],
	];
}
$films = new WP_Query( $args );

$cats = get_terms( [ 'taxonomy' => 'film_category', 'hide_empty' => false ] );
?>

<section class="sf-section sf-section--hero-page">
	<div class="sf-container">
		<p class="sf-eyebrow">The slate</p>
		<h1 class="sf-page-title sf-page-title--xl">Films</h1>
		<p class="sf-page-lede">Everything we've made — and everything we're working on next.</p>

		<?php if ( $cats && ! is_wp_error( $cats ) ) : ?>
			<nav class="sf-filter" aria-label="Filter films">
				<a class="sf-filter__chip <?php echo $active ? '' : 'is-active'; ?>" href="<?php the_permalink(); ?>">All</a>
				<?php foreach ( $cats as $cat ) : ?>
					<a class="sf-filter__chip <?php echo $active === $cat->slug ? 'is-active' : ''; ?>"
						href="<?php echo esc_url( add_query_arg( 'cat', $cat->slug, get_permalink() ) ); ?>">
						<?php echo esc_html( $cat->name ); ?>
					</a>
				<?php endforeach; ?>
			</nav>
		<?php endif; ?>
	</div>
</section>

<section class="sf-section">
	<div class="sf-container">
		<?php if ( $films->have_posts() ) : ?>
			<div class="sf-films-grid">
				<?php while ( $films->have_posts() ) : $films->the_post(); ?>
					<a class="sf-film-card" href="<?php the_permalink(); ?>">
						<div class="sf-film-card__media">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php the_post_thumbnail( 'sf-still' ); ?>
							<?php else : ?>
								<div class="sf-film-card__placeholder" aria-hidden="true"></div>
							<?php endif; ?>
						</div>
						<div class="sf-film-card__meta">
							<?php
							$film_cats = get_the_terms( get_the_ID(), 'film_category' );
							if ( $film_cats && ! is_wp_error( $film_cats ) ) :
								echo '<span class="sf-film-card__cat">' . esc_html( $film_cats[0]->name ) . '</span>';
							endif;
							?>
							<h2 class="sf-film-card__title"><?php the_title(); ?></h2>
						</div>
					</a>
				<?php endwhile; wp_reset_postdata(); ?>
			</div>
		<?php else : ?>
			<div class="sf-empty">
				<h2>The slate is being built.</h2>
				<p>Standalone Films is a young studio. Our first projects are in development — when they're ready to be seen, they'll live here.</p>
				<p><a class="sf-link-arrow" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Want to be part of what's next? &rarr;</a></p>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php get_footer(); ?>
