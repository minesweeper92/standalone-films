<?php
/**
 * Front page (Home) — cinematic.
 */
get_header();

$hero_video = 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerBlazes.mp4';
$hero_poster = 'https://images.pexels.com/photos/1366919/pexels-photo-1366919.jpeg?auto=compress&cs=tinysrgb&w=1920';
?>

<!-- =================== HERO =================== -->
<section class="sf-hero" data-sf-hero>
	<div class="sf-hero__media" aria-hidden="true">
		<video class="sf-hero__video"
			src="<?php echo esc_url( $hero_video ); ?>"
			poster="<?php echo esc_url( $hero_poster ); ?>"
			autoplay muted loop playsinline preload="metadata"></video>
		<div class="sf-hero__veil"></div>
	</div>

	<div class="sf-container sf-hero__inner">
		<p class="sf-eyebrow sf-hero__eyebrow" data-sf-fade>
			<span class="sf-eyebrow__bullet"></span>
			Independent Film Studio · Est. 2025
		</p>

		<h1 class="sf-hero__title">
			<span class="sf-line" data-sf-split>Stories worth</span>
			<span class="sf-line" data-sf-split>
				<span class="sf-hero__title-accent">standing alone</span>
			</span>
			<span class="sf-line" data-sf-split>for.</span>
		</h1>

		<p class="sf-hero__lede" data-sf-fade>
			A new independent studio building a slate of reels, short films, series, and feature films — for audiences who don't follow the crowd either.
		</p>

		<div class="sf-hero__actions" data-sf-fade>
			<a class="sf-btn sf-btn--primary" href="<?php echo esc_url( home_url( '/films/' ) ); ?>">
				<span>Watch the slate</span>
				<svg width="14" height="14" viewBox="0 0 14 14" fill="none" aria-hidden="true"><path d="M1 7h12M7 1l6 6-6 6" stroke="currentColor" stroke-width="1.5"/></svg>
			</a>
			<a class="sf-btn sf-btn--ghost" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Work with us</a>
		</div>
	</div>

	<div class="sf-hero__bottom">
		<div class="sf-hero__ticker">
			<span>Now in development</span>
			<span class="sf-hero__ticker-sep"></span>
			<span>Northbound · feature</span>
			<span class="sf-hero__ticker-sep"></span>
			<span>After Hours · series</span>
			<span class="sf-hero__ticker-sep"></span>
			<span>Last Light · short</span>
		</div>
		<div class="sf-hero__scroll" data-sf-scroll-cue>
			<span class="sf-hero__scroll-line"></span>
			Scroll
		</div>
	</div>
</section>

<!-- =================== MARQUEE 1 =================== -->
<section class="sf-marquee" aria-hidden="true">
	<div class="sf-marquee__track">
		<?php for ( $i = 0; $i < 2; $i++ ) : ?>
			<span>Standalone Films</span><span class="sf-marquee__star">✦</span>
			<span>Independent Storytelling</span><span class="sf-marquee__star">✦</span>
			<span>Reels · Shorts · Series · Features</span><span class="sf-marquee__star">✦</span>
			<span>Stories worth standing alone for</span><span class="sf-marquee__star">✦</span>
		<?php endfor; ?>
	</div>
</section>

<!-- =================== MANIFESTO / SPLIT TEXT =================== -->
<section class="sf-section sf-manifesto">
	<div class="sf-container">
		<p class="sf-eyebrow" data-sf-fade>The studio</p>
		<h2 class="sf-manifesto__text" data-sf-words>
			We make films the way films should be made — patiently, deliberately, and only the ones we cannot stop thinking about.
		</h2>
		<a class="sf-link-arrow" href="<?php echo esc_url( home_url( '/about/' ) ); ?>" data-sf-fade>
			Read the full story
			<svg width="14" height="14" viewBox="0 0 14 14" fill="none" aria-hidden="true"><path d="M1 7h12M7 1l6 6-6 6" stroke="currentColor" stroke-width="1.5"/></svg>
		</a>
	</div>
</section>

<!-- =================== SHOWREEL =================== -->
<section class="sf-section sf-showreel">
	<div class="sf-container">
		<header class="sf-section-header" data-sf-fade>
			<p class="sf-eyebrow">Studio reel · 2025</p>
			<h2 class="sf-section-title">Two minutes of us.</h2>
		</header>

		<div class="sf-showreel__frame" data-sf-showreel>
			<video class="sf-showreel__video"
				src="https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/TearsOfSteel.mp4"
				poster="<?php echo esc_url( 'https://images.pexels.com/photos/1024967/pexels-photo-1024967.jpeg?auto=compress&cs=tinysrgb&w=1920' ); ?>"
				muted loop playsinline preload="none"></video>
			<button class="sf-showreel__play" type="button" aria-label="Play reel">
				<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true">
					<polygon points="6,4 20,12 6,20" fill="currentColor"/>
				</svg>
				<span>Play reel</span>
			</button>
			<div class="sf-showreel__meta">
				<span>02:14</span>
				<span class="sf-dot"></span>
				<span>Standalone Films</span>
			</div>
		</div>
	</div>
</section>

