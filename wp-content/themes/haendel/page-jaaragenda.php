<?php get_header(); ?>
<?php if (have_rows('jaaragenda')): ?>
    <?php while (have_rows('jaaragenda')):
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
                <h2><?php the_sub_field('titel_beschrijving'); ?></h2>
                <?php the_sub_field('beschrijving'); ?>
            </section>

            <!-- jaaragenda_lijst  -->
        <?php elseif (get_row_layout() == 'jaaragenda_lijst'): ?>
            <section class="koopKaarten max-width rowsRood">
                <?php if (have_rows('lijst')): ?>
                    <?php while (have_rows('lijst')):
                        the_row(); ?>
                        <article class="jaaragenda">
                            <ul>
                                <li> <?php $image = get_sub_field('afbeelding');
                                if ($image): ?>
                                        <img src="<?php echo esc_url($image['url']); ?>" alt="#">
                                    <?php endif; ?>
                                </li>

                                <li>
                                    <?php if (have_rows('datum')): ?>
                                        <?php while (have_rows('datum')):
                                            the_row(); ?>
                                            <h4><span><?php the_sub_field('dag'); ?></span>
                                                <span><?php the_sub_field('datum_titel'); ?></span>
                                                <span><?php the_sub_field('jaar'); ?></span>
                                            </h4>
                                        <?php endwhile; ?>
                                    <?php endif; ?>
                                </li>

                                <li>
                                    <?php if (have_rows('titel_groep')): ?>
                                        <?php while (have_rows('titel_groep')):
                                            the_row(); ?>
                                            <h3><?php the_sub_field('titel'); ?></h3>
                                            <h3><?php the_sub_field('subtitel'); ?></h3>
                                        <?php endwhile; ?>
                                    <?php endif; ?>
                                </li>

                                <li>
                                    <?php if (have_rows('aanvang_locatie')): ?>
                                        <?php while (have_rows('aanvang_locatie')):
                                            the_row(); ?>
                                            <p><span>aanvang:</span> <span><?php the_sub_field('aanvang'); ?></span></p>
                                            <p><span>locatie:</span> <span><?php the_sub_field('locatie'); ?></span></p>
                                        <?php endwhile; ?>
                                    <?php endif; ?>
                                </li>
                            </ul>
                        </article>
                    <?php endwhile; ?>
                <?php endif; ?>
                <!-- <article class="jaaragenda">
                    <ul>
                        <li><img src="https://haendel.bofesto.nl/wp-content/uploads/2024/09/handel-stokje-kopie.jpg" alt=""></li>

                        <li>
                            <h4><span>Do</span>
                                <span>29 aug</span>
                                <span>2024</span>
                            </h4>
                        </li>

                        <li>
                            <h3>Eerste repetitie</h>
                                <h3>seizoen 2024 - 2025</h3>
                        </li>

                        <li>
                            <p><span>aanvang:</span> <span> N.t.b.</span></p>
                            <p><span>locatie:</span> <span>Wilhelminakerk in Bussum</span></p>
                        </li>
                    </ul>
                </article>
                <article class="jaaragenda">
                    <ul>
                        <li><img src="https://haendel.bofesto.nl/wp-content/uploads/2024/09/handel-stokje-kopie.jpg" alt=""></li>

                        <li>
                            <h4><span>Do</span>
                                <span>29 aug</span>
                                <span>2024</span>
                            </h4>
                        </li>

                        <li>
                            <h3>Eerste repetitie</h>
                                <h3>seizoen 2024 - 2025</h3>
                        </li>

                        <li>
                            <p><span>aanvang:</span> <span> N.t.b.</span></p>
                            <p><span>locatie:</span> <span>Wilhelminakerk in Bussum</span></p>
                        </li>
                    </ul>
                </article> -->

            </section>


            <!-- Stemgroep vertegenwoordigers  -->
        <?php elseif (get_row_layout() == 'stemgroep_vertegenwoordigers'): ?>
            <section class="koopKaarten bestuursoverzicht max-width extraSpace">
                <h2><?php the_sub_field('titel'); ?></h2>

                <?php if (have_rows('lijst')): ?>
                    <?php while (have_rows('lijst')):
                        the_row(); ?>

                        <section class="stemgroepVertegenwoordigers">
                            <h2 class="bruinKleur"><?php the_sub_field('titel'); ?></h2>

                            <?php if (have_rows('namen')): ?>
                                <?php while (have_rows('namen')):
                                    the_row(); ?>
                                    <article>
                                        <ul>
                                            <li>
                                                <h3><?php the_sub_field('naam'); ?></h3>
                                            </li>
                                            <li>
                                            <?php if( have_rows('nummers') ): ?>
                                                <?php while( have_rows('nummers') ): the_row(); ?>

                                                <?php
                                                $link = get_sub_field('vaste_lijn'); // Ophalen van het ACF-veld 'knop'
                                                if ($link):
                                                    $link_url = $link['url'];
                                                    $link_title = $link['title'];
                                                    $link_target = $link['target'] ? $link['target'] : '_self';
                                                    ?>
                                                    <a href="<?php echo esc_url($link_url); ?>"
                                                        target="<?php echo esc_attr($link_target); ?>">
                                                        <?php echo esc_html($link_title); ?>
                                                    </a>
                                                <?php endif; ?>
                                                /
                                                <?php
                                                $link = get_sub_field('mobiel_nummer'); // Ophalen van het ACF-veld 'knop'
                                                if ($link):
                                                    $link_url = $link['url'];
                                                    $link_title = $link['title'];
                                                    $link_target = $link['target'] ? $link['target'] : '_self';
                                                    ?>
                                                    <a href="<?php echo esc_url($link_url); ?>"
                                                        target="<?php echo esc_attr($link_target); ?>">
                                                        <?php echo esc_html($link_title); ?>
                                                    </a>
                                                <?php endif; ?>

                                                    <?php endwhile; ?>
                                                    <?php endif; ?>
                                            </li>
                                            <li>
                                                <i><i class="fa-regular fa-envelope"></i></i>
                                                <?php
                                                $link = get_sub_field('mail'); // Ophalen van het ACF-veld 'knop'
                                                if ($link):
                                                    $link_url = $link['url'];
                                                    $link_title = $link['title'];
                                                    $link_target = $link['target'] ? $link['target'] : '_self';
                                                    ?>
                                                    <a href="<?php echo esc_url($link_url); ?>"
                                                        target="<?php echo esc_attr($link_target); ?>">
                                                        <?php echo esc_html($link_title); ?>
                                                    </a>
                                                <?php endif; ?>
                                            </li>
                                        </ul>
                                    </article>

                                <?php endwhile; ?>
                            <?php endif; ?>
                            <!-- <article>
                                <ul>
                                    <li>
                                        <h3>Marijke Dekker</h3>
                                    </li>
                                    <li>Secretaris</li>
                                    <li>
                                        <i><i class="fa-regular fa-envelope"></i></i>
                                        <a href="#">neem contact op</a>
                                    </li>
                                </ul>
                            </article> -->
                            <!-- </article> -->
                        </section>

                    <?php endwhile; ?>
                <?php endif; ?>
                <!-- <section class="stemgroepVertegenwoordigers">
                    <h2 class="bruinKleur">Alten</h2>
                    <article>
                        <ul>
                            <li>
                                <h3>Jan van Berkel</h3>
                            </li>
                            <li>Voorzitter</li>
                            <li>
                                <i><i class="fa-regular fa-envelope"></i></i>
                                <a href="#">neem contact op</a>
                            </li>
                        </ul>
                    </article>
                    <article>
                        <ul>
                            <li>
                                <h3>Marijke Dekker</h3>
                            </li>
                            <li>Secretaris</li>
                            <li>
                                <i><i class="fa-regular fa-envelope"></i></i>
                                <a href="#">neem contact op</a>
                            </li>
                        </ul>
                    </article>
                    </article>
                </section> -->





            </section>


        <?php endif; ?>
    <?php endwhile; ?>
<?php endif; ?>
<?php get_footer(); ?>