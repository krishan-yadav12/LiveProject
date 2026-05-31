

// main page js 

document.addEventListener('DOMContentLoaded', () => {

    /* =======================
       SLIDER SCRIPT
    ======================= */
    const slider = document.querySelector('.modern-slider');
    const slides = document.querySelector('.slides');
    const prevBtn = document.querySelector('.nav.prev');
    const nextBtn = document.querySelector('.nav.next');
    const dots = document.querySelectorAll('.dot');

    let current = 0;
    const total = dots.length;
    let autoPlay;

    function updateSlider(instant = false) {
        slides.style.transition = instant
            ? 'none'
            : 'transform 0.7s cubic-bezier(0.4, 0, 0.2, 1)';

        slides.style.transform = `translateX(-${current * 100}%)`;

        dots.forEach((dot, i) => {
            dot.classList.toggle('active', i === current);
        });

        if (instant) {
            setTimeout(() => {
                slides.style.transition =
                    'transform 0.7s cubic-bezier(0.4, 0, 0.2, 1)';
            }, 50);
        }
    }

    function nextSlide() {
        current = (current + 1) % total;
        updateSlider(current === 0);
    }

    function prevSlide() {
        current = (current - 1 + total) % total;
        updateSlider();
    }

    function startAutoPlay() {
        autoPlay = setInterval(nextSlide, 3000);
    }

    function stopAutoPlay() {
        clearInterval(autoPlay);
    }

    nextBtn?.addEventListener('click', () => {
        stopAutoPlay();
        nextSlide();
        startAutoPlay();
    });

    prevBtn?.addEventListener('click', () => {
        stopAutoPlay();
        prevSlide();
        startAutoPlay();
    });

    dots.forEach(dot => {
        dot.addEventListener('click', () => {
            stopAutoPlay();
            current = Number(dot.dataset.index);
            updateSlider();
            startAutoPlay();
        });
    });

    slider?.addEventListener('mouseenter', stopAutoPlay);
    slider?.addEventListener('mouseleave', startAutoPlay);

    updateSlider();
    startAutoPlay();

    /* =======================
       MOBILE SIDEBAR SCRIPT
    ======================= */
    const menu = document.querySelector('.menu');

    // ☰ Button
    const mobileBtn = document.createElement('div');
    mobileBtn.className = 'mobile-menu-btn';
    mobileBtn.innerHTML = '<i class="fa-solid fa-bars"></i>';
    menu.appendChild(mobileBtn);

    // Sidebar
    const mobileSidebar = document.createElement('div');
    mobileSidebar.className = 'mobile-sidebar';
    mobileSidebar.innerHTML =
        document.querySelector('.right-nev ul').outerHTML;
    document.body.appendChild(mobileSidebar);

    // Overlay
    const mobileOverlay = document.createElement('div');
    mobileOverlay.className = 'mobile-overlay';
    document.body.appendChild(mobileOverlay);

    // Open sidebar
    mobileBtn.addEventListener('click', () => {
        mobileSidebar.classList.add('active');
        mobileOverlay.classList.add('active');
        document.body.style.overflow = 'hidden';
    });

    // Close sidebar
    mobileOverlay.addEventListener('click', closeSidebar);

    function closeSidebar() {
        mobileSidebar.classList.remove('active');
        mobileOverlay.classList.remove('active');
        document.body.style.overflow = '';
    }

    /* =======================
       MOBILE DROPDOWN (CLICK)
    ======================= */
    mobileSidebar.addEventListener('click', (e) => {
        const trigger = e.target.closest('.has-dropdown > span');
        if (!trigger) return;

        e.preventDefault();
        const parentLi = trigger.parentElement;
        parentLi.classList.toggle('active');
    });

});

const menu=document.querySelector('.menu');
const btn=document.createElement('div');
btn.className='mobile-menu-btn';
btn.innerHTML='<i class="fa-solid fa-bars"></i>';
menu.appendChild(btn);

const sidebar=document.createElement('div');
sidebar.className='mobile-sidebar';
sidebar.innerHTML=document.querySelector('.right-nev ul').outerHTML;
document.body.appendChild(sidebar);

const overlay=document.createElement('div');
overlay.className='mobile-overlay';
document.body.appendChild(overlay);

btn.onclick=()=>{
    sidebar.classList.add('active');
    overlay.classList.add('active');
    document.body.style.overflow = 'hidden';
};

overlay.onclick=()=>{
    sidebar.classList.remove('active');
    overlay.classList.remove('active');
    document.body.style.overflow = '';
};

// Mobile dropdown toggle
document.addEventListener('click', function(e) {
    if (!sidebar.classList.contains('active')) return;
    
    const hasDropdown = e.target.closest('.has-dropdown > span');
    if (hasDropdown) {
        e.preventDefault();
        const parentLi = hasDropdown.parentElement;
        parentLi.classList.toggle('active');
    }
});

const sidebar=document.createElement('div');
sidebar.className='mobile-sidebar';
sidebar.innerHTML=document.querySelector('.right-nev ul').outerHTML;
document.body.appendChild(sidebar);



const btn = document.querySelector('.mobile-menu-btn');

const sidebar = document.createElement('div');
sidebar.className = 'mobile-sidebar';
sidebar.innerHTML = document.querySelector('.right-nev ul').outerHTML;
document.body.appendChild(sidebar);

const overlay = document.createElement('div');
overlay.className = 'mobile-overlay';
document.body.appendChild(overlay);

btn.onclick = () => {
    sidebar.classList.add('active');
    overlay.classList.add('active');
    document.body.style.overflow = 'hidden';
};

overlay.onclick = () => {
    sidebar.classList.remove('active');
    overlay.classList.remove('active');
    document.body.style.overflow = '';
};

// Mobile dropdown click
sidebar.addEventListener('click', e => {
    const trigger = e.target.closest('.has-dropdown > span');
    if(trigger){
        e.preventDefault();
        trigger.parentElement.classList.toggle('active');
    }
});
// Sidebar
const mobileSidebar = document.createElement('div');
mobileSidebar.className = 'mobile-sidebar';

// clone nav ul
const navClone = document.querySelector('.right-nev ul').cloneNode(true);
mobileSidebar.appendChild(navClone);

document.body.appendChild(mobileSidebar);



document.addEventListener("DOMContentLoaded", function () {

    const preview = document.querySelector('.img-preview');
    const previewImg = preview.querySelector('img');
    const closeBtn = document.querySelector('.close-preview');

    document.querySelectorAll('.expertise-card').forEach(card => {
        card.addEventListener('click', () => {
            const img = card.querySelector('img');
            previewImg.src = img.src;
            preview.classList.add('active');
            document.body.style.overflow = 'hidden';
        });
    });

    closeBtn.addEventListener('click', () => {
        preview.classList.remove('active');
        document.body.style.overflow = '';
    });

    preview.addEventListener('click', (e) => {
        if (e.target === preview) {
            preview.classList.remove('active');
            document.body.style.overflow = '';
        }
    });

});


document.querySelectorAll('.project-card img').forEach(img => {
    img.addEventListener('click', () => {
        const preview = document.querySelector('.project-preview');
        preview.querySelector('img').src = img.src;
        preview.classList.add('active');
        document.body.style.overflow = 'hidden';
    });
});

document.querySelector('.close-preview').addEventListener('click', () => {
    document.querySelector('.project-preview').classList.remove('active');
    document.body.style.overflow = '';
});

document.querySelector('.project-preview').addEventListener('click', e => {
    if(e.target.classList.contains('project-preview')){
        e.currentTarget.classList.remove('active');
        document.body.style.overflow = '';
    }
});


//  artcheer plan jss end 