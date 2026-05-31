<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>brahmbhattconsultancy</title>
    <link rel="icon" type="image/png" href="{{ asset('User/image/logo.PNG') }}">
    <link rel="stylesheet" href="{{url('User/css/custom.css')}}">
  
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" 
          integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" 
          crossorigin="anonymous" referrerpolicy="no-referrer" />
          <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
              <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<div class="main-deshbord">
    <div class="menu">
        <div class="mobile-menu-btn">
    <i class="fa-solid fa-bars"></i>
</div>

   <div class="left-title">
    <h2>
        BRAHMBHATT CONSULTANCY 
        <span class="reg">®</span>
    </h2>
    <span> ARCHITECT AND ENGINEER'S</span>
</div>
        <div class="right-nev">
            <ul>
               <li><a href="{{route('User.home')}}">Home</a></li>
               <li><a href="{{route('User.About')}}">About Us</a></li>
               <li class="has-dropdown">services <span><i class="fa-solid fa-caret-down"></i></span>
                    <ul class="dropdown">
                      <li><a href="{{route('User.Servay')}}">Plotting, TS Survey & Land Scaping work</a></li>
                      
                      <li><a href="{{route('User.Architecture')}}">Architecture Drawings</a></li>
                      <li><a href="{{route('User.Budget')}}">Budget Estimation</a></li>
                      <li><a href="{{route('User.BuildingConstructio')}}">Building Construction Structure Consultancy</a></li>
                      <li><a href="{{route('User.Kitchen')}}">Modular Kitchen / Furniture</a></li>
                      <li><a href="{{route('User.PMC')}}">Project Management Consultancy (PMC)</a></li>
                      <li><a href="{{route('User.BuildingMaterials')}}">Building Materials & Sanitation</a></li>
                      <li><a href="{{route('User.FalseCeiling')}}">False Ceiling & Wallpaper</a></li>
                      <li><a href="{{route('User.HomeLoan')}}">Finance (Home Loan)</a></li>
                      <li><a href="">Finance (Home Loan)</a></li>
                    </ul>
               </li>
               <li><a href="{{route('User.Gallery')}}">Gallery</a></li>
               <li><a href="{{route('User.Career')}}">Career</a></li>
               <li><a href="{{route('User.Contact')}}">Contact us</a></li>
  

<li style="position: relative;">
    <a href="#" id="iconClick">
        <i class="fa-solid fa-registered register-icon"></i>
    </a>

    <div id="menuBox" class="menu-box">
        <a href="{{route('User.Register')}}" class="menu-btn">Register</a>
        <form action="{{ route('User.Logout') }}" method="POST">
    @csrf
    <button type="submit" class="menu-btn">Logout</button>
</form>
    </div>
</li>
                 <li><a href="contact.html"></a></li>
               
            </ul>
        </div>
    </div>

<a href="tel:+919376363264" class="fixed-call-btn">
    <i class="fa-solid fa-phone"></i>
    <span>Call Now</span>
</a>