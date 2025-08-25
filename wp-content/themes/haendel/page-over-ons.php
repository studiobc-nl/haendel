<?php get_header(); ?>

<?php if (have_rows('over_ons')): ?>
    <?php while (have_rows('over_ons')):
        the_row(); ?>

        <!-- Banner + intro  -->
        <?php if (get_row_layout() == 'banner'): ?>
            <section class="atf bannerImg">

                <?php $image = get_sub_field('afbeelding');
                if ($image): ?>
                    <img src="<?php echo esc_url($image['url']); ?>" alt="#">
                <?php endif; ?>


                <h1><?php the_sub_field('titel_banner'); ?></h1>
            </section>

            <section class="introtekst max-width">
                <h2><?php the_sub_field('titel'); ?></h2>
                <?php the_sub_field('beschrijving'); ?>
            </section>


            <!-- Missie -->
        <?php elseif (get_row_layout() == 'een_column'): ?>

            <section class="bg_transparant_lichtgroen">
                <section class="missie reverse max-width space">
                    <section>
                        <?php $image = get_sub_field('afbeelding');
                        if ($image): ?>
                            <img class="onze-missie-img" src="<?php echo esc_url($image['url']); ?>" alt="#">
                        <?php endif; ?>
                    </section>

                    <section>
                        <h2><?php the_sub_field('titel'); ?></h2>
                        <!-- <div class="checkMarks"> -->
                        <?php the_sub_field('beschrijving'); ?>
                        <!-- </div> -->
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
                        </ul> -->
                    </section>
                </section>
            </section>


            <!-- Download column -->
        <?php elseif (get_row_layout() == 'download_column'): ?>
            <section class="eenXColumn max-width">
                <section style="max-width: 45%;">
                    <?php $image = get_sub_field('afbeelding');
                    if ($image): ?>
                        <img src="<?php echo esc_url($image['url']); ?>" alt="#">
                    <?php endif; ?>
                </section>
                <section>
                    <h2><?php the_sub_field('titel'); ?></h2>
                    <h3><?php the_sub_field('subtitel'); ?></h3>
                    <?php the_sub_field('beschrijving'); ?>

                    <!-- <a href="#" class="btn_border btnDownload">
                        <span>Biografie Händel</span>
                        <span>Download</span>
                        
                    </a> -->



                    <?php
                                $link = get_sub_field('download'); // Ophalen van het ACF-veld 'knop'
                                if ($link):
                                    $link_url = $link['url'];
                                    $link_title = $link['title'];
                                    $link_target = $link['target'] ? $link['target'] : '_self';
                                    ?>
                                    <a href="<?php echo esc_url($link_url); ?>" class="btn_border btnDownload"
                                        target="<?php echo esc_attr($link_target); ?>">
                                        <?php echo esc_html($link_title); ?>
                                        <span>Download</span>
                                    </a>
                                <?php endif; ?>
                </section>
            </section>


            <!-- Download column -->
        <?php elseif (get_row_layout() == 'een_column_subtitel'): ?>
            <section class="bg_transparant_lichtgroen">
                <section class="eenXColumn reverse max-width space">
                    <section>
                        <?php $image = get_sub_field('afbeelding');
                        if ($image): ?>
                            <img src="<?php echo esc_url($image['url']); ?>" alt="#">
                        <?php endif; ?>
                    </section>
                    <section>
                        <h2><?php the_sub_field('titel'); ?></h2>
                        <h3><?php the_sub_field('subtitel'); ?></h3>
                        <?php the_sub_field('beschrijving'); ?>
                    </section>
                </section>
            </section>



            <!-- Dirigenten -->
        <?php elseif (get_row_layout() == 'dirigenten'): ?>
            <section class="max-width">
                <section class="swiper mySwiper">
                    <ul class="swiper-wrapper">

                        <?php if( have_rows('afbeeldingen_dirigenten') ): ?>
                            <?php while( have_rows('afbeeldingen_dirigenten') ): the_row(); ?>

                            <li class="swiper-slide swiperDirigenten" data-section="posterhistorie">
                                <?php $image = get_sub_field('afbeelding1');
                                if ($image): ?>
                                    <img src="<?php echo esc_url($image['url']); ?>" class="swiperDirigentenImg" alt="#">
                                <?php endif; ?>
                            </li>
                            <li class="swiper-slide swiperDirigenten" data-section="posterhistorie">
                            <?php $image = get_sub_field('afbeelding2');
                                if ($image): ?>
                                    <img src="<?php echo esc_url($image['url']); ?>" class="swiperDirigentenImg" alt="#">
                                <?php endif; ?>
                            </li>
                            <li class="swiper-slide swiperDirigenten" data-section="posterhistorie">
                            <?php $image = get_sub_field('afbeelding3');
                                if ($image): ?>
                                    <img src="<?php echo esc_url($image['url']); ?>" class="swiperDirigentenImg" alt="#">
                                <?php endif; ?>
                            </li>
                            <li class="swiper-slide swiperDirigenten" data-section="posterhistorie">
                            <?php $image = get_sub_field('afbeelding4');
                                if ($image): ?>
                                    <img src="<?php echo esc_url($image['url']); ?>" class="swiperDirigentenImg" alt="#">
                                <?php endif; ?>
                            </li>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </ul>
                    <div class="swiper-button-next btnNextswiperDirigenten"></div>
                    <div class="swiper-button-prev btnPrevswiperDirigenten"></div>
                    <div class="swiper-pagination paginationswiperDirigenten"></div>
                </section>

                <section class="overzichtDirigenten">
                    <h2><?php the_sub_field('titel'); ?></h2>
                    <div>
                        <?php the_sub_field('beschrijving_links'); ?>
                        <?php the_sub_field('beschrijving_rechts'); ?>
                    </div>
                </section>
            </section>



            <!-- Concertpraktijk -->
        <?php elseif (get_row_layout() == 'geen_column'): ?>
            <section class="bg_transparant_lichtgroen">
                <section class="titelTekstImg max-width space">
                    <h2><?php the_sub_field('titel'); ?></h2>
                    <?php the_sub_field('beschrijving'); ?>
                    <?php $image = get_sub_field('afbeelding');
                    if ($image): ?>
                        <img src="<?php echo esc_url($image['url']); ?>" alt="#">
                    <?php endif; ?>
                </section>
            </section>




            <!-- Mediatheek -->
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

