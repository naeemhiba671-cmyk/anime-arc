// nav background
let header = document.querySelector("header");

window.addEventListener("scroll", () => {
    header.classList.toggle("shadow", window.scrollY > 0)
})
let currentIndex = 0;

function showNextParagraph() {
    const hiddenParagraphs = document.querySelectorAll('.hidden-text');
    const btn = document.getElementById('readMoreBtn');

    if (currentIndex < hiddenParagraphs.length) {
        hiddenParagraphs[currentIndex].classList.add('show');
        currentIndex++;
    } 
    
    // Hide button if all paragraphs are shown
    if (currentIndex === hiddenParagraphs.length) {
        btn.style.display = 'none';
    }
}


//Filter
$(document).ready(function () {
    $(".filter-item").click(function () {
        const value = $(this).attr("data-filter");
        if (value == "all"){
            $(".post-box").show("1000")
        } else{
            $(".post-box")
                .not("." + value)
                .hide(1000);
            $(".post-box")
            .filter("." + value)
            .show("1000")
        }
    });
    $(".filter-item").click(function () {
        $(this).addClass("active-filter").siblings().removeClass("active-filter")
    });
});