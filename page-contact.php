<?php get_header(); ?>
<?php while ( have_posts() ) : the_post(); ?>
<section class="page-hero">
    <div class="container">
        <p class="kicker">Gedimino lituanistinė mokykla</p>
        <h1><?php the_title(); ?></h1>
    </div>
</section>

<main class="contact-page-wrap">
    <div class="container">
        <article class="contact-page">
            <?php the_content(); ?>
        </article>
    </div>
</main>
<?php endwhile; ?>
<?php get_footer(); ?>
