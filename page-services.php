<?php
/**
 * Template Name: Services
 */
get_header(); ?>

<section class="sf-section sf-section--hero-page">
	<div class="sf-container">
		<p class="sf-eyebrow" data-sf-fade><span class="sf-eyebrow__bullet"></span> What we do</p>
		<h1 class="sf-page-title sf-page-title--xl" data-sf-words>Four formats. End to end.</h1>
		<p class="sf-page-lede" data-sf-fade>From the first idea to final delivery, Standalone Films develops, produces, and finishes work across four formats — each with its own craft, its own audience, and its own ambitions.</p>
	</div>
</section>

<section class="sf-section sf-section--services">
	<div class="sf-container">
		<?php
		$services = [
			[
				'num'   => '01',
				'title' => 'Content & Reels',
				'lede'  => 'Short-form work that punches above its runtime.',
				'items' => [
					'Brand films and campaign content',
					'Music videos and artist visuals',
					'Vertical-first social content',
					'Sizzle reels, lookbooks, EPKs',
				],
			],
			[
				'num'   => '02',
				'title' => 'Short Films',
				'lede'  => 'Festival-grade narrative work — original and commissioned.',
				'items' => [
					'Original development from concept to screen',
					'Director-led commissioned shorts',
					'Festival strategy and submission support',
					'Proof-of-concept shorts for feature/series IP',
				],
			],
			[
				'num'   => '03',
				'title' => 'Series',
				'lede'  => 'Episodic storytelling for streaming and digital platforms.',
				'items' => [
					'Pilot and bible development',
					'Limited series and anthology formats',
					'Web series and platform-native episodic',
					'Showrunner support and packaging',
				],
			],
			[
				'num'   => '04',
				'title' => 'Feature Films',
				'lede'  => 'Original features, adaptations, and the slate-building work behind them.',
				'items' => [
					'Original feature development',
					'Book, IP, and short-film adaptations',
					'Co-production and financing partnerships',
					'Distribution strategy and theatrical paths',
				],
			],
		];
		foreach ( $services as $s ) : ?>
			<article class="sf-service-row" data-sf-fade>
				<div class="sf-service-row__left">
					<span class="sf-service-row__num"><?php echo esc_html( $s['num'] ); ?></span>
					<h2 class="sf-service-row__title"><?php echo esc_html( $s['title'] ); ?></h2>
				</div>
				<div class="sf-service-row__right">
					<p class="sf-service-row__lede"><?php echo esc_html( $s['lede'] ); ?></p>
					<ul class="sf-service-row__list">
						<?php foreach ( $s['items'] as $i ) : ?>
							<li><?php echo esc_html( $i ); ?></li>
						<?php endforeach; ?>
					</ul>
				</div>
			</article>
		<?php endforeach; ?>
	</div>
</section>

<section class="sf-section sf-section--cta">
	<div class="sf-container">
		<p class="sf-eyebrow" data-sf-fade><span class="sf-eyebrow__bullet"></span> Ready to make something?</p>
		<h2 class="sf-cta__title" data-sf-words>Have a project in mind?</h2>
		<p class="sf-cta__desc" data-sf-fade>Tell us what you're trying to make. We'll tell you whether we're the right partner.</p>
		<a class="sf-btn sf-btn--inverse sf-btn--lg" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" data-sf-fade>
			<span>Start the conversation</span>
			<svg width="14" height="14" viewBox="0 0 14 14" fill="none" aria-hidden="true"><path d="M1 7h12M7 1l6 6-6 6" stroke="currentColor" stroke-width="1.5"/></svg>
		</a>
	</div>
</section>

<?php get_footer(); ?>
