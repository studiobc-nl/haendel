<?php get_header(); ?>
<?php if (have_rows('adverteerder')): ?>
    <?php while (have_rows('adverteerder')):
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

            <!-- 1 column   -->
        <?php elseif (get_row_layout() == 'een_column'): ?>
            <section class="eenXColumn reverse max-width">
                <section>
                <?php $image = get_sub_field('afbeelding');
                if ($image): ?>
                    <img src="<?php echo esc_url($image['url']); ?>" alt="#">
                <?php endif; ?>
                </section>
                <section>
                <?php the_sub_field('beschrijving'); ?>
                </section>
            </section>



            <!-- 1 column extra  -->
            <?php elseif (get_row_layout() == 'een_column_extra'): ?>
            <section class="eenXColumn max-width IntroVriend">
                <section>
                <?php $image = get_sub_field('afbeelding');
                if ($image): ?>
                    <img src="<?php echo esc_url($image['url']); ?>" alt="#">
                <?php endif; ?>
                </section>
                <section>
                <?php the_sub_field('beschrijving'); ?>
                    <!-- <ul class="checklist">
                        <li>
                            <i class="fa-solid fa-check"></i>
                            <p>Het uitvoeren en promoten van werken van Handel en andere klassieke componisten.</p>
                        </li>
                        <li>
                            <i class="fa-solid fa-check"></i>
                            <p>Het uitvoeren en promoten van werken van Handel en andere klassieke componisten.</p>
                        </li>
                        <li>
                            <i class="fa-solid fa-check"></i>
                            <p>Het uitvoeren en promoten van werken van Handel en andere klassieke componisten.</p>
                        </li>
                    </ul> -->
                </section>
            </section>

            <!-- <section class="sponsorSlider bg_transparant_lichtgroen">
                <section class="swipeGelijk myswipeGelijk max-width">
                    <ul class="swipeGelijk-wrapper">
                        <li class="swipeGelijk-slide"><img
                                src="https://haendel.bofesto.nl/wp-content/uploads/2024/10/sponsortest.png" alt=""></li>
                        <li class="swipeGelijk-slide"><img
                                src="https://haendel.bofesto.nl/wp-content/uploads/2024/09/handel-logo-2024.png" alt=""></li>
                        <li class="swipeGelijk-slide"><img
                                src="https://haendel.bofesto.nl/wp-content/uploads/2024/10/sponsortest.png" alt=""></li>
                        <li class="swipeGelijk-slide"><img
                                src="https://haendel.bofesto.nl/wp-content/uploads/2024/09/handel-logo-2024.png" alt=""></li>
                        <li class="swipeGelijk-slide"><img
                                src="https://haendel.bofesto.nl/wp-content/uploads/2024/10/sponsortest.png" alt=""></li>
                        <li class="swipeGelijk-slide"><img
                                src="https://haendel.bofesto.nl/wp-content/uploads/2024/09/handel-logo-2024.png" alt=""></li>
                    </ul>
                    <div class="swipeGelijk-button-next"></div>
                    <div class="swipeGelijk-button-prev"></div>
                    <div class="swipeGelijk-pagination"></div>
                </section>
            </section> -->

                        <!-- Sponsor   -->
        <?php elseif (get_row_layout() == 'sponsoren'): ?>
            <section class="sponsorSlider bg_transparant_lichtgroen">
                <section class="swipeGelijk myswipeGelijk max-width">
                    <ul class="swipeGelijk-wrapper">
                        <?php if (have_rows('sponsor')): ?>
                            <?php while (have_rows('sponsor')):
                                the_row(); ?>
                                                         <li class="swipeGelijk-slide">
                                    <?php
                                    $link = get_sub_field('sponsor_link'); // ACF-veld 'download_knop'
                                    if ($link):
                                        $link_url = $link['url'];
                                        $link_title = $link['title'] ? $link['title'] : 'Biografie Händel'; // Standaardtitel indien leeg
                                        $link_target = $link['target'] ? $link['target'] : '_self';
                                        ?>
                                        <a href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>">

                                            <?php $image = get_sub_field('afbeelding');
                                            if ($image): ?>
                                                <img src="<?php echo esc_url($image['url']); ?>" alt="#">
                                            <?php endif; ?>
                                        </a>
                                    <?php endif; ?>

                                </li>
                            <?php endwhile; ?>
                        <?php endif; ?>
                        <!-- <li class="swipeGelijk-slide"><img src="https://haendel.bofesto.nl/wp-content/uploads/2024/09/handel-logo-2024.png" alt=""></li>
        <li class="swipeGelijk-slide"><img src="https://haendel.bofesto.nl/wp-content/uploads/2024/10/sponsortest.png" alt=""></li>
        <li class="swipeGelijk-slide"><img src="https://haendel.bofesto.nl/wp-content/uploads/2024/09/handel-logo-2024.png" alt=""></li>
        <li class="swipeGelijk-slide"><img src="https://haendel.bofesto.nl/wp-content/uploads/2024/10/sponsortest.png" alt=""></li>
        <li class="swipeGelijk-slide"><img src="https://haendel.bofesto.nl/wp-content/uploads/2024/09/handel-logo-2024.png" alt=""></li> -->
                    </ul>
                    <div class="swipeGelijk-button-next"></div>
                    <div class="swipeGelijk-button-prev"></div>
                    <div class="swipeGelijk-pagination"></div>
                </section>
            </section>

            <!-- contact  -->
            <?php elseif (get_row_layout() == 'contact'): ?>
            <section class="ContactVraag max-width">
                <h2 class="subheadingXheading">
                    <span><?php the_sub_field('titel'); ?></span> <br>
                    <?php the_sub_field('subtitel'); ?>
                </h2>
                <!-- <a href="#" class="btn_rood">Neem contact op</a> -->
                <?php
                $link = get_sub_field('knop'); // Ophalen van het ACF-veld 'knop'
                if ($link):
                    $link_url = $link['url'];
                    $link_title = $link['title'];
                    $link_target = $link['target'] ? $link['target'] : '_self';
                    ?>
                    <a href="<?php echo esc_url($link_url); ?>" class="btn_rood" target="<?php echo esc_attr($link_target); ?>">
                        <?php echo esc_html($link_title); ?>
                    </a>
                <?php endif; ?>

            </section>

        <?php endif; ?>
    <?php endwhile; ?>
<?php endif; ?>
<?php get_footer(); ?>