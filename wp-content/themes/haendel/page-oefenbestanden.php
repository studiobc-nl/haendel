<?php get_header(); ?>
<?php if (have_rows('oefenbestanden')): ?>
    <?php while (have_rows('oefenbestanden')):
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


        <?php elseif (get_row_layout() == 'per_stemsoort'): ?>
            <section class="FAQwerkgever privacy max-width oefenbestandenOverzicht">
                
            <section class="oefenbestanden">
            <?php if (have_rows('oefenbestand')): // Controleer of er items zijn in de repeater 'teamleden' ?>
                        <?php while (have_rows('oefenbestand')):
                            the_row(); ?>
                    <button>
                        <h2><?php the_sub_field('titel'); ?></h2> <i class="fa-solid fa-chevron-down"></i>
                    </button>
                    <article>
                        <div>
                        <?php if (have_rows('stemsoort')): // Controleer of er items zijn in de repeater 'teamleden' ?>
                        <?php while (have_rows('stemsoort')):
                            the_row(); ?>
                            <h3><?php the_sub_field('soort'); ?></h3>
                            <ul>
                                <li>
                                <?php
                                $link = get_sub_field('midi'); // Ophalen van het ACF-veld 'knop'
                                if ($link):
                                    $link_url = $link['url'];
                                    $link_title = $link['title'];
                                    $link_target = $link['target'] ? $link['target'] : '_self';
                                    ?>
                                    <a href="<?php echo esc_url($link_url); ?>" class="btn_rood"
                                        target="<?php echo esc_attr($link_target); ?>">
                                        <?php echo esc_html($link_title); ?>
                                    </a>
                                <?php endif; ?>
                                </li>
                                <li>
                                <?php
                                $link = get_sub_field('mp3'); // Ophalen van het ACF-veld 'knop'
                                if ($link):
                                    $link_url = $link['url'];
                                    $link_title = $link['title'];
                                    $link_target = $link['target'] ? $link['target'] : '_self';
                                    ?>
                                    <a href="<?php echo esc_url($link_url); ?>" class="btn_rood"
                                        target="<?php echo esc_attr($link_target); ?>">
                                        <?php echo esc_html($link_title); ?>
                                    </a>
                                <?php endif; ?>
                                </li>
                            </ul>
                            <?php endwhile; ?>
                            <?php endif; ?>
                        </div>

                        <!-- <div>
                            <h3>Sopraan</h3>
                            <ul>
                                <li><a href="#" class="btn_rood">Download Midi</a></li>
                                <li><a href="#" class="btn_rood">Download MP3</a></li>
                            </ul>
                        </div> -->
                    </article>
                    <?php endwhile; ?>
                    <?php endif; ?>
                </section>

                <!-- <section class="oefenbestanden">
                    <button>
                        <h2>Vivaldi - gloria</h2> <i class="fa-solid fa-chevron-down"></i>
                    </button>
                    <article>
                        <div>
                            <h3>Algemeen</h3>
                            <ul>
                                <li><a href="#" class="btn_rood">Download Midi</a></li>
                                <li><a href="#" class="btn_rood">Download MP3</a></li>
                            </ul>
                        </div>

                        <div>
                            <h3>Sopraan</h3>
                            <ul>
                                <li><a href="#" class="btn_rood">Download Midi</a></li>
                                <li><a href="#" class="btn_rood">Download MP3</a></li>
                            </ul>
                        </div>
                    </article>
                </section>
                <section class="oefenbestanden">
                    <button>
                        <h2>Vivaldi - gloria</h2> <i class="fa-solid fa-chevron-down"></i>
                    </button>
                    <article>
                        <div>
                            <h3>Algemeen</h3>
                            <ul>
                                <li><a href="#" class="btn_rood">Download Midi</a></li>
                                <li><a href="#" class="btn_rood">Download MP3</a></li>
                            </ul>
                        </div>

                        <div>
                            <h3>Sopraan</h3>
                            <ul>
                                <li><a href="#" class="btn_rood">Download Midi</a></li>
                                <li><a href="#" class="btn_rood">Download MP3</a></li>
                            </ul>
                        </div>
                    </article>
                </section> -->
            </section>




        <?php endif; ?>
    <?php endwhile; ?>
<?php endif; ?>
<?php get_footer(); ?>