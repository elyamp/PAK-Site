//Header
let lastScrollTop = 0;
const header = document.querySelector('header');

window.addEventListener('scroll', function() {
    let scrollTop = window.pageYOffset || document.documentElement.scrollTop;

    if (scrollTop > lastScrollTop && scrollTop > 100) {
        // Scrolling down
        header.classList.add('hide');
        header.classList.remove('show', 'shrink');
    } else {
        // Scrolling up
        header.classList.add('show', 'shrink');
        header.classList.remove('hide');
    }

    lastScrollTop = scrollTop <= 0 ? 0 : scrollTop;
});


//Footer
      let lastScrollTopFooter = 0;
const footer = document.querySelector('.site-footer');

window.addEventListener('scroll', function() {
    let scrollTop = window.pageYOffset || document.documentElement.scrollTop;

    if (scrollTop < lastScrollTopFooter) {
        // Scrolling UP → hide footer
        footer.classList.add('hide');
        footer.classList.remove('show');
    } else {
        // Scrolling DOWN → show footer
        footer.classList.add('show');
        footer.classList.remove('hide');
    }

    lastScrollTopFooter = scrollTop <= 0 ? 0 : scrollTop;
});