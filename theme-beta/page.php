<?php
/**
 * The template for displaying all pages.
 *
 * @package ThemeBeta
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header(); ?>

	<div <?php generate_do_attr( 'content' ); ?>>
		<main <?php generate_do_attr( 'main' ); ?>>
			<?php
			do_action( 'generate_before_main_content' );

			if ( generate_has_default_loop() ) {
				while ( have_posts() ) :
					the_post();
					generate_do_template_part( 'page' );
				endwhile;
			}

			do_action( 'generate_after_main_content' );
			?>

			<?php
			$fields  = get_fields();
			$threats = $fields['threats'] ?? [];

			if ( $threats ) :
				?><section class="incident-log"><?php

				foreach ( $threats as $i => $t ) :
					$num      = str_pad( $i + 1, 3, '0', STR_PAD_LEFT );
					$type     = esc_html( $t['threat_type'] );
					$sector   = esc_html( $t['client_sector'] );
					$tools    = array_filter( array_map( 'trim', explode( ',', $t['tools'] ) ) );
					$response = esc_html( $t['response_time'] );
					$attack   = wp_kses_post( wpautop( $t['attack_description'] ) );
					$result   = wp_kses_post( wpautop( $t['result'] ) );
					$scheme   = $t['scheme'];
					?>
					<div class="incident">
						<div class="incident__meta">
							<span class="incident__num">#<?php echo $num; ?></span>
							<?php if ( $type ) : ?>
							<span class="incident__type"><?php echo $type; ?></span>
							<?php endif; ?>
							<?php if ( $sector ) : ?>
							<span class="incident__sector"><?php echo $sector; ?></span>
							<?php endif; ?>
							<?php if ( $response ) : ?>
							<span class="incident__response"><span class="incident__response-label">TTR</span><?php echo $response; ?></span>
							<?php endif; ?>
						</div>

						<?php if ( $tools ) : ?>
						<div class="incident__tools">
							<span class="incident__tools-label">TOOLS//</span>
							<?php foreach ( $tools as $tool ) : ?>
							<span class="incident__tool"><?php echo esc_html( $tool ); ?></span>
							<?php endforeach; ?>
						</div>
						<?php endif; ?>

						<div class="incident__body">
							<?php if ( $attack ) : ?>
							<div class="incident__attack">
								<span class="incident__label">// ВЕКТОР АТАКИ</span>
								<?php echo $attack; ?>
							</div>
							<?php endif; ?>
							<?php if ( $result ) : ?>
							<div class="incident__result">
								<span class="incident__label">// РЕЗУЛЬТАТ</span>
								<?php echo $result; ?>
							</div>
							<?php endif; ?>
						</div>

						<?php if ( $scheme ) : ?>
						<div class="incident__scheme">
							<img src="<?php echo esc_url( $scheme['url'] ); ?>" alt="<?php echo esc_attr( $scheme['alt'] ?: $type ); ?>" width="<?php echo (int) $scheme['width']; ?>" height="<?php echo (int) $scheme['height']; ?>" loading="lazy">
						</div>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>

				</section><?php
			endif;
			?>

		</main>
	</div>

	<?php
	do_action( 'generate_after_primary_content_area' );
	generate_construct_sidebars();
	get_footer();
