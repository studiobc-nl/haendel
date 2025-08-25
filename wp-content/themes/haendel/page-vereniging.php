<?php get_header(); ?>
<?php if (have_rows('vereniging')): ?>
    <?php while (have_rows('vereniging')):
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

            <!-- lange lijst  -->
        <?php elseif (get_row_layout() == 'download_lijst'): ?>

            <?php if (have_rows('lijst')): ?>
                        <?php while (have_rows('lijst')):
                            the_row(); ?>

            <section class="koopKaarten bestuursoverzicht extraSpace max-width">
                <h2><?php the_sub_field('titel'); ?></h2>
                <section>

                    <?php if (have_rows('document')): ?>
                        <?php while (have_rows('document')):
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
                                            <a href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>">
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

            <?php endwhile; ?>
            <?php endif; ?>
            
        

        <?php endif; ?>
    <?php endwhile; ?>
<?php endif; ?>
<?php get_footer(); ?>