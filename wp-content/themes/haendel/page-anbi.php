<?php get_header(); ?>
<?php if (have_rows('anbi')): ?>
    <?php while (have_rows('anbi')):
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

            <!-- 2 column   -->
        <?php elseif (get_row_layout() == 'twee_column'): ?>
            <section class="max-width overigeVrijwillegerTotaal">
                <section class="eenXColumn overigeVrijwillegers">
                    <section>
                        <?php the_sub_field('beschrijving_links'); ?>
                    </section>
                    <section>
                        <?php the_sub_field('beschrijving_rechts'); ?>
                        <!-- <ul class="checklist ">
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

            <!-- twee_column_extra   -->
        <?php elseif (get_row_layout() == 'twee_column_extra'): ?>
            <section class="bg_transparant_lichtgroen ">
                <section class="eenXColumn reverse max-width space">
                    <section>
                        <?php $image = get_sub_field('afbeelding');
                        if ($image): ?>
                            <img style="height: auto;" src="<?php echo esc_url($image['url']); ?>" alt="#">
                        <?php endif; ?>
                    </section>
                    <section>
                        <h2 class="bruinKleur"><?php the_sub_field('titel'); ?></h2>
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
                    </section>
                </section>

            </section>


            <!-- twee_column_titel   -->
        <?php elseif (get_row_layout() == 'twee_column_titel'): ?>
            <section class="tweeXColumnXtitel max-width">
                <h2><?php the_sub_field('titel'); ?></h2>
                <section class="eenXColumn">
                    <section>
                    <?php $image = get_sub_field('afbeelding');
                        if ($image): ?>
                            <img src="<?php echo esc_url($image['url']); ?>" alt="#">
                        <?php endif; ?>
                    </section>
                    <section class="anbiWerkwijze">
                    <?php the_sub_field('beschrijving'); ?>
                        <!-- <ul class="checklist checklistRood">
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