<?php get_header(); ?>

<?php if (have_rows('dirigenten')): ?>
    <?php while (have_rows('dirigenten')):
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


<!-- Dirigent -->
<?php elseif (get_row_layout() == 'dirigent'): ?>


<section class="eenXColumn PaulIntroDropdown max-width">
    <section>
    <?php $image = get_sub_field('afbeelding');
                if ($image): ?>
                    <img src="<?php echo esc_url($image['url']); ?>" alt="#">
                <?php endif; ?>
    </section>

    <section>
        <h2 class="bruinKleur"><?php the_sub_field('titel'); ?></h2>
        <h3><?php the_sub_field('subtitel'); ?></h3>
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


<!-- Breaker -->
<?php elseif (get_row_layout() == 'breaker'): ?>

<section class="quoteDirigent max-width">
    <h3><i class="fa-solid fa-quote-left"></i></h3>
    <h3>
    <?php the_sub_field('quote'); ?>
    </h3>
</section>

<section class="banner">
<?php $image = get_sub_field('afbeelding');
                if ($image): ?>
                    <img src="<?php echo esc_url($image['url']); ?>" alt="#">
                <?php endif; ?>
</section>


<!-- gastdirigenten -->
<?php elseif (get_row_layout() == 'gastdirigenten'): ?>

<section class="gastdirigenten max-width">
    <h2><?php the_sub_field('titel'); ?></h2>
    <?php the_sub_field('beschrijving'); ?>

    <ul>
        <?php
        $args = array(
            'post_type' => 'uitvoerende',
            'posts_per_page' => -1,
            'tax_query' => array(
                array(
                    'taxonomy' => 'category',
                    'field'    => 'slug',
                    'terms'    => 'gastdirigent',
                ),
            ),
        );

        $gastdirigenten_query = new WP_Query($args);

        if ($gastdirigenten_query->have_posts()) :
            while ($gastdirigenten_query->have_posts()) : $gastdirigenten_query->the_post(); ?>
                <li>
                    <a href="<?php the_permalink(); ?>">
                        <img src="<?php echo get_the_post_thumbnail_url(get_the_ID()); ?>" alt="<?php the_title(); ?>">
                        <div>
                            <h4><?php the_title(); ?></h4>
                            <div class="text-container">
                                <?php the_field('lees_meer_tekst'); ?>
                            </div>
                            <a style="margin-top: 1em; width: 100%; text-align: center;" href="<?php the_permalink(); ?>" class="btn_rood">Lees verder</a>
                        </div>
                    </a>
                </li>
            <?php endwhile;
            wp_reset_postdata();
        endif; ?>
    </ul>
</section>

<style>
    .text-container {
        display: -webkit-box;
        -webkit-line-clamp: 4;
        -webkit-box-orient: vertical;
        overflow: hidden;
        margin: 10px 0;
    }
    li a {
        color: #000;
    }
</style>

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