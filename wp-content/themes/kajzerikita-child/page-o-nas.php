<?php
/**
 * page-o-nas.php – szablon tylko dla strony o slugu "o-nas".
 * Hierarchia: page-o-nas.php (child) -> page.php (rodzic) -> index.php
 */
get_header();

while ( have_posts() ) :
	the_post();
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'kk-o-nas' ); ?>>
		<header class="entry-header alignwide">
			<h1 class="entry-title"><?php the_title(); ?></h1>
			<p class="kk-lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
		</header>
		<div class="entry-content">
			<?php the_content(); ?>
		</div>
		<section class="kk-company-info alignwide">
			<p><strong>Kajzer i Kita</strong> | ul. Leśna 4/B | <a href="mailto:kajzerkita@gmail.com">kajzerkita@gmail.com</a></p>
		</section>
	</article>
	<?php
endwhile;

get_footer();