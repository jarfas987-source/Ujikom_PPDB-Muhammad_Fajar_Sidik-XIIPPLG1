document.addEventListener('DOMContentLoaded', function() {
    const h1 = document.querySelector('.banner-text h1');
    const h2 = document.querySelector('.banner-text h2');
    const h3 = document.querySelector('.banner-motto h3');
    const h4 = document.querySelector('.banner-motto h4');

    setTimeout(() => h1.classList.add('fade-in'), 500);
    setTimeout(() => h2.classList.add('fade-in'), 1000);
    setTimeout(() => h3.classList.add('fade-in'), 1500);
    setTimeout(() => h4.classList.add('fade-in'), 2000);
});