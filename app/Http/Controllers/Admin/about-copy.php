@extends('User.UserLayout.main')

@section('title')
About
@endsection

@section('main-container')

<style>
/* ===== RESET ===== */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}
body{
    font-family: 'Poppins', sans-serif;
    background:#fff;
    color:#333;
}
img{
    max-width:100%;
    height:auto;
    display:block;
}
section{
    padding:60px 8%;
}

/* ===== HERO ===== */
.about-hero{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:40px;
}
.about-hero h1{
    font-size:42px;
    margin-bottom:15px;
}
.about-hero p{
    font-size:16px;
    line-height:1.7;
}

/* 👇 Laptop image control */
.about-hero img{
    max-width:420px;
    height:300px;
    object-fit:cover;
    border-radius:14px;
}

/* ===== WHY SECTION ===== */
.why-section{
    background:#f9f9f9;
    text-align:center;
}
.why-section h2{
    font-size:32px;
    margin-bottom:40px;
}
.why-grid{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:25px;
}
.why-box{
    background:#fff;
    padding:30px;
    border-radius:14px;
    box-shadow:0 8px 20px rgba(0,0,0,0.08);
}

/* ===== FEATURES ===== */
/* ===== HERO IMAGE STYLE ===== */
.about-hero img{
    max-width:420px;
    height:400px;
    object-fit:cover;
    border-radius:18px;
    box-shadow:0 18px 40px rgba(0,0,0,0.18);
    transition:all 0.4s ease;
}

/* Hover effect (laptop only) */
.about-hero img:hover{
    transform:scale(1.04);
}

/* ===== FEATURE IMAGES ===== */
.feature-img{
    position:relative;
}

.feature-img img{
    width:420px;
    height:280px;
    object-fit:cover;
    border-radius:20px;
    box-shadow:0 15px 35px rgba(0,0,0,0.16);
    transition:all 0.4s ease;
}

/* classy hover */
.feature-img img:hover{
    transform:translateY(-6px) scale(1.03);
}

/* ===== LAST FULL IMAGE ===== */
.about-image img{
    width:100%;
    max-height:380px;
    object-fit:cover;
    border-radius:22px;
    box-shadow:0 20px 45px rgba(0,0,0,0.18);
}

/* ================= RESPONSIVE ================= */

/* Tablet */
@media(max-width:992px){
    .about-hero{
        flex-direction:column;
        text-align:center;
    }
    .about-hero img{
        width:100%;
        height:auto;
    }
    .why-grid{
        grid-template-columns:1fr 1fr;
    }
    .feature,
    .feature.reverse{
        flex-direction:column;
        text-align:center;
    }
    .feature-img img{
        width:100%;
        height:auto;
    }
}

/* Mobile */
@media(max-width:576px){
    section{
        padding:40px 5%;
    }
    .about-hero h1{
        font-size:30px;
    }
    .why-section h2{
        font-size:26px;
    }
    .why-grid{
        grid-template-columns:1fr;
    }
    .feature-text h2{
        font-size:24px;
    }
}

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: 'Segoe UI', sans-serif;
}

.image-section{
    width:100%;
    height:500px;
    display:flex;
    overflow:hidden;
}

.image-box{
    position:relative;
    flex:1;
    overflow:hidden;
    transition:0.6s ease;
    cursor:pointer;
}

.image-box img{
    width:100%;
    height:100%;
    object-fit:cover;
    transition:0.8s ease;
}

/* Overlay Design */
.overlay{
    position:absolute;
    bottom:0;
    left:0;
    width:100%;
    height:100%;
    background:linear-gradient(to top, rgba(0,0,0,0.8), rgba(0,0,0,0.1));
    display:flex;
    align-items:flex-end;
    justify-content:center;
    padding-bottom:40px;
    opacity:0;
    transition:0.6s ease;
}

.overlay h2{
    color:#fff;
    font-size:28px;
    letter-spacing:2px;
    text-transform:uppercase;
    backdrop-filter:blur(6px);
    padding:10px 25px;
    border-radius:30px;
    background:rgba(255,255,255,0.1);
    transform:translateY(30px);
    transition:0.6s ease;
}

/* Hover Effects */
.image-box:hover{
    flex:2;
}

.image-box:hover img{
    transform:scale(1.2) rotate(2deg);
}

.image-box:hover .overlay{
    opacity:1;
}

.image-box:hover .overlay h2{
    transform:translateY(0);
}
</style>

<!-- ===== HERO ===== -->
<section class="about-hero">
    <div>
        <h1>Excellence in Every Blueprint</h1>
        <p>
            Brahmbhatt Consultancy is a trusted name in architecture, construction planning,
            estimation, and project management. We turn your visions into strong, beautiful,
            and long-lasting structures.
        </p>
    </div>
    <img src="{{url('User/image/mainimage.jpeg')}}" alt="Brahmbhatt Consultancy">
</section>

<!-- ===== WHY ===== -->
<section class="why-section">
    <h2>Why Brahmbhatt Consultancy?</h2>

    <div class="why-grid">
        <div class="why-box">
            <h3>Why choose us?</h3>
            <p>Economical estimation and accurate valuation.</p>
        </div>

        <div class="why-box">
            <h3>Client-Centric</h3>
            <p>We listen and deliver exactly what you expect.</p>
        </div>

        <div class="why-box">
            <h3>Quality Promise</h3>
            <p>Superior planning and timely delivery.</p>
        </div>
    </div>
</section>

<!-- ===== FEATURES ===== -->
<section>

    <div class="feature">
        <div class="feature-text">
            <h2>Creative & Functional Design</h2>
            <p>Balanced beauty with functionality.</p>
        </div>
        <div class="feature-img">
      <img src="{{url('User/image/imgll.jpg')}}">
        </div>
    </div>

    <div class="feature reverse">
        <div class="feature-text">
            <h2>Accurate Estimation</h2>
            <p>Transparent BOQ & cost control.</p>
        </div>
        <div class="feature-img">
            <img src="{{url('User/image/img9.jpeg')}}">
        </div>
    </div>

    <div class="feature">
        <div class="feature-text">
            <h2>Timely Delivery</h2>
            <p>Projects completed on schedule.</p>
        </div>
        <div class="feature-img">
            <img src="{{url('User/image/im10.jpg')}}">
        </div>
    </div>

    <div class="feature reverse">
        <div class="feature-text">
            <h2>End-to-End Support</h2>
            <p>From concept to completion.</p>
        </div>
        <div class="feature-img">
            <img src="{{url('User/image/im11.jpg')}}">
        </div>
    </div>

</section>

<!-- ===== IMAGE ===== -->

<section class="image-section">
    <div class="image-box">
        <img src="{{url('User/image/im11.jpg')}}" alt="">
        <div class="overlay">
            <h2>Modern Building</h2>
        </div>
    </div>

    <div class="image-box">
        <img src="{{url('User/image/im12.jpg')}}" alt="">
        <div class="overlay">
            <h2>Luxury Villa</h2>
        </div>
    </div>

    <div class="image-box">
        <img src="{{url('User/image/img9.jpeg')}}" alt="">
        <div class="overlay">
            <h2>Corporate Office</h2>
        </div>
    </div>

    <div class="image-box">
        <img src="{{url('User/image/imgll.jpg')}}" alt="">
        <div class="overlay">
            <h2>Smart Interior</h2>
        </div>
    </div>
</section>
@endsection
