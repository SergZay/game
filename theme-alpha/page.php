<?php
/**
 * The template for displaying all pages.
 *
 * @package ThemeAlpha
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
			$fields      = get_fields();
			$specialists = $fields['specialists'] ?? [];

			if ( $specialists ) :
				$format_labels = [
					'online'  => 'Онлайн',
					'offline' => 'Офлайн',
					'mixed'   => 'Змішаний',
				];

				?><section class="specialists-section"><div class="specialists-grid"><?php

				foreach ( $specialists as $s ) :
					$photo     = $s['photo'];
					$name      = esc_html( $s['specialist'] );
					$direction = esc_html( $s['therapy_direction'] );
					$format    = $s['format'];
					$price     = (int) $s['price'];
					$situation = wp_kses_post( wpautop( $s['situation'] ) );
					$result    = wp_kses_post( wpautop( $s['result'] ) );
					?>
					<article class="specialist-card">
						<?php if ( $photo ) : ?>
						<div class="specialist-card__photo">
							<img src="<?= esc_url( $photo['url'] ) ?>" alt="<?= esc_attr( $photo['alt'] ?: $name ) ?>" width="<?= (int) $photo['width'] ?>" height="<?= (int) $photo['height'] ?>" loading="lazy">
						</div>
						<?php endif; ?>
						<div class="specialist-card__body">
							<h3 class="specialist-card__name"><?= $name ?></h3>
							<div class="specialist-card__meta">
								<?php if ( $direction ) : ?><span class="specialist-card__direction"><?= $direction ?></span><?php endif; ?>
								<?php if ( $format ) : ?><span class="specialist-card__format specialist-card__format--<?= esc_attr( $format ) ?>"><?= esc_html( $format_labels[ $format ] ?? $format ) ?></span><?php endif; ?>
								<?php if ( $price ) : ?><span class="specialist-card__price"><?= number_format( $price, 0, '.', ' ' ) ?> грн</span><?php endif; ?>
							</div>
							<?php if ( $situation ) : ?><div class="specialist-card__situation"><strong>Ситуація:</strong><?= $situation ?></div><?php endif; ?>
							<?php if ( $result ) : ?><div class="specialist-card__result"><strong>Результат:</strong><?= $result ?></div><?php endif; ?>
						</div>
					</article>
				<?php endforeach; ?>

				</div></section><?php
			endif;
			?>

		</main>
	</div>

	<?php
	do_action( 'generate_after_primary_content_area' );
	generate_construct_sidebars();
	get_footer();
