

<footer class="main-footer">

    <!-- Wave -->
    <div class="footer-wave"></div>

    <div class="footer-container">

        <!-- Column 1 -->
        <div class="footer-brand">
            <div class="brand-row">
                <img src="{{url('User/image/logo.PNG')}}" alt="Brahmbhatt Consultancy">
                <div>
                    <h3>BRAHMBHATT</h3>
                    <p>CONSULTANCY</p>
                </div>
            </div>

            <p class="brand-text">
              Expert in Architecture, Structure Interior Design Construction  Land Survey , Consultancy Project Management, Construction & Vastu Consultancy Building your dreams With Trust And Precision.

            </p>

            <div class="social-links">
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-whatsapp"></i></a>
                <a href="#"><i class="fab fa-linkedin-in"></i></a>
            </div>
        </div>

        <!-- Column 2 -->
        <div class="footer-links">
            <h4>Quick Links <span></span></h4>
            <ul>
                <li><a href="{{route('User.home')}}">Home</a></li>
                <li><a href="{{route('User.About')}}">About Us</a></li>
                <li><a href="{{route('User.Gallery')}}">Gallery</a></li>
                <li><a href="{{route('User.Career')}}">Career</a></li>
                <li><a href="{{route('User.Contact')}}">Contact Us</a></li>
            </ul>
        </div>

        <!-- Column 3 -->
        <div class="footer-links">
            <h4>Our Services <span></span></h4>
            <ul>
                <li><a href="{{route('User.Servay')}}">Land Survey & Plotting</a></li>
                <li><a href="{{route('User.HomeLoan')}}">Home Loan & Finance</a></li>
                <li><a href="{{route('User.Architecture')}}">Architecture & 3D Design</a></li>
                <li><a href="{{route('User.PMC')}}">Project Management (PMC)</a></li>
                <li><a href="{{route('User.FalseCeiling')}}">False Ceiling & Wallpaper</a></li>
                <li><a href="{{route('User.Kitchen')}}">Modular Kitchen & Materials</a></li>
            </ul>
        </div>

        <!-- Column 4 -->
        <div class="footer-contact">
            <h4>Contact Info <span></span></h4>

            <div class="contact-row">
                <i class="fas fa-map-marker-alt"></i>
                <span>Jaipur, Rajasthan, India</span>
            </div>

            <div class="contact-row">
                <i class="fas fa-phone"></i>
                <a href="tel:+919376363264">+91 93763 63264</a>
            </div>

            <div class="contact-row">
                <i class="fas fa-envelope"></i>
                <a href="mailto:info@brahmbhattconsultancy.com">
                    info@brahmbhattconsultancy.com
                </a>
            </div>

<form id="newsletterForm" class="newsletter">
    @csrf
    <input type="email" name="email" placeholder="Your email" required>
    <button type="submit">Subscribe</button>
</form>
        </div>

    </div>

<div class="developer-credit">
    <img src="{{url('User/image/krishan.jpg')}}" alt="Developer Krishan" id="devImage">

    <a href="https://wa.me/919950123317" 
       target="_blank" 
       class="dev-name">
        Developed by <strong>Krishan Yadav</strong>
    </a>
</div>



</footer>


