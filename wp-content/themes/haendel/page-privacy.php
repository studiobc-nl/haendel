<?php get_header(); ?>
<?php if (have_rows('privacy')): ?>
    <?php while (have_rows('privacy')):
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


            <!-- privacybeleid   -->
        <?php elseif (get_row_layout() == 'privacybeleid'): ?>
            <section class="FAQwerkgever privacy max-width">
                <section>
                    <?php if (have_rows('lijst')): // Controleer of er items zijn in de repeater 'teamleden' ?>
                        <?php while (have_rows('lijst')):
                            the_row(); ?>
                            <button>
                                <h3><?php the_sub_field('titel'); ?></h3> <i class="fa-solid fa-chevron-down"></i>
                            </button>
                            <article>
                                <?php the_sub_field('beschrijving'); ?>
                            </article>
                        <?php endwhile; ?>
                    <?php endif; ?>
                    <!-- <button>
                <h3>Titel</h3> <i class="fa-solid fa-chevron-down"></i> 
            </button>
            <article>
                <p>Hier kan uw tekst geplaatst worden. Deze alinea is bedoeld als voorbeeld van hoe een stuk tekst eruit zou kunnen zien op deze plek. U kunt hier uw eigen inhoud toevoegen, bijvoorbeeld informatie over een product, dienst, of onderwerp naar keuze. Het doel is om deze ruimte in te vullen met relevante en duidelijke informatie die past bij de context waarin het wordt gebruikt.</p>
            </article>

            <button>
                <h3>Titel</h3> <i class="fa-solid fa-chevron-down"></i> 
            </button>
            <article>
                <p>Hier kan uw tekst geplaatst worden. Deze alinea is bedoeld als voorbeeld van hoe een stuk tekst eruit zou kunnen zien op deze plek. U kunt hier uw eigen inhoud toevoegen, bijvoorbeeld informatie over een product, dienst, of onderwerp naar keuze. Het doel is om deze ruimte in te vullen met relevante en duidelijke informatie die past bij de context waarin het wordt gebruikt.</p>
            </article> -->


                </section>
            </section>


        <?php endif; ?>
    <?php endwhile; ?>
<?php endif; ?>

<?php get_footer(); ?>