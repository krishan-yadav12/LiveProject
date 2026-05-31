 

@extends('User.UserLayout.main')
@section('title')
    home
    @endsection
@section('main-container')




<div class="popup-overlay" id="popupForm">

    <div class="popup-box">

        <span class="close-btn" id="closePopup">&times;</span>

        <h2> Design Consultation</h2>

        <form id="consultForm">

            <div class="input-group">
                <input type="text" name="name" required>
                <label>Your Name</label>
            </div>

            <div class="input-group">
                <input type="email" name="email" required>
                <label>Email Address</label>
            </div>

            <div class="input-group">
                <input type="tel" name="phone" required>
                <label>Phone Number</label>
            </div>

            <button type="submit" class="submit-btn">Book Now</button>

        </form>

    </div>

</div>


<style>
/* ===== MAIN CONTAINER ===== */
.zxq-main-container{
    width:100%;
    height:160px;               /* Default Desktop */
    overflow:hidden;
    background:#f5f5f5;
    padding: 10px 0;
}

/* ===== TRACK ===== */
.zxq-marquee-track{
    display:flex;
    gap:24px;
    width:max-content;
    height:100%;
    align-items:center;
    animation:scrollMove 64s linear infinite; /* 🔥 slow & smooth */
}

/* Animation */
@keyframes scrollMove{
    0%{ transform:translateX(0); }
    100%{ transform:translateX(-50%); }
}

/* ===== IMAGE CARD ===== */
.zxq-card-box{
    flex:0 0 auto;
    width:160px;
    height:120px;
    border-radius:12px;
    overflow:hidden;
    border:2px solid #fff;
    box-shadow:0 4px 12px rgba(0,0,0,0.12);
    cursor: pointer;
    transition: transform 0.15s ease;
}

.zxq-card-box:hover{
    transform: scale(1.06);
}

.zxq-card-box img{
    width:100%;
    height:100%;
    object-fit:cover;
    display:block;
}

/* ===== RESPONSIVE MEDIA QUERIES ===== */

/* Tablet (601px - 1024px) */
@media (max-width: 1024px) and (min-width: 601px) {
    .zxq-main-container {
        height: 140px;
    }
    .zxq-marquee-track {
        gap: 20px;
    }
    .zxq-card-box {
        width: 180px;
        height: 110px;
    }
}

/* Mobile (max 600px) */
@media (max-width: 600px) {
    .zxq-main-container {
        height: 120px;
    }
    .zxq-marquee-track {
        gap: 16px;
         animation:scrollMove 90s linear infinite;   /* Thoda faster on mobile */
    }
    .zxq-card-box {
        width: 200px;
        height: 105px;
    }
    .zxq-card-box:hover {
        transform: none;   /* Hover effect disable on mobile */
    }
}

/* Extra small mobile */
@media (max-width: 480px) {
    .zxq-card-box {
        width: 180px;
        height: 95px;
    }
}

/* ===== MODAL (Full Width Project View) ===== */
.zxq-modal {
    display: none;
    position: fixed;
    z-index: 9999;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.95);
    align-items: center;
    justify-content: center;
    padding: 15px;
}

.zxq-modal-content {
    position: relative;
    max-width: 100%;
    max-height: 95vh;
}

.zxq-modal-content img {
    width: 100%;
    height: auto;
    max-height: 92vh;
    border-radius: 14px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.6);
    object-fit: contain;
}

.zxq-close {
    position: absolute;
    top: -18px;
    right: -18px;
    background: #fff;
    color: #000;
    font-size: 30px;
    font-weight: bold;
    width: 46px;
    height: 46px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    box-shadow: 0 5px 20px rgba(0,0,0,0.4);
    transition: all 0.2s;
}

.zxq-close:hover {
    background: #ff4444;
    color: white;
    transform: scale(1.1);
}
</style>

<!-- header part end  -->

<div class="main-point-row">
<div class="left-part">
    <div class="left-slider">
        <div class="left-sliderss">
            <img src="{{url('User/image/mainimage1.jpeg')}}"   alt="">
            <img src="{{url('User/image/27.jpeg')}}"  alt="">
            
            <img src="{{url('User/image/RS.jpeg')}}" alt="">
        </div>
    </div>
</div>



    
    <div class="right-part">
        <div class="right-overly">
            <h2>BRAHMBHATT CONSULTANCY</h2>
            <div class="contact-vertical">
    
    <a href="tel:+919376363264" class="contact-item">
        <span>Call Now</span>
        <i class="fa fa-phone"></i>
    </a>

<a href="https://wa.me/919376363264" target="_blank" class="contact-item">
    <span>WhatsAppds</span>
    <i class="fa-brands fa-whatsapp"></i>
</a>

    <a href="https://www.instagram.com/brahmbhatt_consultancy?igsh=MWppMmdid2oyMGRp" target="_blank" class="contact-item">
        <span>Instagram</span>
       <i class="fa-brands fa-instagram"></i>
    </a>

    <a href="#" class="contact-item">
        <span>Digital Card</span>
        <i class="fa fa-id-card"></i>
    </a>

</div>
        </div>
    </div>
</div>


</div>

