
@extends('User.UserLayout.main')
@section('title')
    About
    @endsection
@section('main-container')


<body>
<br>
    <!-- ===== HERO SECTION ===== -->
    <section class="career-hero">
        <div>
            <h1>Grow Your Career With Excellence</h1>
            <p>
                At <strong>Brahmbhatt Consultancy</strong>, we create an environment where
                talent meets opportunity. Work on impactful projects, learn from experts,
                and build a future driven by innovation and professionalism.
            </p>
        </div>
        <!-- ===== FIXED CALL BUTTON ===== -->
<a href="tel:+919376363264" class="fixed-call-btn">
    <i class="fa-solid fa-phone"></i>
    <span>Call Now</span>
</a>


        <!-- IMAGE 1 -->
        <img src="{{url('User/image/carir.png')}}" alt="Career at Brahmbhatt Consultancy">
    </section>

    <!-- ===== WHY WORK WITH US ===== -->
    <section class="why-us">
        <h2>Why Choose Brahmbhatt Consultancy</h2>

        <div class="why-grid">
            <div class="why-box">
                <h3>Career Growth</h3>
                <p>
                    Continuous learning, hands-on experience, and exposure to
                    real-world construction and consultancy projects.
                </p>
            </div>

            <div class="why-box">
                <h3>Expert Leadership</h3>
                <p>
                    Work alongside experienced architects, engineers, and consultants
                    who guide and mentor you.
                </p>
            </div>

            <div class="why-box">
                <h3>Professional Culture</h3>
                <p>
                    A respectful, transparent, and growth-oriented work culture
                    that values skills and dedication.
                </p>
            </div>
        </div>
    </section>

    <!-- ===== IMAGE 2 ===== -->
    <section class="career-image">
        <img src="{{url('User/image/carir2.png')}}" alt="Professional Work Environment">
    </section>

    <!-- ===== CAREER VALUES ===== -->
    <section class="career-values">
        <div class="career-values-inner">
            <h2>Build Your Future With Us</h2>

            <p>
                Brahmbhatt Consultancy believes in nurturing talent through
                responsibility, innovation, and professional ethics. We offer
                an environment where individuals are encouraged to take ownership
                of their work while continuously upgrading their skills.
            </p>

            <p>
                Our projects span residential, commercial, and consultancy services,
                giving team members exposure to real-world challenges and practical
                learning opportunities. We value dedication, creativity, and a
                problem-solving mindset.
            </p>

            <p>
                If you are passionate about architecture, construction planning,
                estimation, or project management, Brahmbhatt Consultancy provides
                the platform to transform your potential into long-term success.
            </p>
        </div>
    </section>
    

</body>
</html>
@endsection
