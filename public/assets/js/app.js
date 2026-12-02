
// ============================================
// 1. Mobile Navigation
// ============================================

const menu = document.getElementById("menu");
const nav = document.getElementById("nav");
const navOverlay = document.querySelector(".nav-overlay");

function openMenu() {
    nav.classList.add("open");
    navOverlay.classList.add("active");

    menu.setAttribute("aria-expanded", "true");
}

function closeMenu() {
    nav.classList.remove("open");
    navOverlay.classList.remove("active");

    menu.setAttribute("aria-expanded", "false");
}

// باز و بسته کردن منو با دکمه همبرگری

if (menu && nav && navOverlay) {

    menu.setAttribute("aria-expanded", "false");

    menu.addEventListener("click", () => {
        const isOpen = nav.classList.contains("open");

        if (isOpen) {
            closeMenu();
        } else {
            openMenu();
        }
    });

    // بستن منو با کلیک روی Overlay

    navOverlay.addEventListener("click", closeMenu);

    // بستن منو با کلیک روی لینک‌ها

    nav.querySelectorAll("a").forEach((a) => {
        a.addEventListener("click", closeMenu);
    });

    // بستن منو با کلید Escape

    document.addEventListener("keydown", (e) => {
        if (e.key === "Escape" && nav.classList.contains("open")) {
            closeMenu();
        }
    });

}


// ============================================
// 2. Scroll Reveal Animation
// ============================================

const io = new IntersectionObserver(
    (items) => {
        items.forEach((item) => {
            if (item.isIntersecting) {
                item.target.classList.add("visible");
                io.unobserve(item.target);
            }
        });
    },
    {
        threshold: 0.12
    }
);

document.querySelectorAll(".reveal").forEach((el) => {
    io.observe(el);
});

//////////////////////////////////////////////////////////////////////////////


// اسلایدر هدر

let images = [
    'assets/image/zagro-hub.jpg',
    'assets/image/zagro-wide.jpg',
    'assets/image/zagro-coworking.jpg'
];

let header = document.querySelector('.hero');
let slideIndex = 0;
// let boxTitle = document.querySelector('.box_title')
// let boxText = document.querySelector('.box_text')
// let counter = document.querySelector('.counter')


function showSlides() {
    header.style.backgroundImage = `url("${images[slideIndex]}")`;

    // boxText.classList.remove('animate');
    // void boxText.offsetWidth;
    // boxText.classList.add('animate');

    // boxTitle.classList.remove('animate');
    // void boxTitle.offsetWidth;
    // boxTitle.classList.add('animate');

    // counter.textContent = slideIndex + 1 +' / 5';
}

function plusSlides(n) {
    slideIndex = slideIndex + n;

    if (slideIndex >= images.length) {
        slideIndex = 0;
    }

    if (slideIndex < 0) {
        slideIndex = images.length - 1;
    }

    showSlides();
}

showSlides();

// اسلایدر هدر

// اسلایدر قسمت مقصد دیدار

const chipsBtnOne = document.querySelector('.chips-btn-one')
const chipsBtnTwo = document.querySelector('.chips-btn-two')
const chipsBtnThree = document.querySelector('.chips-btn-three')
const chipsBtnFour = document.querySelector('.chips-btn-four')
const chipsBtnFive = document.querySelector('.chips-btn-five')


const imageOne = document.querySelector('.image-one')
const imageTwo = document.querySelector('.image-two')
const imageThree = document.querySelector('.image-three')
const imageFour = document.querySelector('.image-four')
const imageFive = document.querySelector('.image-five')


function showImage(selectedImage, allImages) {
    allImages.forEach(function(image) {
        image.classList.remove('show')
        image.classList.add('hidden')
    })

    selectedImage.classList.remove('hidden')
    selectedImage.classList.add('show')
}

const allImages = [
    imageOne,
    imageTwo,
    imageThree,
    imageFour,
    imageFive
]

chipsBtnOne.addEventListener('click', function() {
    showImage(imageOne, allImages)
})

chipsBtnTwo.addEventListener('click', function() {
    showImage(imageTwo, allImages)
})

chipsBtnThree.addEventListener('click', function() {
    showImage(imageThree, allImages)
})

chipsBtnFour.addEventListener('click', function() {
    showImage(imageFour, allImages)
})

chipsBtnFive.addEventListener('click', function() {
    showImage(imageFive, allImages)
})
