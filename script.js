const sliders = document.querySelectorAll(".slider");

sliders.forEach((slider, index) => {
    const images = slider.querySelectorAll("div");
    images[0].classList.add("active");
    slider.dataset.current = 0;
});

function changeSlide(sliderIndex, direction) {
    const slider = document.getElementById("slider-" + sliderIndex);
    const images = slider.querySelectorAll("div");
    let current = parseInt(slider.dataset.current);

    images[current].classList.remove("active");
    current = (current + direction + images.length) % images.length;
    images[current].classList.add("active");
    slider.dataset.current = current;
}
