<?php get_header(); ?>

<section class="page-hero page-hero--news">
	<div class="container">
		<p class="kicker">Gedimino lituanistinė mokykla</p>
		<h1>Naujienos</h1>
	</div>
</section>

<main class="container news-archive">
	<?php if ( have_posts() ) : ?>
		<div class="news-grid">
			<?php while ( have_posts() ) : the_post(); ?>
				<article <?php post_class( 'news-card' ); ?>>
					<a class="news-card__image" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( get_the_title() ); ?>">
						<?php if ( has_post_thumbnail() ) : ?>
							<?php the_post_thumbnail( 'large', array( 'loading' => 'lazy' ) ); ?>
						<?php else : ?>
							<div class="news-card__placeholder">
								<span>GLM</span>
							</div>
						<?php endif; ?>
					</a>

					<div class="news-card__body">
						<p class="news-card__date"><?php echo esc_html( get_the_date( 'Y.m.d' ) ); ?></p>
						<h2 class="news-card__title">
							<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
						</h2>
						<div class="news-card__excerpt">
							<?php the_excerpt(); ?>
						</div>
						<a class="news-card__link" href="<?php the_permalink(); ?>">Skaityti naujieną</a>
					</div>
				</article>
			<?php endwhile; ?>
		</div>

		<?php the_posts_pagination( array(
			'mid_size'  => 1,
			'prev_text' => 'Ankstesnės',
			'next_text' => 'Kitos',
		) ); ?>

	<?php else : ?>
		<div class="news-empty">
			<p class="kicker">Naujienos</p>
			<h2>Naujienų kol kas nėra</h2>
			<p>Informacija ir mokyklos naujienos netrukus bus papildytos.</p>
		</div>
	<?php endif; ?>
</main>

<?php get_footer(); ?>