<script>
document.getElementById('newsletterForm').addEventListener('submit', function(e) {
    e.preventDefault(); // ❌ page refresh rok diya

    let form = this;
    let formData = new FormData(form);

    fetch("{{ route('User.UserEmail') }}", {
        method: "POST",
        headers: {
            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if(data.status === 'success'){
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: data.message,
                showConfirmButton: false,
                timer: 3000
            });

            form.reset(); // form clear
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: data.message
            });
        }
    })
    .catch(error => {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Something went wrong!'
        });
    });
});
</script>
<script>
    document.addEventListener('DOMContentLoaded', () => {

    /* ===========================
       SLIDER (SAFE)
    =========================== */
    const slider = document.querySelector('.modern-slider');
    const slides = document.querySelector('.slides');
    const prevBtn = document.querySelector('.nav.prev');
    const nextBtn = document.querySelector('.nav.next');
    const dots = document.querySelectorAll('.dot');

    if (slider && slides && dots.length) {
        let current = 0;
        const total = dots.length;
        let autoPlay;

        const updateSlider = (instant = false) => {
            slides.style.transition = instant ? 'none' : 'transform 0.7s ease';
            slides.style.transform = `translateX(-${current * 100}%)`;

            dots.forEach((dot, i) =>
                dot.classList.toggle('active', i === current)
            );

            if (instant) {
                setTimeout(() => {
                    slides.style.transition = 'transform 0.7s ease';
                }, 50);
            }
        };

        const nextSlide = () => {
            current = (current + 1) % total;
            updateSlider(current === 0);
        };

        const prevSlide = () => {
            current = (current - 1 + total) % total;
            updateSlider();
        };

        const startAutoPlay = () => {
            autoPlay = setInterval(nextSlide, 3000);
        };

        const stopAutoPlay = () => clearInterval(autoPlay);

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

        slider.addEventListener('mouseenter', stopAutoPlay);
        slider.addEventListener('mouseleave', startAutoPlay);

        updateSlider();
        startAutoPlay();
    }

    /* ===========================
       MOBILE SIDEBAR (LARAVEL SAFE)
    =========================== */
    const menu = document.querySelector('.menu');
    const nav = document.querySelector('.right-nev ul');

    if (menu && nav) {

        // Button
        const btn = document.createElement('div');
        btn.className = 'mobile-menu-btn';
        btn.innerHTML = '<i class="fa-solid fa-bars"></i>';
        menu.appendChild(btn);

        // Sidebar
        const sidebar = document.createElement('div');
        sidebar.className = 'mobile-sidebar';
        sidebar.appendChild(nav.cloneNode(true));
        document.body.appendChild(sidebar);

        // Overlay
        const overlay = document.createElement('div');
        overlay.className = 'mobile-overlay';
        document.body.appendChild(overlay);

        // Open
        btn.addEventListener('click', () => {
            sidebar.classList.add('active');
            overlay.classList.add('active');
            document.body.style.overflow = 'hidden';
        });

        // Close
        overlay.addEventListener('click', () => {
            sidebar.classList.remove('active');
            overlay.classList.remove('active');
            document.body.style.overflow = '';
        });

        // Dropdown
        sidebar.addEventListener('click', e => {
            const trigger = e.target.closest('.has-dropdown > span');
            if (!trigger) return;
            e.preventDefault();
            trigger.parentElement.classList.toggle('active');
        });
    }

    /* ===========================
       IMAGE PREVIEW (CARDS)
    =========================== */
    const preview = document.querySelector('.img-preview');
    const previewImg = preview?.querySelector('img');
    const closePreview = document.querySelector('.close-preview');

    document.querySelectorAll('.expertise-card img').forEach(img => {
        img.addEventListener('click', () => {
            if (!preview || !previewImg) return;
            previewImg.src = img.src;
            preview.classList.add('active');
            document.body.style.overflow = 'hidden';
        });
    });

    closePreview?.addEventListener('click', () => {
        preview?.classList.remove('active');
        document.body.style.overflow = '';
    });

    preview?.addEventListener('click', e => {
        if (e.target === preview) {
            preview.classList.remove('active');
            document.body.style.overflow = '';
        }
    });

    /* ===========================
       PROJECT IMAGE PREVIEW
    =========================== */
    const projectPreview = document.querySelector('.project-preview');

    document.querySelectorAll('.project-card img').forEach(img => {
        img.addEventListener('click', () => {
            if (!projectPreview) return;
            projectPreview.querySelector('img').src = img.src;
            projectPreview.classList.add('active');
            document.body.style.overflow = 'hidden';
        });
    });

    projectPreview?.querySelector('.close-preview')?.addEventListener('click', () => {
        projectPreview.classList.remove('active');
        document.body.style.overflow = '';
    });

    projectPreview?.addEventListener('click', e => {
        if (e.target === projectPreview) {
            projectPreview.classList.remove('active');
            document.body.style.overflow = '';
        }
    });

    /* ===========================
       DEVELOPER IMAGE TOGGLE
    =========================== */
    const devImage = document.getElementById('devImage');
    devImage?.addEventListener('click', () => {
        devImage.classList.toggle('active');
    });

});

</script>


<link rel="stylesheet" href="{{url('User/js/app.js')}}">
<script>
document.getElementById("iconClick").onclick = function(e){
    e.preventDefault();

    var box = document.getElementById("menuBox");

    if(box.style.display === "block"){
        box.style.display = "none";
    } else {
        box.style.display = "block";
    }
};
</script>

</body>
</html>