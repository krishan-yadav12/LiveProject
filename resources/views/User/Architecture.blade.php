@extends('User.UserLayout.main')
@section('title')
    About
    @endsection
@section('main-container')


<body>

    <div class="container">

        <section id="about">
            <h2>What Are Architecture Drawings?</h2>
            <p class="intro-text">Architectural drawings are precise technical illustrations that turn your ideas into reality. We deliver accurate, bank-approved sets with full budget estimation — perfect for home construction loans in Jaipur & Rajasthan.</p>
            <p>Our drawings follow international standards: proper scales, clear annotations, cross-references, and essential views like plans, elevations, sections, and 3D visuals.</p>
        </section>

        <section id="types">
            <h2>Key Types of Architectural Drawings</h2>
            <ul class="services-list">
                <li><strong>Site Plan</strong> — Complete layout with boundaries, access, and surroundings</li>
                <li><strong>Floor Plan</strong> — Room-by-room layout, dimensions, doors, windows & flow</li>
                <li><strong>Elevations</strong> — Exterior views (front, side, rear) showing facade design</li>
                <li><strong>Sections</strong> — Vertical cuts revealing structure, heights & materials</li>
                <li><strong>3D Views & Renderings</strong> — Realistic visuals to experience the design</li>
                <li><strong>Detail Drawings</strong> — Fine details for stairs, kitchens, bathrooms, joinery</li>
            </ul>
        </section>

        <section id="gallery">
            <h2>Sample Projects & Drawings</h2>
            <div class="gallery">
                <img src="https://www.truoba.com/wp-content/uploads/2021/11/Truoba-320-house-plan.jpg" alt="Modern Residential Floor Plan">
                <img src="https://wpmedia.roomsketcher.com/content/uploads/2022/01/06154622/3d-floor-pla-yellow.jpg" alt="Contemporary 3D Floor Plan">
                <img src="https://www.truoba.com/wp-content/uploads/2022/10/Truoba-Class-422-house-elevations.jpg" alt="Modern House Elevation">
                <img src="https://www.truoba.com/wp-content/uploads/2022/09/Truoba-622-house-elevations.jpg" alt="Mid-Century Modern Elevation">
                <img src="https://images.squarespace-cdn.com/content/v1/53220da7e4b0a36f3b8099d9/1506537091387-5PLCZHF20HKY14YKKUOF/section" alt="Detailed Architectural Section">
                <img src="https://architizer-prod.imgix.net/media/1471786473914LTL_ParkTower_09.jpg?fit=max&w=1680&q=60&auto=format&auto=compress&cs=strip" alt="Building Section Drawing">
                
            </div>
            <p style="text-align:center; margin-top:2.5rem; font-style:italic; color:var(--gray); font-size: clamp(0.95rem, 2.5vw, 1.05rem);">
                More high-quality samples available — contact us for your project!
            </p>
        </section>

        <section id="services">
            <h2>Our Specialized Services</h2>
            <ul class="services-list">
                <li>Residential House Plans & Detailed Drawings</li>
                <li>Home Construction Loan Approval Drawing Sets</li>
                <li>Accurate Budget Estimation & Cost Breakdown</li>
                <li>High-Resolution 3D Exterior & Interior Renderings</li>
                <li>Coordination with Structural & MEP Drawings</li>
                <li>Fast Delivery for Projects in Jaipur & Rajasthan</li>
            </ul>
        </section>

    </div>

</body>
</html>
@endsection