<?php get_header(); ?>
<?php if (have_rows('mediatheek_leden')): ?>
    <?php while (have_rows('mediatheek_leden')):
        the_row(); ?>

        <!-- Banner + intro  -->
        <?php if (get_row_layout() == 'banner'): ?>
            <section class="atf bannerImg roodKleur">
                <?php $image = get_sub_field('afbeelding');
                if ($image): ?>
                    <img src="<?php echo esc_url($image['url']); ?>" alt="#">
                <?php endif; ?>
                <h1><?php the_sub_field('titel'); ?></h1>
            </section>

            <section class="introtekst max-width">
                <?php the_sub_field('beschrijving'); ?>
            </section>


            <!-- media_galerij  -->
        <?php elseif (get_row_layout() == 'media_galerij'): ?>
            <section class="max-width extraSpace">
                <h2><?php the_sub_field('titel'); ?></h2>
                <div class="mediaSwiper mymediaSwiper">
                    <div class="mediaSwiper-wrapper">
                        <?php if (have_rows('afbeeldingen')): ?>
                            <?php while (have_rows('afbeeldingen')):
                                the_row(); ?>
                                <div class="mediaSwiper-slide">
                                    <?php $image = get_sub_field('afbeelding');
                                    if ($image): ?>
                                        <img src="<?php echo esc_url($image['url']); ?>" alt="#">
                                    <?php endif; ?>
                                </div>
                            <?php endwhile; ?>
                        <?php endif; ?>

                    </div>
                    <div class="mediaSwiper-button-next"></div>
                    <div class="mediaSwiper-button-prev"></div>
                    <div class="mediaSwiper-pagination"></div>
                </div>
            </section>


            <!-- video breaker  -->
        <?php elseif (get_row_layout() == 'breaker'): ?>
            <!-- <iframe class="videoBanner" src="https://www.youtube.com/embed/2HZpS_eq6Iw?si=X8Ghft9H_nX0RreZ"
                title="YouTube video player" frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe> -->

            <div class="embed_container">
                <?php the_sub_field('video_afbeelding'); ?>
            </div>

            <!-- media  -->
        <?php elseif (get_row_layout() == 'media'): ?>
            <section class="steunOptie max-width">
                <h2 class="bruinKleur"><?php the_sub_field('titel'); ?></h2>
                <ul class="steun-grid">
                    <?php if (have_rows('opties')): ?>
                        <?php while (have_rows('opties')):
                            the_row(); ?>
                            <li>
                                <?php $image = get_sub_field('afbeelding');
                                if ($image): ?>
                                    <img src="<?php echo esc_url($image['url']); ?>" alt="#">
                                <?php endif; ?>
                                <h3 class="bruinKleur"><?php the_sub_field('titel'); ?></h3>
                                <?php the_sub_field('beschrijving'); ?>
                                <?php
                                $link = get_sub_field('knop'); // Ophalen van het ACF-veld 'knop'
                                if ($link):
                                    $link_url = $link['url'];
                                    $link_title = $link['title'];
                                    $link_target = $link['target'] ? $link['target'] : '_self';
                                    ?>
                                    <a href="<?php echo esc_url($link_url); ?>" class="btn_bruin"
                                        target="<?php echo esc_attr($link_target); ?>">
                                        <?php echo esc_html($link_title); ?>
                                    </a>
                                <?php endif; ?>
                            </li>
                        <?php endwhile; ?>
                    <?php endif; ?>
                    <!-- <li>
                        <img src="https://haendel.bofesto.nl/wp-content/uploads/2024/09/kerk.jpg" alt="">
                        <h3 class="bruinKleur">LOUIS BUSKENS</h3>
                        <p>Louis Buskens kreeg zijn opleiding aan het Tilburgs Conservatorium waar hij naast koordirectie en
                            schoolmuziek ook blokfluit studeerde.</p>
                        <a href="#" class="btn_bruin">Lees verder</a>
                    </li>
                    <li>
                        <img src="https://haendel.bofesto.nl/wp-content/uploads/2024/09/kerk.jpg" alt="">
                        <h3 class="bruinKleur">LOUIS BUSKENS</h3>
                        <p>Louis Buskens kreeg zijn opleiding aan het Tilburgs Conservatorium waar hij naast koordirectie en
                            schoolmuziek ook blokfluit studeerde.</p>
                        <a href="#" class="btn_bruin">Lees verder</a>
                    </li>
                    <li>
                        <img src="https://haendel.bofesto.nl/wp-content/uploads/2024/09/kerk.jpg" alt="">
                        <h3 class="bruinKleur">LOUIS BUSKENS</h3>
                        <p>Louis Buskens kreeg zijn opleiding aan het Tilburgs Conservatorium waar hij naast koordirectie en
                            schoolmuziek ook blokfluit studeerde.</p>
                        <a href="#" class="btn_bruin">Lees verder</a>
                    </li> -->

                    <!-- Herhaal voor elk lijstitem -->
                </ul>
            </section>





              <!-- media  -->
        <?php elseif (get_row_layout() == 'media_extra'): ?>
            <section class="steunOptie max-width">
                <h2 class="bruinKleur"><?php the_sub_field('titel'); ?></h2>
                <ul class="steun-grid">
                    <?php if (have_rows('opties')): ?>
                        <?php while (have_rows('opties')):
                            the_row(); ?>
                            <li>
                                <?php $image = get_sub_field('afbeelding');
                                if ($image): ?>
                                    <img src="<?php echo esc_url($image['url']); ?>" alt="#">
                                <?php endif; ?>
                                <h3 class="bruinKleur"><?php the_sub_field('titel'); ?></h3>
                                <?php the_sub_field('beschrijving'); ?>
                                <?php
                                $link = get_sub_field('knop'); // Ophalen van het ACF-veld 'knop'
                                if ($link):
                                    $link_url = $link['url'];
                                    $link_title = $link['title'];
                                    $link_target = $link['target'] ? $link['target'] : '_self';
                                    ?>
                                    <a href="<?php echo esc_url($link_url); ?>" class="btn_bruin"
                                        target="<?php echo esc_attr($link_target); ?>">
                                        <?php echo esc_html($link_title); ?>
                                    </a>
                                <?php endif; ?>
                            </li>
                        <?php endwhile; ?>
                    <?php endif; ?>
                    <!-- <li>
                        <img src="https://haendel.bofesto.nl/wp-content/uploads/2024/09/kerk.jpg" alt="">
                        <h3 class="bruinKleur">LOUIS BUSKENS</h3>
                        <p>Louis Buskens kreeg zijn opleiding aan het Tilburgs Conservatorium waar hij naast koordirectie en
                            schoolmuziek ook blokfluit studeerde.</p>
                        <a href="#" class="btn_bruin">Lees verder</a>
                    </li>
                    <li>
                        <img src="https://haendel.bofesto.nl/wp-content/uploads/2024/09/kerk.jpg" alt="">
                        <h3 class="bruinKleur">LOUIS BUSKENS</h3>
                        <p>Louis Buskens kreeg zijn opleiding aan het Tilburgs Conservatorium waar hij naast koordirectie en
                            schoolmuziek ook blokfluit studeerde.</p>
                        <a href="#" class="btn_bruin">Lees verder</a>
                    </li>
                    <li>
                        <img src="https://haendel.bofesto.nl/wp-content/uploads/2024/09/kerk.jpg" alt="">
                        <h3 class="bruinKleur">LOUIS BUSKENS</h3>
                        <p>Louis Buskens kreeg zijn opleiding aan het Tilburgs Conservatorium waar hij naast koordirectie en
                            schoolmuziek ook blokfluit studeerde.</p>
                        <a href="#" class="btn_bruin">Lees verder</a>
                    </li> -->

                    <!-- Herhaal voor elk lijstitem -->
                </ul>
            </section>





        <?php endif; ?>
    <?php endwhile; ?>
<?php endif; ?>
<?php get_footer(); ?>