<?php

function theme_alpha_allow_svg_mimes( $mimes ) {
	$mimes['svg']  = 'image/svg+xml';
	$mimes['svgz'] = 'image/svg+xml';
	return $mimes;
}
add_filter( 'upload_mimes', 'theme_alpha_allow_svg_mimes' );

function theme_alpha_fix_svg_filetype( $data, $file, $filename, $mimes ) {
	if ( ! $data['ext'] && ! $data['type'] && 'svg' === pathinfo( $filename, PATHINFO_EXTENSION ) ) {
		$data['ext']  = 'svg';
		$data['type'] = 'image/svg+xml';
	}
	return $data;
}
add_filter( 'wp_check_filetype_and_ext', 'theme_alpha_fix_svg_filetype', 10, 4 );


function theme_alpha_enqueue_fonts() {
	wp_enqueue_style(
		'theme-alpha-fonts',
		'https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;1,9..40,400&display=swap',
		[],
		null
	);
}
add_action( 'wp_enqueue_scripts', 'theme_alpha_enqueue_fonts' );

function theme_alpha_no_sidebar() {
	return 'no-sidebar';
}
add_filter( 'generate_sidebar_layout', 'theme_alpha_no_sidebar' );

function theme_alpha_register_menus() {
	register_nav_menus( [ 'footer-menu' => __( 'Footer Menu', 'theme-alpha' ) ] );
}
add_action( 'after_setup_theme', 'theme_alpha_register_menus' );

function generate_construct_footer() { ?>
	<footer <?php generate_do_attr( 'site-info' ); ?>>
		<div <?php generate_do_attr( 'inside-site-info' ); ?>>
			<?php do_action( 'generate_before_copyright' ); ?>
			<div class="copyright-bar"><?php do_action( 'generate_credits' ); ?></div>
			<?php if ( has_nav_menu( 'footer-menu' ) ) : ?>
			<nav class="footer-nav-bar" aria-label="<?php esc_attr_e( 'Footer', 'theme-alpha' ); ?>">
				<?php wp_nav_menu( [
					'theme_location' => 'footer-menu',
					'container'      => false,
					'menu_class'     => 'footer-menu',
					'depth'          => 1,
					'fallback_cb'    => false,
				] ); ?>
			</nav>
			<?php endif; ?>
		</div>
	</footer>
<?php }
add_action( 'generate_footer', 'generate_construct_footer' );
