<?php get_header(); ?>
<?php if (have_rows('projectzanger')): ?>
    <?php while (have_rows('projectzanger')):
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


            <!-- 1ste klomn  -->
        <?php elseif (get_row_layout() == 'een_column_projectzanger'): ?>
            <section class="eenXColumn reverse max-width introProjectzanger">
                <section>
                <?php $image = get_sub_field('afbeelding_zanger');
                if ($image): ?>
                    <img src="<?php echo esc_url($image['url']); ?>" alt="#">
                <?php endif; ?>
                </section>
                <section>
                    <h2 class="bruinKleur"><?php the_sub_field('titel'); ?></h2>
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
                    </ul>
                    <p>Bij uitzondering is het mogelijk om een kort traject van 4 repetities + generale repetitie en het concert mee
                        te zingen. De voorwaarde is dat het werk door en door gekend is en je een hoog ervaringsniveau hebt. Dit
                        wordt getoetst tijdens een auditie.</p> -->
                </section>
            </section>

            <!-- 1ste klomn  -->
            <?php elseif (get_row_layout() == 'breaker'): ?>
            <section class="banner projectzangerBanner">
            <?php $image = get_sub_field('afbeelding');
                if ($image): ?>
                    <img src="<?php echo esc_url($image['url']); ?>" alt="#">
                <?php endif; ?>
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

            <!-- <section class="ContactVraag max-width">
                <h2 class="subheadingXheading">
                    <span>Contact</span> <br>
                    heb je een vraag of wil
                    je meer informatie?
                </h2>
                <a href="#" class="btn_rood">Neem contact op</a>
            </section> -->

        <?php endif; ?>
    <?php endwhile; ?>
<?php endif; ?>
<?php get_footer(); ?>