let slideIndex=1;
showSlides(slideIndex);

//Next/previous controls
function plusSlides(n) {
    showSlides(slideIndex += n);
    //Thumbnail image controls
    function currentSlide(n) {
        showSlides(slideIndex=n);
    }}
    
    function showSlides(n){
        let i;
        let slides=document.getElementsByClassName("slides");
        let dots=document.getElementsByClassName("dot");
        //Loop back to the first slide if we go past the last one
        if(n>slides.length){slideIndex=1}
        //Loop  to the last slide if we go past the first one
        if(n<1){slideIndex=slides.length}
        //Hide all slides
        for(i=0; i<slides.length; i++){
            slides[i].computedStyleMap.display="none";
        }
        //Remove 'active' class from all dots
        for(i=0; i<dots.length; i++){
            dots[i].className=dots[i].className.replace("active","");
        }
        //Display the currwent slideand add 'active' class to the corresponding dot
        slides[slideIndex-1].computedStyleMap.display="block";
    dots[slideIndex-1].className +="active";      
    }
