@extends('User.UserLayout.main')
@section('title')
    About
@endsection
@section('main-container')

<!DOCTYPE html>
<html lang="hi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery - Krishan Projects</title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Manrope:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@400;500&display=swap');

        * { 
            margin:0; 
            padding:0; 
            box-sizing:border-box; 
        }

        body {
            font-family: 'Manrope', sans-serif;
            background: #ffffff;
            color: #0f172a;
            line-height: 1.6;
        }

        .container {
            max-width: 1600px;
            margin: 0 auto;
            padding: 0 5%;
        }

        /* ===== IMMERSIVE HERO ===== */
        .gallery-hero {
            height: 100vh;
            min-height: 580px;
            /* border:solid red 5px; */
            margin-top:0px;
            position: relative;
            display: flex;
            align-items: center;
            overflow: hidden;
        }

        .gallery-hero img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 2s cubic-bezier(0.23, 1, 0.32, 1);
        }

        .gallery-hero:hover img {
            transform: scale(1.08);
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 690px;
            padding-left: 8%;
        }

        .gallery-hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(3.5rem, 8.5vw, 7.5rem);
            font-weight: 900;
            line-height: 1.05;
            color: #ffffff;
            text-shadow: 0 10px 40px rgba(0,0,0,0.5);
            margin-bottom: 20px;
            letter-spacing: -2px;
        }

        .gallery-hero p {
            font-size: clamp(1.1rem, 2.5vw, 1.4rem);
            color: #f1f5f9;
            font-weight: 300;
            max-width: 460px;
        }

        .hero-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to right, rgba(15,23,42,0.65), rgba(15,23,42,0.25));
            z-index: 1;
        }

        /* ===== PREMIUM GALLERY SECTION ===== */
        .main-container {
            width: 100%;
            max-width: 1380px;
            margin: 40px auto;
            background: white;
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.1);
            border-radius: 12px;
            overflow: hidden;
        }

        .header {
            text-align: center;
            padding: 28px 20px 18px;
            border-bottom: 1px solid #f0f0f0;
        }

        .logo {
            font-family: 'Playfair Display', serif;
            font-size: 13.5px;
            color: #777;
            letter-spacing: 1.2px;
            text-transform: uppercase;
        }

        .header h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(1.8rem, 4vw, 28px);
            font-weight: 400;
            margin: 10px 0 20px;
            color: #222;
        }

        .gallery {
            padding: 25px 22px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 18px;
        }

        .gallery-item {
            position: relative;
            overflow: hidden;
            border-radius: 8px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            height: 260px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .gallery-item:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }

        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .gallery-item:hover img {
            transform: scale(1.08);
        }

        .text-overlay {
            position: absolute;
            top: 90%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: rgba(255, 255, 255, 0.96);
            padding: 10px 15px;
            text-align: center;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            z-index: 2;
            border-radius: 6px;
            max-width: 85%;
        }

        .text-overlay p {
            font-size: 8.5px;
            color: #1f1f1f;
            font-weight: 600;
            line-height: 1.4;
        }

        /* Last Row */
        .last-row {
            grid-column: 1 / -1;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 18px;
        }

        /* Lightbox */
        .lightbox {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.92);
            z-index: 1000;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .lightbox-content {
            max-width: 95%;
            max-height: 95vh;
            position: relative;
        }

        .lightbox img {
            max-width: 100%;
            max-height: 90vh;
            border-radius: 8px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.5);
        }

        .close-btn {
            position: absolute;
            top: -45px;
            right: 10px;
            color: white;
            font-size: 42px;
            cursor: pointer;
            font-weight: 300;
        }

        /* ===== TESTIMONIAL SECTION ===== */
        .testimonial-section {
            padding: 80px 5%;
            text-align: center;
        }

        .testimonial-title {
            font-size: clamp(24px, 5vw, 30px);
            font-weight: 600;
            margin-bottom: 5px;
        }

        .testimonial-subtitle {
            color: #777;
            margin-bottom: 35px;
            font-size: 14px;
        }

        .testimonial-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 25px;
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
        }

        .testimonial-card {
            position: relative;
            padding: 25px 20px;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255,255,255,0.4);
            box-shadow: 0 8px 25px rgba(0,0,0,0.06);
            transition: 0.4s ease;
        }

        .testimonial-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            height: 3px;
            width: 100%;
            border-radius: 16px 16px 0 0;
            background: linear-gradient(90deg, #6a85f1, #9c47ff);
        }

        .testimonial-card::after {
            content: "“";
            position: absolute;
            top: 10px;
            right: 15px;
            font-size: 40px;
            color: rgba(0,0,0,0.08);
        }

        .testimonial-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }

        .testimonial-text {
            font-size: 14px;
            color: #444;
            line-height: 1.6;
        }

        .line {
            width: 35px;
            height: 2px;
            margin: 18px auto 0;
            background: linear-gradient(to right, #6a85f1, #9c47ff);
            border-radius: 10px;
        }

        .testimonial-card:hover .line {
            width: 60px;
        }

        /* ===== ARCH GALLERY SECTION ===== */
        .arch-gallery {
            width: 100%;
            display: flex;
            overflow: hidden;
            height: auto;
            min-height: 500px;
            flex-direction: column;
        }

        @media (min-width: 993px) {
            .arch-gallery {
                flex-direction: row;
                height: 500px;
            }
        }

        .arch-card {
            position: relative;
            flex: 1;
            overflow: hidden;
            cursor: pointer;
            transition: 0.8s ease;
            min-height: 400px;
        }

        .arch-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: 1.2s ease;
        }

        .arch-card::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.55), rgba(0,0,0,0.05));
            transition: 0.6s ease;
        }

        .arch-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: -100%;
            width: 50%;
            height: 100%;
            background: linear-gradient(120deg, transparent, rgba(255,255,255,0.4), transparent);
            transform: skewX(-20deg);
        }

        .arch-card:hover::before {
            animation: shine 1.2s ease;
        }

        @keyframes shine {
            100% { left: 150%; }
        }

        .arch-content {
            position: absolute;
            bottom: 40px;
            left: 40px;
            z-index: 2;
            color: white;
            backdrop-filter: blur(6px);
            background: rgba(255,255,255,0.08);
            padding: 25px 30px;
            border-radius: 15px;
            border: 1px solid rgba(255,255,255,0.15);
            transform: translateY(40px);
            opacity: 0;
            transition: 0.6s ease;
        }

        .arch-content span {
            font-size: 12px;
            letter-spacing: 3px;
            color: #e4c56d;
        }

        .arch-content h2 {
            font-size: clamp(22px, 4vw, 30px);
            margin: 10px 0;
        }

        .arch-content p {
            font-size: 14px;
            opacity: 0.9;
            max-width: 300px;
            color:white;
        }

        .arch-content::after {
            content: "";
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0%;
            height: 3px;
            background: linear-gradient(to right, #e4c56d, #f9e9b8);
            transition: 0.6s ease;
        }

        .arch-card:hover {
            flex: 1.4;
        }

        .arch-card:hover img {
            transform: scale(1.1);
        }

        .arch-card:hover .arch-content {
            transform: translateY(0);
            opacity: 1;
        }

        .arch-card:hover .arch-content::after {
            width: 100%;
        }

        /* ================= RESPONSIVE IMPROVEMENTS ================= */
        @media (max-width: 1024px) {
            .gallery { gap: 16px; }
        }

        @media (max-width: 768px) {
            .gallery-hero {
                min-height: 520px;
            }
            .hero-content {
                padding-left: 5%;
            }
            .main-container {
                margin: 20px 10px;
                border-radius: 10px;
            }
            .gallery-item, .last-row .gallery-item {
                height: 220px;
            }
        }

        @media (max-width: 600px) {
            .gallery {
                grid-template-columns: 1fr;
            }
            .last-row {
                grid-template-columns: 1fr;
            }
            .testimonial-section {
                padding: 60px 5%;
            }
            .arch-card {
                min-height: 380px;
            }
            .arch-content {
                bottom: 25px;
                left: 25px;
                padding: 20px 25px;
            }
        }
    </style>
</head>
<body>

    <!-- Hero Section -->
    <section class="gallery-hero">
        <img src="{{url('User/image/f2.jpg')}}" alt="Krishan Projects - Luxury Architecture">
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <h1>GALLERY</h1>
            <p>Timeless designs. Modern vision. Jaipur's finest architecture.</p>
        </div>
    </section>

<!-- Gallery -->
<div class="main-container">
    <div class="header">
        <div class="logo">BY OUR STYLISH PROJECTS</div>
        <h1>From Our Gallery</h1>
    </div>

    <div class="gallery">

        @foreach($project as $data)
            <a href="{{ route('User.GalleryProject', $data->category_id) }}" class="gallery-item" style="display:block;">
                
                <img src="{{ asset($data->image) }}" alt="">

                @if(!empty($data->project_name))
                    <div class="text-overlay">
                        <p><strong>{{ $data->project_name }}</strong></p>
                    </div>
                @endif

            </a>
        @endforeach

    </div>
</div>

<!-- Lightbox -->
<div id="lightbox" class="lightbox" onclick="if(event.target === this) closeLightbox()">
    <div class="lightbox-content">
        <span class="close-btn" onclick="closeLightbox()">×</span>
        <img id="lightbox-image" src="" alt="">
    </div>
</div>
    <!-- Testimonials -->
    <section class="testimonial-section">
        <h2 class="testimonial-title">Testimonials</h2>
        <p class="testimonial-subtitle">What people say about our architecture</p>

        <div class="testimonial-container">
            <div class="testimonial-card">
                <p class="testimonial-text">
                    The design quality was outstanding. Every detail was 
                    perfectly crafted with modern architecture style.
                </p>
                <div class="line"></div>
            </div>

            <div class="testimonial-card">
                <p class="testimonial-text">
                    Truly professional work. The team delivered everything 
                    exactly as planned with great precision.
                </p>
                <div class="line"></div>
            </div>

            <div class="testimonial-card">
                <p class="testimonial-text">
                    Creative and innovative ideas. The structure design 
                    completely changed the look of our project.
                </p>
                <div class="line"></div>
            </div>
        </div>
    </section>

    <!-- Architecture Gallery -->
    <section class="arch-gallery">
        <div class="arch-card">
            <img src="{{url('User/image/2.PNG')}}" alt="Villa Project">
            <div class="arch-content">
                <span>RESIDENTIAL PROJECT</span>
                <h2>Grand Horizon Villa</h2>
                <p>Minimal luxury villa design combining modern glass structure with elegant natural textures.</p>
            </div>
        </div>

        <div class="arch-card">
            <img src="{{url('User/image/x9.jpeg')}}" alt="Commercial Tower">
            <div class="arch-content">
                <span>COMMERCIAL PROJECT</span>
                <h2>Elite Skyline Tower</h2>
                <p>Iconic commercial skyscraper designed with sustainable materials and futuristic geometry.</p>
            </div>
        </div>
    </section>

    <script>
        function openImage(src) {
            document.getElementById('lightbox-image').src = src;
            document.getElementById('lightbox').style.display = 'flex';
        }

        function closeLightbox() {
            document.getElementById('lightbox').style.display = 'none';
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === "Escape") {
                closeLightbox();
            }
        });
    </script>
</body>
</html>
@endsection