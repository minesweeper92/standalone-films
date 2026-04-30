<?php
/**
 * Single film template — cinematic.
 */
get_header(); ?>

<?php while ( have_posts() ) : the_post();
	$video  = sf_film_video();
	$poster = sf_film_poster( null, 'full' );
	$meta   = sf_film_meta();
	$cats   = get_the_terms( get_the_ID(), 'film_category' );
?>
	<article class="sf-single">
		<header class="sf-single__hero">
			<div class="sf-single__media" aria-hidden="true">
				<?php if ( $video ) : ?>
					<video class="sf-single__video"
						src="<?php echo esc_url( $video ); ?>"
						poster="<?php echo esc_url( $poster ); ?>"
						autoplay muted loop playsinline preload="metadata"></video>
				<?php elseif ( $poster ) : ?>
					<img src="<?php echo esc_url( $poster ); ?>" alt="">
				<?php endif; ?>
				<div class="sf-single__veil"></div>
			</div>

			<div class="sf-container sf-single__hero-inner">
				<div class="sf-single__breadcrumb" data-sf-fade>
					<a href="<?php echo esc_url( home_url( '/films/' ) ); ?>">← All films</a>
				</div>
				<?php if ( $cats && ! is_wp_error( $cats ) ) : ?>
					<p class="sf-eyebrow" data-sf-fade><?php echo esc_html( $cats[0]->name ); ?></p>
				<?php endif; ?>
				<h1 class="sf-single__title" data-sf-words><?php the_title(); ?></h1>
				<?php if ( get_the_excerpt() ) : ?>
					<p class="sf-single__excerpt" data-sf-fade><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>

				<div class="sf-single__meta" data-sf-fade>
					<?php if ( ! empty( $meta['year'] ) ) : ?>
						<div><span>Year</span><strong><?php echo esc_html( $meta['year'] ); ?></strong></div>
					<?php endif; ?>
					<?php if ( ! empty( $meta['runtime'] ) ) : ?>
						<div><span>Runtime</span><strong><?php echo esc_html( $meta['runtime'] ); ?></strong></div>
					<?php endif; ?>
					<?php if ( ! empty( $meta['director'] ) ) : ?>
						<div><span>Studio</span><strong><?php echo esc_html( $meta['director'] ); ?></strong></div>
					<?php endif; ?>
				</div>
			</div>
		</header>

		<section class="sf-section sf-section--narrow">
			<div class="sf-container sf-prose" data-sf-fade>
				<?php the_content(); ?>
			</div>
		</section>
	</article>
<?php endwhile; ?>

<!-- Other films -->
<section class="sf-section sf-other-films">
	<div class="sf-container">
		<header class="sf-section-header sf-section-header--row">
			<h2 class="sf-section-title">More from the slate</h2>
			<a class="sf-link-arrow" href="<?php echo esc_url( home_url( '/films/' ) ); ?>">All films →</a>
		</header>
		<div class="sf-films-grid">
			<?php
			$others = new WP_Query( [
				'post_type'      => 'film',
				'posts_per_page' => 3,
				'post__not_in'   => [ get_queried_object_id() ],
				'orderby'        => 'rand',
				'no_found_rows'  => true,
			] );
			while ( $others->have_posts() ) : $others->the_post();
				sf_render_film_card();
			endwhile; wp_reset_postdata();
			?>
		</div>
	</div>
</section>

<?php get_footer(); ?>
