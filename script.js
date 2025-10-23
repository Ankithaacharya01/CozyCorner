const slides = document.querySelector('.slides');
const slideCount = slides.children.length;
let currentSlide = 0;

function nextSlide() {
  currentSlide = (currentSlide + 1) % slideCount;
  updateSlide();
}

function updateSlide() {
  slides.style.transform = `translateX(-${currentSlide * 100}%)`;
}

setInterval(nextSlide, 5000); // Change slide every 5 seconds (adjust as needed)
