<?php get_header(); ?>
<section class="atf bannerImg">
    <?php $image = get_field('header_foto');
        if ($image): ?>
            <img src="<?php echo esc_url($image['url']); ?>" alt="#">
        <?php endif; ?>
    <h1><?php echo esc_html(get_field('functie')); ?></h1>
</section>

<section class="eenXColumn max-width">
    <section>
        <img style="height: auto" src="<?php echo get_the_post_thumbnail_url(get_the_ID()); ?>" alt="#">
    </section>

    <section>
        <h2 class="bruinKleur"><?php the_title(); ?></h2>
        <?php the_content(); ?>
        <span id="points"></span>

        <!-- Define the text that would be 
                hidden by default and only shown 
                when clicked on the button -->
        <span id="moreText"><?php the_field('lees_meer_tekst'); ?></span>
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

<section class="shortBanner max-width">
    <?php
    $image = get_field('footer_afbeelding');
    if (!empty($image)): ?>
        <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" />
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


<?php get_footer(); ?>