<?php get_header(); ?>

<?php if (have_rows('organisatie')): ?>
    <?php while (have_rows('organisatie')):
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


            <!-- Intro bestuur -->
        <?php elseif (get_row_layout() == 'een_column'): ?>
            <section class="eenXColumn reverse max-width ">
                <section>
                    <?php $image = get_sub_field('afbeelding');
                    if ($image): ?>
                        <img src="<?php echo esc_url($image['url']); ?>" alt="#">
                    <?php endif; ?>
                </section>
                <section>
                    <h2 class="bruinKleur"><?php the_sub_field('titel'); ?></h2>
                    <?php the_sub_field('beschrijving'); ?>

                </section>
            </section>


            <!-- Contacten bestuur -->
        <?php elseif (get_row_layout() == 'contacten'): ?>
            <section id="koopKaarten" class="organisatie bestuursoverzicht max-width">

                <?php if (have_rows('contact')): // Controleer of er items zijn in de repeater 'teamleden' ?>
                    <table>
                        <tbody>
                            <?php while (have_rows('contact')):
                                the_row(); ?>
                                <tr>
                                    <td>
                                        <h3><?php the_sub_field('titel'); ?></h3>
                                    </td>
                                    <td><?php the_sub_field('subtitel'); ?></td>
                                    <td>
                                        <i class="fa-regular fa-envelope"></i>
                                        <?php
                                        $link = get_sub_field('mail');
                                        if ($link):
                                            $link_url = $link['url'];
                                            $link_title = $link['title'] ? $link['title'] : 'Ontdek meer';
                                            $link_target = $link['target'] ? $link['target'] : '_self';
                                            ?>
                                            <a href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>">
                                                <?php echo esc_html($link_title); ?>
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php endif; ?>



            </section>


            <!-- breaker -->
        <?php elseif (get_row_layout() == 'breaker'): ?>
            <section class="banner">
                <?php $image = get_sub_field('afbeelding');
                if ($image): ?>
                    <img src="<?php echo esc_url($image['url']); ?>" alt="#">
                <?php endif; ?>
            </section>



            <!-- Vrijwillegers -->
        <?php elseif (get_row_layout() == 'twee_column'): ?>

            <section class="max-width overigeVrijwillegerTotaal max-width">
                <h2><?php the_sub_field('titel'); ?></h2>
                <section class="eenXColumn overigeVrijwillegers">
                    <section>
                        <?php the_sub_field('beschrijving_links'); ?>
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
                    <section>
                        <?php the_sub_field('beschrijving_rechts'); ?>
                    </section>
                </section>
            </section>

        <?php endif; ?>
    <?php endwhile; ?>
<?php endif; ?>


<?php get_footer(); ?>