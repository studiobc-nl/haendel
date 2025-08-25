<?php get_header(); ?>
<?php if (have_rows('smoelenboek')): ?>
    <?php while (have_rows('smoelenboek')):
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

            <!-- jaaragenda_lijst  -->
        <?php elseif (get_row_layout() == 'lijst_stemgroep'): ?>

            <section class="gastdirigenten smoelenboek max-width">
                <h2 class="bruinKleur"><?php the_sub_field('titel'); ?></h2>

                <ul>
                    <?php if (have_rows('persoon')): ?>
                        <?php while (have_rows('persoon')):
                            the_row(); ?>
                            <li>
                                <?php $image = get_sub_field('afbeelding');
                                if ($image): ?>
                                    <img src="<?php echo esc_url($image['url']); ?>" alt="#">
                                <?php endif; ?>

                                <h4><?php the_sub_field('titel'); ?></h4>
                                <h3><?php the_sub_field('naam'); ?></h3>

                                <?php
                                $link = get_sub_field('mail'); // Ophalen van het ACF-veld 'knop'
                                if ($link):
                                    $link_url = $link['url'];
                                    $link_title = $link['title'];
                                    $link_target = $link['target'] ? $link['target'] : '_self';
                                    ?>
                                    <a href="<?php echo esc_url($link_url); ?>" class="kleurRood"
                                        target="<?php echo esc_attr($link_target); ?>">
                                        <i class="fa-regular fa-envelope"></i>
                                        <?php echo esc_html($link_title); ?>
                                    </a>
                                <?php endif; ?>


                                <?php if (have_rows('nummers')): ?>
                                    <?php while (have_rows('nummers')):
                                        the_row(); ?>


                                    <?php endwhile; ?>
                                <?php endif; ?>

                                <?php if (have_rows('nummers')): ?>
                                    <?php while (have_rows('nummers')):
                                        the_row(); ?>

                                        <div>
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
                                            </div>
                                        <?php endif; ?>

                                    <?php endwhile; ?>
                                <?php endif; ?>



                            </li>

                        <?php endwhile; ?>
                    <?php endif; ?>
                    <!-- <li>
                <img src="https://haendel.bofesto.nl/wp-content/uploads/2024/09/kerk.jpg" alt="">
                <h4>1e sopraan</h4>
                <h3>Naam naam</h3>
                <p><i class="fa-regular fa-envelope"></i> Email@mail.com</p>
                <p><i class="fa-regular fa-phone"></i> 053 230 4867 / 06 22 96 16 76</p>
        </li>
        <li>
                <img src="https://haendel.bofesto.nl/wp-content/uploads/2024/09/kerk.jpg" alt="">
                <h4>1e sopraan</h4>
                <h3>Naam naam</h3>
                <p><i class="fa-regular fa-envelope"></i> Email@mail.com</p>
                <p><i class="fa-regular fa-phone"></i> 053 230 4867 / 06 22 96 16 76</p>
        </li> -->



                </ul>
            </section>


        <?php endif; ?>
    <?php endwhile; ?>
<?php endif; ?>


<?php get_footer(); ?>