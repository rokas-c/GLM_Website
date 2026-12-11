<?php get_header(); ?>

<section class="glm-hero" aria-label="Gedimino lituanistinė mokykla">
	<a class="hero-scroll" href="#apie">Atrasti mokyklą <span>↓</span></a>
</section>

<div class="juosta" role="presentation"></div>

<section id="apie" class="container intro">
	<p class="kicker">Mundelein, Illinois · nuo 2002</p>

	<h1>Registracija 2026–2027 mokslo metams</h1>

	<p>Smagiai praleisk šeštadienio rytą lietuviškoje mokykloje.</p>

	<p>
		Mokydamiesi lietuviškai kalbėti mes išlaikome Lietuvos dvasią.
		Pažindami savo protėvių papročius mes prisiliečiame prie savo kilmės šaknų.
		Brangindami tradicines vertybes ir tautiškumą mes tampame pasaulio vaikais,
		išsaugoję savo indentiškumą- lietuvybę.
	</p>

	<p>
		Mūsų tikslas- išauginti išeivijoje jaunąją kartą, kuri už Lietuvos ribų
		puoselėtų ir tęstų tautos tradicijas.
	</p>

	<p>
		Kviečiame vaikus mokytis lietuvių kalbos, o suaugusius prisidėti ir
		puoselėti gimtąją kalbą, nepamiršti mūsų istorijos ir plėtoti lietuvybę
		užsienyje.
	</p>

	<p>
		Prisijunkite prie GLM savo patirtimi, parama ar palaikymu!
	</p>

	<div class="intro-feature-image">
		<?php $intro_photo = glm_starter_asset_url( 'glm-home.jpg' ); ?>

		<?php if ( $intro_photo ) : ?>
			<img
				src="<?php echo esc_url( $intro_photo ); ?>"
				alt="Gedimino lituanistinės mokyklos bendruomenė"
			>
		<?php endif; ?>
	</div>
</section>

<nav class="quick-links" aria-label="Greitos nuorodos">
	<a href="<?php echo esc_url( glm_starter_page_url( 'registracija' ) ); ?>">
		<span>
			<span class="ql-label">Pradėti</span>
			<strong>Registracija</strong>
		</span>
	</a>

	<a href="<?php echo esc_url( glm_starter_page_url( 'naujienos' ) ); ?>">
		<span>
			<span class="ql-label">Sekite</span>
			<strong>Naujienos</strong>
		</span>
	</a>

	<a href="<?php echo esc_url( glm_starter_page_url( 'susisiekti' ) ); ?>">
		<span>
			<span class="ql-label">Turite klausimų?</span>
			<strong>Susisiekti</strong>
		</span>
	</a>
</nav>

<section class="gallery" aria-label="Mokyklos akimirkos">
	<div class="gallery-photo">
		<?php $gallery_one = glm_starter_asset_url( 'gallery-one.jpg' ); ?>

		<?php if ( $gallery_one ) : ?>
			<img
				src="<?php echo esc_url( $gallery_one ); ?>"
				alt="Gedimino mokyklos renginys"
			>
		<?php else : ?>
			<div class="gallery-placeholder" aria-hidden="true"></div>
		<?php endif; ?>
	</div>

	<div class="gallery-photo">
		<?php $gallery_two = glm_starter_asset_url( 'gallery-two.jpg' ); ?>

		<?php if ( $gallery_two ) : ?>
			<img
				src="<?php echo esc_url( $gallery_two ); ?>"
				alt="Gedimino mokyklos bendruomenė"
			>
		<?php else : ?>
			<div class="gallery-placeholder gallery-placeholder--two" aria-hidden="true"></div>
		<?php endif; ?>
	</div>
</section>

<?php get_footer(); ?>