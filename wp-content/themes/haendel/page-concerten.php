<?php get_header(); ?>

<?php if (have_rows('concerten')): ?>
    <?php while (have_rows('concerten')) : the_row(); ?>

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

        <?php elseif (get_row_layout() == 'aankomende_concerten'): ?>
            <section class="aankomende_concerten max-width">
                <section class="titelButton">
                    <h2><?php the_sub_field('titel'); ?></h2>
                    <!-- <button class="btn_border view-all-btn">
                        <p>Toon alle</p>
                    </button> -->
                    <a class="btn_border view-all-btn" style="border-radius: 0px; display: flex; align-items: center; gap: 10px;">
                        <p>Toon alle</p>
                        <svg width="25" height="28" viewBox="0 0 25 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M17.8137 7.77734L6.5 20.2225" stroke="currentColor" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round"/>
                            <path d="M18.2556 19.2057V8.98074C18.2565 8.75835 18.2173 8.53789 18.1402 8.33215C18.0632 8.12639 17.9499 7.93948 17.8069 7.78216C17.6639 7.62483 17.494 7.50022 17.3069 7.41558C17.1199 7.33076 16.9195 7.28766 16.7173 7.28859L7.42188 7.2886" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </a>
                </section>

                <!-- Desktop View -->
                <div class="desktop-view">
                    <ul class="concerten-grid">
                        <?php
                        $args = array(
                            'post_type' => 'concert',
                            'posts_per_page' => 99999,
                            'meta_key' => 'einddatum',
                            'meta_value' => date('Ymd'),
                            'meta_compare' => '>=',
                            'orderby' => 'meta_value',
                            'order' => 'ASC'
                        );

                        $concerts = new WP_Query($args);
                        $counter = 0;

                        while ($concerts->have_posts()) {
                            $concerts->the_post();
                            $counter++;
                            $additional_class = $counter > 3 ? 'hidden-item' : '';
                        ?>
                            <li class="concert-item <?php echo $additional_class; ?>">
                                <a href="<?php echo the_permalink(); ?>">
                                    <section>
                                        <div><img src="<?php echo get_the_post_thumbnail_url(get_the_ID()); ?>" alt="#"></div>
                                        <h4><?php the_field('datum'); ?></h4>
                                        <h3><?php the_title(); ?></h3>
                                        <p><?php echo wp_trim_words(get_the_excerpt(), 20); ?></p>
                                    </section>
                                    <button class="btn_rood">
                                        <p>Meer informatie</p>
                                    </button>
                                </a>
                            </li>
                        <?php }
                        wp_reset_query();
                        ?>
                    </ul>
                </div>

                <!-- Mobile View -->
                <div class="mobile-view">
                    <section class="swiper mySwiper">
                        <ul class="swiper-wrapper">
                            <?php
                            $args = array(
                                'post_type' => 'concert',
                                'posts_per_page' => 99999,
                                'meta_key' => 'einddatum',
                                'meta_value' => date('Ymd'),
                                'meta_compare' => '>=',
                                'orderby' => 'meta_value',
                                'order' => 'ASC'
                            );

                            $concerts = new WP_Query($args);

                            while ($concerts->have_posts()) {
                                $concerts->the_post();
                            ?>
                                <li class="swiper-slide">
                                    <a href="<?php echo the_permalink(); ?>">
                                        <section>
                                            <div><img src="<?php echo get_the_post_thumbnail_url(get_the_ID()); ?>" alt="#"></div>
                                            <h4><?php the_field('datum'); ?></h4>
                                            <h3><?php the_title(); ?></h3>
                                            <p><?php echo wp_trim_words(get_the_excerpt(), 20); ?></p>
                                        </section>
                                        <button class="btn_rood">
                                            <p>Meer informatie</p>
                                        </button>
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
                </div>
            </section>

            <style>
                /* Desktop View */
                .desktop-view {
                    display: block;
                }

                .mobile-view {
                    display: none;
                }

                .concerten-grid {
                    display: grid;
                    grid-template-columns: repeat(3, 1fr);
                    gap: 2em;
                    list-style: none;
                    padding: 0;
                    margin: 0;
                }

                .concert-item {
                    display: flex;
                    flex-direction: column;
                }

                .concert-item a {
                    height: 100%;
                    display: flex;
                    flex-direction: column;
                    gap: 1rem;
                    color: #000;
                    justify-content: space-between;
                }

                .concert-item a section > p {
                    margin: 22px 0;
                    display: -webkit-box;
                    -webkit-line-clamp: 3;
                    line-clamp: 3;
                    -webkit-box-orient: vertical;
                    overflow: hidden;
                }

                .concert-item a section div {
                    position: relative;
                    overflow: hidden;
                    width: 100%;
                    height: 14rem;
                    margin-bottom: 16px;
                }

                .concert-item a section div img {
                    width: 100%;
                    height: 100%;
                    object-fit: cover;
                    transition: transform 0.3s ease;
                }

                .concert-item a:hover section div img {
                    transform: scale(1.1);
                }

                .hidden-item {
                    display: none;
                }

                /* Mobile View */
                @media (max-width: 768px) {
                    .desktop-view {
                        display: none;
                    }

                    .mobile-view {
                        display: block;
                    }

                    .view-all-btn {
                        display: none;
                    }

                    .swiper-slide {
                        width: 100% !important;
                    }

                    .swiper-button-next,
                    .swiper-button-prev {
                        background-color: var(--Rood);
                        width: 3rem;
                        height: 3rem;
                        border-radius: 50%;
                    }

                    .swiper-button-next:after,
                    .swiper-button-prev:after {
                        font-size: 1.2rem;
                        color: white;
                    }

                    .swiper-pagination-bullet-active {
                        background: var(--Rood);
                    }
                }
            </style>

            <script>
                document.addEventListener("DOMContentLoaded", function() {
                    const viewAllBtn = document.querySelector(".aankomende_concerten .view-all-btn");
                    const hiddenItems = document.querySelectorAll(".aankomende_concerten .hidden-item");
                    let swiper;

                    // Initialize Swiper only on mobile
                    function initSwiper() {
                        if (window.innerWidth <= 768) {
                            if (!swiper) {
                                swiper = new Swiper('.mySwiper', {
                                    slidesPerView: 1,
                                    spaceBetween: 30,
                                    pagination: {
                                        el: '.swiper-pagination',
                                        clickable: true,
                                    },
                                    navigation: {
                                        nextEl: '.swiper-button-next',
                                        prevEl: '.swiper-button-prev',
                                    },
                                });
                            }
                        } else {
                            if (swiper) {
                                swiper.destroy();
                                swiper = null;
                            }
                        }
                    }

                    // Initialize on load
                    initSwiper();

                    // Reinitialize on resize
                    window.addEventListener('resize', initSwiper);

                    viewAllBtn.addEventListener("click", function() {
                        hiddenItems.forEach(item => {
                            item.classList.remove("hidden-item");
                        });
                        this.style.display = "none";
                    });
                });
            </script>

        <?php elseif (get_row_layout() == 'concerthistorie'): ?>
            <section class="concerthistorie max-width">
                <section class="titelButton">
                    <h2><?php the_sub_field('titel'); ?></h2>
                    <!-- <button class="btn_border view-all-btn">
                        <p>Toon alle</p>
                    </button> -->
                    <a class="btn_border view-all-btn" style="border-radius: 0px; display: flex; align-items: center; gap: 10px;">
                        <p>Toon alle</p>
                        <svg width="25" height="28" viewBox="0 0 25 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M17.8137 7.77734L6.5 20.2225" stroke="currentColor" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round"/>
                            <path d="M18.2556 19.2057V8.98074C18.2565 8.75835 18.2173 8.53789 18.1402 8.33215C18.0632 8.12639 17.9499 7.93948 17.8069 7.78216C17.6639 7.62483 17.494 7.50022 17.3069 7.41558C17.1199 7.33076 16.9195 7.28766 16.7173 7.28859L7.42188 7.2886" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </a>
                </section>

                <!-- Desktop View -->
                <div class="desktop-view">
                    <ul class="concerten-grid">
                        <?php
                        $args = array(
                            'post_type' => 'concert',
                            'posts_per_page' => 99999,
                            'meta_key' => 'einddatum',
                            'meta_value' => date('Ymd'),
                            'meta_compare' => '<=',
                            'orderby' => 'meta_value',
                            'order' => 'ASC'
                        );

                        $concerts = new WP_Query($args);
                        $counter = 0;

                        while ($concerts->have_posts()) {
                            $concerts->the_post();
                            $image = get_field('poster');
                            $counter++;
                            $additional_class = $counter > 3 ? 'hidden-item' : '';
                        ?>
                            <li class="concert-item <?php echo $additional_class; ?>" data-poster="<?php echo esc_url($image['url']); ?>">
                                <div>
                                    <?php if ($image): ?>
                                        <img src="<?php echo esc_url($image['url']); ?>" alt="#">
                                    <?php endif; ?>
                                </div>
                                <h3><?php the_title(); ?></h3>
                            </li>
                        <?php }
                        wp_reset_query();
                        ?>
                    </ul>
                </div>

                <!-- Mobile View -->
                <div class="mobile-view">
                    <section class="swiper mySwiper">
                        <ul class="swiper-wrapper">
                            <?php
                            $args = array(
                                'post_type' => 'concert',
                                'posts_per_page' => 99999,
                                'meta_key' => 'einddatum',
                                'meta_value' => date('Ymd'),
                                'meta_compare' => '<=',
                                'orderby' => 'meta_value',
                                'order' => 'ASC'
                            );

                            $concerts = new WP_Query($args);

                            while ($concerts->have_posts()) {
                                $concerts->the_post();
                                $image = get_field('poster');
                            ?>
                                <li class="swiper-slide" data-poster="<?php echo esc_url($image['url']); ?>">
                                    <div>
                                        <?php if ($image): ?>
                                            <img src="<?php echo esc_url($image['url']); ?>" alt="#">
                                        <?php endif; ?>
                                    </div>
                                    <h4><?php the_field('datum'); ?></h4>
                                    <h3><?php the_title(); ?></h3>
                                </li>
                            <?php }
                            wp_reset_query();
                            ?>
                        </ul>
                        <div class="swiper-button-next"></div>
                        <div class="swiper-button-prev"></div>
                        <!-- <div class="swiper-pagination"></div> -->
                    </section>
                </div>

                <!-- Modal HTML -->
                <div id="posterModal" class="modal" style="display: none;">
                    <span class="close">&times;</span>
                    <img class="modal-content" id="posterImage">
                </div>
            </section>

            <style>
                /* Desktop View */
                .concerthistorie .desktop-view {
                    display: block;
                }

                .concerthistorie .mobile-view {
                    display: none;
                }

                .concerthistorie .concerten-grid {
                    display: grid;
                    grid-template-columns: repeat(3, 1fr);
                    gap: 2em;
                    list-style: none;
                    padding: 0;
                    margin: 0;
                }

                .concerthistorie .concert-item {
                    display: flex;
                    flex-direction: column;
                    cursor: pointer;
                }

                .concerthistorie .concert-item div {
                    position: relative;
                    overflow: hidden;
                    width: 100%;
                }

                .concerthistorie .concert-item div img {
                    width: 100%;
                    height: 100%;
                    object-fit: cover;
                    transition: transform 0.3s ease;
                }

                .concerthistorie .concert-item:hover div img {
                    transform: scale(1.1);
                }

                .concerthistorie .hidden-item {
                    display: none;
                }

                /* Modal Styles */
                .modal {
                    display: none;
                    position: fixed;
                    z-index: 999999;
                    left: 0;
                    top: 0;
                    width: 100%;
                    height: 100%;
                    background-color: rgba(0,0,0,0.9);
                }

                .modal-content {
                    margin: auto;
                    display: block;
                    max-width: 90%;
                    max-height: 90vh;
                    position: absolute;
                    top: 50%;
                    left: 50%;
                    transform: translate(-50%, -50%);
                }

                .close {
                    position: absolute;
                    right: 35px;
                    top: 15px;
                    color: #f1f1f1;
                    font-size: 40px;
                    font-weight: bold;
                    cursor: pointer;
                }

                /* Mobile View */
                @media (max-width: 768px) {
                    .concerthistorie .desktop-view {
                        display: none;
                    }

                    .concerthistorie .mobile-view {
                        display: block;
                    }

                    .concerthistorie .view-all-btn {
                        display: none;
                    }

                    .concerthistorie .swiper-slide {
                        width: 100% !important;
                        cursor: pointer;
                    }

                    .concerthistorie .swiper-button-next,
                    .concerthistorie .swiper-button-prev {
                        background-color: var(--Rood);
                        width: 3rem;
                        height: 3rem;
                        border-radius: 50%;
                    }

                    .concerthistorie .swiper-button-next:after,
                    .concerthistorie .swiper-button-prev:after {
                        font-size: 1.2rem;
                        color: white;
                    }

                    .concerthistorie .swiper-pagination-bullet-active {
                        background: var(--Rood);
                    }
                }
            </style>

            <script>
                document.addEventListener("DOMContentLoaded", function() {
                    const viewAllBtn = document.querySelector(".concerthistorie .view-all-btn");
                    const hiddenItems = document.querySelectorAll(".concerthistorie .hidden-item");
                    const modal = document.getElementById("posterModal");
                    const modalImg = document.getElementById("posterImage");
                    const closeBtn = document.querySelector(".close");
                    let swiper;

                    // Modal functionality
                    document.querySelectorAll(".concerthistorie .concert-item, .concerthistorie .swiper-slide").forEach(item => {
                        item.addEventListener("click", function() {
                            const posterUrl = this.getAttribute("data-poster");
                            modal.style.display = "block";
                            modalImg.src = posterUrl;
                        });
                    });

                    closeBtn.addEventListener("click", function() {
                        modal.style.display = "none";
                    });

                    window.addEventListener("click", function(event) {
                        if (event.target == modal) {
                            modal.style.display = "none";
                        }
                    });

                    // Initialize Swiper only on mobile
                    function initSwiper() {
                        if (window.innerWidth <= 768) {
                            if (!swiper) {
                                swiper = new Swiper('.concerthistorie .mySwiper', {
                                    slidesPerView: 1,
                                    spaceBetween: 30,
                                    pagination: {
                                        el: '.concerthistorie .swiper-pagination',
                                        clickable: true,
                                    },
                                    navigation: {
                                        nextEl: '.concerthistorie .swiper-button-next',
                                        prevEl: '.concerthistorie .swiper-button-prev',
                                    },
                                });
                            }
                        } else {
                            if (swiper) {
                                swiper.destroy();
                                swiper = null;
                            }
                        }
                    }

                    // Initialize on load
                    initSwiper();

                    // Reinitialize on resize
                    window.addEventListener('resize', initSwiper);

                    viewAllBtn.addEventListener("click", function() {
                        hiddenItems.forEach(item => {
                            item.classList.remove("hidden-item");
                        });
                        this.style.display = "none";
                    });
                });
            </script>

        <?php endif; ?>
    <?php endwhile; ?>
<?php endif; ?>


<!-- boven footer -->
<!-- <section class="bg_lichtgroen">
    <section class="CTA max-width space">

        <section>

            <h2>steun ons</h2>
            <p>Een vereniging als de onze kan niet zonder een beetje hulp van buiten. Daartoe hebben wij de Vrienden van de
                Händelvereniging in het leven geroepen. U kunt Vriend worden van de Händelvereniging: u steunt ons dan
                financieel, en u profiteert van van allerlei specifieke voordelen. De jaarlijkse bijdrage om Vriend van de NHV
                te worden is (tenminste) €50 en biedt een aantal voordelen.</p>


            <a href="#" class="btn_groen">
                <p>Meer informatie</p>
            </a>

        </section>

        <section>
            <h2>steun ons</h2>
            <p>Een vereniging als de onze kan niet zonder een beetje hulp van buiten. Daartoe hebben wij de Vrienden van de
                Händelvereniging in het leven geroepen. U kunt Vriend worden van de Händelvereniging: .</p>
            <a href="#" class="btn_groen">
                <p>Meer informatie</p>
            </a>
        </section>
    </section>
</section> -->
<?php get_footer(); ?>