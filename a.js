let slideIndex1 = 0;
const slides1 = document.querySelectorAll('.slider .slide');

function showSlides1() {
  for (let i = 0; i < slides1.length; i++) {
    slides1[i].style.display = 'none';  
  }
  slideIndex1++;
  if (slideIndex1 > slides1.length) {slideIndex1 = 1}    
  slides1[slideIndex1-1].style.display = 'block';  
  setTimeout(showSlides1, 2000); // Change image every 2 seconds (adjust as needed)
}
showSlides1(); // Initial call to start the slideshow

let slideIndex2 = 0;
const slides2 = document.querySelectorAll('.my-slider img');

function showSlides2() {
  for (let i = 0; i < slides2.length; i++) {
    slides2[i].style.display = 'none';  
  }
  slideIndex2++;
  if (slideIndex2 > slides2.length) {slideIndex2 = 1}    
  slides2[slideIndex2-1].style.display = 'block';  
  setTimeout(showSlides2, 2000); // Change image every 2 seconds (adjust as needed)
}
showSlides2(); 