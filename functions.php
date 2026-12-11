<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
function glm_starter_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'gallery', 'caption', 'style', 'script' ) );
	register_nav_menus( array( 'primary' => __( 'Pagrindinis meniu', 'glm-starter' ) ) );
}
add_action( 'after_setup_theme', 'glm_starter_setup' );
function glm_starter_page_url( $slug ) {
	$page = get_page_by_path( $slug );
	return $page ? get_permalink( $page ) : home_url( '/' );
}
function glm_starter_assets() {
	wp_enqueue_style( 'glm-starter-fonts', 'https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@0,500;0,600;1,500;1,600&family=Work+Sans:wght@400;500;600;700;800&display=swap', array(), null );
	wp_enqueue_style( 'glm-starter', get_stylesheet_uri(), array( 'glm-starter-fonts' ), '0.6.0' );
	wp_enqueue_script( 'glm-navigation', get_template_directory_uri() . '/assets/navigation.js', array(), '0.6.0', true );
}
add_action( 'wp_enqueue_scripts', 'glm_starter_assets' );

/** Creates the editable starter content once, without overwriting user changes. */
function glm_starter_create_site_content() {
	if ( get_option( 'glm_starter_content_version' ) || ! current_user_can( 'manage_options' ) ) { return; }
	$pages = array(
		'Pradžia' => array( 'pradzia', '' ),
		'Apie mus' => array( 'apie-mus', '<p>Gedimino lituanistinė mokykla yra įsikūrusi šiaurės Ilinojuje. Mokykloje mokiniai mokosi lietuvių kalbos, literatūros, Lietuvos istorijos pagrindų, lietuviškų dainų, tautinių šokių, dramos ir dailės.</p><p>Siekiame, kad vaikai augtų pažindami savo kalbą, šaknis ir bendruomenę.</p><p><a href="/istorija/">Mokyklos istorija</a> · <a href="/programos/">Programos</a></p>' ),
		'Istorija' => array( 'istorija', '<p><strong>Gedimino lituanistinė mokykla (GLM) įsteigta 2002 m. spalio 5 d. Libertyville, Ilinojaus valstijoje.</strong></p><p>Mokyklą įsteigė JAV LB Waukegan–Lake County apylinkės lietuviai entuziastai, tėveliai ir mokytojos. Pradėjusi veiklą mokykla turėjo 11 mokinių ir 3 mokytojas. 2007 m. GLM persikėlė į Mundelein, o šiandien veikia Santa Maria del Popolo bažnyčios patalpose.</p><p>Nuo pat įsikūrimo mokyklą vedė patyrusios pedagogės, puoselėjusios tradicijas, bendruomenę ir ryšį su kitomis lituanistinėmis mokyklomis. GLM dirba pagal JAV Lietuvių Bendruomenės Švietimo tarybos gaires ir Lituanistinio švietimo integruotą programą.</p>' ),
		'Programos' => array( 'programos', '<p>Mokykla dirba pagal JAV Lietuvių Bendruomenės Švietimo tarybos nustatytą programą ir gaires bei LR švietimo, mokslo ir sporto ministerijos patvirtintą Lituanistinio švietimo integruotą programą.</p><p>Visos pamokos vyksta lietuvių kalba. Mokiniai mokosi kalbos, literatūros, Lietuvos istorijos, dainų, tautinių šokių, dramos ir dailės.</p><h2>Grupės</h2><ul><li>Darželio grupė (3–4 metų)</li><li>Parengiamoji grupė (5–6 metų)</li><li>1–8 mokyklos klasės</li></ul><p><strong>Pamokos vyksta šeštadieniais nuo 9:00 iki 13:00 val.</strong></p>' ),
		'Registracija' => array( 'registracija', '<p class="lead"><strong>Registracija 2026–2027 mokslo metams</strong></p><p>Prašome užpildyti registracijos formą ir sumokėti registracijos mokestį.</p><p><a class="wp-block-button__link" href="https://docs.google.com/forms/d/e/1FAIpQLSdPDlmjbUeDY3fvi3v3xQk2mlZudJKF3ZCkcBxrP6Wr8um2xg/viewform?usp=sf_link" target="_blank" rel="noopener">Atidaryti registracijos formą</a></p><h2>Apmokėjimas</h2><p>Mokėti galima čekiu, adresuotu <strong>Gediminas Lithuanian Cultural School</strong>, arba VENMO pavedimu: Phone 224-723-2616, First name: Gedimino, Last name: Mokykla, Email: glm.ilinojus@gmail.com.</p><p>Čekį siųsti: GLM / Erika Kuzmin, 225 E Lakeside Dr, Vernon Hills IL 60061.</p>' ),
		'Rėmėjai' => array( 'remejai', '<p class="lead">Gedimino lituanistinė mokykla yra ne pelno siekianti organizacija. Dėkojame už paramą mūsų mokyklai!</p><h2>Mokyklą remia</h2><ul><li>JAV LB Švietimo taryba</li><li>Lietuvių fondas</li><li>Kazickų šeimos fondas</li><li>Švietimo, mokslo ir sporto ministerija</li><li>JAV Lietuvių Bendruomenė</li><li>JAV Waukegan–Lake County apylinkės Lietuvių Bendruomenė</li></ul><p>Šį sąrašą galėsite lengvai atnaujinti per WordPress redaktorių.</p>' ),
		'Parama' => array( 'parama', '<p class="lead">Jūsų parama padeda mums auginti lietuvišką bendruomenę ir tęsti mokyklos veiklą.</p><h2>Banko pavedimu</h2><p><strong>Gediminas Lithuanian School, Lithuanian Educational Council of the USA</strong><br>Old National Bank<br>1500 Allanson Rd., Mundelein IL 60060<br>Routing: 086300012<br>Swift Code: OLNAUS44<br>Account Number: 8100648024</p><h2>Kiti būdai</h2><p>Galite išrašyti čekį „Gediminas Lithuanian School“ vardu ir siųsti GLM / Erika Kuzmin, 225 E Lakeside Dr., Vernon Hills IL 60061.</p><p>VENMO: Phone 224-723-2616 · First name: Gedimino · Last name: Mokykla.</p>' ),
		'Naujienos' => array( 'naujienos', '' ),
		'Foto galerija' => array( 'foto-galerija', '<p class="lead">Mokyklos akimirkos, renginiai ir bendruomenė.</p><p>Čia įkelsime ir tvarkingai sugrupuosime mokyklos nuotraukų galerijas pagal metus bei renginius.</p>' ),
		'Kalendorius' => array( 'kalendorius', '<p class="lead">Svarbiausios mokyklos datos ir renginiai.</p><p>Šiame puslapyje galima įterpti Google Calendar arba vėliau pridėti WordPress renginių kalendorių.</p>' ),
		'Susisiekti' => array( 'susisiekti', '<p><strong>Gedimino Lituanistinė Mokykla</strong><br>Gediminas Lithuanian Cultural School<br>126 N Lake St, Mundelein, IL 60060</p><p><strong>Pamokos vyksta šeštadieniais nuo 9:00 iki 13:00 val.</strong></p><p>Mokyklos direktorė Erika Kuzmin<br>(224) 723-2616<br><a href="mailto:glm.ilinojus@gmail.com">glm.ilinojus@gmail.com</a></p><p>Tėvų komiteto pirmininkė Diana Lakstutis<br>dinule@gmail.com</p>' ),
	);
	$page_ids = array();
	foreach ( $pages as $title => $page ) {
		$existing = get_page_by_path( $page[0] );
		$page_ids[ $page[0] ] = $existing ? $existing->ID : wp_insert_post( array( 'post_title' => $title, 'post_name' => $page[0], 'post_content' => $page[1], 'post_status' => 'publish', 'post_type' => 'page' ) );
	}
	if ( ! empty( $page_ids['pradzia'] ) ) { update_option( 'show_on_front', 'page' ); update_option( 'page_on_front', $page_ids['pradzia'] ); }
	if ( ! empty( $page_ids['naujienos'] ) ) { update_option( 'page_for_posts', $page_ids['naujienos'] ); }
	$menu_name = 'Pagrindinis meniu';
	$menu = wp_get_nav_menu_object( $menu_name );
	$menu_id = $menu ? $menu->term_id : wp_create_nav_menu( $menu_name );
	if ( $menu_id && ! wp_get_nav_menu_items( $menu_id ) ) {
		foreach ( array( 'pradzia', 'apie-mus', 'programos', 'registracija', 'remejai', 'parama', 'naujienos', 'foto-galerija', 'kalendorius', 'susisiekti' ) as $slug ) {
			if ( ! empty( $page_ids[ $slug ] ) ) { wp_update_nav_menu_item( $menu_id, 0, array( 'menu-item-object-id' => $page_ids[ $slug ], 'menu-item-object' => 'page', 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish' ) ); }
		}
	}
	$locations = get_theme_mod( 'nav_menu_locations' ); if ( ! is_array( $locations ) ) { $locations = array(); } $locations['primary'] = $menu_id; set_theme_mod( 'nav_menu_locations', $locations );
	update_option( 'glm_starter_content_version', '1' );
}
add_action( 'admin_init', 'glm_starter_create_site_content' );

/** Update the initial navigation and support/contact pages to version two. */
function glm_starter_update_to_v2() {
	if ( version_compare( (string) get_option( 'glm_starter_content_version', '0' ), '2', '>=' ) || ! current_user_can( 'manage_options' ) ) { return; }
	$support = get_page_by_path( 'remejai' );
	if ( $support ) {
		wp_update_post( array( 'ID' => $support->ID, 'post_content' => '<p class="lead">Gedimino lituanistinė mokykla yra ne pelno siekianti organizacija. Jūsų parama padeda mums auginti lietuvišką bendruomenę, išlaikyti lietuvių kalbą ir tęsti mokyklos veiklą.</p><div class="support-grid"><section class="support-card"><p class="support-label">MOKYKLĄ REMIA</p><h2>Ačiū mūsų rėmėjams</h2><ul><li>JAV LB Švietimo taryba</li><li>Lietuvių fondas</li><li>Kazickų šeimos fondas</li><li>Švietimo, mokslo ir sporto ministerija</li><li>JAV Lietuvių Bendruomenė</li><li>JAV Waukegan–Lake County apylinkės Lietuvių Bendruomenė</li></ul></section><section class="support-card support-card--dark"><p class="support-label">PARAMA</p><h2>Prisidėkite prie GLM</h2><p><strong>Banko pavedimu</strong><br>Gediminas Lithuanian School<br>Old National Bank<br>Routing: 086300012<br>Swift: OLNAUS44<br>Account: 8100648024</p><p>Taip pat galima paremti čekiu arba VENMO pavedimu.</p><a class="button" href="mailto:glm.ilinojus@gmail.com?subject=Parama%20Gedimino%20lituanistinei%20mokyklai">Susisiekti dėl paramos</a></section></div><p class="support-note">Dėl paramos, rėmimo ar partnerystės parašykite mums — mielai atsakysime.</p>' ) );
	}
	$contact = get_page_by_path( 'susisiekti' );
	if ( $contact ) {
		wp_update_post( array( 'ID' => $contact->ID, 'post_content' => '<div class="contact-card"><p class="support-label">SUSISIEKIME</p><h2>Turite klausimų?</h2><p>Parašykite mums dėl registracijos, mokyklos veiklos, savanorystės ar bet ko kito.</p><p><a class="contact-cta" href="mailto:glm.ilinojus@gmail.com">Rašyti el. paštu</a></p></div><div class="contact-details"><p><strong>Gedimino Lituanistinė Mokykla</strong><br>126 N Lake St, Mundelein, IL 60060</p><p><strong>Pamokos vyksta šeštadieniais nuo 9:00 iki 13:00 val.</strong></p><p>Mokyklos direktorė Erika Kuzmin<br>(224) 723-2616<br><a href="mailto:glm.ilinojus@gmail.com">glm.ilinojus@gmail.com</a></p><p>Tėvų komiteto pirmininkė Diana Lakstutis<br><a href="mailto:dinule@gmail.com">dinule@gmail.com</a></p></div>' ) );
	}
	$menu_id = (array) get_theme_mod( 'nav_menu_locations' ); $menu_id = isset( $menu_id['primary'] ) ? $menu_id['primary'] : 0;
	if ( $menu_id ) { foreach ( (array) wp_get_nav_menu_items( $menu_id ) as $item ) { if ( 'Parama' === $item->title ) { wp_delete_post( $item->ID, true ); } } }
	update_option( 'glm_starter_content_version', '2' );
}
add_action( 'admin_init', 'glm_starter_update_to_v2', 20 );

/** Rebuild the theme-owned navigation into a clean, modern hierarchy. */
function glm_starter_update_to_v3() {
	if ( version_compare( (string) get_option( 'glm_starter_content_version', '0' ), '3', '>=' ) || ! current_user_can( 'manage_options' ) ) { return; }
	$locations = get_theme_mod( 'nav_menu_locations' ); if ( ! is_array( $locations ) || empty( $locations['primary'] ) ) { return; }
	$menu_id = $locations['primary'];
	foreach ( (array) wp_get_nav_menu_items( $menu_id ) as $item ) { wp_delete_post( $item->ID, true ); }
	$ids = array(); foreach ( array( 'pradzia', 'apie-mus', 'istorija', 'programos', 'registracija', 'remejai', 'naujienos', 'foto-galerija', 'kalendorius' ) as $slug ) { $page = get_page_by_path( $slug ); if ( $page ) { $ids[ $slug ] = $page->ID; } }
	$add = function( $slug, $label, $parent = 0 ) use ( $menu_id, $ids ) { return empty( $ids[ $slug ] ) ? 0 : wp_update_nav_menu_item( $menu_id, 0, array( 'menu-item-object-id' => $ids[ $slug ], 'menu-item-object' => 'page', 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish', 'menu-item-title' => $label, 'menu-item-parent-id' => $parent ) ); };
	$add( 'pradzia', 'Pradžia' );
	$about = $add( 'apie-mus', 'Apie mus' ); $add( 'istorija', 'Istorija', $about ); $add( 'programos', 'Programos', $about );
	$add( 'registracija', 'Registracija' ); $add( 'remejai', 'Rėmėjai ir parama' ); $add( 'naujienos', 'Naujienos' );
	$gallery = $add( 'foto-galerija', 'Galerija' ); $add( 'kalendorius', 'Kalendorius', $gallery );
	$old_support = get_page_by_path( 'parama' ); if ( $old_support ) { wp_update_post( array( 'ID' => $old_support->ID, 'post_status' => 'draft' ) ); }
	update_option( 'glm_starter_content_version', '3' );
}
add_action( 'admin_init', 'glm_starter_update_to_v3', 30 );

/**
 * Add the sponsor image inside the white supporters card.
 * This is a one-time migration for the current GLM build.
 */
function glm_starter_update_to_v4() {
	if ( version_compare( (string) get_option( 'glm_starter_content_version', '0' ), '4', '>=' ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$support = get_page_by_path( 'remejai' );
	if ( $support ) {
		$sponsor_image = esc_url( get_template_directory_uri() . '/assets/glm-sponsor.jpg' );
		$content = '<p class="lead">Gedimino lituanistinė mokykla yra ne pelno siekianti organizacija. Jūsų parama padeda mums auginti lietuvišką bendruomenę, išlaikyti lietuvių kalbą ir tęsti mokyklos veiklą.</p>';
		$content .= '<div class="support-grid">';
		$content .= '<section class="support-card support-card--sponsors">';
		$content .= '<div class="sponsor-card-image"><img src="' . $sponsor_image . '" alt="Gedimino lituanistinės mokyklos rėmėjai"></div>';
		$content .= '<p class="support-label">MOKYKLĄ REMIA</p>';
		$content .= '<h2>Ačiū mūsų rėmėjams</h2>';
		$content .= '<ul><li>JAV LB Švietimo taryba</li><li>Lietuvių fondas</li><li>Kazickų šeimos fondas</li><li>Švietimo, mokslo ir sporto ministerija</li><li>JAV Lietuvių Bendruomenė</li><li>JAV Waukegan–Lake County apylinkės Lietuvių Bendruomenė</li></ul>';
		$content .= '</section>';
		$content .= '<section class="support-card support-card--dark"><p class="support-label">PARAMA</p><h2>Prisidėkite prie GLM</h2><p><strong>Banko pavedimu</strong><br>Gediminas Lithuanian School<br>Old National Bank<br>Routing: 086300012<br>Swift: OLNAUS44<br>Account: 8100648024</p><p>Taip pat galima paremti čekiu arba VENMO pavedimu.</p><p><strong>VENMO pavedimu</strong><br>Phone 224-723-2616<br>First name: Gedimino<br>Last name: Mokykla<br>Email: glm.ilinojus@gmail.com</p><p>Arba susisiekite su mumis elektroniniu paštu:</p><a class="support-contact-button" href="mailto:glm.ilinojus@gmail.com?subject=Parama%20Gedimino%20lituanistinei%20mokyklai"><span>Susisiekti dėl paramos</span><span class="support-contact-arrow" aria-hidden="true">→</span></a></section>';
		$content .= '</div><p class="support-note">Dėl paramos, rėmimo ar partnerystės parašykite mums — mielai atsakysime.</p>';

		wp_update_post( array( 'ID' => $support->ID, 'post_content' => $content ) );
	}

	update_option( 'glm_starter_content_version', '4' );
}
add_action( 'admin_init', 'glm_starter_update_to_v4', 40 );



/**
 * Always keep a usable primary menu assigned to the theme.
 * This also repairs the menu location if it was lost while developing locally.
 */
function glm_starter_ensure_primary_menu() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$menu_name = 'Pagrindinis meniu';
	$menu = wp_get_nav_menu_object( $menu_name );
	$menu_id = $menu ? (int) $menu->term_id : (int) wp_create_nav_menu( $menu_name );

	if ( ! $menu_id ) {
		return;
	}

	$locations = get_theme_mod( 'nav_menu_locations' );
	if ( ! is_array( $locations ) ) {
		$locations = array();
	}

	if ( empty( $locations['primary'] ) ) {
		$locations['primary'] = $menu_id;
		set_theme_mod( 'nav_menu_locations', $locations );
	}

	/* If the menu exists but has no items, rebuild a simple usable menu. */
	if ( ! wp_get_nav_menu_items( $menu_id ) ) {
		$items = array(
			array( 'slug' => 'pradzia',       'label' => 'Pradžia' ),
			array( 'slug' => 'apie-mus',      'label' => 'Apie mus' ),
			array( 'slug' => 'programos',     'label' => 'Programos' ),
			array( 'slug' => 'registracija',  'label' => 'Registracija' ),
			array( 'slug' => 'remejai',       'label' => 'Rėmėjai ir parama' ),
			array( 'slug' => 'naujienos',     'label' => 'Naujienos' ),
			array( 'slug' => 'foto-galerija', 'label' => 'Galerija' ),
			array( 'slug' => 'kalendorius',   'label' => 'Kalendorius' ),
			array( 'slug' => 'susisiekti',    'label' => 'Susisiekti' ),
		);

		foreach ( $items as $item ) {
			$page = get_page_by_path( $item['slug'] );
			if ( ! $page ) {
				continue;
			}

			wp_update_nav_menu_item(
				$menu_id,
				0,
				array(
					'menu-item-object-id' => $page->ID,
					'menu-item-object'    => 'page',
					'menu-item-type'      => 'post_type',
					'menu-item-status'    => 'publish',
					'menu-item-title'     => $item['label'],
				)
			);
		}
	}
}
add_action( 'admin_init', 'glm_starter_ensure_primary_menu', 5 );

/**
 * Fallback used by the header when no WordPress menu is assigned.
 * This means the navigation never disappears completely.
 */
function glm_starter_menu_fallback() {
	$pages = get_pages(
		array(
			'sort_column' => 'menu_order,post_title',
			'sort_order'  => 'ASC',
			'post_status' => 'publish',
			'exclude'     => array( get_option( 'page_for_posts' ) ),
		)
	);

	echo '<ul class="menu">';
	foreach ( $pages as $page ) {
		printf(
			'<li><a href="%s">%s</a></li>',
			esc_url( get_permalink( $page->ID ) ),
			esc_html( $page->post_title )
		);
	}
	echo '</ul>';
}

function glm_starter_mobile_menu_fallback() {
	$pages = get_pages(
		array(
			'sort_column' => 'menu_order,post_title',
			'sort_order'  => 'ASC',
			'post_status' => 'publish',
		)
	);

	echo '<ul class="mobile-menu">';
	foreach ( $pages as $page ) {
		printf(
			'<li><a href="%s">%s</a></li>',
			esc_url( get_permalink( $page->ID ) ),
			esc_html( $page->post_title )
		);
	}
	echo '</ul>';
}

/**
 * Return a theme asset URL when it exists.
 * If a photo has not been supplied yet, return an empty string so CSS
 * can provide a deliberate fallback instead of a broken-image icon.
 */
function glm_starter_asset_url( $filename ) {
	$path = get_template_directory() . '/assets/' . $filename;
	if ( file_exists( $path ) ) {
		return get_template_directory_uri() . '/assets/' . rawurlencode( $filename );
	}
	return '';
}


/** Redirect the About page to History. */
function glm_redirect_about_to_history() {
    if ( is_page( 'apie-mus' ) ) {
        $history = get_page_by_path( 'istorija' );
        if ( $history ) {
            wp_safe_redirect( get_permalink( $history->ID ) );
            exit;
        }
    }
}
add_action( 'template_redirect', 'glm_redirect_about_to_history' );
