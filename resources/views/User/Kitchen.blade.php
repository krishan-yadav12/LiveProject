@extends('User.UserLayout.main')
@section('title')
    About
    @endsection
@section('main-container')


<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}
body{
    background:#ffffff;
    color:#111;
    line-height:1.8;
}

/* ===== HERO ===== */
.hero{
    padding:120px 6%;
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:70px;
    align-items:center;
}
.hero h1{
    font-size:clamp(2.8rem,6vw,60px);
    font-weight:800;
    margin-bottom:25px;
}
.hero p{
    font-size:18px;
    color:#444;
    max-width:520px;
}
.hero img{
    width:100%;
    height: 500px;
    border-radius:32px;
    box-shadow:0 50px 120px rgba(0,0,0,0.2);
}

/* ===== FEATURES STRIP ===== */
.features{
    padding:80px 6%;
    background:#f8f8f8;
}
.feature-grid{
    max-width:1200px;
    margin:auto;
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:40px;
}
.feature{
    text-align:center;
}
.feature i{
    font-size:40px;
    color:#b45309;
    margin-bottom:18px;
}
.feature h4{
    font-size:18px;
    font-weight:600;
}

/* ===== KITCHEN TYPES ===== */
.section{
    padding:120px 6%;
}
.section h2{
    font-size:42px;
    font-weight:800;
    text-align:center;
    margin-bottom:70px;
}
.grid{
    max-width:1300px;
    margin:auto;
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(300px,1fr));
    gap:45px;
}
.card{
    background:#fff;
    border-radius:28px;
    overflow:hidden;
    box-shadow:0 30px 80px rgba(0,0,0,0.1);
    transition:.4s;
}
.card:hover{
    transform:translateY(-10px);
}
.card img{
    width:100%;
    height:240px;
    object-fit:cover;
}
.card div{
    padding:30px;
}
.card h3{
    font-size:22px;
    margin-bottom:12px;
}
.card p{
    font-size:15.5px;
    color:#555;
}

/* ===== SPLIT ===== */
.split{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:70px;
    align-items:center;
}
.split img{
    width:100%;
    border-radius:30px;
    height:500px;
    box-shadow:0 45px 110px rgba(0,0,0,.18);
}
.split h3{
    font-size:38px;
    margin-bottom:22px;
}
.split ul{
    list-style:none;
}
.split li{
    font-size:17px;
    color:#444;
    margin-bottom:16px;
    padding-left:28px;
    position:relative;
}
.split li::before{
    content:"✔";
    position:absolute;
    left:0;
    color:#b45309;
    font-weight:700;
}

/* ===== CTA ===== */
.cta{
    padding:120px 6%;
    background:#111;
    color:#fff;
    text-align:center;
}
.cta h2{
    font-size:42px;
    font-weight:800;
    margin-bottom:20px;
}
.cta p{
    font-size:18px;
    opacity:.9;
}

/* ===== RESPONSIVE ===== */
@media(max-width:992px){
    .hero,.split{
        grid-template-columns:1fr;
        text-align:center;
    }
    .hero p{margin:auto;}
}
</style>
</head>

<body>

<!-- HERO -->
<section class="hero">
    <div>
        <h1>Modular Kitchen & Furniture</h1>
        <p>
            Elegant, functional and space-optimized modular kitchens and furniture
            designed to match your lifestyle, comfort and modern aesthetics.
        </p>
    </div>
    <img src="{{url('User/image/kitchan1.jpg')}}" alt="Modular Kitchen Design">
</section>

<!-- FEATURES -->
<section class="features">
<div class="feature-grid">
    <div class="feature">
        <i class="fa-solid fa-ruler-combined"></i>
        <h4>Custom Measurements</h4>
    </div>
    <div class="feature">
        <i class="fa-solid fa-kitchen-set"></i>
        <h4>Premium Finishes</h4>
    </div>
    <div class="feature">
        <i class="fa-solid fa-couch"></i>
        <h4>Modern Furniture</h4>
    </div>
    <div class="feature">
        <i class="fa-solid fa-screwdriver-wrench"></i>
        <h4>Expert Installation</h4>
    </div>
</div>
</section>

<!-- KITCHEN TYPES -->
<section class="section">
<h2>Our Modular Kitchen Designs</h2>

<div class="grid">
    <div class="card">
        <img src="{{url('User/image/kitchan2.jpg')}}">
        <div>
            <h3>L-Shaped Kitchen</h3>
            <p>Perfect for compact homes with efficient workflow and storage.</p>
        </div>
    </div>

    <div class="card">
        <img src="{{url('User/image/kitchan3.jpg')}}">
        <div>
            <h3>U-Shaped Kitchen</h3>
            <p>Maximum storage and counter space for large kitchens.</p>
        </div>
    </div>

    <div class="card">
        <img src="{{url('User/image/kitchan4.jpg')}}">
        <div>
            <h3>Island Kitchen</h3>
            <p>Luxury kitchens with island counter for cooking and dining.</p>
        </div>
    </div>
</div>
</section>

<!-- FURNITURE -->
<section class="section">
<div class="split">
    <img src="{{url('User/image/kitchan5.jpg')}}" alt="Modular Furniture">
    <div>
        <h3>Modular Furniture Solutions</h3>
        <ul>
            <li>Wardrobes & storage units</li>
            <li>TV units & display cabinets</li>
            <li>Bedroom & living room furniture</li>
            <li>Office & institutional furniture</li>
            <li>Durable materials with elegant finish</li>
        </ul>
    </div>
</div>
</section>


</body>
</html>
@endsection