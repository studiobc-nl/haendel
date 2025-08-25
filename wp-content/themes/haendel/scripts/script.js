function toggleText() {
    const moreText = document.getElementById("moreText");
    const button = document.getElementById("textButton");
    
    if (moreText.style.display === "none" || moreText.style.display === "") {
        moreText.style.display = "inline";
        button.classList.add("active");
        button.querySelector("span").textContent = "Lees minder";
    } else {
        moreText.style.display = "none";
        button.classList.remove("active");
        button.querySelector("span").textContent = "Lees meer";
    }
} 

// document.addEventListener('DOMContentLoaded', function() {
//     if (typeof Swiper !== 'undefined') {
//         new Swiper('.mySwiper', {
//             slidesPerView: 1,
//             spaceBetween: 30,
//             navigation: {
//                 nextEl: '.swiper-button-next',
//                 prevEl: '.swiper-button-prev',
//             },
//             pagination: {
//                 el: '.swiper-pagination',
//                 clickable: true,
//             },
//             breakpoints: {
//                 769: {
//                     slidesPerView: 3,
//                     spaceBetween: 30
//                 }
//             }
//         });
//     }
// }); 

document.addEventListener('DOMContentLoaded', function() {
    // Accordion functionality for page-algemene-voorwaarden.php
    document.querySelectorAll('section button').forEach(function(button) {
        button.addEventListener('click', function() {
            var article = button.nextElementSibling;
            if (article && article.tagName.toLowerCase() === 'article') {
                article.style.display = (article.style.display === 'none' || article.style.display === '') ? 'block' : 'none';
            }
        });
    });
}); 