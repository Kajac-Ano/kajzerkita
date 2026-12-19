<?php
// G1: Ładowanie stylu potomka z zależnością od rodzica Twenty Twenty-One
add_action( 'wp_enqueue_scripts', 'kk_child_enqueue_styles' );
function kk_child_enqueue_styles() {
	wp_enqueue_style(
		'kk-child-style',
		get_stylesheet_uri(),
		array( 'twenty-twenty-one-style' ),
		wp_get_theme()->get( 'Version' )
	);
}

// G3: Ładowanie tłumaczeń motywu potomnego (i18n)
add_action( 'after_setup_theme', 'kk_child_setup' );
function kk_child_setup() {
	load_child_theme_textdomain( 'kajzerikita-child', get_stylesheet_directory() . '/languages' );
}

// G3: Filtr skracający zajawki (25 słów)
add_filter( 'excerpt_length', 'kk_excerpt_length', 20 );
function kk_excerpt_length( $length ) {
	return 25;
}

// G3: Filtr dodający notkę pod pojedynczym wpisem
add_filter( 'the_content', 'kk_add_note' );
function kk_add_note( $content ) {
	if ( is_single() && in_the_loop() && is_main_query() ) {
		$note     = esc_html__( 'Masz pytania? Napisz do nas.', 'kajzerikita-child' );
		$content .= '<p class="kk-note">' . $note . '</p>';
	}
	return $content;
}

// G4: Własne style bloków widoczne w panelu "Style" edytora
add_action( 'init', 'kk_register_block_styles' );
function kk_register_block_styles() {
	register_block_style(
		'core/button',
		array(
			'name'         => 'kk-cien',
			'label'        => __( 'Z cieniem', 'kajzerikita-child' ),
			'inline_style' => '.wp-block-button.is-style-kk-cien .wp-block-button__link {'
				. ' box-shadow: 0 4px 0 var(--kk-accent, #1b5e20); }',
		)
	);

	register_block_style(
		'core/group',
		array(
			'name'         => 'kk-karta',
			'label'        => __( 'Karta', 'kajzerikita-child' ),
			'inline_style' => '.wp-block-group.is-style-kk-karta {'
				. ' padding: 1.5rem;'
				. ' border: 1px solid var(--kk-border, #d0d7d1);'
				. ' border-radius: 12px;'
				. ' background-color: #ffffff;'
				. ' color: var(--kk-text, #1a1a1a); }',
		)
	);
}