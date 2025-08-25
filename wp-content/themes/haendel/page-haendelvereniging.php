<?php get_header(); ?>

<?php
// Get the current language's post ID
$current_language_post_id = apply_filters('wpml_object_id', get_the_ID(), 'page', true);
$has_rows = have_rows('homepagina', $current_language_post_id);
$current_language = apply_filters('wpml_current_language', NULL);

// Debug information
// if (current_user_can('administrator')) {
//     echo "Current Post ID: " . get_the_ID() . "<br>";
//     echo "Translated Post ID: " . $current_language_post_id . "<br>";
//     echo "Current Language: " . $current_language . "<br>";
//     echo "Has Flexible Content Rows: " . ($has_rows ? 'Yes' : 'No') . "<br>";
// }

// Get flexible content for the current language
if (have_rows('homepagina', $current_language_post_id)): ?>
    <?php while (have_rows('homepagina', $current_language_post_id)) : the_row(); ?>


        <?php if (get_row_layout() == 'atf'): ?>
            <section class="atf">
                <?php $image = get_sub_field('achtergrond_afbeelding');
                if ($image): ?>
                    <img src="<?php echo esc_url($image['url']); ?>" alt="#">
                <?php endif; ?>
                <h1><?php the_sub_field('titel'); ?></h1>
            </section>


        <?php elseif (get_row_layout() == 'aankomende_concerten'): ?>
            <!-- Aankomende concerten slider-->
            <section class="aankomende_concerten max-width">

                <section class="titelButton">
                    <h2><?php the_sub_field('titel'); ?></h2>
                    <?php
                    $link = get_sub_field('knop'); // ACF-veld 'ontdek_knop'
                    if ($link):
                        $link_url = $link['url'];
                        $link_title = $link['title'] ? $link['title'] : 'Ontdek meer'; // Fallback tekst als 'title' leeg is
                        $link_target = $link['target'] ? $link['target'] : '_self';
                    ?>
                        <a class="btn_border" style="border-radius: 0px; display: flex; align-items: center; gap: 10px;" href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>">
                            <?php echo esc_html($link_title); ?>
                            <svg width="25" height="28" viewBox="0 0 25 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M17.8137 7.77734L6.5 20.2225" stroke="currentColor" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round"/>
                                <path d="M18.2556 19.2057V8.98074C18.2565 8.75835 18.2173 8.53789 18.1402 8.33215C18.0632 8.12639 17.9499 7.93948 17.8069 7.78216C17.6639 7.62483 17.494 7.50022 17.3069 7.41558C17.1199 7.33076 16.9195 7.28766 16.7173 7.28859L7.42188 7.2886" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </a>
                    <?php endif; ?>
                </section>

                <section class="swiper mySwiper">
                    <ul class="swiper-wrapper">
                        <?php
                        // Debug query
                        if(current_user_can('administrator')) {
                            $today = date('Ymd');
                            echo "<!-- Debug: Today's date: " . $today . " -->";
                        }
                        
                        $args = array(
                            'post_type' => 'concert',
                            'posts_per_page' => 3,
                            'post_status' => 'publish',
                            'meta_query' => array(
                                array(
                                    'key' => 'einddatum',
                                    'value' => date('Ymd'),
                                    'compare' => '>=',
                                    'type' => 'DATE'
                                )
                            ),
                            'orderby' => 'meta_value',
                            'order' => 'ASC'
                        );

                        // Debug query
                        if(current_user_can('administrator')) {
                            echo "<!-- Debug: Query args: ";
                            print_r($args);
                            echo " -->";
                        }

                        $concerts_query = new WP_Query($args);

                        // Debug results
                        if(current_user_can('administrator')) {
                            echo "<!-- Debug: Found posts: " . $concerts_query->found_posts . " -->";
                        }

                        if($concerts_query->have_posts()) {
                            while($concerts_query->have_posts()) {
                                $concerts_query->the_post();
                                ?>
                                <li class="swiper-slide sliderConcerten">
                                    <a href="<?php echo get_permalink(); ?>">
                                        <section>
                                            <div><img src="<?php echo get_the_post_thumbnail_url(get_the_ID()); ?>" alt="<?php echo get_the_title(); ?>"></div>
                                            <h4>
                                                <?php
                                                    $raw_date = get_field('einddatum');
                                                    $date = DateTime::createFromFormat('d/m/Y', $raw_date);

                                                    if ($date) {
                                                        $formatter = new IntlDateFormatter(
                                                            'nl_NL', // Nederlandse taal en landinstelling
                                                            IntlDateFormatter::LONG,
                                                            IntlDateFormatter::NONE
                                                        );
                                                        echo $formatter->format($date);
                                                    }
                                                ?>
                                            </h4>
                                            <h3><?php the_title(); ?></h3>
                                            <p><?php echo wp_trim_words(get_the_excerpt(), 20); ?></p>
                                        </section>
                                        <span class="btn_rood">
                                            <p>Meer informatie</p>
                                        </span>
                                    </a>
                                </li>
                                <?php
                            }
                        } else {
                            if(current_user_can('administrator')) {
                                echo "<!-- Debug: No concerts found -->";
                            }
                        }
                        wp_reset_postdata(); // Use wp_reset_postdata() instead of wp_reset_query()
                        ?>
                    </ul>

                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                    <!-- <div class="swiper-pagination"></div> -->
                </section>
                <?php
                $link = get_sub_field('knop'); // ACF-veld 'ontdek_knop'
                if ($link):
                    $link_url = $link['url'];
                    $link_title = $link['title'] ? $link['title'] : 'Ontdek meer'; // Fallback tekst als 'title' leeg is
                    $link_target = $link['target'] ? $link['target'] : '_self';
                ?>
                    <a class="btn_border" href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>">
                        <?php echo esc_html($link_title); ?>
                    </a>
                <?php endif; ?>
            </section>


        <?php elseif (get_row_layout() == 'twee_colomn'): ?>
            <!-- 2 columns -->
            <section class="bg_transparant_lichtgroen">
                <section class="tweeXColumn max-width space">
                    <ul class="space">
                        <?php
                        // Access the group field directly
                        $kolom_links = get_sub_field('kolom_links');

                        if ($kolom_links):
                            $image_links = $kolom_links['afbeelding_links'];
                            $title = $kolom_links['titel'];
                            $beschrijving = $kolom_links['beschrijving'];
                            $button = $kolom_links['knop'];
                        ?>
                            <li>
                                <a href="<?php echo esc_url($button['url']); ?>">
                                    <div>
                                        <?php if ($image_links): ?>
                                            <img src="<?php echo esc_url($image_links['url']); ?>" alt="<?php echo esc_attr($title); ?>">
                                        <?php endif; ?>
                                    </div>
                                    <h2 class="bruinKleur"><?php echo esc_html($title); ?></h2>
                                    <?php echo ($beschrijving); ?>
                                    <?php if ($button): ?>
                                        <a href="<?php echo esc_url($button['url']); ?>" class="btn_bruin">
                                            <?php echo esc_html($button['title']); ?>
                                        </a>
                                    <?php endif; ?>
                                </a>
                            </li>
                        <?php endif; ?>

                        <?php
                        // Access the group field directly
                        $kolom_rechts = get_sub_field('kolom_rechts');

                        if ($kolom_rechts):
                            $image_rechts = $kolom_rechts['afbeelding'];
                            $title = $kolom_rechts['titel'];
                            $beschrijving = $kolom_rechts['beschrijving'];
                            $button = $kolom_rechts['knop'];
                        ?>
                            <li>
                                <a href="<?php echo esc_url($button['url']); ?>">
                                    <div>
                                        <?php if ($image_rechts): ?>
                                            <img src="<?php echo esc_url($image_rechts['url']); ?>" alt="<?php echo esc_attr($title); ?>">
                                        <?php endif; ?>
                                    </div>
                                    <h2 class="bruinKleur"><?php echo esc_html($title); ?></h2>
                                    <?php echo ($beschrijving); ?>
                                    <?php if ($button): ?>
                                        <a href="<?php echo esc_url($button['url']); ?>" class="btn_bruin">
                                            <?php echo esc_html($button['title']); ?>
                                        </a>
                                    <?php endif; ?>
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </section>
            </section>


        <?php elseif (get_row_layout() == 'een_column_home'): ?>
            <!-- 1 colum | 1 colum | 1 colum | 1 colum | 1 colum | 1 colum | 1 colum | 1 colum | 1 colum -->
            <!-- 1 colum | 1 colum | 1 colum | 1 colum | 1 colum | 1 colum | 1 colum | 1 colum | 1 colum -->
            <section class="eenXColumn max-width">
                <section>
                    <?php $image2 = get_sub_field('afbeelding');
                    if ($image2): ?>
                        <img src="<?php echo esc_url($image2['url']); ?>" alt="#">
                    <?php endif; ?>
                </section>
                <section>
                    <h2 class="bruinKleur"><?php the_sub_field('titel'); ?></h2>
                    <?php the_sub_field('beschrijving'); ?>
                    <?php
                    $link = get_sub_field('knop'); // ACF-veld 'ontdek_knop'
                    if ($link):
                        $link_url = $link['url'];
                        $link_title = $link['title'] ? $link['title'] : 'Ontdek meer'; // Fallback tekst als 'title' leeg is
                        $link_target = $link['target'] ? $link['target'] : '_self';
                    ?>
                        <a class="btn_bruin" href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>">
                            <?php echo esc_html($link_title); ?>
                        </a>
                    <?php endif; ?>
                </section>
            </section>

        <?php elseif (get_row_layout() == 'laatste_nieuws'): ?>
            <section class="bg_transparant_lichtgroen">

                <section class="aankomende_concerten max-width nieuws">

                    <section class="titelButton">
                        <h2><?php the_sub_field('titel'); ?></h2>
                    </section>
                    <section class="swiper mySwiper">
                        <ul class="swiper-wrapper">
                            <?php
                            $args2 = array(
                                'post_type' => 'post',
                                'posts_per_page' => 9,
                            );

                            $posts = new WP_Query($args2);

                            while ($posts->have_posts()) {
                                $posts->the_post();
                            ?>
                                <li class="swiper-slide sliderConcerten">
                                    <a href="<?php echo the_permalink(); ?>">
                                        <div><img src="<?php echo get_the_post_thumbnail_url(get_the_ID()); ?>" alt="#"></div>
                                        <?php
                                        $categories = get_the_category();
                                        if ( ! empty( $categories ) ) {
                                            echo '<h4 style="margin: -20px 0px;">' . esc_html( $categories[0]->name ) . '</h4>';
                                        }
                                        ?>
                                        <h3 style="text-decoration: underline;"><?php the_title(); ?></h3>
                                        <p><?php echo wp_trim_words(get_the_excerpt(), 20); ?></p>
                                        <span class="btn_rood">
                                            <p>Meer informatie</p>
                                        </span>
                                    </a>
                                </li>
                            <?php }
                            wp_reset_query();
                            ?>
                        </ul>
                        <div class="swiper-button-next"></div>
                        <div class="swiper-button-prev"></div>
                        <!-- <div class="swiper-pagination"></div> -->
                    </section>
                    <!-- <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            var swiper = new Swiper('.mySwiper', {
                                slidesPerView: 1,
                                spaceBetween: 30,
                                navigation: {
                                    nextEl: '.swiper-button-next',
                                    prevEl: '.swiper-button-prev',
                                },
                                pagination: {
                                    el: '.swiper-pagination',
                                    clickable: true,
                                },
                                breakpoints: {
                                    769: {
                                        slidesPerView: 3,
                                        spaceBetween: 30
                                    }
                                }
                            });
                        });
                    </script> -->
                </section>
            </section>

        <?php endif; ?>
    <?php endwhile; ?>
