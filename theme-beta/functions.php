<?php

function theme_beta_allow_svg_mimes( $mimes ) {
	$mimes['svg']  = 'image/svg+xml';
	$mimes['svgz'] = 'image/svg+xml';
	return $mimes;
}
add_filter( 'upload_mimes', 'theme_beta_allow_svg_mimes' );

function theme_beta_fix_svg_filetype( $data, $file, $filename, $mimes ) {
	if ( ! $data['ext'] && ! $data['type'] && 'svg' === pathinfo( $filename, PATHINFO_EXTENSION ) ) {
		$data['ext']  = 'svg';
		$data['type'] = 'image/svg+xml';
	}
	return $data;
}
add_filter( 'wp_check_filetype_and_ext', 'theme_beta_fix_svg_filetype', 10, 4 );

function theme_beta_enqueue_fonts() {
	wp_enqueue_style(
		'theme-beta-fonts',
		'https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=JetBrains+Mono:ital,wght@0,300;0,400;0,500;1,400&display=swap',
		[],
		null
	);
}
add_action( 'wp_enqueue_scripts', 'theme_beta_enqueue_fonts' );

function theme_beta_no_sidebar() {
	return 'no-sidebar';
}
add_filter( 'generate_sidebar_layout', 'theme_beta_no_sidebar' );

function theme_beta_register_menus() {
	register_nav_menus( [ 'footer-menu' => __( 'Footer Menu', 'theme-beta' ) ] );
}
add_action( 'after_setup_theme', 'theme_beta_register_menus' );

function theme_beta_header_commandbar() {
	$path = trim( parse_url( $_SERVER['REQUEST_URI'], PHP_URL_PATH ), '/' );
	$path = $path ? '/' . esc_html( $path ) : '/';
	?>
	<div class="header-commandbar">
		<span class="header-commandbar__prompt">&gt;_</span>
		<span class="header-commandbar__path"><?= $path ?></span>
		<span class="header-commandbar__cursor"></span>
	</div>
	<?php
}
add_action( 'generate_before_header_content', 'theme_beta_header_commandbar' );


function generate_construct_footer() { ?>
	<footer <?php generate_do_attr( 'site-info' ); ?>>
<div class="footer-main">
			<div class="footer-brand">
				<p class="footer-tagline"><?php bloginfo( 'description' ); ?></p>
				<div class="footer-copy"><?php do_action( 'generate_credits' ); ?></div>
			</div>
			<?php if ( has_nav_menu( 'footer-menu' ) ) : ?>
			<nav class="footer-nav-bar" aria-label="<?php esc_attr_e( 'Footer', 'theme-beta' ); ?>">
				<h4 class="footer-nav-title"><?php esc_html_e( 'Navigation', 'theme-beta' ); ?></h4>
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
