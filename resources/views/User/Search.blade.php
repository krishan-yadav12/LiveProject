<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Smart Search | Brahmbhatt Consultancy</title>

<!-- Fonts & Icons -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins', sans-serif;
    
}

/* ===== Background ===== */
body{
    min-height:100vh;
    background:
        linear-gradient(120deg, rgba(103, 174, 244, 0.7), rgba(0, 0, 0, 0.7)),
        url("image/image2.jpg") center/cover no-repeat;
    display:flex;
    align-items:center;
    justify-content:center;
    padding:20px;
}

/* ===== Glass Container ===== */
.search-glass{
    width:100%;
    max-width:760px;
    padding:45px;
    border-radius:22px;
    background:rgba(255,255,255,0.15);
    backdrop-filter:blur(18px);
    box-shadow:0 30px 60px rgba(0,0,0,0.25);
    color:#fff;
}

/* Title */
.search-glass h1{
    font-size:34px;
    font-weight:600;
    margin-bottom:8px;
}

.search-glass p{
    font-size:15px;
    opacity:0.85;
    margin-bottom:35px;
}

/* Search Bar */
.search-bar{
    display:flex;
    align-items:center;
    gap:15px;
    border-bottom:2px solid rgba(255,255,255,0.4);
    padding-bottom:12px;
}

.search-bar i{
    font-size:22px;
    opacity:0.8;
}

.search-bar input{
    background:none;
    border:none;
    outline:none;
    flex:1;
    color:#fff;
    font-size:20px;
    padding:5px 0;
}

.search-bar input::placeholder{
    color:rgba(255,255,255,0.7);
}

/* Suggestions */
.suggestions{
    margin-top:30px;
}

.suggestions h4{
    font-size:14px;
    margin-bottom:12px;
    opacity:0.85;
}

.tags{
    display:flex;
    flex-wrap:wrap;
    gap:12px;
}

.tags span{
    padding:8px 18px;
    border-radius:30px;
    background:rgba(255,255,255,0.22);
    font-size:13px;
    cursor:pointer;
    transition:0.3s;
}

.tags span:hover{
    background:#fff;
    color:#000;
}

/* Results */
.result{
    margin-top:30px;
}

.result p{
    margin-bottom:15px;
    font-size:15px;
}

.result-list{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:15px;
}

.result-card{
    background:rgba(255,255,255,0.22);
    padding:16px;
    border-radius:14px;
    cursor:pointer;
    transition:0.3s;
}

.result-card:hover{
    background:#fff;
    color:#000;
}

.result-card h5{
    font-size:15px;
    margin-bottom:6px;
}

.result-card span{
    font-size:12px;
    opacity:0.85;
}

/* Responsive */
@media(max-width:600px){
    .search-glass{
        padding:30px;
    }
    .search-glass h1{
        font-size:26px;
    }
    .search-bar input{
        font-size:17px;
    }
}


        .back-btn{
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 22px;
    background: #2C86C1;
    color: #fff;
    text-decoration: none;
    border-radius: 30px;
    font-size: 15px;
    font-weight: 600;
    letter-spacing: 0.3px;
    box-shadow: 0 10px 25px rgba(79,172,254,0.35);
    transition: all 0.3s ease;
}

.back-btn:hover{
    background: linear-gradient(135deg, black);
    transform: translateY(-2px);
    box-shadow: 0 15px 35px rgba(19, 20, 20, 0.5);
}

.back-btn:active{
    transform: scale(0.96);
}
</style>
</head>
<body>

<!-- ===== SEARCH BOX ===== -->
<div class="search-glass">

<div class="auth-box">
   <a href="{{ route('User.home') }}" class="back-btn">
    ← Back
</a>

    <h1>What are you looking for?</h1>
    <p>Search architecture, construction, survey & consultancy services</p>

    <div class="search-bar">
        <i class="fas fa-search"></i>
        <input type="text" id="searchInput" placeholder="Start typing here..." autofocus>
    </div>

    <!-- Popular Searches -->
    <div class="suggestions">
        <h4>Popular Searches</h4>
        <div class="tags">
            <span onclick="quickSearch('Architecture Design')">Architecture Design</span>
            <span onclick="quickSearch('3D Elevation')">3D Elevation</span>
            <span onclick="quickSearch('Land Survey')">Land Survey</span>
            <span onclick="quickSearch('Home Loan')">Home Loan</span>
            <span onclick="quickSearch('False Ceiling')">False Ceiling</span>
        </div>
    </div>

    <!-- Result Area -->
    <div class="result" id="resultBox"></div>

</div>

<!-- ===== SCRIPT ===== -->
<script>
const searchData = {
    "Architecture Design": [
        { title:"Architecture Drawings", page:"{{route('User.Architecture')}}" },
        { title:"Structure Design", page:"{{route('User.StructureDesign')}}" },
        { title:"Interior Design", page:"{{route('User.InteriorDesign')}}" },
        { title:"Site Plan", page:"{{route('User.Servay')}}" }
    ],
    "3D Elevation": [
        { title:"Front Elevation", page:"{{route('User.FrontElevation')}}" },
        { title:"Modern Elevation", page:"{{route('User.FrontElevation')}}" },
        { title:"Interior 3D Design", page:"{{route('User.DDesign')}}" }
    ],
    "Land Survey": [
        { title:"Plot Survey", page:"{{route('User.Servay')}}" },
        { title:"Road Survey", page:"{{route('User.Servay')}}" },
      
    ],
    "Home Loan": [
        { title:"Home Loan Finance", page:"{{route('User.HomeLoan')}}" },
        { title:"Loan Consultation", page:"{{route('User.HomeLoan')}}" }
    ],
    "False Ceiling": [
        { title:"POP Ceiling", page:"{{route('User.FalseCeiling')}}" },
        { title:"Gypsum Ceiling", page:"{{route('User.FalseCeiling')}}" },
        { title:"Designer Wallpaper", page:"{{route('User.FalseCeiling')}}" }
    ]
};

function quickSearch(keyword){
    document.getElementById("searchInput").value = keyword;
    showResults(keyword);
}

function showResults(keyword){
    const resultBox = document.getElementById("resultBox");
    const items = searchData[keyword];

    if(!items){
        resultBox.innerHTML = "";
        return;
    }

    let html = `<p>🔍 Results for <b>${keyword}</b></p>`;
    html += `<div class="result-list">`;

    items.forEach(item=>{
        html += `
            <div class="result-card" onclick="goToPage('${item.page}')">
                <h5>${item.title}</h5>
                <span>Click to view page</span>
            </div>
        `;
    });

    html += `</div>`;
    resultBox.innerHTML = html;
}

function goToPage(page){
    window.location.href = page;
}
</script>

</body>
</html>
