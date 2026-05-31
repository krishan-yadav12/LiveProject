@extends('User.UserLayout.main')
@section('title')
    home
@endsection

@section('main-container')

<style>
*{
    margin: 0px;
    padding: 0px;
    outline: none;
    font-family: 'Poppins', sans-serif;
    box-sizing: border-box;
}
a{
    color: inherit;
    text-decoration: inherit;
}

/* ===== MAIN BG ===== */
.about-main-deshbord{
    width:100%;
    min-height: 780px;
    border: solid rgb(244, 235, 235) 1px;
    background: url('{{ asset("User/img/x1.jpg") }}');
    background-size: cover;
    background-attachment: fixed;
    background-position: center;
}

/* ===== NEW PREMIUM TOP SECTION ===== */
.overly-2{
    width:100%;
    min-height: 350px;
    display: flex;
    justify-content: center;
    align-items: center;
    background: linear-gradient(135deg, rgba(4,9,30,0.9),#30be98);
    padding: 40px 15px;
}

.overly-cont{
    width:100%;
    max-width: 75%;
    padding: 30px 40px;
    text-align: center;
    color: #fff;

    background: rgba(255,255,255,0.05);
    backdrop-filter: blur(12px);
    border-radius: 15px;
    border: 1px solid rgba(255,255,255,0.15);

    box-shadow: 0 10px 40px rgba(0,0,0,0.5);
    transition: 0.4s;
}

.overly-cont:hover{
    transform: translateY(-6px) scale(1.01);
}

/* heading */
.overly-cont h1{
    font-size: 26px;
    font-weight: 700;
    color: #00e5ff;
    margin-bottom: 5px;
    letter-spacing: 1px;
}

/* sub heading */
.overly-cont h3{
    font-size: 14px;
    font-weight: 500;
    color: #ddd;
    margin-bottom: 15px;
}

/* paragraph */
.overly-cont p{
    font-size: 13px;
    line-height: 22px;
    color: #eee;
    margin-bottom: 10px;
}

/* bottom line */
.overly-cont::after{
    content: "";
    display: block;
    width: 80px;
    height: 3px;
    background: #00e5ff;
    margin: 15px auto 0;
    border-radius: 10px;
}

/* ===== REST SAME ===== */
.white-deshbord{
    width:100%;
    background-color:#f9f9ff;
    padding: 50px 15px;
}

.white-d-row{
    width:100%;
    max-width:1140px;
    height: auto;
    margin: auto;
    margin-top: 20px;
    display: flex;
    flex-wrap: wrap;
    gap: 40px;
    align-items: flex-start;
    justify-content: center;
}

.left-img-row{
    width:100%;
    max-width:550px;
    height: 430px;
    overflow: hidden;
    border-radius: 10px;
    flex-shrink: 0;
}

/* IMAGE FIX */
.left-img-row img{
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
    display: block;
    transition: 0.4s;
}

.left-img-row img:hover{
    transform: scale(1.05);
}

/* Right Side Content - Same positions converted to normal flow */
.right-side-content {
    width:100%;
    max-width:550px;
    position: relative;
}

.mid-right-cont1{
    font-size: 16px;
    font-weight: 600;
    color: #000;
    margin-bottom: 15px;
}

.midd-contt2{
    font-size: 22px;
    font-weight: 700;
    color: #222222;
    margin-bottom: 20px;
    line-height: 1.3;
}

.midd-contt3{
    font-size: 13px;
    color: #777777;
    line-height: 22px;
    margin-bottom: 25px;
}

.midd-contt5{
    font-size: 13px;
    color: #777777;
    line-height: 22px;
    margin-bottom: 30px;
}

.midd-contt6{
    font-size: 17px;
    font-weight: 600;
    color: #000;
    margin-bottom: 10px;
}

.midd-contt7{
    font-size: 13px;
    color: #777777;
    line-height: 22px;
    margin-bottom: 30px;
}

.midd-contt8{
    width: 120px;
    height: 35px;
    font-size: 14px;
    font-weight: 600;
    color:#ffffff;
    text-align: center;
    background-color: #418C78;
    line-height: 35px;
    border-radius: 5px;
    display: inline-block;
    transition: 0.3s;
}

.midd-contt8:hover {
    background-color: #35695e;
    transform: translateY(-2px);
}

/* ============= RESPONSIVE ============= */
@media (max-width: 1200px) {
    .white-d-row {
        gap: 30px;
    }
}

@media (max-width: 992px) {
    .left-img-row {
        height: 400px;
    }
}

@media (max-width: 768px) {
    .about-main-deshbord {
        background-attachment: scroll;
        min-height: auto;
    }
    
    .overly-2 {
        min-height: 300px;
        padding: 30px 15px;
    }
    
    .overly-cont {
        max-width: 100%;
        padding: 25px 20px;
    }
    
    .left-img-row {
        height: 350px;
    }
    
    .white-deshbord {
        padding: 40px 15px;
    }
}

@media (max-width: 480px) {
    .left-img-row {
        height: 300px;
    }
    
    .overly-cont h1 {
        font-size: 22px;
    }
    
    .overly-cont h3 {
        font-size: 13px;
    }
}


/* clinets  */


   
        /* SECTION */
        .zxqv-clients-wrap-91x {
            padding: 70px 40px;
        }

        .zxqv-clients-head-91x {
            text-align: center;
            font-size: 38px;
            margin-bottom: 50px;
            font-weight: 700;
            color: #222;
        }

        /* CONTAINER */
        .zxqv-clients-list-91x {
            max-width: 1000px;
            margin: auto;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        /* CARD */
        .zxqv-client-box-91x {
            display: flex;
            align-items: center;
            background: #fff;
            border-radius: 12px;
            padding: 12px 16px;
            gap: 14px;
            transition: 0.4s;
            position: relative;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.07);
            min-height: 85px;
        }

        .zxqv-client-box-91x.hidden-client {
            display: none;
        }

        .zxqv-client-box-91x::before {
            content: "";
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 5px;
            background: #28a745;
            transition: 0.4s;
        }

        .zxqv-client-box-91x:hover {
            transform: translateX(8px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.12);
        }

        .zxqv-client-box-91x:hover::before {
            width: 8px;
            background: linear-gradient(#28a745, #34d399);
        }

        /* IMAGE */
        .zxqv-client-img-91x {
            width: 58px;
            height: 58px;
            border-radius: 50%;
            overflow: hidden;
            flex-shrink: 0;
            border: 3px solid #28a745;
            cursor: pointer;
            transition: transform 0.3s;
        }

        .zxqv-client-img-91x:hover {
            transform: scale(1.1);
        }

        .zxqv-client-img-91x img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* CONTENT */
        .zxqv-client-content-91x {
            flex: 1;
        }

        .zxqv-client-content-91x h3 {
            margin: 0 0 3px 0;
            font-size: 15.5px;
            color: #111;
            font-weight: 700;
            line-height: 1.2;
        }

        .zxqv-client-content-91x h4 {
            margin: 0 0 5px 0;
            font-size: 8.5px;
            color: #28a745;
            font-weight: 600;
            text-decoration:underline;
        }

        .zxqv-client-content-91x p {
            font-size: 11px;
            color: #555;
            line-height: 1.4;
            margin: 0;
        }

        /* TAG */
        .zxqv-tag-91x {
            position: absolute;
            right: 14px;
            top: 12px;
            font-size: 9px;
            background: #111;
            color: #fff;
            padding: 2px 8px;
            border-radius: 20px;
        }

        /* VIEW MORE BUTTON - Right Side + Text Align End */
        .zxqv-view-more-91x {
            display: block;
            margin: 20px 0 10px auto;     /* Right side pe lane ke liye */
            padding: 10px 28px;
            background: #28a745;
            color: white;
            border: none;
            border-radius: 30px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-align: right;            /* Text right align */
            width: fit-content;           /* Button sirf text ke hisab se width le */
        }

        .zxqv-view-more-91x:hover {
            background: #34d399;
            transform: translateY(-2px);
        }

        /* Lightbox */
        .zxqv-lightbox-91x {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.85);
            z-index: 9999;
            align-items: center;
            justify-content: center;
        }

        .zxqv-lightbox-content-91x {
            max-width: 90%;
            max-height: 90%;
            position: relative;
        }

        .zxqv-lightbox-content-91x img {
            max-width: 100%;
            max-height: 90vh;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.6);
        }

        .zxqv-lightbox-close-91x {
            position: absolute;
            top: -15px;
            right: -15px;
            background: #fff;
            color: #222;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            cursor: pointer;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }

        /* RESPONSIVE */
        @media (max-width: 600px) {
            .zxqv-client-box-91x {
                flex-direction: column;
                align-items: flex-start;
                padding: 12px;
                min-height: auto;
            }
            .zxqv-client-img-91x {
                width: 55px;
                height: 55px;
            }
            .zxqv-clients-wrap-91x {
                padding: 50px 20px;
            }
            .zxqv-view-more-91x {
                margin: 20px auto 10px auto;   /* Mobile pe center */
            }
        }
    




/* surficate css  */


/* HEADER */
.verify-header {
    text-align: center;
    padding: 40px 20px 20px;
}

.verify-badge {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: #eafaf1;
    color: #28a745;
    padding: 10px 20px;
    border-radius: 30px;
    font-weight: 600;
    font-size: 18px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
}

.verify-badge i {
    background: #28a745;
    color: #fff;
    border-radius: 50%;
    width: 25px;
    height: 25px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
}

.page-title {
    text-align: center;
    font-size: 34px;
    margin-top: 15px;
    font-weight: 700;
    color: #222;
}

/* CERTIFICATE CONTAINER */
.certificates-container {
    width: 100%;
    background: #f8f9fa;
    padding: 30px 20px;
    box-sizing: border-box;
}

/* CONTAINER TITLE */
.container-title {
    font-size: 28px;
    font-weight: 700;
    color: #222;
    margin-bottom: 8px;
    text-align: center;
}

.subtitle {
    font-size: 15px;
    color: #555;
    text-align: center;
    margin-bottom: 30px;
    font-weight: 400;
    line-height: 1.4;
    max-width: 700px;
    margin-left: auto;
    margin-right: auto;
}

/* ROWS */
.cert-row {
    display: flex;
    gap: 12px; /* gap kam kiya */
    overflow-x: hidden; /* scroll hata diya */
    padding-bottom: 15px;
    margin-bottom: 25px;
    justify-content: center; /* center align */
}

.cert-row:last-child {
    margin-bottom: 0;
}

/* CERTIFICATE CARD */
.certificate-card {
    background: #fff;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
    flex-shrink: 0;
    position: relative;
    cursor: pointer;
}

.certificate-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 25px rgba(0,0,0,0.15);
}