<section class="our-services">
    <h2>Our Experties</h2>

    <div class="services-grid">

        @foreach($service as $data)
        <div class="service-card">
            <img src="{{$data->image}}" alt="Architecture">
            <div class="service-info">
                <h3>{{$data->title}}</h3>
              <ul>
                @if(!empty($data->oneline)) <li>{{$data->oneline}}</li> @endif
                @if(!empty($data->twoline)) <li>{{$data->twoline}}</li> @endif
                @if(!empty($data->threeline)) <li>{{$data->threeline}}</li> @endif
                @if(!empty($data->fourline)) <li>{{$data->fourline}}</li> @endif
                @if(!empty($data->fiveline)) <li>{{$data->fiveline}}</li> @endif
                @if(!empty($data->sixline)) <li>{{$data->sixline}}</li> @endif
                @if(!empty($data->sevenline)) <li>{{$data->sevenline}}</li> @endif
              </ul>            
            </div>            
        </div>  
     @endforeach
    
    </div>
</section>

<section>
<div class="project_wrapper">

<div class="project_buttons">
<a href="#" class="active_btn" data-tab="completed">Succesful Complitions</a>
<a href="#" data-tab="under">Ongoing Projects</a>
<a href="#" data-tab="upcoming">Under Planning Projects</a>
</div>

<!-- COMPLETED (id = 1) -->

<!-- COMPLETED (id = 1) -->
<div id="completed" class="project_grid active_grid">
@foreach($statusproject->where('category_status_id', 1)->take(6) as $data)
    <div class="project_card">
        <img src="{{ asset($data->image) }}">
        <div class="overlay">
            <h3>{{ $data->project_name }}</h3>
            <p>{{ $data->project_details }} </p>
<a href="{{ route('User.statusallprojects', [
    'name' => urlencode($data->project_name),
    'status' => $data->category_status_id
]) }}">
    View Project
</a>
        </div>
    </div>
@endforeach
</div>

<!-- UNDER (id = 2) -->
<div id="under" class="project_grid">
@foreach($statusproject->where('category_status_id', 2)->take(6) as $data)
    <div class="project_card">
        <img src="{{ asset($data->image) }}">
        <div class="overlay">
            <h3>{{ $data->project_name }}</h3>
            <p>{{ $data->project_details }}</p>
            <a href="{{ route('User.statusallprojects', [
    'name' => urlencode($data->project_name),
    'status' => $data->category_status_id
]) }}">
    View Project
</a>
        </div>
    </div>
@endforeach
</div>

<!-- UPCOMING (id = 3) -->
<div id="upcoming" class="project_grid">
@foreach($statusproject->where('category_status_id', 3)->take(6) as $data)
    <div class="project_card">
        <img src="{{ asset($data->image) }}">
        <div class="overlay">
            <h3>{{ $data->project_name }}</h3>
            <p>{{ $data->project_details }}</p>
           <a href="{{ route('User.statusallprojects', [
    'name' => urlencode($data->project_name),
    'status' => $data->category_status_id
]) }}">
    View Project
</a>
        </div>
    </div>
@endforeach
</div>


</div>
</section>


<!-- all project record  -->

<div class="stats-container">
    <div style="width:95%;">
        
        <div class="heading">Project Performance Overview</div>

        <div class="stats-box">

            <div class="stat-card">
                <div class="stat-title">Totle Projects</div>
                <div class="stat-number">{{ $totalProjects }}<span>+</span></div>
            </div>

            <div class="stat-card">
                <div class="stat-title">Complet Project</div>
                <div class="stat-number">{{ $count }}<span>+</span></div>
            </div>

            <div class="stat-card">
                <div class="stat-title">Upcoming Plans</div>
                <div class="stat-number">{{ $count3 }}<span>+</span></div>
            </div>

            <div class="stat-card">
                <div class="stat-title">Ongoing Tasks</div>
                <div class="stat-number">{{ $count2 }}<span>+</span></div>
            </div>

            <div class="stat-card">
                <div class="stat-title">Client Satisfaction</div>
                <div class="trust">100% Trusted</div>
            </div>

        </div>
    </div>
</div>






<!-- slider image   -->
<section>
    <h2>Our Expensive Projects</h2>
    <div class="zxq-main-container">
        <div class="zxq-marquee-track">

            <!-- ORIGINAL -->
            @foreach($scroller as $data)
                <div class="zxq-card-box" onclick="openModal('{{ asset($data->image) }}')">
                    <img src="{{ asset($data->image) }}" alt="">
                </div>
            @endforeach

            <!-- DUPLICATE (loop smooth banane ke liye) -->
            @foreach($scroller as $data)
                <div class="zxq-card-box" onclick="openModal('{{ asset($data->image) }}')">
                    <img src="{{ asset($data->image) }}" alt="">
                </div>
            @endforeach

        </div>
    </div>
</section>

<!-- Full Width Modal -->
<div id="zxqModal" class="zxq-modal">
    <div class="zxq-modal-content">
        <span class="zxq-close" onclick="closeModal()">&times;</span>
        <img id="modalImage" src="" alt="Project Image">
    </div>
</div>



