// Enable Tooltips
const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));

//Theme Button function
function toggleTheme() {
  const $html = $('html');
  const $themeButton = $('#theme-button');

  if ($html.hasClass('th-light')) {
    // Switch to dark theme
    $html.removeClass('th-light');
    $themeButton.html('<i class="bi bi-sun-fill"></i>');
  } else {
    // Switch to light theme
    $html.addClass('th-light');
    $themeButton.html('<i class="bi bi-moon-stars-fill"></i>');
  }
  
  //Save preference to localStorage
  const currentTheme = $html.hasClass('th-light') ? 'light' : 'dark';
  localStorage.setItem('theme', currentTheme);
}

  // Load saved theme on page load
$(document).ready(function() {
  const savedTheme = localStorage.getItem('theme');
  const $html = $('html');
  const $themeButton = $('#theme-button');
  
  if (savedTheme === 'light') {
    $html.addClass('th-light');
    $themeButton.html('<i class="bi bi-moon-stars-fill"></i>');
  } else {
    $html.removeClass('th-light');
    $themeButton.html('<i class="bi bi-sun-fill"></i>');
  }
});

//buttons to dummy page
// Global click handler for all elements with data-href | data-href="dummy.php"
document.addEventListener('click', function(e) {
  const clickedElement = e.target.closest('[data-href]');
  const clickedTab = e.target.closest('.tab')
  if(clickedTab){
    console.log("tab clicked");
  }
  
  if (clickedElement) {
    // Prevent default if it's a link or button
    e.preventDefault();
    
    const url = clickedElement.getAttribute('data-href');
    window.location.href = url;
  }
});

//carousel logic
const multipleItemCarousel = document.querySelector('#carouselExampleControls');
if(multipleItemCarousel){
  if(window.matchMedia("(min-width:576px)").matches){
  const carousel = new bootstrap.Carousel(multipleItemCarousel, {
      interval: false
  });

  var carouselWidth = $('.carousel-inner')[0].scrollWidth;
  var cardWidth = $('.carousel-item').width();

  var scrollPosition = 0;

  $('.carousel-control-next').on('click', function(e){
      e.preventDefault();
      e.stopPropagation();
      if(scrollPosition < (carouselWidth - (cardWidth * 3))){
      console.log("next");
      scrollPosition = scrollPosition + cardWidth;
      $('.carousel-inner').animate({scrollLeft: scrollPosition}, 600);
      }
  });

  $('.carousel-control-prev').on('click', function(e){
      e.preventDefault();
      e.stopPropagation();
      if(scrollPosition > 0){
        scrollPosition = scrollPosition - cardWidth;
      $('.carousel-inner').animate({scrollLeft: scrollPosition}, 600);
        console.log("prev");
      }
  });
  } else {
  $(multipleItemCarousel).addClass('slide');
}
}