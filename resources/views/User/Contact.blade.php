@extends('User.UserLayout.main')
@section('title')
    About
    @endsection
@section('main-container')



<body>

    <!-- ===== HERO SECTION ===== -->

    <!-- ===== FIXED CALL BUTTON ===== -->
<a href="tel:+919376363264" class="fixed-call-btn">
    <i class="fa-solid fa-phone"></i>
    <span>Call Now</span>
</a>


    <!-- ===== CONTACT MAIN SECTION ===== -->
    <section class="contact-section">
        <div class="contact-container">

            <!-- Left - Info -->
            <div class="contact-info">

                <div class="info-box">
                    <h3>Our Office</h3>
                    <p>
     111/CS-53, Shree Balaji Tower-I, <br>

Near Bhairav Ji Circle, Sector-11, Pratap Nagar, <br>

Tonk Road, Jaipur,(Rajasthan)-302033 
                    </p>
                </div>

                <div class="info-box">
                    <h3>Contact Details</h3>
                    <p>
                        Phone: <a href="tel:+919876543210">+91 9376363264</a><br>
                        Email: <a href="brahmbhattconsultancy@gmail.com ">brahmbhattconsultancy@gmail.com </a><br>
                        Working Hours: Mon - Sat | 9:00 AM - 7:00 PM
                    </p>
                </div>

                <div class="info-box">
                    <h3>Location</h3>
                    <p>
                         <a href="">Jaipur, Rajasthan, India</a><br>
                       
                    </p>
                </div>

            </div>

            <!-- Right - Form -->
            <div class="contact-form">
                <h2>Send us a Message</h2>

                <form action="{{route('User.GetContact')}}" method="post">
                    @csrf
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" name="name" placeholder="Your name" required>
                        @error('name')
                    <span style="color:red;">{{ $message }}</span>
                       @enderror
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" placeholder="your.email@example.com" required>
                        @error('email')
                            <span style="color:red;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="number" id="phone" name="phone" placeholder="+91 ___________">
                        @error('phone')
                            <span style="color:red;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="message">Your Message</label>
                        <textarea id="message" name="message" placeholder="Tell us about your project or query..." required></textarea>
                        @error('message')
                            <span style="color:red;">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit" class="submit-btn">Send Message</button>
                </form>
            </div>

        </div>
    </section>
<section class="contact-section">

    <!-- Images - Modern overlapping -->
    <div class="image-side">
        <img src="{{url('User/image/2.PNG')}}" class="img1" alt="Architecture 1">
        <img src="{{url('User/image/28.jpeg')}}" class="img2" alt="Architecture 2">
        <img src="{{url('User/image/27.jpeg')}}" class="img3" alt="Architecture 3">
    </div>

    <!-- Only map - Glassmorphism container -->
    <div class="location-box">
        <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3503.456789012345!2d77.258888!3d28.553555!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390ce2e9c2f2c64d%3A0x8e2c9e2e2e2e2e2e!2sLotus+Temple%2C+New+Delhi!5e0!3m2!1sen!2sin!4v1730000000000" 
            allowfullscreen="" 
            loading="lazy" 
            referrerpolicy="no-referrer-when-downgrade">
        </iframe>
    </div>

</section>


    <section class="contact-hero">
        <img src="{{url('User/image/career3.png')}}" width="100%" height="100%" alt="Modern Professional Office Building">

       
    </section>
    <!-- ===== OFFICE MAP (replaced image) ===== -->
@if(session('success'))
<script>
Swal.fire({
    icon: 'success',
    title: 'Success',
    text: '{{ session('success') }}',
    confirmButtonColor: '#3085d6'
});
</script>
@endif

@if(session('error'))
<script>
Swal.fire({
    icon: 'error',
    title: 'Error',
    text: '{{ session('error') }}',
    confirmButtonColor: '#d33'
});
</script>
@endif
   
</body>
</html>

@endsection