<?php get_header(); ?>
<?php if (have_rows('geschiedenis')): ?>
    <?php while (have_rows('geschiedenis')):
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

            <section class="introtekst max-width">
                <?php the_sub_field('beschrijving'); ?>
            </section>

            <!-- ?? -->
            <section class="max-width">
                <?php if (have_rows('documenten')): ?>
                    <?php while (have_rows('documenten')):
                        the_row(); ?>

                        <?php
                        $link = get_sub_field('bestand_link'); // Ophalen van het ACF-veld 'knop'
                        if ($link):
                            $link_url = $link['url'];
                            $link_title = $link['title'];
                            $link_target = $link['target'] ? $link['target'] : '_self';
                            ?>
                            <a href="<?php echo esc_url($link_url); ?>" class="btn_border btnDownload">
                                <?php $image = get_sub_field('afbeelding');
                                if ($image): ?>
                                    <img src="<?php echo esc_url($image['url']); ?>" alt="#">
                                <?php endif; ?>
                                <span><?php the_sub_field('titel'); ?></span>
                                <span><?php echo esc_html($link_title); ?></span>
                            </a>
                        <?php endif; ?>

                    <?php endwhile; ?>
                <?php endif; ?>
            </section>





            <!-- lange lijst  -->
        <?php elseif (get_row_layout() == 'geschiedenis_lijst'): ?>
            <section class="koopKaarten bestuursoverzicht extraSpace max-width">
                <?php the_sub_field('beschrijving'); ?>
                <section>
                    <?php if (have_rows('lijst')): ?>
                        <?php while (have_rows('lijst')):
                            the_row(); ?>
                            <article class="geschiedenis_download">
                                <ul>
                                    <li>
                                        <!-- <a href=""> -->
                                        <?php
                                        $link = get_sub_field('download'); // Ophalen van het ACF-veld 'knop'
                                        if ($link):
                                            $link_url = $link['url'];
                                            $link_title = $link['title'];
                                            $link_target = $link['target'] ? $link['target'] : '_self';
                                            ?>
                                            <a href="<?php echo esc_url($link_url); ?>"
                                                target="<?php echo esc_attr($link_target); ?>">
                                                <h3><?php the_sub_field('titel'); ?></h3>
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


        <?php endif; ?>
    <?php endwhile; ?>
<?php endif; ?>

<?php get_footer(); ?>