<body class="overOns">











    <!-- <section class="eenXColumn max-width">
        <section>
            <img src="https://haendel.bofesto.nl/wp-content/uploads/2024/09/handel-stokje-kopie.jpg" alt="#">
        </section>
        <section>
            <h2>Georg Friedrich Händel</h2>
            <h3>Componist</h3>
            <p>Georg Friedrich Händel (1685-1759) was een Duitse barokcomponist die een groot deel van zijn carrière in
                Engeland doorbracht. Hij is vooral bekend om zijn oratoria, waaronder het beroemde "Messiah," en opera's
                zoals "Giulio Cesare" en "Rinaldo." Händel's muziek staat bekend om zijn krachtige koorwerken,
                meesterlijke orkestratie en emotionele expressie, en heeft een blijvende invloed gehad op de klassieke
                muziek.</p>
            <a href="#" class="btn_border btnDownload">
                <span>Biografie Händel</span>
                <span>Download</span>
                </p>
            </a>

        </section>
    </section> -->



    <!-- <section class="max-width">
        <section class="swiper mySwiper">
            <ul class="swiper-wrapper">
                <li class="swiper-slide swiperDirigenten" data-section="posterhistorie">
                    <img src="https://haendel.bofesto.nl/wp-content/uploads/2024/10/poster.jpg" alt="#">
                </li>
                <li class="swiper-slide swiperDirigenten" data-section="posterhistorie">
                    <img src="https://haendel.bofesto.nl/wp-content/uploads/2024/10/poster.jpg" alt="#">
                </li>
                <li class="swiper-slide swiperDirigenten" data-section="posterhistorie">
                    <img src="https://haendel.bofesto.nl/wp-content/uploads/2024/10/poster.jpg" alt="#">
                </li>
                <li class="swiper-slide swiperDirigenten" data-section="posterhistorie">
                    <img src="https://haendel.bofesto.nl/wp-content/uploads/2024/10/poster.jpg" alt="#">
                </li>
            </ul>
            <div class="swiper-button-next btnNextswiperDirigenten"></div>
            <div class="swiper-button-prev btnPrevswiperDirigenten"></div>
            <div class="swiper-pagination paginationswiperDirigenten"></div>
        </section>
    </section>
    </section>


    <section class="overzichtDirigenten max-width">


        <h2>Dirigenten</h2>
        <div>
            <p>De NHV heeft tot nu toe slechts 4 vaste dirigenten gehad: oprichter Jack P. Loorij 1947-1989 (en al
                begonnen bij Bel Canto in 1941), Thijs Kramer (1989-2012) de Brit Andrew Wise (2012-2016), en de huidige
                dirigent Paul Valk.

                Na het vertrek van Wise werd vanaf 2016 gekozen voor gastdirigenten. Achtereenvolgens waren dit: </p>
            <p>Louis Buskens, Jules van Hessen (2x), Bernhard Touwen, Boudewijn Jansen (2x), Rick Muselaers, Béni
                Csillag en Paul Valk (2x).

                Paul Valk werd op 1 augustus 2021 benoemd tot de vierde vaste dirigent van de Händelvereniging.</p>

        </div>
    </section> -->

    <!-- <section class="bg_transparant_lichtgroen">
        <section class="titelTekstImg max-width space">
            <h2>Concertpraktijk</h2>
            <p>Het koor geeft als regel 5 concerten per jaar: 3 keer de Messiah in de kersttijd waarvan 1 in de grote
                kerk in Naarden en 1 in het Concertgebouw in Amsterdam, en een derde altijd bij verschillende kerken in
                Nederland (o.a. Lisse, Maassluis, Apeldoorn) in een uitkoop formule. Daarnaast ieder jaar 2
                verschillende concerten: in april en in oktober. Naast de Nederlandse concerten worden ook met enige
                regelmaat buitenlandse concertreizen met optredens in o.a. België, Duitsland, Israël, Engeland, Polen en
                Tsjechië, gemaakt. Bij elkaar bezoeken 2500 a 3000 mensen per jaar onze concerten. De repetities vinden
                al vele jaren plaats in het Muziekcentrum van de Omroep (MCO) te Hilversum. Repetitor is al vele jaren
                de bekende organist Wybe Kooimans. Vast begeleidingsorkest bij de concerten is Holland Symfonie Orkest.
            </p>
            <img src="https://haendel.bofesto.nl/wp-content/uploads/2024/09/handel-stokje-kopie.jpg" alt="">
        </section>
    </section> -->

    <!-- <section class="ContactVraag max-width">
        <h2 class="subheadingXheading">
            <span>Mediatheek</span> <br>
            heb je een vraag of wil
            je meer informatie?
        </h2>
        <a href="#" class="btn_rood">Neem contact op</a>
    </section> -->

</body>

<?php get_footer(); ?>