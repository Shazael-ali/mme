<script setup lang="ts">
    const dots = document.querySelectorAll('.serv-dots');
    const window = document.querySelector('.window-serv');
    let currentIndex = 0;
    const images = [
        '{{ "images/1.jpg" | alias }}',
        '{{ "images/2.jpg" | alias }}',
        '{{ "images/3.jpg" | alias }}'
    ];
    let intervalId;

    function changeBackground(index) {
        window.style.backgroundImage = `url(${images[index]})`;
        dots.forEach(dot => dot.classList.remove('active'));
        dots[index].classList.add('active');
    }

    function nextSlide() {
        currentIndex = (currentIndex + 1) % images.length;
        changeBackground(currentIndex);
    }

    dots.forEach((dot, index) => {
        dot.addEventListener('click', function() {
            currentIndex = index;
            changeBackground(currentIndex);
            clearInterval(intervalId);
            animationPaused = true;

            setTimeout(function() {
                animationPaused = false;
                startInterval();
            }, pauseTime);
        });
    });
    changeBackground(0)
</script>