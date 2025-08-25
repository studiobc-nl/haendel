<?php get_header(); ?>
<?php if (have_rows('word_lid')): ?>
    <?php while (have_rows('word_lid')):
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

            <!-- 1ste klomn  -->
        <?php elseif (get_row_layout() == 'een_column_lid'): ?>
            <section class="eenXColumn reverse max-width">
                <section>
                <?php $image = get_sub_field('afbeelding_lid');
                    if ($image): ?>
                        <img src="<?php echo esc_url($image['url']); ?>" alt="#">
                    <?php endif; ?>
                </section>
                <section>
                    <h2 class="bruinKleur"><?php the_sub_field('titel'); ?></h2>
                    <?php the_sub_field('beschrijving'); ?>
                </section>
            </section>


            <!-- 2de kolomn -->
        <?php elseif (get_row_layout() == 'een_column_contact'): ?>
            <section class="eenXColumn max-width">
                <section>
                    <?php $image = get_sub_field('afbeelding');
                    if ($image): ?>
                        <img src="<?php echo esc_url($image['url']); ?>" alt="#">
                    <?php endif; ?>
                </section>
                <section>
                    <h2 class="bruinKleur"><?php the_sub_field('titel'); ?></h2>
                    <?php the_sub_field('beschrijving'); ?>
                    <div class="doubleBtn">
                        <!-- <a href="#" class="btn_rood">Telefoonnummer</a>  -->
                        <?php
                        $link = get_sub_field('knop_links'); // ACF-veld 'ontdek_knop'
                        if ($link):
                            $link_url = $link['url'];
                            $link_title = $link['title'] ? $link['title'] : 'Ontdek meer'; // Fallback tekst als 'title' leeg is
                            $link_target = $link['target'] ? $link['target'] : '_self';
                            ?>
                            <a href="<?php echo esc_url($link_url); ?>" class="btn_rood btnRoodLeft"
                                target="<?php echo esc_attr($link_target); ?>">
                                <?php echo esc_html($link_title); ?>
                            </a>
                        <?php endif; ?>
                        <?php
                        $link = get_sub_field('knop_rechts'); // ACF-veld 'ontdek_knop'
                        if ($link):
                            $link_url = $link['url'];
                            $link_title = $link['title'] ? $link['title'] : 'Ontdek meer'; // Fallback tekst als 'title' leeg is
                            $link_target = $link['target'] ? $link['target'] : '_self';
                            ?>
                            <a href="<?php echo esc_url($link_url); ?>" class="btn_border reverseBorder"
                                target="<?php echo esc_attr($link_target); ?>">
                                <?php echo esc_html($link_title); ?>
                            </a>
                        <?php endif; ?>

                    </div>
                </section>
            </section>


            <!-- interview -->
        <?php elseif (get_row_layout() == 'interview'): ?>
            <section class="bg_transparant_lichtgroen ">
                <section class="max-width space">
                    <section style="margin-bottom: 2rem;">
                        <h2 class="subheadingColumn">

                            <span><?php the_sub_field('titel'); ?></span> <br>
                            <?php the_sub_field('subtitel'); ?>
                        </h2>
                    </section>
                    <section class="eenXColumn reverse">
                        <section>
                            <?php $image = get_sub_field('afbeelding');
                            if ($image): ?>
                                <img src="<?php echo esc_url($image['url']); ?>" alt="#">
                            <?php endif; ?>
                        </section>
                        <section>
                            

                            <?php the_sub_field('beschrijving'); ?>
                            <span id="points"></span>

                            <!-- Define the text that would be 
                                hidden by default and only shown 
                                when clicked on the button -->
                                <span id="moreText"><?php the_sub_field('beschrijving_leesmeer'); ?></span>
                        
                                <button onclick="toggleText()" id="textButton" class="btn_underline">
                                    <svg id="plusIcon" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M12 6.72217V17.2777" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M17.2782 12H6.72266" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M12 21.5C17.2467 21.5 21.5 17.2467 21.5 12C21.5 6.7533 17.2467 2.5 12 2.5C6.7533 2.5 2.5 6.7533 2.5 12C2.5 17.2467 6.7533 21.5 12 21.5Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    <svg id="minusIcon" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="display: none;">
                                        <path d="M17.2782 12H6.72266" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M12 21.5C17.2467 21.5 21.5 17.2467 21.5 12C21.5 6.7533 17.2467 2.5 12 2.5C6.7533 2.5 2.5 6.7533 2.5 12C2.5 17.2467 6.7533 21.5 12 21.5Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    <span id="buttonText">Lees meer</span>
                                </button>
                        </section>
                    </section>
                </section>
            </section>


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




            <!-- precies dezelfde script als bij dirigenten page dus hoeft er straks maar 1x in de script file -->
            <script>
                function toggleText() {
                    // Get all the elements from the page
                    let points = document.getElementById("points");
                    let showMoreText = document.getElementById("moreText");
                    let buttonText = document.getElementById("buttonText");
                    let plusIcon = document.getElementById("plusIcon");
                    let minusIcon = document.getElementById("minusIcon");

                    // If the display property of the dots 
                    // to be displayed is already set to 
                    // 'none' (that is hidden) then this 
                    // section of code triggers
                    if (points.style.display === "none") {
                        // Hide the text between the span elements
                        showMoreText.style.display = "none";
                        // Show the dots after the text
                        points.style.display = "inline";
                        // Change the text on button to 'Show More'
                        buttonText.textContent = "Lees meer";
                        // Show plus icon, hide minus icon
                        plusIcon.style.display = "block";
                        minusIcon.style.display = "none";
                    }
                    // If the hidden portion is revealed,
                    // we will change it back to be hidden
                    else {
                        // Show the text between the span elements
                        showMoreText.style.display = "inline";
                        // Hide the dots after the text
                        points.style.display = "none";
                        // Change the text on button to 'Show Less'
                        buttonText.textContent = "Lees minder";
                        // Hide plus icon, show minus icon
                        plusIcon.style.display = "none";
                        minusIcon.style.display = "block";
                    }
                }
            </script>

        <?php endif; ?>
    <?php endwhile; ?>
<?php endif; ?>

<?php get_footer(); ?>