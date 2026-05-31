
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
    display:grid;
    grid-template-columns:1.1fr 0.9fr;
    gap:60px;
    padding:100px 6%;
    align-items:center;
}
.hero h1{
    font-size:clamp(2.6rem,5vw,54px);
    font-weight:800;
    margin-bottom:25px;
}
.hero p{
    font-size:18px;
    color:#444;
    max-width:550px;
}
.hero img{
    width:100%;
    height: 500px;
    border-radius:28px;
    box-shadow:0 40px 100px rgba(0,0,0,.15);
}

/* ===== SECTION ===== */
.section{
    padding:100px 6%;
}
.section h2{
    font-size:42px;
    font-weight:800;
    text-align:center;
    margin-bottom:60px;
}

/* ===== MATERIAL GRID ===== */
.material-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
    gap:40px;
    max-width:1300px;
    margin:auto;
}
.material-box{
    background:#fff;
    border-radius:24px;
    overflow:hidden;
    box-shadow:0 20px 60px rgba(0,0,0,.08);
    transition:.4s;
}
.material-box:hover{
    transform:translateY(-12px);
}
.material-box img{
    width:100%;
    height:220px;
    object-fit:cover;
}
.material-box div{
    padding:30px;
}
.material-box h3{
    font-size:22px;
    margin-bottom:12px;
}
.material-box p{
    font-size:15px;
    color:#555;
}

/* ===== SPLIT SECTION ===== */
.split{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:70px;
    align-items:center;
}
.split img{
    width:100%;
    height:550px;
    border-radius:30px;
    box-shadow:0 35px 90px rgba(0,0,0,.18);
}
.split h3{
    font-size:36px;
    margin-bottom:20px;
}
.split p{
    font-size:17px;
    color:#444;
}

/* ===== SUPPLY ===== */
.supply{
    background:#fafafa;
}
.supply-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
    gap:35px;
    max-width:1200px;
    margin:auto;
}
.supply-box{
    background:#fff;
    padding:40px 30px;
    border-radius:22px;
    box-shadow:0 18px 55px rgba(0,0,0,.07);
    text-align:center;
}
.supply-box i{
    font-size:40px;
    color:#d97706;
    margin-bottom:20px;
}
.supply-box h4{
    font-size:20px;
    margin-bottom:10px;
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

<!-- ===== HERO ===== -->
<section class="hero">
    <div>
        <h1>Building Materials & Sanitation Solutions</h1>
        <p>
            We provide high-quality building materials and advanced sanitation solutions
            for residential, commercial, institutional and agricultural projects with
            assured durability, safety and performance.
        </p>
    </div>
    <img src="{{url('User/image/meterial.jpg')}}" alt="Building Materials and Sanitation">
</section>

<!-- ===== BUILDING MATERIALS ===== -->
<section class="section">
    <h2>Building Materials</h2>

    <div class="material-grid">
        <div class="material-box">
            <img src="{{url('User/image/meterial3.jpg')}}">
            <div>
                <h3>Natural Materials</h3>
                <p>
                    Clay, sand, stone, wood and other naturally occurring materials
                    used for strong and sustainable construction.
                </p>
            </div>
        </div>

        <div class="material-box">
            <img src="{{url('User/image/meterial.png')}}">
            <div>
                <h3>Manufactured Materials</h3>
                <p>
                    Cement, bricks, steel, tiles and engineered products developed
                    through advanced industrial processes.
                </p>
            </div>
        </div>

        <div class="material-box">
            <img src="{{url('User/image/met5.jpg')}}">
            <div>
                <h3>Specialized Trades</h3>
                <p>
                    Materials segmented for carpentry, insulation, plumbing,
                    electrical and roofing works.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- ===== SANITATION ===== -->
<section class="section">
    <div class="split">
        <img src="{{url('User/image/meterial2.jpg')}}" alt="Sanitation Systems">
        <div>
            <h3>Sanitation Systems</h3>
            <p>
                Sanitation systems consist of integrated functional units that safely
                manage, reuse or dispose waste from households, institutions,
                agriculture and industries while protecting people and the environment.
            </p>
            <p>
                Our sanitation solutions ensure hygiene, efficiency and environmental
                sustainability in modern construction.
            </p>
        </div>
    </div>
</section>

<!-- ===== SUPPLY ===== -->
<section class="section supply">
    <h2>Where We Supply</h2>

    <div class="supply-grid">
        <div class="supply-box">
            <i class="fa-solid fa-house"></i>
            <h4>Residential Projects</h4>
        </div>

        <div class="supply-box">
            <i class="fa-solid fa-building"></i>
            <h4>Commercial Projects</h4>
        </div>

        <div class="supply-box">
            <i class="fa-solid fa-school"></i>
            <h4>Institutional Projects</h4>
        </div>

        <div class="supply-box">
            <i class="fa-solid fa-tractor"></i>
            <h4>Agricultural Works</h4>
        </div>
    </div>
</section>

</body>
</html>
@endsection