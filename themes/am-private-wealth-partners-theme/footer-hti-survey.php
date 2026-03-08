		<footer id="footer">
			<div>
				<div class="upper">
					<?php $footerName = get_theme_mod('logo_footer_name', '');
					$footerLink = get_theme_mod('logo_footer_url', '');
					$footerLogo = get_theme_mod('logo_footer', '');
					$footerLogoWidth = get_theme_mod('logo_footer_width', ''); ?>

					<?php if (!empty($footerLogo)) { ?>
						<div class="logo" style="width:<?php echo $footerLogoWidth . 'px'; ?>; height:auto;">
							<?php /* if (!empty($footerLink)) echo "<a id='footer-url' href='" . $footerLink . "'>"; */ ?>
							<img
								id="footer-logo"
								src="<?php echo wp_get_attachment_image_src($footerLogo, 'full')[0]; ?>"
								itemprop="logo"
								alt="<?php echo $footerName; ?>" />
							<span id="footer-name" class="sr-only"><?php echo $footerName; ?></span>
							<?php /* if (!empty($footerLink)) echo "</a>"; */ ?>
						</div>
					<?php } ?>

					<?php /* if (has_nav_menu('footer')) {
						wp_nav_menu(array('theme_location' => 'footer', 'container' => 'nav', 'container_class' => 'footer-navigation'));
					} */ ?>

					<div class="legal">
						<?php /* <a href="https://www.linkedin.com/company/alvarez-marsal-private-wealth-partners/about/?viewAsMember=true" target="_blank" class="icon icons-svg linkedin">
							<svg id="XMLID_801_" xmlns="http://www.w3.org/2000/svg" width="23.78" height="23.728" viewBox="0 0 23.78 23.728">
								<path id="XMLID_802_" d="M10.084,99.73H5.311a.384.384,0,0,0-.384.384V115.45a.384.384,0,0,0,.384.384h4.774a.384.384,0,0,0,.384-.384V100.114A.384.384,0,0,0,10.084,99.73Z" transform="translate(-4.549 -92.106)" fill="#fff"></path>
								<path id="XMLID_803_" d="M3.15.341A3.147,3.147,0,1,0,6.3,3.488,3.152,3.152,0,0,0,3.15.341Z" transform="translate(0 -0.341)" fill="#fff"></path>
								<path id="XMLID_804_" d="M115.709,94.761a5.607,5.607,0,0,0-4.194,1.761v-1a.384.384,0,0,0-.384-.384H106.56a.384.384,0,0,0-.384.384v15.336a.383.383,0,0,0,.384.384h4.763a.383.383,0,0,0,.384-.384v-7.588c0-2.557.695-3.553,2.477-3.553,1.941,0,2.1,1.6,2.1,3.685v7.456a.383.383,0,0,0,.384.384h4.765a.383.383,0,0,0,.384-.384V102.45C121.811,98.648,121.086,94.761,115.709,94.761Z" transform="translate(-98.031 -87.518)" fill="#fff"></path>
							</svg>
						</a> */ ?>
						<?php if (has_nav_menu('legal')) {
							wp_nav_menu(array('theme_location' => 'legal', 'container' => 'nav', 'container_class' => 'legal-navigation'));
						} ?>
					</div>
				</div>

				<?php 
				$locations_form = get_field('locations_&_form', 36); 
				$primary_location_ID = $locations_form['primary_location'];
				$address = get_field('address', $primary_location_ID); ?>
				<div class="lower">
					<p>Copyright © <?php echo date('Y'); ?> Alvarez &amp; Marsal Private Wealth Partners. All Rights Reserved.</p>
					<?php if ($address) { ?><address><?php echo $address; ?></address><?php } ?>
				</div>
			</div>
		</footer>

		<?php wp_footer(); ?>
		<script>
			// Check if the URL contains 'pulsecreative-clients.com'
			if (window.location.href.indexOf('pulsecreative-clients.com') !== -1) {
				window.Userback = window.Userback || {};
				Userback.access_token = 'P-XQOSCtkqu7vIkD8NIa99opo9C';
				// identify your logged-in users (optional)
				Userback.user_data = {
					id: "123456", // example data
					info: {
						name: "someone", // example data
						email: "someone@example.com" // example data
					}
				};
				(function(d) {
					var s = d.createElement('script');
					s.async = true;
					s.src = 'https://static.userback.io/widget/v1.js';
					(d.head || d.body).appendChild(s);
				})(document);
			}
		</script>
		<script>
			jQuery(document).ready(function($) {
				$('.content-module').each(function() {
					var element = $(this);
					new Waypoint({
						element: element[0],
						handler: function(direction) {
							// Action to be triggered when the element comes into view
							element.addClass('in-view');
						},
						offset: '50%' // Trigger when the element is 75% from the top of the viewport
					});
				});
			});
		</script>

	</body>
</html>