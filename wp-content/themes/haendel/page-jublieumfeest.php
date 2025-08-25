<?php get_header(); ?>
<?php if (have_rows('jubileumfeest')): ?>
    <?php while (have_rows('jubileumfeest')):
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

            <!-- media_galerij  -->
        <?php elseif (get_row_layout() == 'media_gallerij'): ?>
            <section class="max-width extraSpace">
                <h2><?php the_sub_field('titel'); ?></h2>
                <div class="mediaSwiper mymediaSwiper">
                    <div class="mediaSwiper-wrapper">
                    <?php if (have_rows('afbeeldingen')): ?>
                            <?php while (have_rows('afbeeldingen')):
                                the_row(); ?>
                                <div class="mediaSwiper-slide">
                                    <?php $image = get_sub_field('afbeelding');
                                    if ($image): ?>
                                        <img src="<?php echo esc_url($image['url']); ?>" alt="#">
                                    <?php endif; ?>
                                </div>
                            <?php endwhile; ?>
                        <?php endif; ?>

                    </div>

                    <div class="mediaSwiper-button-next"></div>
                    <div class="mediaSwiper-button-prev"></div>
                    <div class="mediaSwiper-pagination"></div>
                </div>
            </section>


        <?php endif; ?>
    <?php endwhile; ?>
<?php endif; ?>
<!-- slider van afbeeldinegen  -->

<?php get_footer(); ?>