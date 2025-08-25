<?php get_header(); ?>
<?php if (have_rows('helpful_handel')): ?>
    <?php while (have_rows('helpful_handel')):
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
                </section>
            </section>


            <!-- twee column  -->
        <?php elseif (get_row_layout() == 'twee_column'): ?>
            <section class="bg_transparant_lichtgroen">
                <section class="tweeXColumn max-width extraSpace space tweeColumnXa">
                    <h2 class="bruinKleur">BIJZONDERE CONCERTEN</h2>
                    <ul class="space">
                        <?php if (have_rows('kolom_links')): ?>
                            <?php while (have_rows('kolom_links')):
                                the_row(); ?>
                                <li>
                                    <!-- <a href="#"> -->
                                    <div>
                                        <?php $image = get_sub_field('afbeelding');
                                        if ($image): ?>
                                            <img src="<?php echo esc_url($image['url']); ?>" alt="#">
                                        <?php endif; ?>
                                    </div>
                                    <h2 class="bruinKleur"><?php the_sub_field('titel'); ?></h2>
                                    <?php the_sub_field('beschrijving'); ?>
                                    <!-- <span class="btn_rood">
            <p>Meer informatie</p>
          </span> -->
                                    <!-- </a> -->
                                </li>
                            <?php endwhile; ?>
                        <?php endif; ?>

                        <?php if (have_rows('kolom_rechts')): ?>
                            <?php while (have_rows('kolom_rechts')):
                                the_row(); ?>
                                <li>
                                    <div class="embed_container">
                                        <?php the_sub_field('video_afbeelding'); ?>
                                    </div>
                                    <h2 class="bruinKleur"><?php the_sub_field('titel'); ?></h2>
                                    <?php the_sub_field('beschrijving'); ?>
                                </li>
                            <?php endwhile; ?>
                        <?php endif; ?>

                        <!-- <div>
          <iframe width="100%" height="600px" src="https://www.youtube.com/embed/2HZpS_eq6Iw?si=X8Ghft9H_nX0RreZ" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
          </div>
          <h2 class="bruinKleur">Zing mee!</h2>
          <p>Wil je grote koorwerken zingen, met goede orkesten en in grote concertzalen? En vind je het een uitdaging
            om ook minder bekende muziek te zingen? Kom dan kennismaken op een van onze repetities (laat even weten dat
            je komt!). Als de kennismaking bevalt kun je direct komen meezingen op enkele repetities. Daarna maken we
            een afspraak voor een eenvoudige stemtest bij de dirigent.</p> -->




                    </ul>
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