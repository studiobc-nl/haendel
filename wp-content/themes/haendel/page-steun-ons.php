<?php get_header(); ?>
<?php if (have_rows('steun_ons')): ?>
    <?php while (have_rows('steun_ons')):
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

            <!-- Opties   -->
        <?php elseif (get_row_layout() == 'opties'): ?>
            <section class="steunOptie max-width">
                <h2 class="bruinKleur"><?php the_sub_field('titel'); ?></h2>
                <ul class="steun-grid">
                <?php if( have_rows('steun_opties') ): ?>
                    <?php while( have_rows('steun_opties') ): the_row(); ?>
                    <li>
                    <?php $image = get_sub_field('afbeelding');
                if ($image): ?>
                    <img src="<?php echo esc_url($image['url']); ?>" alt="#">
                <?php endif; ?>
                        <h3 class="bruinKleur"><?php the_sub_field('titel'); ?></h3>
                        <?php the_sub_field('beschrijving'); ?>
                        <?php
                $link = get_sub_field('knop'); // Ophalen van het ACF-veld 'knop'
                if ($link):
                    $link_url = $link['url'];
                    $link_title = $link['title'];
                    $link_target = $link['target'] ? $link['target'] : '_self';
                    ?>
                    <a href="<?php echo esc_url($link_url); ?>" class="btn_bruin" target="<?php echo esc_attr($link_target); ?>">
                        <?php echo esc_html($link_title); ?>
                    </a>
                <?php endif; ?>
                    </li>
                    <?php endwhile; ?>
                    <?php endif; ?>
                    <!-- <li>
                        <img src="https://haendel.bofesto.nl/wp-content/uploads/2024/09/kerk.jpg" alt="">
                        <h3 class="bruinKleur">LOUIS BUSKENS</h3>
                        <p>Louis Buskens kreeg zijn opleiding aan het Tilburgs Conservatorium waar hij naast koordirectie en
                            schoolmuziek ook blokfluit studeerde.</p>
                        <a href="#" class="btn_bruin">Lees verder</a>
                    </li>
                    <li>
                        <img src="https://haendel.bofesto.nl/wp-content/uploads/2024/09/kerk.jpg" alt="">
                        <h3 class="bruinKleur">LOUIS BUSKENS</h3>
                        <p>Louis Buskens kreeg zijn opleiding aan het Tilburgs Conservatorium waar hij naast koordirectie en
                            schoolmuziek ook blokfluit studeerde.
                        </p>
                        <a href="#" class="btn_bruin">Lees verder</a>
                    </li>
                    <li>
                        <img src="https://haendel.bofesto.nl/wp-content/uploads/2024/09/kerk.jpg" alt="">
                        <h3 class="bruinKleur">LOUIS BUSKENS</h3>
                        <p>Louis Buskens kreeg zijn opleiding aan het Tilburgs Conservatorium waar hij naast koordirectie en
                            schoolmuziek ook blokfluit studeerde.
                        </p>
                        <a href="#" class="btn_bruin">Lees verder</a>
                    </li>
                    <li>
                        <img src="https://haendel.bofesto.nl/wp-content/uploads/2024/09/kerk.jpg" alt="">
                        <h3 class="bruinKleur">LOUIS BUSKENS</h3>
                        <p>Louis Buskens kreeg zijn opleiding aan het Tilburgs Conservatorium waar hij naast koordirectie en
                            schoolmuziek ook blokfluit studeerde.
                        </p>
                        <a href="#" class="btn_bruin">Lees verder</a>
                    </li>
                    <li>
                        <img src="https://haendel.bofesto.nl/wp-content/uploads/2024/09/kerk.jpg" alt="">
                        <h3 class="bruinKleur">LOUIS BUSKENS</h3>
                        <p>Louis Buskens kreeg zijn opleiding aan het Tilburgs Conservatorium waar hij naast koordirectie en
                            schoolmuziek ook blokfluit studeerde.
                        </p>
                        <a href="#" class="btn_bruin">Lees verder</a>
                    </li> -->
                    <!-- Herhaal voor elk lijstitem -->
                </ul>
            </section>


        <?php endif; ?>
    <?php endwhile; ?>
<?php endif; ?>

<?php get_footer(); ?>