@extends('User.UserLayout.main')
@section('title')
    About
    @endsection
@section('main-container')


<body>

    <!-- ===== HERO SECTION ===== -->
    <section class="hero">
        <div>
            <h1>Accurate Budget Estimation & Cost Planning</h1>
            <p>
                Elite Surveys & Landscapes — Transparent architectural budget estimation, preliminary cost analysis, detailed BOQ, and realistic construction budgeting for residential, commercial & township projects in Jaipur & Rajasthan.
            </p>
        </div>

     

        <img src="{{url('User/image/budget.jpg')}}" alt="Architect discussing budget estimation with cost charts and plans">
    </section>

    <!-- ===== OUR SERVICES ===== -->
    <section class="services">
        <h2>Our Budget Estimation Services</h2>

        <div class="services-grid">

            <div class="service-box">
                <div class="service-icon"><i class="fas fa-calculator"></i></div>
                <h3>Preliminary Budget Estimation</h3>
                <p>
                    Early-stage cost forecasting based on concept sketches, site area, and client requirements — helping you align design vision with realistic financial planning from day one.
                </p>
            </div>

            <div class="service-box">
                <div class="service-icon"><i class="fas fa-file-invoice-dollar"></i></div>
                <h3>Detailed BOQ & Cost Breakdown</h3>
                <p>
                    Item-wise Bill of Quantities (BOQ), material + labour + overhead costing, and accurate quantity take-offs for complete transparency before construction begins.
                </p>
            </div>

            <div class="service-box">
                <div class="service-icon"><i class="fas fa-chart-line"></i></div>
                <h3>Cost Planning & Value Engineering</h3>
                <p>
                    Optimize project costs without compromising quality — identify savings, suggest alternatives, and prepare phased budgets for better financial control.
                </p>
            </div>

          

        </div>
    </section>


    <!-- ===== WHY CHOOSE US ===== -->
    <section class="about">
        <div class="about-inner">
            <h2>Why Choose Us for Budget Estimation?</h2>

            <p>
                With years of combined experience in land surveying, township plotting, and premium landscaping in Jaipur & Rajasthan — we bring unmatched field knowledge to deliver realistic, transparent, and accurate budget estimations.
            </p>

            <p>
                From initial concept costing to final BOQ and cost control — every estimate is prepared with client priorities in mind, using current market rates, local material pricing, and proven cost-saving strategies.
            </p>

            <p>
                Avoid budget overruns and make confident decisions. Contact us today for a no-obligation preliminary budget discussion or site visit — get clarity before you start designing or building!
            </p>
        </div>
    </section>

</body>
</html>
@endsection