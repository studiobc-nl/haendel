<?php get_header(); ?>
<?php if (have_rows('zelfstudie')): ?>
    <?php while (have_rows('zelfstudie')):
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
                <h2><?php the_sub_field('titel_beschrijving'); ?></h2>
                <?php the_sub_field('beschrijving'); ?>
            </section>


            <!-- zangcoaches  -->
        <?php elseif (get_row_layout() == 'zangcoaches'): ?>
            <section class="koopKaarten bestuursoverzicht max-width">
                <section class="stemgroepVertegenwoordigers">
                    <h2><?php the_sub_field('titel'); ?></h2>

                    <?php if (have_rows('lijst')): ?>
                        <?php while (have_rows('lijst')):
                            the_row(); ?>
                            <article>
                                <ul>
                                    <li>
                                        <h3><?php the_sub_field('naam'); ?></h3>
                                    </li>
                                    <li>
                                        <?php if (have_rows('nummers')): ?>
                                            <?php while (have_rows('nummers')):
                                                the_row(); ?>

                                                <?php
                                                $link = get_sub_field('vaste_lijn'); // Ophalen van het ACF-veld 'knop'
                                                if ($link):
                                                    $link_url = $link['url'];
                                                    $link_title = $link['title'];
                                                    $link_target = $link['target'] ? $link['target'] : '_self';
                                                    ?>
                                                    <a href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>">
                                                        <?php echo esc_html($link_title); ?>
                                                    </a>
                                                <?php endif; ?>
                                                /
                                                <?php
                                                $link = get_sub_field('mobiel_nummer'); // Ophalen van het ACF-veld 'knop'
                                                if ($link):
                                                    $link_url = $link['url'];
                                                    $link_title = $link['title'];
                                                    $link_target = $link['target'] ? $link['target'] : '_self';
                                                    ?>
                                                    <a href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>">
                                                        <?php echo esc_html($link_title); ?>
                                                    </a>
                                                <?php endif; ?>

                                            <?php endwhile; ?>
                                        <?php endif; ?>
                                    </li>
                                    <li>
                                        <i><i class="fa-regular fa-envelope"></i></i>
                                        <?php
                                        $link = get_sub_field('mail'); // Ophalen van het ACF-veld 'knop'
                                        if ($link):
                                            $link_url = $link['url'];
                                            $link_title = $link['title'];
                                            $link_target = $link['target'] ? $link['target'] : '_self';
                                            ?>
                                            <a href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>">
                                                <?php echo esc_html($link_title); ?>
                                            </a>
                                        <?php endif; ?>
                                    </li>
                                </ul>
                            </article>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </section>
            </section>


            <!-- oefenbestanden  -->
        <?php elseif (get_row_layout() == 'oefenbestanden'): ?>
            <section class="bg_transparant_lichtgroen">
                <section class="steunOptie max-width">
                    <h2><?php the_sub_field('titel'); ?></h2>
                    <?php the_sub_field('beschrijving'); ?>
                    <ul class="steun-grid">
                    <?php if (have_rows('lijst')): ?>
                    <?php while (have_rows('lijst')):
                        the_row(); ?>
                        <li>
                        <?php $image = get_sub_field('afbeelding');
                if ($image): ?>
                    <img src="<?php echo esc_url($image['url']); ?>" alt="#">
                <?php endif; ?>
                            <h3 class="bruinKleur"><?php the_sub_field('titel'); ?></h3>
                            <?php
                    $link = get_sub_field('knop'); // ACF-veld 'ontdek_knop'
                    if ($link):
                        $link_url = $link['url'];
                        $link_title = $link['title'] ? $link['title'] : 'Ontdek meer'; // Fallback tekst als 'title' leeg is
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
   

                    </ul>
                </section>
            </section>


                <!-- oefenbestanden  -->
                <?php elseif (get_row_layout() == 'een_column'): ?>
            <section class="eenXColumn reverse max-width">
                <section>
                <?php $image = get_sub_field('afbeelding');
                if ($image): ?>
                    <img src="<?php echo esc_url($image['url']); ?>" alt="#">
                <?php endif; ?>
                </section>
                <section>
                    <h2 class="bruinKleur"><?php the_sub_field('titel'); ?></h2>
                    <?php the_sub_field('beschrijving'); ?>
                    <?php
                $link = get_sub_field('knop'); // ACF-veld 'download_knop'
                if ($link):
                    $link_url = $link['url'];
                    $link_title = $link['title'] ? $link['title'] : 'Biografie Händel'; // Standaardtitel indien leeg
                    $link_target = $link['target'] ? $link['target'] : '_self';
                    ?>
                    <a href="<?php echo esc_url($link_url); ?>" class="btn_bruin"
                        target="<?php echo esc_attr($link_target); ?>">
                        <span><?php echo esc_html($link_title); ?></span>
                    </a>
                <?php endif; ?>

                </section>
            </section>

        <?php endif; ?>
    <?php endwhile; ?>
<?php endif; ?>

<?php get_footer(); ?>