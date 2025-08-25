<?php get_header(); ?>


<?php if (have_rows('begeleiding')): ?>
    <?php while (have_rows('begeleiding')):
        the_row(); ?>

        <!-- Banner + intro  -->
        <?php if (get_row_layout() == 'banner'): ?>

            <section class="atf bannerImg">
                <?php $image = get_sub_field('afbeelding');
                if ($image): ?>
                    <img src="<?php echo esc_url($image['url']); ?>" alt="#">
                <?php endif; ?>
                <h1><?php the_sub_field('titel'); ?></h1>
            </section>

            <!-- Naam + intro -->
        <?php elseif (get_row_layout() == 'een_column'): ?>
            <section class="eenXColumn max-width">
                <section>
                    <?php $image = get_sub_field('afbeelding4');
                    if ($image): ?>
                        <img src="<?php echo esc_url($image['url']); ?>" alt="#">
                    <?php endif; ?>
                </section>

                <section>
                    <h2 class="bruinKleur"><?php the_sub_field('titel'); ?></h2>
                    <h3><?php the_sub_field('subtitel'); ?></h3>
                    <?php the_sub_field('beschrijving'); ?>
                    <span class="points"></span>

                    <span class="moreText" style="display: none;">
                        <?php the_sub_field('beschrijving_leesmeer'); ?>
                    </span>
                    <button onclick="toggleText(this)" class="textButton btn_bruin">
                        Lees meer
                    </button>
                </section>
            </section>




            <!-- Breaker -->
        <?php elseif (get_row_layout() == 'breaker'): ?>

            <section class="banner">
                <?php $image = get_sub_field('afbeelding');
                if ($image): ?>
                    <img src="<?php echo esc_url($image['url']); ?>" alt="#">
                <?php endif; ?>
            </section>

            <!-- twee_column -->
        <?php elseif (get_row_layout() == 'twee_column'): ?>

            <section class="overzichtDirigenten max-width">
                <h2><?php the_sub_field('titel'); ?></h2>
                <div>
                    <?php the_sub_field('beschrijving_links'); ?>
                    <?php the_sub_field('beschrijving_rechts'); ?>
                </div>
                <?php
                $link = get_sub_field('knop'); // ACF-veld 'ontdek_knop'
                if ($link):
                    $link_url = $link['url'];
                    $link_title = $link['title'] ? $link['title'] : 'Ontdek meer'; // Fallback tekst als 'title' leeg is
                    $link_target = $link['target'] ? $link['target'] : '_self';
                    ?>
                    <a href="<?php echo esc_url($link_url); ?>" class="btn_rood btnRoodLeft"
                        target="<?php echo esc_attr($link_target); ?>">
                        <?php echo esc_html($link_title); ?>
                    </a>
                <?php endif; ?>
            </section>

            <!-- Laatste section -->
            <?php elseif (get_row_layout() == 'een_column_extra'): ?>
            <section class="eenXColumn PaulIntroDropdown max-width space">
                <section>
                <?php $image = get_sub_field('afbeelding');
                if ($image): ?>
                    <img src="<?php echo esc_url($image['url']); ?>" alt="#">
                <?php endif; ?>
                </section>

                <section>
                    <h2 class="bruinKleur"><?php the_sub_field('titel'); ?></h2>
                    <h3><?php the_sub_field('subtitel'); ?></h3>
               
                    <?php the_sub_field('beschrijving'); ?>
                        <span class="points"></span>

                        <span class="moreText" style="display: none;"> 
                        <?php the_sub_field('lees_meer'); ?>
                        </span>
          
                    <button onclick="toggleText(this)" class="textButton btn_bruin">
                        Lees meer
                    </button>
                </section>
            </section>


            <!-- LET OP: deze script is anders dan de script op de andere pagina's (dirigent en gastdirigenten: omdat hier 2 dropdowns werken met class ipv id) -->
            <!-- LET OP: deze script is anders dan de script op de andere pagina's (dirigent en gastdirigenten: omdat hier 2 dropdowns werken met class ipv id) -->
            <!-- LET OP: deze script is anders dan de script op de andere pagina's (dirigent en gastdirigenten: omdat hier 2 dropdowns werken met class ipv id) -->
            <script>
                function toggleText(button) {
                    // Find the closest section to the clicked button
                    let section = button.closest('section');

                    // Find the points and moreText within the section
                    let points = section.querySelector('.points');
                    let showMoreText = section.querySelector('.moreText');

                    // Toggle the visibility
                    if (points.style.display === "none") {
                        showMoreText.style.display = "none";
                        points.style.display = "inline";
                        button.innerHTML = "Lees meer";
                    } else {
                        showMoreText.style.display = "inline";
                        points.style.display = "none";
                        button.innerHTML = "Lees minder";
                    }
                }
            </script>



        <?php endif; ?>
    <?php endwhile; ?>
<?php endif; ?>



<?php get_footer(); ?>