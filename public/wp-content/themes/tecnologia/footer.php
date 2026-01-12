<?php
/**
 * Footer template
 *
 * @package vamtam/tecnologia
 */

$footer_onepage = ( ! is_page_template( 'onepage.php' ) );

?>

<?php if ( ! defined( 'VAMTAM_NO_PAGE_CONTENT' ) ) : ?>

			</div><!-- #main -->

		</div><!-- #main-content -->

		<?php if ( ( $footer_onepage || is_customize_preview() ) && function_exists( 'elementor_theme_do_location' ) && elementor_location_exits( 'footer' ) ) : ?>
			<div class="footer-wrapper" style="<?php VamtamTemplates::display_none( $footer_onepage, false ) ?>">
				<footer id="main-footer" class="main-footer">
					<?php elementor_theme_do_location( 'footer' ) ?>
				</footer>
			</div>
		<?php endif ?>

<?php endif // VAMTAM_NO_PAGE_CONTENT ?>
</div><!-- / #page -->

<?php if ( VamtamTemplates::had_limit_wrapper() ) : ?>
			</div> <!-- .limit-wrapper -->
<?php endif ?>

<?php wp_footer(); ?>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-W75NSL44LL"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'G-W75NSL44LL');
</script>
</body>
</html>