/* IMAGE CONTAINER */
.image-container {
    position: relative;
    width: 100%;
    background: #f8f9fa;
}

/* ✅ TOP ROW - smaller */
.top-row .image-container {
    height: 150px;
}

.top-row .certificate-card {
    width: 18%; /* 5 images fit */
}

/* ✅ BOTTOM ROW - smaller */
.bottom-row .image-container {
    height: 130px;
}

.bottom-row .certificate-card {
    width: 18%; /* 5 images fit */
}

/* IMAGE */
.certificate-card img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    padding: 10px;
    box-sizing: border-box;
}

/* OVERLAY TEXT */
.overlay-text {
    position: absolute;
    top: 10px;
    left: 10px;
    background: rgba(0, 0, 0, 0.78);
    color: white;
    font-size: 10px;
    font-weight: 500;
    padding: 2px 7px;
    border-radius: 6px;
    z-index: 2;
    white-space: nowrap;
}

/* RESPONSIVE */
@media (max-width: 768px) {
    .cert-row {
        overflow-x: auto; /* mobile pe scroll wapas */
        justify-content: flex-start;
    }

    .top-row .certificate-card,
    .bottom-row .certificate-card {
        min-width: 180px;
    }

    .top-row .image-container {
        height: 140px;
    }

    .bottom-row .image-container {
        height: 120px;
    }
}
/* POPUP BACKGROUND */
.img-popup {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.85);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 9999;
}

