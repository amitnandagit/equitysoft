<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package Equitysoft
 */

get_header();
?>

<main id="primary" class="site-main">

	<section class="bg-gradient-to-br from-slate-900 via-teal-900 to-blue-900 py-10 px-6">

		<div id="error-content"
			class="text-center bg-white/5 backdrop-blur-xl rounded-3xl p-12 border border-white/10 max-w-2xl mx-auto"
			style="opacity: 1; transform: translateY(0px); transition: 0.6s;">
			<!-- 404 Number -->
			<div
				class="text-8xl md:text-9xl font-bold text-transparent bg-gradient-to-r from-teal-400 to-blue-400 bg-clip-text mb-6">
				404
			</div>

			<!-- Error Message -->
			<h1 class="text-3xl md:text-4xl font-bold text-white mb-4">
				Oops! Page Not Found
			</h1>

			<!-- <p class="text-gray-300 text-lg mb-8 leading-relaxed">
				The page you're looking for seems to have wandered off into the digital void. Don't worry, even the best
				explorers sometimes take a wrong turn.
			</p> -->

			<!-- Action Buttons -->
			<div id="error-actions" class="flex flex-col sm:flex-row gap-4 justify-center items-center">
				<a href="<?php echo esc_url(get_site_url());?>">
					<button
						class="bg-white/10 hover:bg-white/20 text-white border border-white/20 px-8 py-4 rounded-xl font-semibold transition-all duration-300 flex items-center gap-2 group">
						<i class="group-hover:scale-110 transition-transform" data-fa-i2svg=""><svg
								class="svg-inline--fa fa-house" aria-hidden="true" focusable="false" data-prefix="fas"
								data-icon="house" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512"
								data-fa-i2svg="">
								<path fill="currentColor"
									d="M575.8 255.5c0 18-15 32.1-32 32.1h-32l.7 160.2c0 2.7-.2 5.4-.5 8.1V472c0 22.1-17.9 40-40 40H456c-1.1 0-2.2 0-3.3-.1c-1.4 .1-2.8 .1-4.2 .1H416 392c-22.1 0-40-17.9-40-40V448 384c0-17.7-14.3-32-32-32H256c-17.7 0-32 14.3-32 32v64 24c0 22.1-17.9 40-40 40H160 128.1c-1.5 0-3-.1-4.5-.2c-1.2 .1-2.4 .2-3.6 .2H104c-22.1 0-40-17.9-40-40V360c0-.9 0-1.9 .1-2.8V287.6H32c-18 0-32-14-32-32.1c0-9 3-17 10-24L266.4 8c7-7 15-8 22-8s15 2 21 7L564.8 231.5c8 7 12 15 11 24z">
								</path>
							</svg></i>
						Back to Home
					</button>
				</a>

			</div>
		</div>

	</section><!-- .error-404 -->

</main><!-- #main -->

<?php
get_footer();
