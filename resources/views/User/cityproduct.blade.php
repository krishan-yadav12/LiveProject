<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Residential Projects</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}
body{
    font-family:'Poppins', sans-serif;
    background:#f8fafc;
    color:#1e293b;
}

/* HEADER */
.header{
    text-align:center;
    padding:70px 20px 40px;
}
.header h1{
    font-size:42px;
    font-weight:700;
    color:#0f172a;
}
.header p{
    color:#64748b;
    margin-top:10px;
    font-size:15px;
}

/* SEARCH */
.search-box{
    text-align:center;
    margin-bottom:40px;
    padding:0 15px;
}
.search-box input{
    width:100%;
    max-width:320px;
    padding:12px 18px;
    border-radius:30px;
    border:1px solid #e2e8f0;
    outline:none;
    transition:0.3s;
    box-shadow:0 5px 15px rgba(0,0,0,0.05);
}
.search-box input:focus{
    border-color:#2563eb;
    box-shadow:0 5px 20px rgba(37,99,235,0.2);
}

/* CONTAINER */
.container{
    width:95%;
    margin:auto;
    padding-bottom:60px;
}

/* GRID */
.grid{
    display:grid;
    grid-template-columns:repeat(auto-fit, minmax(320px, 360px));
    justify-content:center;
    gap:40px;
}

/* CARD */
.card{
    width:100%;
    max-width:360px;
    background:#fff;
    border-radius:18px;
    overflow:hidden;
    transition:0.4s;
    cursor:default;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
    position:relative;
}
.card:hover{
    transform:translateY(-8px);
    box-shadow:0 20px 50px rgba(0,0,0,0.15);
}

/* IMAGE - Clickable */
.card img{
    width:100%;
    height:220px;
    object-fit:cover;
    cursor: pointer;
    transition:0.3s;
}
.card img:hover{
    filter: brightness(0.9);
}

/* INFO */
.info{
    padding:18px;
}
.info h3{
    font-size:18px;
    margin-bottom:6px;
    font-weight:600;
}
.info p{
    font-size:14px;
    color:#64748b;
}

/* BADGES - Ab hover par hide nahi honge */
.badge{
    position:absolute;
    top:12px;
    padding:5px 12px;
    border-radius:50px;
    font-size:12px;
    color:#fff;
    z-index: 10;           /* Important: badges upar rahe */
    transition: none;      /* Hover effect nahi hoga */
}
.badge-project{
    left:12px;
    background:#2563eb;
}
.badge-city{
    right:12px;
    background:#10b981;
}

/* HOVER BUTTON */
.view-btn{
    position:absolute;
    bottom:15px;
    right:15px;
    background:#2563eb;
    color:#fff;
    padding:8px 12px;
    border-radius:50%;
    opacity:0;
    transition:0.3s;
    z-index: 11;
}
.card:hover .view-btn{
    opacity:1;
    transform:scale(1.1);
}

/* ==================== LIGHTBOX / MODAL ==================== */
#imageModal {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.85);
    align-items: center;
    justify-content: center;
}

.modal-content {
    position: relative;
    max-width: 90%;
    max-height: 90%;
    text-align: center;
}

#modalImage {
    max-width: 100%;
    max-height: 85vh;
    border-radius: 12px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.6);
}

.close {
    position: absolute;
    top: -45px;
    right: 10px;
    color: #fff;
    font-size: 40px;
    font-weight: bold;
    cursor: pointer;
    line-height: 30px;
    transition: 0.3s;
}
.close:hover {
    color: #ff4d4d;
    transform: scale(1.1);
}

/* RESPONSIVE */
@media(max-width:768px){
    .header h1{font-size:32px;}
    .grid{gap:25px;}
    .card img{height:200px;}
}
@media(max-width:480px){
    .header{padding:50px 15px 30px;}
    .header h1{font-size:26px;}
    .header p{font-size:13px;}
    .grid{grid-template-columns:1fr;}
    .card{max-width:100%;}
    .card img{height:180px;}
}

/* Back Button */
.top-header{
    width:100%;
    padding:20px;
    display:flex;
    align-items:center;
}
.back-btn{
    display:inline-flex;
    align-items:center;
    gap:6px;
    padding:6px 14px;
    font-size:13px;
    color:#2563eb;
    background:#eff6ff;
    border-radius:20px;
    text-decoration:none;
    font-weight:500;
    border:1px solid #bfdbfe;
    transition:0.3s ease;
}
.back-btn:hover{
    background:#2563eb;
    color:#fff;
    border-color:#2563eb;
    transform:translateX(-3px);
    box-shadow:0 4px 10px rgba(37,99,235,0.25);
}
</style>
</head>
<body>

    <!-- Top Back Button -->
    <div class="top-header">
        <a href="javascript:history.back()" class="back-btn">
            <i class="fa fa-arrow-left"></i> Back
        </a>
    </div>

    <!-- Main Header -->
    <div class="header">
        <h1> Projects <span style="color:#64748b; font-weight:400; font-size:28px;">Jaipur</span></h1>
        <p>Explore our modern and premium Projects</p>
    </div>

    <!-- SEARCH -->
    <div class="search-box">
        <input type="text" id="search" placeholder="Search project...">
    </div>

    <!-- PROJECT GRID -->
    <div class="container">
        <div class="grid" id="projectGrid">
            @foreach($data as $datas)
            <div class="card">
                <span class="badge badge-project">{{$datas->category_name}}</span>
                <span class="badge badge-city">{{$datas->status}} </span>
                
                <img src="{{ asset($datas->image) }}" onclick="openImageModal(this.src)" alt="{{$datas->project_name}}">
                
                <div class="info">
                    <h3 class="project-name">{{$datas->project_name}}</h3>
                    <p>{{$datas->project_details}}</p>
                </div>
                <div class="view-btn">→</div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- IMAGE MODAL -->
    <div id="imageModal">
        <div class="modal-content">
            <span class="close" onclick="closeImageModal()">&times;</span>
            <img id="modalImage" src="" alt="Project Image">
        </div>
    </div>

<script>
// Search Functionality
document.getElementById("search").addEventListener("keyup", function(){
    let value = this.value.toLowerCase();
    let cards = document.querySelectorAll(".card");
    cards.forEach(card=>{
        let name = card.querySelector(".project-name").innerText.toLowerCase();
        card.style.display = name.includes(value) ? "block" : "none";
    });
});

// Image Modal Functions
function openImageModal(src) {
    document.getElementById("modalImage").src = src;
    document.getElementById("imageModal").style.display = "flex";
}

function closeImageModal() {
    document.getElementById("imageModal").style.display = "none";
}

// Close modal when clicking outside the image
document.getElementById("imageModal").addEventListener("click", function(e) {
    if (e.target === this) {
        closeImageModal();
    }
});
</script>
</body>
</html>