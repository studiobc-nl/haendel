</main>
<footer>

	<?php
	$nieuwsbrief = get_field('nieuwsbrief', 'option');

	$kolom_links = $nieuwsbrief['kolom_links'] ?? null;
	$kolom_rechts = $nieuwsbrief['kolom_rechts'] ?? null;
	?>

	<!-- Boven footer -->
	<section class="bg_lichtgroen">
		<section class="CTA max-width space">

			<?php if ($kolom_links) : ?>
				<section class="nieuwsbrief">
					<?php if (!empty($kolom_links['titel'])) : ?>
						<h2><?php echo esc_html($kolom_links['titel']); ?></h2>
					<?php endif; ?>

					<?php if (!empty($kolom_links['tekst'])) : ?>
						<?php echo ($kolom_links['tekst']); ?>
					<?php endif; ?>

					<?php if (!empty($kolom_links['formulier_shortcode'])) : ?>
						<?php echo do_shortcode($kolom_links['formulier_shortcode']); ?>
					<?php endif; ?>
				</section>
			<?php endif; ?>

			<?php if ($kolom_rechts) : ?>
				<section class="CTA_column nieuwsbrief">
					<?php if (!empty($kolom_rechts['titel'])) : ?>
						<h2><?php echo esc_html($kolom_rechts['titel']); ?></h2>
					<?php endif; ?>

					<?php if (!empty($kolom_rechts['tekst'])) : ?>
						<?php echo ($kolom_rechts['tekst']); ?>
					<?php endif; ?>

					<?php if (!empty($kolom_rechts['knop']) && is_array($kolom_rechts['knop'])) :
						$knop = $kolom_rechts['knop'];
						?>
						<a href="<?php echo esc_url($knop['url']); ?>" class="btn_groen"
						<?php echo !empty($knop['target']) ? 'target="' . esc_attr($knop['target']) . '"' : ''; ?>>
							<p><?php echo esc_html($knop['title']); ?></p>
						</a>
					<?php endif; ?>
				</section>
			<?php endif; ?>

		</section>
	</section>


    <section class="footerTop max-width">
        <?php
        // Haal de footer menu instellingen op
        $footer_menu = get_field('footer_menu', 'option');

        if ($footer_menu) :

            // 1. Linkerkolom
            if (!empty($footer_menu['kolom_links'])) :
                $kolom_links = $footer_menu['kolom_links'];
                ?>
                <section class="footer-item">
                    <?php if (!empty($kolom_links['titel'])) : ?>
                        <h3><?php echo esc_html($kolom_links['titel']); ?></h3>
                    <?php endif; ?>
                    <p>
                        <?php 
                        echo !empty($kolom_links['naam']) ? nl2br(esc_html($kolom_links['naam'])) . '<br>' : '';
                        echo !empty($kolom_links['straat']) ? nl2br(esc_html($kolom_links['straat'])) . '<br>' : '';
                        echo !empty($kolom_links['postcode']) ? nl2br(esc_html($kolom_links['postcode'])) . '<br>' : '';
                        ?>
                    </p>
                    <p>
                        <?php 
                        if (!empty($kolom_links['bereikbaarheid']['url'])) :
                            echo '<a href="' . esc_url($kolom_links['bereikbaarheid']['url']) . '" target="' . esc_attr($kolom_links['bereikbaarheid']['target'] ?? '_self') . '">' . esc_html($kolom_links['bereikbaarheid']['title']) . '</a><br>';
                        endif;
                        echo !empty($kolom_links['dag']) ? nl2br(esc_html($kolom_links['dag'])) . '<br>' : '';
                        echo !empty($kolom_links['tijd']) ? nl2br(esc_html($kolom_links['tijd'])) : '';
                        ?>
                    </p>
                </section>
            <?php endif; ?>

            <?php
            // 2. Middelste kolom - Menu Items
            if (!empty($footer_menu['menu_items'])) :
                ?>
                <ul class="footer-item footer-menu">
                    <?php foreach ($footer_menu['menu_items'] as $menu_item) :
                        if (!empty($menu_item['menu_item']['url'])) : ?>
                            <li>
                                <a href="<?php echo esc_url($menu_item['menu_item']['url']); ?>" target="<?php echo esc_attr($menu_item['menu_item']['target'] ?? '_self'); ?>">
                                    <?php echo esc_html($menu_item['menu_item']['title']); ?>
                                </a>
                            </li>
                        <?php endif;
                    endforeach; ?>
                </ul>
            <?php endif; ?>

            <?php
            // 3. Rechterkolom - Contact
            if (!empty($footer_menu['kolom_rechts'])) :
                $kolom_rechts = $footer_menu['kolom_rechts'];
                ?>
                <section class="footer-item">
                    <?php if (!empty($kolom_rechts['titel'])) : ?>
                        <h3><?php echo esc_html($kolom_rechts['titel']); ?></h3>
                    <?php endif; ?>
                    <p>
                        <?php 
                        echo !empty($kolom_rechts['naam_vereniging']) ? nl2br(esc_html($kolom_rechts['naam_vereniging'])) . '<br>' : '';
                        echo !empty($kolom_rechts['postbus']) ? nl2br(esc_html($kolom_rechts['postbus'])) . '<br>' : '';
                        echo !empty($kolom_rechts['postcode']) ? nl2br(esc_html($kolom_rechts['postcode'])) . '<br>' : '';
                        ?>
                    </p>
                    <p>
                        <?php 
                        if (!empty($kolom_rechts['telefoonnummer']['url'])) :
                            echo '<a href="' . esc_url($kolom_rechts['telefoonnummer']['url']) . '" target="' . esc_attr($kolom_rechts['telefoonnummer']['target'] ?? '_self') . '">' . esc_html($kolom_rechts['telefoonnummer']['title']) . '</a><br>';
                        endif;
                        if (!empty($kolom_rechts['email']['url'])) :
                            echo '<a href="' . esc_url($kolom_rechts['email']['url']) . '" target="' . esc_attr($kolom_rechts['email']['target'] ?? '_self') . '">' . esc_html($kolom_rechts['email']['title']) . '</a>';
                        endif;
                        ?>
                    </p>
                </section>
            <?php endif; ?>

        <?php endif; ?>

		<?php
			// Haal de groep 'algemeen' op van de options page
			$algemeen = get_field('algemeen', 'option');

			if ($algemeen) :

				// Haal logo en social media uit de groep 'algemeen'
				$logo = $algemeen['logo'] ?? null;
				$socialmedia = $algemeen['socialmedia'] ?? null;

				if ($logo || $socialmedia) : ?>
					<section class="footer-item">
						<?php if (!empty($logo)) : ?>
							<img src="<?php echo esc_url($logo['url']); ?>" alt="<?php echo esc_attr($logo['alt']); ?>">
						<?php endif; ?>

						<?php if (!empty($socialmedia)) : ?>
							<ul>
								<?php foreach ($socialmedia as $social) :
									$link = $social['link'] ?? null;
									$logo = $social['logo'] ?? null; // icon is now expected to be an image field

									if (!empty($link) && !empty($logo)) : ?>
										<li>
											<a href="<?php echo esc_url($link); ?>" target="_blank">
												<img src="<?php echo esc_url($logo['url']); ?>" alt="<?php echo esc_attr($logo['alt']); ?>">
											</a>
										</li>
									<?php endif;
								endforeach; ?>
							</ul>
						<?php endif; ?>
					</section>
				<?php endif;
			endif;
		?>
    </section>

	<?php
	$algemeen = get_field('algemeen', 'option');
	$disclaimers = $algemeen['disclaimers'] ?? null;
	$copyright = $algemeen['copyright'] ?? null;
	?>

	<section class="footerBottom">
		<ul>
			<li><h5>© <?php echo date('Y'); ?> <?php echo esc_html($copyright); ?></h5></li>
			<li>
				<?php if (!empty($disclaimers)) : ?>
					<?php foreach ($disclaimers as $item) :
						$pagina = $item['pagina'] ?? null;

						if (!empty($pagina['url']) && !empty($pagina['title'])) : ?>
							<a href="<?php echo esc_url($pagina['url']); ?>" <?php echo !empty($pagina['target']) ? 'target="' . esc_attr($pagina['target']) . '"' : ''; ?>>
								<h5><?php echo esc_html($pagina['title']); ?></h5>
							</a>
						<?php endif;
					endforeach; ?>
				<?php endif; ?>
			</li>
			<!-- <li><h5>Powered by Beau-Design</h5></li> -->
		</ul>
	</section>

</footer>
<?php wp_footer(); ?>
</body>
</html>
