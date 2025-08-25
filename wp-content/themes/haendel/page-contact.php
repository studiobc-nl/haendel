<?php get_header(); ?>
<?php if (have_rows('contact')): ?>
    <?php while (have_rows('contact')):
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

            <?php elseif (get_row_layout() == 'contactgegevens'): ?>

            <section class="contact max-width">
                <section class="gegevens">
                    <?php the_sub_field('contactkoppen'); ?>  
                </section>

                <section class="imgContact">
                    <?php $image = get_sub_field('afbeelding');
                    if ($image): ?>
                        <img src="<?php echo esc_url($image['url']); ?>" alt="#">
                    <?php endif; ?>
                </section>
            </section>

<section class="max-width">
<section class="contactFormulier ">

<h2>Contactformulier</h2>

<?php echo do_shortcode( '[contact-form-7 id="d2831bf" title="Contact form 1"]' ); ?>

<!-- <form action="contact.php" method="post">
    <label for="name"><p>Naam</p></label>
    <input type="text" id="name" name="name" required>

    <label for="email"><p>E-mailadres</p></label>
    <input type="email" id="email" name="email" required>

    <label for="message"><p>Bericht</p></label>
    <textarea id="message" name="message" required></textarea>

    <label for="privacy">
        <input type="checkbox" id="privacy" name="privacy" required>
        <p>Ja, ik ga akkoord met het <a href="privacybeleid.html" target="_blank">privacybeleid</a> van Interselektie</p> 
    </label>

    <button class="redBtn form" type="submit">Versturen</button>
</form> -->

</section>
</section>






<?php endif; ?>
    <?php endwhile; ?>
<?php endif; ?>
<?php get_footer(); ?>