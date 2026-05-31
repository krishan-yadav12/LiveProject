@extends('User.UserLayout.main')
@section('title')
    About
    @endsection
@section('main-container')



<body>
<br>
    <!-- ===== HERO SECTION ===== -->
    <section class="hero">
        <div>
            <h1>Precision Plotting, Survey & Luxury Landscaping</h1>
            <p>
                Elite Surveys & Landscapes — High-accuracy Total Station surveys, legal boundary demarcation, township plotting, and premium landscaping solutions across Jaipur & Rajasthan.
            </p>
        </div>


        <!-- Better hero image suggestion: Professional surveyor with total station in open land -->
        <img src="{{url('User/image/servay.png')}}" alt="Professional Land Surveyor using Total Station">
    </section>

    <!-- ===== OUR SERVICES ===== -->
    <section class="services">
        <h2>Our Core Services</h2>

        <div class="services-grid">

            <div class="service-box">
                <div class="service-icon"><i class="fas fa-map-marked-alt"></i></div>
                <h3>Plotting & Demarcation</h3>
                <p>
                    Precise land division, layout planning & boundary demarcation for township projects, residential & commercial developments using cutting-edge tools.
                </p>
            </div>

            <div class="service-box">
                <div class="service-icon"><i class="fas fa-drafting-compass"></i></div>
                <h3>Total Station Survey (TS Survey)</h3>
                <p>
                    High-precision electronic measurements of angles & distances. Ideal for CAD drawings, 2D/3D mapping, contour plans & accurate site documentation.
                </p>
            </div>

            <div class="service-box">
                <div class="service-icon"><i class="fas fa-landmark"></i></div>
                <h3>Boundary & Legal Land Survey</h3>
                <p>
                    Establish exact legal boundaries, resolve disputes, verify dimensions before buying/selling/developing — complete peace of mind with documented accuracy.
                </p>
            </div>

        </div>
    </section>

    <!-- ===== FEATURE IMAGE - Luxury Landscaping ===== -->
    <section class="feature-image">
        <!-- Modern luxury garden with Rajasthan touch (fountains, lighting, greenery) -->
        <img src="{{url('User/image/seray2.png')}}" alt="Luxury Modern Landscaping with Lighting & Garden Design">
    </section>

    <!-- ===== WHY CHOOSE US ===== -->
    <section class="about">
        <div class="about-inner">
            <h2>Why Elite Surveys & Landscapes?</h2>

            <p>
                Years of trusted expertise in Jaipur & Rajasthan combining Total Station technology with deep local field knowledge for fast, accurate, and transparent results.
            </p>

            <p>
                From large township plotting to boundary resolution and creating elegant, functional outdoor spaces — every project is executed with precision and client-first approach.
            </p>

            <p>
                Ready for accurate land definition or a stunning landscape transformation? Contact us for a no-obligation site visit & expert consultation today.
            </p>
        </div>
    </section>



</body>
</html>

@endsection