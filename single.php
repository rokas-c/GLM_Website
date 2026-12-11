<?php get_header(); ?>

<?php while ( have_posts() ) : the_post(); ?>

<article <?php post_class( 'single-news' ); ?>>

	<section class="page-hero page-hero--news">
		<div class="container single-news__hero">
			<p class="kicker">Gedimino lituanistinė mokykla</p>
			<h1><?php the_title(); ?></h1>
			<p class="single-news__date"><?php echo esc_html( get_the_date( 'Y.m.d' ) ); ?></p>
		</div>
	</section>

	<main class="container single-news__content">
		<?php if ( has_post_thumbnail() ) : ?>
			<figure class="single-news__featured">
				<?php the_post_thumbnail( 'full' ); ?>
			</figure>
		<?php endif; ?>

		<div class="single-news__body">
			<?php the_content(); ?>
		</div>

		<div class="single-news__footer">
			<a class="single-news__back" href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>">
				Grįžti į naujienas
			</a>
		</div>
	</main>

</article>

<?php endwhile; ?>

<?php get_footer(); ?>
