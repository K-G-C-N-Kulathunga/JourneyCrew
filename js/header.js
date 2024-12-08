
var headerSlideIndex = 0;
headerSlideShow();


function headerSlideShow(){

    var headerSlide = document.getElementsByClassName('header-slide-show-slide');

    //Reset slide
    if(headerSlideIndex > headerSlide.length-1){
        headerSlideIndex = 0;
    }

    //Hide all slide
    for(var i = 0; i < headerSlide.length; i++){
        headerSlide[i].style.opacity = 0;
    }

    //Show slide
    headerSlide[headerSlideIndex].style.opacity = 1;


    //View next slide
    headerSlideIndex++;

    //Repeat function
    setTimeout(headerSlideShow,5000);

}