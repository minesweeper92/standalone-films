<?php
/**
 * Front page (Home).
 */
get_header(); ?>

<section class="sf-hero">
	<div class="sf-hero__bg" aria-hidden="true"></div>
	<div class="sf-container sf-hero__inner">
		<p class="sf-eyebrow sf-hero__eyebrow">Independent Film Studio</p>
		<h1 class="sf-hero__title">
			Stories worth<br>
			<span class="sf-hero__title-accent">standing alone</span> for.
		</h1>
		<p class="sf-hero__lede">
			Standalone Films is an independent studio producing reels, short films, series, and feature films — built on the belief that the best stories don't follow the crowd.
		</p>
		<div class="sf-hero__actions">
			<a class="sf-btn sf-btn--primary" href="<?php echo esc_url( home_url( '/films/' ) ); ?>">Watch Our Films</a>
			<a class="sf-btn sf-btn--ghost" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Work With Us</a>
		</div>
	</div>
	<div class="sf-hero__scroll" aria-hidden="true">
		<span></span> Scroll
	</div>
</section>

<section class="sf-section sf-section--dark">
	<div class="sf-container">
		<header class="sf-section-header">
			<p class="sf-eyebrow">What we make</p>
			<h2 class="sf-section-title">Four formats. One vision.</h2>
		</header>

		<div class="sf-services-grid">
			<?php
			$services = [
				[
					'title'   => 'Content & Reels',
					'tagline' => 'Short-form work for brands, artists, and platforms.',
					'desc'    => 'Vertical, social, and branded content built for attention spans of all sizes.',
					'num'     => '01',
				],
				[
					'title'   => 'Short Films',
					'tagline' => 'Festival-grade narratives. Tightly told.',
					'desc'    => 'Original short films developed in-house and with collaborators we believe in.',
					'num'     => '02',
				],
				[
					'title'   => 'Series',
					'tagline' => 'Episodic storytelling for streaming and beyond.',
					'desc'    => 'Long-form worlds — pilots, mini-series, and full seasons.',
					'num'     => '03',
				],
				[
					'title'   => 'Feature Films',
					'tagline' => 'The big swings. Theatrical ambitions.',
					'desc'    => 'Original features and adaptations — slate building from the ground up.',
					'num'     => '04',
				],
			];
			foreach ( $services as $s ) : ?>
				<article class="sf-service-card">
					<span class="sf-service-card__num"><?php echo esc_html( $s['num'] ); ?></span>
					<h3 class="sf-service-card__title"><?php echo esc_html( $s['title'] ); ?></h3>
					<p class="sf-service-card__tagline"><?php echo esc_html( $s['tagline'] ); ?></p>
					<p class="sf-service-card__desc"><?php echo esc_html( $s['desc'] ); ?></p>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="sf-section sf-section--featured">
	<div class="sf-container">
		<header class="sf-section-header sf-section-header--row">
			<div>
				<p class="sf-eyebrow">Selected work</p>
				<h2 class="sf-section-title">Latest from the studio</h2>
			</div>
			<a class="sf-link-arrow" href="<?php echo esc_url( home_url( '/films/' ) ); ?>">See all films &rarr;</a>
		</header>

		<?php
		$films = new WP_Query( [
			'post_type'      => 'film',
			'posts_per_page' => 6,
			'no_found_rows'  => true,
		] );
		if ( $films->have_posts() ) : ?>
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
							$cats = get_the_terms( get_the_ID(), 'film_category' );
							if ( $cats && ! is_wp_error( $cats ) ) :
								echo '<span class="sf-film-card__cat">' . esc_html( $cats[0]->name ) . '</span>';
							endif;
							?>
							<h3 class="sf-film-card__title"><?php the_title(); ?></h3>
						</div>
					</a>
				<?php endwhile; wp_reset_postdata(); ?>
			</div>
		<?php else : ?>
			<div class="sf-empty">
				<p>No films published yet — the slate is being built. Check back soon, or <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">get in touch</a> if you'd like to collaborate.</p>
			</div>
		<?php endif; ?>
	</div>
</section>

<section class="sf-section sf-section--quote">
	<div class="sf-container">
		<blockquote class="sf-quote">
			<p>"Every great studio started with a single story someone refused to let go of."</p>
			<cite>— Standalone Films</cite>
		</blockquote>
	</div>
</section>

<section class="sf-section sf-section--cta">
	<div class="sf-container">
		<h2 class="sf-cta__title">Got a story?</h2>
		<p class="sf-cta__desc">We're always reading. Send us a pitch, a script, a one-pager — or just a conversation.</p>
		<a class="sf-btn sf-btn--primary sf-btn--lg" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Pitch Us</a>
	</div>
</section>

<?php get_footer(); ?>
