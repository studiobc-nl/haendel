<?php get_header(); ?>
<section class="atf bannerImg">
    <img src="https://haendel.bofesto.nl/wp-content/uploads/2024/09/handel-stokje-kopie.jpg" alt="#">
    <h1><?php the_title(); ?></h1>
</section>

<section class="overzichtDirigenten max-width nieuwsbericht">
    <!-- <h2>Holland Symfonie Orkest </h2> -->
    <p>Verschenen op: <span><?php echo get_the_date('l j F, Y, H:i'); ?> uur</span></p>
    <div>
        <?php the_content(); ?>
    </div>
</section>

<section class="banner">
    <img src="<?php echo get_the_post_thumbnail_url(get_the_ID()); ?>" alt="">
</section>

<section class="eenXColumn max-width">
    <section>
        <img src="https://haendel.bofesto.nl/wp-content/uploads/2024/09/handel-stokje-kopie.jpg" alt="#">
    </section>
    <section>
        <h2>Over de Nederlandse Händelvereniging</h2>
        <p>De Nederlandse Händelvereniging, opgericht kort na de Tweede Wereldoorlog, is een van de belangrijkste
            organisaties in Nederland die zich richt op de promotie van de muziek van Georg Friedrich Händel. Met een
            lange traditie van hoogwaardige uitvoeringen, weet de vereniging zowel liefhebbers van oude muziek als een
            jonger publiek aan zich te binden.</p>
    </section>
</section>

<?php get_footer(); ?>