<!-- =================== HORIZONTAL FILMS SCROLL =================== -->
<section class="sf-films-scroll" data-sf-films-scroll>
	<div class="sf-container sf-films-scroll__head">
		<div data-sf-fade>
			<p class="sf-eyebrow">Selected work</p>
			<h2 class="sf-section-title">The slate.</h2>
		</div>
		<a class="sf-link-arrow" href="<?php echo esc_url( home_url( '/films/' ) ); ?>" data-sf-fade>
			See all films
			<svg width="14" height="14" viewBox="0 0 14 14" fill="none" aria-hidden="true"><path d="M1 7h12M7 1l6 6-6 6" stroke="currentColor" stroke-width="1.5"/></svg>
		</a>
	</div>

	<?php
	$films = new WP_Query( [
		'post_type'      => 'film',
		'posts_per_page' => 8,
		'no_found_rows'  => true,
	] );
	?>

	<div class="sf-films-scroll__viewport">
		<?php if ( $films->have_posts() ) : ?>
			<div class="sf-films-scroll__track" data-sf-films-track>
				<?php while ( $films->have_posts() ) : $films->the_post();
					sf_render_film_card( get_the_ID(), 'sf-film-card--scroll' );
				endwhile; wp_reset_postdata(); ?>
			</div>
		<?php else : ?>
			<div class="sf-empty"><p>The slate is being built.</p></div>
		<?php endif; ?>
	</div>
</section>

<!-- =================== SERVICES — HOVER REVEAL =================== -->
<section class="sf-section sf-services" data-sf-services>
	<div class="sf-container">
		<header class="sf-section-header" data-sf-fade>
			<p class="sf-eyebrow">What we make</p>
			<h2 class="sf-section-title">Four formats. <span class="sf-italic">One vision.</span></h2>
		</header>

		<ul class="sf-services__list" role="list">
			<?php
			$services = [
				[ 'num' => '01', 'title' => 'Content & Reels', 'tagline' => 'Short-form work for brands, artists, and platforms.', 'img' => 'https://images.pexels.com/photos/1763075/pexels-photo-1763075.jpeg?auto=compress&cs=tinysrgb&w=1200' ],
				[ 'num' => '02', 'title' => 'Short Films',     'tagline' => 'Festival-grade narratives. Tightly told.',          'img' => 'https://images.pexels.com/photos/1933316/pexels-photo-1933316.jpeg?auto=compress&cs=tinysrgb&w=1200' ],
				[ 'num' => '03', 'title' => 'Series',          'tagline' => 'Episodic storytelling for streaming and beyond.',  'img' => 'https://images.pexels.com/photos/1563356/pexels-photo-1563356.jpeg?auto=compress&cs=tinysrgb&w=1200' ],
				[ 'num' => '04', 'title' => 'Feature Films',   'tagline' => 'The big swings. Theatrical ambitions.',            'img' => 'https://images.pexels.com/photos/1366919/pexels-photo-1366919.jpeg?auto=compress&cs=tinysrgb&w=1200' ],
			];
			foreach ( $services as $i => $s ) : ?>
				<li class="sf-services__item" data-sf-service-item style="--i:<?php echo (int) $i; ?>">
					<a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="sf-services__link">
						<span class="sf-services__num"><?php echo esc_html( $s['num'] ); ?></span>
						<span class="sf-services__title"><?php echo esc_html( $s['title'] ); ?></span>
						<span class="sf-services__tagline"><?php echo esc_html( $s['tagline'] ); ?></span>
						<span class="sf-services__arrow" aria-hidden="true">→</span>
					</a>
					<span class="sf-services__preview" aria-hidden="true" style="background-image: url('<?php echo esc_url( $s['img'] ); ?>')"></span>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<!-- =================== STATS =================== -->
<section class="sf-section sf-stats">
	<div class="sf-container sf-stats__grid">
		<div class="sf-stat" data-sf-fade>
			<p class="sf-stat__num" data-sf-count="6">0</p>
			<p class="sf-stat__label">Projects in the pipeline</p>
		</div>
		<div class="sf-stat" data-sf-fade>
			<p class="sf-stat__num" data-sf-count="4">0</p>
			<p class="sf-stat__label">Formats we work in</p>
		</div>
		<div class="sf-stat" data-sf-fade>
			<p class="sf-stat__num">∞</p>
			<p class="sf-stat__label">Stories worth telling</p>
		</div>
		<div class="sf-stat" data-sf-fade>
			<p class="sf-stat__num">1</p>
			<p class="sf-stat__label">Independent studio</p>
		</div>
	</div>
</section>

<!-- =================== MARQUEE 2 =================== -->
<section class="sf-marquee sf-marquee--reverse" aria-hidden="true">
	<div class="sf-marquee__track">
		<?php for ( $i = 0; $i < 2; $i++ ) : ?>
			<span class="sf-marquee--accent">Now Streaming Soon</span><span class="sf-marquee__star">✦</span>
			<span>Pitch us your story</span><span class="sf-marquee__star">✦</span>
			<span class="sf-marquee--accent">Now Streaming Soon</span><span class="sf-marquee__star">✦</span>
			<span>Pitch us your story</span><span class="sf-marquee__star">✦</span>
		<?php endfor; ?>
	</div>
</section>

<!-- =================== CTA =================== -->
<section class="sf-section sf-section--cta">
	<div class="sf-container">
		<p class="sf-eyebrow" data-sf-fade>Get in touch</p>
		<h2 class="sf-cta__title" data-sf-words>Got a story we should be making?</h2>
		<p class="sf-cta__desc" data-sf-fade>We're always reading. Send a pitch, a script, a one-pager — or just a conversation.</p>
		<a class="sf-btn sf-btn--inverse sf-btn--lg" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" data-sf-fade>
			<span>Pitch us</span>
			<svg width="14" height="14" viewBox="0 0 14 14" fill="none" aria-hidden="true"><path d="M1 7h12M7 1l6 6-6 6" stroke="currentColor" stroke-width="1.5"/></svg>
		</a>
	</div>
</section>

<?php get_footer(); ?>
