<?php get_header(); ?>
<?php if (have_rows('vriendenloterij')): ?>
    <?php while (have_rows('vriendenloterij')):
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
                    <?php $image = get_sub_field('afbeelding1');
                    if ($image): ?>
                        <img src="<?php echo esc_url($image['url']); ?>" alt="#">
                    <?php endif; ?>
                </section>
                <section>
                    <?php the_sub_field('beschrijving'); ?>
                </section>
            </section>

            <!-- aanmelden   -->
        <?php elseif (get_row_layout() == 'aanmelden'): ?>
            <section class="speelMee max-width">
                <?php
                $link = get_sub_field('knop'); // ACF-veld 'download_knop'
                if ($link):
                    $link_url = $link['url'];
                    $link_title = $link['title'] ? $link['title'] : 'Biografie Händel'; // Standaardtitel indien leeg
                    $link_target = $link['target'] ? $link['target'] : '_self';
                    ?>
                    <a href="<?php echo esc_url($link_url); ?>" class="btn_border btnDownload"
                        target="<?php echo esc_attr($link_target); ?>">
                        <span><?php echo esc_html($link_title); ?></span>
                        <span class="btn_rood">Speel mee</span>
                    </a>
                <?php endif; ?>
                <!-- <a href="#" class="btn_border btnDownload ">
                    <span>Speel mee voor de nederlandse händelvereniging</span>
                    <span class="btn_rood reverseBorder">Direct online aanmelden</span>
                    </p>
                </a> -->
            </section>



            <!-- column extra   -->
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