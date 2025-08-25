<?php get_header(); ?>
<?php if (have_rows('happy_handel')): ?>
    <?php while (have_rows('happy_handel')):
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

        <?php elseif (get_row_layout() == 'een_column_home'): ?>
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

<?php elseif (get_row_layout() == 'media_galerij'): ?>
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
      <!-- <div class="mediaSwiper-slide"><img src="https://haendel.bofesto.nl/wp-content/uploads/2024/09/kerk.jpg" alt=""></div>
      <div class="mediaSwiper-slide"><img src="https://haendel.bofesto.nl/wp-content/uploads/2024/09/handel-stokje-kopie.jpg" alt="#"></div>
      <div class="mediaSwiper-slide"><img src="https://haendel.bofesto.nl/wp-content/uploads/2024/09/kerk.jpg" alt=""></div>
      <div class="mediaSwiper-slide"><img src="https://haendel.bofesto.nl/wp-content/uploads/2024/09/handel-stokje-kopie.jpg" alt="#"></div>
      <div class="mediaSwiper-slide"><img src="https://haendel.bofesto.nl/wp-content/uploads/2024/09/kerk.jpg" alt=""></div> -->
    </div>
    <div class="mediaSwiper-button-next"></div>
    <div class="mediaSwiper-button-prev"></div>
    <div class="mediaSwiper-pagination"></div>
  </div>
</section>


<!-- img slider -->
<?php endif; ?>
    <?php endwhile; ?>
<?php endif; ?>
<?php get_footer(); ?>