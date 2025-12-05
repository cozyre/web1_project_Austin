$(document).ready(function() {
    // Function to create stars
    function createStars(container, numberOfStars) {
        const starsContainer = $('<div class="stars"></div>');
        const sizes = ['small', 'medium', 'large'];
        
        for (let i = 0; i < numberOfStars; i++) {
            const star = $('<div class="star"></div>');
            
            // Random position
            const top = Math.random() * 100;
            const left = Math.random() * 100;
            
            // Random size
            const size = sizes[Math.floor(Math.random() * sizes.length)];
            
            // Random animation duration and delay
            const duration = 2 + Math.random() * 3; // 2-5 seconds
            const delay = Math.random() * 3; // 0-3 seconds delay
            
            star.addClass(size)
                .css({
                    top: top + '%',
                    left: left + '%',
                    animationDuration: duration + 's',
                    animationDelay: delay + 's'
                });
            
            starsContainer.append(star);
        }
        
        container.prepend(starsContainer);
    }
    
    const heroSection = $('.space-grad');
    if (heroSection.length) {
        heroSection.addClass('starry-section');
        heroSection.css('position', 'relative'); // Ensure positioning
        createStars(heroSection, 50); // Create 50 stars
    }
});

$(document).ready(function() {
    var mainHeight = $('main').outerHeight();
    
    $('main').wrap('<div style="min-height: ' + mainHeight + 'px"></div>');
    
    $('main').css({
        'opacity': '0',
        'transform': 'translateY(30px)'
    });
    
    setTimeout(function() {
        $('main').css({
            'opacity': '1',
            'transform': 'translateY(0)'
        });
    }, 40);
});