/* POPUP IMAGE */
.img-popup img {
    width: 90%;
    height: 450px;
    object-fit: contain;
    background: #fff;
    border-radius: 12px;
    padding: 10px;
    animation: zoomIn 0.3s ease;
}

/* CLOSE BUTTON */
.close-btn {
    position: absolute;
    top: 30px;
    right: 40px;
    font-size: 40px;
    color: #fff;
    cursor: pointer;
}

/* ANIMATION */
@keyframes zoomIn {
    from {
        transform: scale(0.7);
        opacity: 0;
    }
    to {
        transform: scale(1);
        opacity: 1;
    }
}
</style>

<div class="about-main-deshbord">

    <!-- TOP PREMIUM SECTION - Same to Same -->
    <div class="overly-2">
        <div class="overly-cont">
            <h1>BRAHMBHATT CONSULTANCY &#174 <br> ARCHITECT AND ENGINEER'S</h1>
            <h3>Building Dreams With Precision & Quality</h3>

            <p>
                Bharmbhutt Conctrensi is a trusted and experienced architecture and construction company with over 15 years of excellence in the industry. We specialize in delivering high-quality architectural designs, modern construction solutions, and innovative project execution that meets client expectations.
            </p>

            <p>
                Our team focuses on creativity, durability, and precision in every project we handle. From residential buildings to commercial spaces, we ensure professional planning and timely delivery with strong structural integrity and modern design standards.
            </p>
        </div>
    </div>

    <br><br>

    <!-- REST SAME - Fully Responsive -->
    <div class="white-deshbord">
      <div class="white-d-row">

        <!-- Left Image - Same -->
        <div class="left-img-row">
          <img src="{{ asset('User/image/41.DNG') }}" alt="">
        </div>

        <!-- Right Content - Same to Same (without negative margins) -->
        <div class="right-side-content">
            <div class="mid-right-cont1">About Me</div>
            
            <div class="midd-contt2"></div>
            
            <div class="midd-contt3">
              Pareek Academy & IT Solutions, located in Jhotwara, Jaipur, has been a leader in skill
              development since many years.
               Pareek Academy & IT Solutions, located in Jhotwara, Jaipur, has been a leader in skill
              development since many years
               Pareek Academy & IT Solutions, located in Jhotwara, Jaipur, has been a leader in skill
              development since many years
            </div>
            
            <div class="midd-contt5">
              Pareek Academy & IT Solutions provides practical training and career-focused programs.
              Brahmbhatt Consultancy is a trusted name in architecture, construction planning, estimation, and project management. We turn your visions into strong, beautiful, and long-lasting structures.
            </div>

            <!-- <div class="midd-contt6">Experience</div> -->

            <div class="midd-contt7">
              With experienced instructors and excellent facilities, it is the best place to learn and grow.With experienced instructors and excellent facilities, it is the best place to learn and grow.With experienced instructors and excellent facilities, it is the best place to learn and grow.
            </div>

            <div class="midd-contt8"><a href="">Read More</a></div>
        </div>

      </div>
    </div>
