<?php get_header(); ?>
<?php if (have_rows('sponsor')): ?>
    <?php while (have_rows('sponsor')):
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

            <!-- intro   -->
        <?php elseif (get_row_layout() == 'twee_column'): ?>
            <section class="max-width overigeVrijwillegerTotaal max-width">
                <section class="eenXColumn overigeVrijwillegers">
                    <section>
                        <?php the_sub_field('beschrijving_links'); ?>
                    </section>
                    <section>
                        <?php the_sub_field('beschrijving_rechts'); ?>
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
            </section>


            <!-- Sponsor   -->
        <?php elseif (get_row_layout() == 'sponsoren'): ?>
            <section style="padding-top: 50px;" class="sponsorSlider bg_transparant_lichtgroen">
                <section class="swipeGelijk myswipeGelijk max-width">
                    <ul class="swipeGelijk-wrapper">

                        <?php
                        if (have_rows('sponsor_herhaler')):
                            ?>
                            <?php
                            while (have_rows('sponsor_herhaler')):
                                the_row();
                                ?>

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

                                <?php
                                // End loop.
                            endwhile;
                            ?>
                            <?php
                            // No value.
                        else:
                            // Do something...
                        endif;

                        ?>

                    </ul>
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                    <!-- <div class="swipeGelijk-button-next"></div>
                    <div class="swipeGelijk-button-prev"></div>
                    <div class="swipeGelijk-pagination"></div> -->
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