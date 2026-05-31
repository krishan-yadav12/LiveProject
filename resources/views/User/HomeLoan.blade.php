
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Finance | Home & Construction Loan Approval</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">


<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    background:#f8f9fb;
    color:#1f2937;
    line-height:1.8;
}

/* ===== HERO ===== */
.hero{
    padding:90px 6% 70px;
    background:#ffffff;
}

.hero-inner{
    max-width:1200px;
    margin:auto;
    display:grid;
    grid-template-columns:1.1fr 0.9fr;
    gap:60px;
    align-items:center;
}

.hero h1{
    font-size:clamp(2.2rem,5vw,42px);
    font-weight:700;
    margin-bottom:18px;
    color:#111827;
}

.hero p{
    font-size:18px;
    color:#4b5563;
}

.hero img{
    width:100%;
    border-radius:24px;
    box-shadow:0 35px 90px rgba(0,0,0,.15);
}

/* ===== CONTENT ===== */
.container{
    max-width:1200px;
    margin:auto;
    padding:70px 6%;
}

.section{
    background:#ffffff;
    padding:45px;
    border-radius:20px;
    box-shadow:0 30px 80px rgba(0,0,0,.08);
    margin-bottom:45px;
}

.section h2{
    font-size:28px;
    font-weight:600;
    margin-bottom:22px;
    color:#111827;
}

.section p{
    font-size:16.5px;
    color:#374151;
    margin-bottom:20px;
}

/* ===== BULLET POINTS ===== */
.points{
    list-style:none;
    margin-top:10px;
}

.points li{
    display:flex;
    gap:14px;
    margin-bottom:16px;
    font-size:16.5px;
    color:#374151;
}

.points i{
    color:#d97706;
    font-size:18px;
    margin-top:6px;
}

/* ===== INFO BOX ===== */
.info-box{
    background:#fff7ed;
    border-left:6px solid #d97706;
    padding:30px;
    border-radius:14px;
}

.info-box h3{
    font-size:22px;
    margin-bottom:12px;
    color:#92400e;
}

.info-box p{
    color:#7c2d12;
    font-size:16.5px;
}

@media(max-width:992px){
    .hero-inner{
        grid-template-columns:1fr;
        text-align:center;
    }
}

@media(max-width:576px){
    .section{
        padding:30px;
    }
}
/* ===== TOP BACK BUTTON ===== */
.top-back{
    position:fixed;
    top:20px;
    left:20px;
    z-index:9999;
}

.back-btn{
    display:flex;
    align-items:center;
    gap:10px;
    padding:12px 20px;
    background:linear-gradient(135deg,#2563eb,#1e40af);
    color:#fff;
    text-decoration:none;
    font-size:14px;
    font-weight:600;
    border-radius:50px;
    box-shadow:0 12px 35px rgba(37,99,235,.35);
    transition:all .3s ease;
}

.back-btn i{
    font-size:14px;
}

.back-btn:hover{
    transform:translateX(-5px);
    box-shadow:0 20px 55px rgba(37,99,235,.45);
}


</style>
</head>

<body>
    <!-- ===== TOP BACK BUTTON ===== -->
<div class="top-back">
    <a href="{{ route('User.home') }}" class="back-btn">
        <i class="fa-solid fa-arrow-left"></i> Back
    </a>
</div>


<!-- ===== HERO ===== -->
<section class="hero">
    <div class="hero-inner">
        <div>
            <h1>Finance (Home & Construction Loan Approval)</h1>
            <p>
                Reliable and transparent home & construction loan support to help you
                secure your dream home with confidence and financial stability.
            </p>
        </div>

        <!-- HOME LOAN IMAGE -->
        <img src="{{url('User/image/home loan.png')}}" alt="Home Loan Finance">
    </div>
</section>

<!-- ===== MAIN CONTENT ===== -->
<div class="container">

    <div class="section">
        <h2>Home Loan Overview</h2>
        <p>
            A home loan is a secured loan obtained to purchase, construct, renovate,
            or repair a residential property by offering it as collateral.
        </p>

        <ul class="points">
            <li><i class="fa-solid fa-check-circle"></i>High-value funding with economical interest rates.</li>
            <li><i class="fa-solid fa-check-circle"></i>Long repayment tenors for comfortable EMIs.</li>
            <li><i class="fa-solid fa-check-circle"></i>Loan repayment through easy monthly instalments.</li>
            <li><i class="fa-solid fa-check-circle"></i>Property ownership transferred back after full repayment.</li>
        </ul>
    </div>

    <div class="section">
        <h2>Purpose of Home & Construction Loan</h2>
        <p>
            Housing finance solutions are designed to meet multiple residential needs
            and provide financial flexibility.
        </p>

        <ul class="points">
            <li><i class="fa-solid fa-house"></i>Purchase of a new or ready-to-move home.</li>
            <li><i class="fa-solid fa-building"></i>Construction of a house on owned land.</li>
            <li><i class="fa-solid fa-hammer"></i>Renovation, extension, or repair of an existing home.</li>
            <li><i class="fa-solid fa-bank"></i>Quick disbursal through banks and NBFCs across India.</li>
        </ul>
    </div>

    <div class="section">
        <div class="info-box">
            <h3>Why Housing Finance Matters</h3>
            <p>
                Housing finance empowers individuals to own their dream home while
                ensuring long-term security and stability. Real estate is a valuable
                investment that generally appreciates over time, offering strong future returns.
            </p>
        </div>
    </div>

</div>

</body>
</html>
