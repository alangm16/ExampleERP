// Main JavaScript file for Libros Que Te Llegan
$(document).ready(function()
{
    initialize_components();
    
    $('a[href*="#"]:not([href="#"])').click(function()
    {
        if(location.pathname.replace(/^\//, '') == this.pathname.replace(/^\//, '') && location.hostname == this.hostname)
        {
            var target = $(this.hash);
            target = target.length ? target : $('[name=' + this.hash.slice(1) + ']');
            if(target.length)
            {
                $('html, body').animate({
                    scrollTop: target.offset().top - 80
                }, 1000);
                return false;
            }
        }
    });
    
    $('.mobile-menu-toggle').click(function()
    {
        $('.mobile-menu').toggleClass('active');
        $(this).toggleClass('active');
    });
    
    $(document).click(function(e)
    {
        if(!$(e.target).closest('.mobile-menu, .mobile-menu-toggle').length)
        {
            $('.mobile-menu').removeClass('active');
            $('.mobile-menu-toggle').removeClass('active');
        }
    });
});

function initialize_components()
{
    if('IntersectionObserver' in window)
    {
        var image_observer = new IntersectionObserver((entries, observer) =>
        {
            entries.forEach(entry =>
            {
                if(entry.isIntersecting)
                {
                    var img = entry.target;
                    img.src = img.dataset.src;
                    img.classList.remove('lazy');
                    image_observer.unobserve(img);
                }
            });
        });
        
        document.querySelectorAll('img[data-src]').forEach(img =>
        {
            image_observer.observe(img);
        });
    }
    
    $('[data-toggle="tooltip"]').tooltip();
    $('[data-toggle="popover"]').popover();
}

// Utility functions
function showLoading(element) {
    $(element).addClass('loading').prop('disabled', true);
}

function hideLoading(element) {
    $(element).removeClass('loading').prop('disabled', false);
}

function formatCurrency(amount) {
    return new Intl.NumberFormat('es-MX', {
        style: 'currency',
        currency: 'MXN'
    }).format(amount);
}

function formatDate(date) {
    return new Intl.DateTimeFormat('es-MX', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    }).format(new Date(date));
}