<?php endif; ?>























<!-- boven footer -->
<!-- <section class="bg_lichtgroen">
    <section class="CTA max-width space">
        <section class="nieuwsbrief">
            <h2>Nieuwsbrief</h2>
            <h3>Ontvang elke week 
                de nieuwste artikelen in je mailbox!</h3>
            <form action="#" method="POST">
                <input type="text" id="name" name="name" required placeholder="Uw e-mailadres">

                <div>
                    <input type="checkbox" id="privacy" name="privacy" required>
                    <label for="privacy">Ik ga akkoord met het <a href="#" class="linkZwart">privacy statement</a></label>
                </div>

                <button class="btn_groen" type="submit">Aanmelden</button>
            </form>
        </section>

        <section class="CTA_column">
            <h2>steun ons</h2>
            <p>Een vereniging als de onze kan niet zonder een beetje hulp van buiten. Daartoe hebben wij de Vrienden van de
                Händelvereniging in het leven geroepen. U kunt Vriend worden van de Händelvereniging: u steunt ons dan
                financieel, en u profiteert van van allerlei specifieke voordelen. De jaarlijkse bijdrage om Vriend van de NHV
                te worden is (tenminste) €50 en biedt een aantal voordelen.</p>
            <a href="#" class="btn_groen">
                <p>Meer informatie</p>
            </a>
        </section>
    </section>
</section> -->






<?php get_footer(); ?>