</div>

<!-- serficate  -->
<div class="verify-header">
    <div class="verify-badge">
        <i>✔</i>
        Government Verified
    </div>
</div>

<!-- CERTIFICATES -->
<div class="certificates-container">
    <div class="container-title">Our Certifications</div>
    <div class="subtitle">
        We maintain the highest standards of quality, safety and legal compliance in all our projects
    </div>

    <!-- TOP ROW -->
    <div class="cert-row top-row">

        <div class="certificate-card">
            <div class="image-container">
                <div class="overlay-text">Construction License</div>
                <img src="{{ asset('User/image/kd1.webp') }}">
            </div>
        </div>

        <div class="certificate-card">
            <div class="image-container">
                <div class="overlay-text">ISO 9001:2015</div>
                <img src="{{ asset('User/image/kd2.webp') }}">
            </div>
        </div>

        <div class="certificate-card">
            <div class="image-container">
                <div class="overlay-text">Govt Registration</div>
                <img src="{{ asset('User/image/kd3.png') }}">
            </div>
        </div>

        <div class="certificate-card">
            <div class="image-container">
                <div class="overlay-text">Safety Certificate</div>
                <img src="{{ asset('User/image/kd4.jpg') }}">
            </div>
        </div>

        <div class="certificate-card">
            <div class="image-container">
                <div class="overlay-text">Quality Assurance</div>
                <img src="{{ asset('User/image/kd5.jpg') }}">
            </div>
        </div>

    </div>

    <!-- BOTTOM ROW -->
    <div class="cert-row bottom-row">

        <div class="certificate-card">
            <div class="image-container">
                <div class="overlay-text">Fire Safety</div>
                <img src="{{ asset('User/image/kd6.jpg') }}">
            </div>
        </div>

        <div class="certificate-card">
            <div class="image-container">
                <div class="overlay-text">Environmental Cert</div>
                <img src="{{ asset('User/image/kd7.jpeg') }}">
            </div>
        </div>

        <div class="certificate-card">
            <div class="image-container">
                <div class="overlay-text">Labour License</div>
                <img src="{{ asset('User/image/kd8.webp') }}">
            </div>
        </div>

        <div class="certificate-card">
            <div class="image-container">
                <div class="overlay-text">RERA Registration</div>
                <img src="{{ asset('User/image/kd9.jpg') }}">
            </div>
        </div>

        <div class="certificate-card">
            <div class="image-container">
                <div class="overlay-text">Approval Cert</div>
                <img src="{{ asset('User/image/kd1.webp') }}">
            </div>
        </div>

    </div>
