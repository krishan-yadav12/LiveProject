 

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
<!-- header part end  -->

<div class="main-point-row">
    <div class="left-part">
        <img src="{{url('User/image/mainimage.jpeg')}}" width="100%" height="100%" alt="">
    </div>
    <div class="right-part">
        <div class="right-overly">
            <h2>BRAHMBHATT CONSULTANCY</h2>
            <div class="scroll-img-row">
                <div class="modern-slider">
                    <div class="slides">
                        <img src="{{url('User/image/imagee.jpg')}}" width="100%" height="100%" alt="">
                        <img src="{{url('User/image/br1.jpg')}}" alt="">
                        <img src="{{url('User/image/sir.jpg')}}" alt="">
                    </div>
                    <button class="nav prev">‹</button>
                    <button class="nav next">›</button>
                    <div class="dots">
                        <span class="dot" data-index="0"></span>
                        <span class="dot" data-index="1"></span>
                        <span class="dot" data-index="2"></span>
                    </div>
                </div>
            </div>
            <div class="slider-below-text">
                Transforming Visions into Reality
                <span>Expert solutions in business, finance & legal consultancy</span>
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
                    <li>{{$data->oneline}}</li>
                    <li>{{$data->twoline}}</li>
                    <li>{{$data->threeline}}</li>
                    <li>{{$data->fourline}}</li>
                    <li>{{$data->fiveline}}</li>
                </ul>             
            </div>            
        </div>  
     @endforeach
    
    </div>
</section>




<!-- OUR PROJECTS SECTION -->
<section class="our-projects">
    <h2> Projects</h2>

    <div class="projects-grid">
  @foreach($project as $data)
        <div class="project-card">
            <img src="{{$data->image}}" alt="Project 1">
            <div class="project-info">
                <h3>{{$data->project_name}}</h3>
                <span>{{$data->project_details}}</span>
            </div>
        </div>
   @endforeach
    </div>
</section>

<!-- IMAGE PREVIEW MODAL -->
<div class="project-preview">
    <span class="close-preview">&times;</span>
    <img src="" alt="Preview">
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
@endsection