<!-- OUR PROJECTS SECTION -->
<section class="our-projects">
    <h2> Projects</h2>

    <div class="projects-grid">
        @foreach($project as $data)
        
        <a href="{{route('User.Residential', $data->category_id)}}" style="text-decoration: none; color: inherit;">
            <div class="project-card">
                <img src="{{$data->image}}" alt="Project 1">
                <div class="project-info">
                    <h3>{{$data->project_name}}</h3>
                    <span>{{$data->project_details}}</span>
                </div>
            </div>
        </a>

        @endforeach
    </div>
</section>

<div class="uxr-hero-stage-x91">
    <div class="uxr-slider-x91" id="uxrSliderX91">
        @foreach($cityProjects as $data)
        <div class="uxr-panel-x91">
            <img src="{{$data->image}}" alt="Jaipur">
            <div class="uxr-content-x91">
                <h2>{{$data->category_name}}</h2>
                <p>{{$data->project_details}}</p>
              
                <a href="{{route('User.cityproduct', $data->category_city_id)}}" class="btn">Explore</a>
            </div>
        </div>
        @endforeach

     

    </div>

    <div class="uxr-nav-btn-x91" id="uxrPrevX91">‹</div>
    <div class="uxr-nav-btn-x91" id="uxrNextX91">›</div>
</div>


<!-- IMAGE PREVIEW MODAL -->
<div class="project-preview">
    <span class="close-preview">&times;</span>
    <img src="" alt="Preview">
</div>

<!-- our clinets  -->

<div class="title">
    <h2>Our Happy Clients</h2>
    <p>Recent Clients & Projects</p>
</div>

<div class="client-section">
    <div class="client-track">

        @foreach($clients as $client)
        <div class="client-card">

            <!-- Client Image -->
            <img class="client-img"
                 src="{{ asset('uploads/clients/'.$client->client_image) }}"
                 onclick="openImage(this.src)">

            <!-- Name -->
            <h4>{{ $client->client_name }}</h4>

            <!-- Address -->
            <p>{{ $client->address }}</p>

            <!-- Project Button -->
          <a href="javascript:void(0)"
   class="project-btn"
   onclick="openProject('{{ asset('uploads/projects/'.$client->project_image) }}')">
   View Project
</a>

        </div>
        @endforeach

    </div>
</div>

<!-- Popup -->
<div class="popup" id="popup">
    <span class="close" onclick="closePopup()">&times;</span>
    <img id="popupImg">
</div>










<script>
    window.addEventListener("load", function(){
    setTimeout(function(){
        document.getElementById("popupForm").classList.add("active");
    }, 200);
});

document.getElementById("closePopup").addEventListener("click", function(){
    document.getElementById("popupForm").classList.remove("active");
});

document.getElementById("consultForm").addEventListener("submit", function(e){
    e.preventDefault();
    document.getElementById("popupForm").classList.remove("active");
});
</script>


<script>
document.addEventListener("DOMContentLoaded", function () {

    const buttons = document.querySelectorAll('.project_buttons a');
    const grids = document.querySelectorAll('.project_grid');

    buttons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();

            // remove active from all buttons
            buttons.forEach(b => b.classList.remove('active_btn'));

            // add active to clicked button
            this.classList.add('active_btn');

            // hide all grids
            grids.forEach(grid => grid.classList.remove('active_grid'));

            // show selected grid
            const tab = this.getAttribute('data-tab');
            document.getElementById(tab).classList.add('active_grid');
        });
    });

});
</script>
<script>
    const uxrSliderX91 = document.getElementById('uxrSliderX91');
const uxrPrevX91 = document.getElementById('uxrPrevX91');
const uxrNextX91 = document.getElementById('uxrNextX91');

const uxrScrollAmountX91 = 290;

uxrNextX91.addEventListener('click', () => {
    uxrSliderX91.scrollLeft += uxrScrollAmountX91;
});

uxrPrevX91.addEventListener('click', () => {
    uxrSliderX91.scrollLeft -= uxrScrollAmountX91;
});

document.addEventListener("DOMContentLoaded", function () {

    const slides = document.querySelector(".left-sliderss");
    const images = document.querySelectorAll(".left-sliderss img");

    let index = 0;
    const total = images.length;

    setInterval(function () {
        index = (index + 1) % total;
        slides.style.transform = "translateX(-" + (index * 100) + "%)";
    }, 3000);

});
</script>

<script>
// Modal open
function openModal(src) {
    document.getElementById('modalImage').src = src;
    document.getElementById('zxqModal').style.display = 'flex';
}

// Modal close
function closeModal() {
    document.getElementById('zxqModal').style.display = 'none';
}

// Background click to close
document.getElementById('zxqModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeModal();
    }
});

function openImage(src){
document.getElementById("popup").style.display="flex";
document.getElementById("popupImg").src=src;
}


function openProject(src){
event.preventDefault();

document.getElementById("popup").style.display="flex";
document.getElementById("popupImg").src=src;
}


function closePopup(){
document.getElementById("popup").style.display="none";
}


document.getElementById("popup").onclick=function(e){
if(e.target.id==="popup"){
closePopup();
}
}
</script>



@endsection