</div>
<!-- IMAGE POPUP -->
<div class="img-popup" id="imgPopup">
    <span class="close-btn" onclick="closePopup()">&times;</span>
    <img id="popupImg" src="">
</div>

<div class="zxqv-clients-wrap-91x">
    <h2 class="zxqv-clients-head-91x">Our Valued Clients</h2>

    <div class="zxqv-clients-list-91x" id="clientsList">

        @foreach($datas as $key => $data)

        <div class="zxqv-client-box-91x {{ $key >= 3 ? 'hidden-client' : '' }}">
            
            <!-- Project Name -->
            <span class="zxqv-tag-91x">{{ $data->project_name }}</span>

         <div class="zxqv-client-img-91x" 
     data-src="{{ asset('uploads/clients/'.$data->client_image) }}">
     
    <img src="{{ asset('uploads/clients/'.$data->client_image) }}" alt="">
</div>

            <!-- Content -->
            <div class="zxqv-client-content-91x">
                <h3>{{ $data->client_name }}</h3>
  <h4>
    <span style="color:#28a745; cursor:pointer;"
        onclick="openProjectImage('{{ asset('uploads/projects/'.$data->project_image) }}')">
        View Project Image
    </span>
</h4>
                <p>{{ $data->address }}</p>
            </div>

        </div>

        @endforeach

    </div>

    <!-- View More Button -->
    @if(count($datas) > 3)
        <button class="zxqv-view-more-91x" id="viewMoreBtn">View More</button>
    @endif
</div>

    
    <!-- Lightbox -->
    <div class="zxqv-lightbox-91x" id="lightbox">
        <div class="zxqv-lightbox-content-91x">
            <span class="zxqv-lightbox-close-91x" id="closeLightbox">×</span>
            <img id="lightboxImage" src="" alt="">
        </div>
    </div>



<script>
// Sab images select karo
const images = document.querySelectorAll(".certificate-card img");
const popup = document.getElementById("imgPopup");
const popupImg = document.getElementById("popupImg");

// Click event
images.forEach(img => {
    img.addEventListener("click", () => {
        popup.style.display = "flex";
        popupImg.src = img.src;
    });
});

// Close function
function closePopup() {
    popup.style.display = "none";
}

// Background click se bhi close
popup.addEventListener("click", (e) => {
    if (e.target !== popupImg) {
        popup.style.display = "none";
    }
});
</script>

<script>
function openProjectImage(imgSrc) {
    const lightbox = document.getElementById('lightbox');
    const lightboxImage = document.getElementById('lightboxImage');

    lightboxImage.src = imgSrc;
    lightbox.style.display = 'flex';
}
</script>
    <script>
        const hiddenClients = document.querySelectorAll('.hidden-client');
        const viewMoreBtn = document.getElementById('viewMoreBtn');
        const lightbox = document.getElementById('lightbox');
        const lightboxImage = document.getElementById('lightboxImage');
        const closeLightbox = document.getElementById('closeLightbox');

        // View More Button
        viewMoreBtn.addEventListener('click', () => {
            hiddenClients.forEach(client => {
                client.style.display = 'flex';
            });
            viewMoreBtn.style.display = 'none';
        });

        // Image Lightbox
        document.querySelectorAll('.zxqv-client-img-91x').forEach(imgContainer => {
            imgContainer.addEventListener('click', () => {
                const imgSrc = imgContainer.getAttribute('data-src');
                lightboxImage.src = imgSrc;
                lightbox.style.display = 'flex';
            });
        });

        closeLightbox.addEventListener('click', () => lightbox.style.display = 'none');
        lightbox.addEventListener('click', (e) => {
            if (e.target === lightbox) lightbox.style.display = 'none';
        });
    </script>
@endsection