<?php get_header(); ?>
<section class="atf bannerImg">
    <img src="<?php echo get_the_post_thumbnail_url(get_the_ID()); ?>" alt="<?php echo get_the_title(); ?>">

    <section class="TitelBannerConcert">
        <div class="bannerConcert">
            <h1><?php the_title(); ?></h1>
            <a href="#koopKaartenScroll">Bekijk kaarten<i class="fa-solid fa-chevron-down"></i></a>
        </div>
    </section>

    <!-- swiperReviewsVacatures JS -->
    <script src="swiperReviews-vacatures-bundle.min.js"></script>

    <section class="IntroInfoConcert max-width">
        <section class="intro">
            <?php the_content(); ?>
        </section>

        <section class="ConcertInfo">
            <dl>
                <dt>Locatie</dt>
                <dd>
                    <ul>
                        <li><?php the_field('locatie'); ?></li>
                    </ul>
                </dd>

                <dt>Datum</dt>
                <dd><?php the_field('datum'); ?></dd>

                <dt>Prijs</dt>
                <dd><?php the_field('prijs'); ?></dd>

                <dt>Programma</dt>
                <dd>
                    <ul>
                        <li><?php the_field('programma'); ?></li>
                    </ul>
                </dd>
            </dl>

            <section>
                <h4>Uitvoerenden</h4>

                <ul class="uitvoerenden">
                    <?php
                    $featured_posts = get_field('uitvoerders');
                    if ($featured_posts): ?>
                            <?php foreach ($featured_posts as $post):

                                // Setup this post for WP functions (variable must be named $post).
                                setup_postdata($post); ?>
                                <li>
                                    <a href="<?php the_permalink(); ?>">
                                        <img src="<?php echo get_the_post_thumbnail_url(get_the_ID()); ?>" alt="">
                                        <div> <span><?php the_title(); ?></span> <br><?php echo esc_html ( get_field('functie') ); ?></div>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        <?php
                        // Reset the global post object so that the rest of the page works correctly.
                        wp_reset_postdata(); ?>
                    <?php endif; ?>
                </ul>
                <button class="show-more btn_border">Toon alle</button>
            </section>
        </section>

        <script>
            const list = document.querySelector('.uitvoerenden');
            const showMoreButton = document.querySelector('.show-more');

            function updateListHeight() {
                if (window.innerWidth > 772) {
                    list.style.maxHeight = 'fit-content'; // Reset naar volledige weergave op desktop
                    showMoreButton.style.display = 'none'; // Verberg de knop op desktop
                } else {
                    list.style.maxHeight = '19.5rem'; // Zorg ervoor dat het op mobiel is beperkt
                    showMoreButton.style.display = 'block'; // Zorg dat de knop zichtbaar is op mobiel

                    // Reset de knoptekst als we naar mobiel gaan
                    showMoreButton.textContent = 'Toon alle'; // Reset naar "Toon alle"
                }
            }

            // Actie voor de "Toon alle" knop
            showMoreButton.addEventListener('click', function() {
                if (list.style.maxHeight === '1000rem') {
                    list.style.maxHeight = '19.5rem'; // Beperk opnieuw tot 3 items
                    this.textContent = 'Toon alle'; // Verander de tekst terug
                } else {
                    list.style.maxHeight = '1000rem'; // Toon alle items
                    this.textContent = 'Toon minder'; // Verander de knoptekst
                }
            });

            // Check schermformaat wanneer je het venster aanpast
            window.addEventListener('resize', updateListHeight);

            // Call it initially to set correct state based on the starting screen size
            updateListHeight();
        </script>








    </section>

    <section class="max-width">
        <section id="koopKaartenScroll" class="koopKaarten">
            <h2>Koop kaarten</h2>

            <?php

            // Check rows exists.
            if (have_rows('kaarten')) :
            ?>
                <?php
                // Loop through rows.
                while (have_rows('kaarten')) : the_row();
                ?>

                    <article>
                        <ul>
                            <li><?php the_sub_field('datum'); ?></li>
                            <li><?php the_sub_field('tijd'); ?></li>
                            <li><?php the_sub_field('locatie'); ?></li>
                            <?php
                            $link1 = get_sub_field('link');
                            if ($link1):
                                $link1_url = $link1['url'];
                                $link1_title = $link1['title'];
                                $link1_target = $link1['target'] ? $link1['target'] : '_self';
                            ?>
                                <li>
                                    <a href="<?php echo esc_url($link1_url); ?>" target="_blank" class="btn_rood view-all-btn" style="border-radius: 50px 0px 0px 50px; display: flex; align-items: center; gap: 10px;">
                                        <p><?php echo esc_html($link1_title); ?></p>
                                        <svg width="25" height="28" viewBox="0 0 25 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M17.8137 7.77734L6.5 20.2225" stroke="currentColor" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round"/>
                                            <path d="M18.2556 19.2057V8.98074C18.2565 8.75835 18.2173 8.53789 18.1402 8.33215C18.0632 8.12639 17.9499 7.93948 17.8069 7.78216C17.6639 7.62483 17.494 7.50022 17.3069 7.41558C17.1199 7.33076 16.9195 7.28766 16.7173 7.28859L7.42188 7.2886" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </article>
                <?php
                // End loop.
                endwhile;
                ?>
            <?php
            // No value.
            else :
            // Do something...
            endif;

            ?>
        </section>
    </section>

    <section class="galerij aankomende_concerten max-width nieuws">
        <section class="swiper mySwiper">
            <ul class="swiper-wrapper">
                <?php 
                    $images = get_field('galerij');
                    foreach( $images as $image ):
                    ?>
                    <li class="swiper-slide sliderConcerten">
                        <?php
                        $data_type = pathinfo($image['url'], PATHINFO_EXTENSION);
                        if ($data_type == 'mp4') {?>
                            <video controls>
                                <source src="<?php echo $image['url'];?>" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                        <?php } else {
                            echo wp_get_attachment_image($image['ID'], 'large');
                        } ?>
                    </li>
                <?php endforeach; ?>
            </ul>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </section>
    </section>


    <script>
        document.querySelectorAll('.swiper-slide video').forEach(video => {
        video.addEventListener('click', (e) => {
            e.stopPropagation(); // voorkom dat Swiper het click event opvangt
        });

        video.addEventListener('touchstart', (e) => {
            e.stopPropagation(); // voorkom ook touch-gebaseerde swipe
        });
        });

 

    </script>


    <section class="swiperReview myswiperReview max-width swiperReview-css-mode">
        <h2>Dit zeggen onze klanten</h2>
        <ul class="swiperReview-wrapper">

            <li class="swiperReview-slide">
                <div>
                    <i class="fa-solid fa-quote-left"></i>
                    <p>
                        Ik was helemaal betoverd door de uitvoering. De energie en de emotie die overgebracht werden,
                        waren gewoonweg fenomenaal. Dit concert is een echte aanrader voor iedere muziekliefhebber. De
                        setting was mooi en de akoestiek uitstekend, waardoor elke nuance van de muziek goed tot zijn
                        recht kwam.
                        <br>
                        <span> – Margot van Dam</span>
                    </p>
                </div>
            </li>

            <li class="swiperReview-slide">
                <div>
                    <i class="fa-solid fa-quote-left"></i>
                    <p>
                        Het publiek werd meegenomen op een muzikale reis vol hoogtepunten. Dit was zonder twijfel een
                        van de beste concerten die ik in lange tijd heb bijgewoond.<br>
                        <span>- Isabella Rossi</span>
                    </p>
                </div>
            </li>
            <li class="swiperReview-slide">
                <div>
                    <i class="fa-solid fa-quote-left"></i>
                    <p>
                        Ik was helemaal betoverd door de uitvoering. De energie en de emotie die overgebracht werden,
                        waren gewoonweg fenomenaal. Dit concert is een echte aanrader voor iedere muziekliefhebber. De
                        setting was mooi en de akoestiek uitstekend, waardoor elke nuance van de muziek goed tot zijn
                        recht kwam.
                        <br>
                        <span> – Margot van Dam</span>
                    </p>
                </div>
            </li>

            <li class="swiperReview-slide">
                <div>
                    <i class="fa-solid fa-quote-left"></i>
                    <p>
                        Het publiek werd meegenomen op een muzikale reis vol hoogtepunten. Dit was zonder twijfel een
                        van de beste concerten die ik in lange tijd heb bijgewoond.<br>
                        <span>- Isabella Rossi</span>
                    </p>
                </div>
            </li>
            <li class="swiperReview-slide">
                <div>
                    <i class="fa-solid fa-quote-left"></i>
                    <p>
                        Ik was helemaal betoverd door de uitvoering. De energie en de emotie die overgebracht werden,
                        waren gewoonweg fenomenaal. Dit concert is een echte aanrader voor iedere muziekliefhebber. De
                        setting was mooi en de akoestiek uitstekend, waardoor elke nuance van de muziek goed tot zijn
                        recht kwam.
                        <br>
                        <span> – Margot van Dam</span>
                    </p>
                </div>
            </li>

            <li class="swiperReview-slide">
                <div>
                    <i class="fa-solid fa-quote-left"></i>
                    <p>
                        Het publiek werd meegenomen op een muzikale reis vol hoogtepunten. Dit was zonder twijfel een
                        van de beste concerten die ik in lange tijd heb bijgewoond.<br>
                        <span>- Isabella Rossi</span>
                    </p>
                </div>
            </li>



        </ul>
        <div class="swiperReview-button-next"><i class="fa-solid fa-chevron-right"></i></div>
        <div class="swiperReview-button-prev"><i class="fa-solid fa-chevron-left"></i></div>
        <div class="swiperReview-pagination"></div>
    </section>

    <section class="ContactVraag max-width">
        <h2 class="subheadingXheading">
            <span>Contact</span> <br>
            heb je een vraag of wil je meer informatie?
        </h2>
        <a href="#" class="btn_rood">Neem contact op</a>
    </section>





    <?php get_footer(); ?>