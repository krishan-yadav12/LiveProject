<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Brahmbhatt Consultancy</title>
    <link rel="icon" type="image/png" href="{{ asset('User/image/logo.PNG') }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        a { text-decoration: none; }

        body {
            min-height: 100vh;
            display: flex;
            background: #f8fafc;
            color: #333;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: 265px;
            padding: 30px 20px;
            background: #1e2937;
            color: #fff;
            border-radius: 0 30px 30px 0;
            flex-shrink: 0;
            transition: all 0.3s ease;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            z-index: 1000;
            box-shadow: 4px 0 20px rgba(0,0,0,0.1);
        }

        .sidebar h2 {
            font-size: 28px;
            font-weight: 900;
            color: #ff6b6b;
            letter-spacing: -1px;
        }

        .sidebar span {
            font-size: 13px;
            opacity: 0.6;
            font-weight: 500;
        }

        .sidebar ul {
            list-style: none;
            margin-top: 50px;
        }

        .sidebar li {
            padding: 13px 18px;
            border-radius: 12px;
            margin-bottom: 8px;
            transition: all 0.3s ease;
            color: #cbd5e1;
        }

        .sidebar li a {
            display: flex;
            align-items: center;
            gap: 14px;
            width: 100%;
            color: inherit;
        }

        .sidebar li i {
            font-size: 19px;
            color: #ff6b6b;
            width: 22px;
        }

        .sidebar li:hover,
        .sidebar li.active {
            background: #ff6b6b;
            color: white;
            transform: translateX(8px);
        }

        /* Dropdown */
        .dropdown-toggle {
            display: flex;
            align-items: center;
            justify-content: space-between;
            cursor: pointer;
            width: 100%;
            padding: 13px 18px;
            border-radius: 12px;
        }

        .dropdown-toggle:hover {
            background: #334155;
        }

        .dropdown-menu {
            display: none;
            list-style: none;
            background: #334155;
            margin-top: 8px;
            margin-left: 38px;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }

        .dropdown-menu li {
            padding: 12px 0px;
        }

        .dropdown-menu li:hover {
            background: #475569;
        }

        .dropdown-menu li a {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #e2e8f0;
            width: 100%;
        }

        .dropdown.active .dropdown-menu {
            display: block;
        }

        .dropdown.active .fa-chevron-down {
            transform: rotate(180deg);
        }

        /* ===== MAIN ===== */
        .main {
            flex: 1;
            padding: 30px;
            margin-left: 265px;
            transition: margin-left 0.3s ease;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 20px;
            margin-bottom: 35px;
            border-bottom: 1px solid #e2e8f0;
            flex-wrap: wrap;
            gap: 15px;
        }

        .topbar h1 {
            font-size: 28px;
            font-weight: 700;
            color: #1e2937;
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .admin-profile img {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            border: 3px solid #ff6b6b;
        }

        /* Stats Cards */
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .stat-card {
            padding: 20px 22px;
            border-radius: 20px;
            background: white;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
            transition: all 0.4s ease;
        }

        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 35px rgba(0,0,0,0.12);
        }

        .stat-card i {
            font-size: 28px;
            margin-bottom: 12px;
        }

        .stat-card h3 {
            font-size: 14px;
            font-weight: 500;
            color: #64748b;
        }

        .stat-card p {
            font-size: 28px;
            font-weight: 800;
            color: #1e2937;
        }

        /* Table */
        .table-box {
            background: white;
            border-radius: 20px;
            padding: 28px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }

        .table-box h2 {
            margin-bottom: 22px;
            font-size: 22px;
            font-weight: 600;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th {
            background: #f8fafc;
            padding: 16px 12px;
            text-align: left;
            font-weight: 600;
        }

        table td {
            padding: 16px 12px;
            border-bottom: 1px solid #f1f5f9;
        }

        table tr:hover {
            background: #f8fafc;
        }

        .badge {
            padding: 6px 16px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 600;
        }

        .menu-toggle {
            display: none;
            font-size: 28px;
            cursor: pointer;
            color: #1e2937;
        }

        /* ================== RESPONSIVE DESIGN ================== */
        @media (max-width: 992px) {
            .sidebar {
                left: -280px;
                border-radius: 0 20px 20px 0;
            }
            .sidebar.active {
                left: 0;
            }
            .main {
                margin-left: 0;
                padding: 20px;
            }
            .menu-toggle {
                display: block;
            }
        }

        @media (max-width: 768px) {
            .stats {
                grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
                gap: 15px;
            }
            .stat-card {
                padding: 18px;
            }
            .stat-card p {
                font-size: 24px;
            }
        }

        @media (max-width: 576px) {
            .main {
                padding: 15px;
            }
            .table-box {
                padding: 18px;
            }
            table th, table td {
                padding: 12px 8px;
                font-size: 14px;
            }
            .topbar h1 {
                font-size: 24px;
            }
        }

        @media (max-width: 400px) {
            .sidebar {
                width: 240px;
            }
            .stats {
                grid-template-columns: 1fr;
            }
        }
        /* IMAGE ZOOM EFFECT */
.admin-profile img {
    cursor: pointer;
    transition: 0.3s;
}

/* MODAL BACKGROUND */
.img-modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.6);
    display: flex;
    align-items: center;
    justify-content: center;
    visibility: hidden;
    opacity: 0;
    transition: 0.4s ease;
    z-index: 2000;
}

/* ACTIVE MODAL */
.img-modal.active {
    visibility: visible;
    opacity: 1;
}

/* ZOOM IMAGE */
.img-modal img {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    border: 5px solid #fff;
    object-fit: cover;
    transform: scale(0.5);
    transition: 0.4s ease;
}

/* ZOOM IN EFFECT */
.img-modal.active img {
    width: 350px;   /* yaha 200-300 adjust kar sakte ho */
    height: 350px;
    transform: scale(1);
}



.small-popup {
    border-radius: 10px !important;
}

.small-title {
    font-size: 16px !important;   /* 👈 chhota title */
}

.small-text {
    font-size: 13px !important;   /* 👈 chhota text */
}

.small-btn {
    font-size: 12px !important;   /* 👈 button text */
    padding: 6px 10px !important; /* 👈 button height kam */
}

/* Hide Message Styles */
.message-container {
    display: flex;
    align-items: center;
    gap: 8px;
}

.message-text {
    display: none;
    color: #333;
    word-break: break-word;
}

.message-text.show {
    display: inline;
}

.hide-icon {
    color: #ff6b6b;
    cursor: pointer;
    font-size: 18px;
    transition: all 0.3s ease;
}

.hide-icon:hover {
    color: #e63939;
    transform: scale(1.2);
}

    </style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar" id="sidebar">
    <h2>BRAHMBHATT</h2>
    <span>ADMIN PANEL</span>

    <ul>
        <li class="active">
            <a href="{{route('Admin.Deshbourd')}}"><i class="fa fa-gauge"></i> Dashboard</a>
        </li>

        <li class="dropdown" id="categoryDropdown">
            <div class="dropdown-toggle">
                <a href="#" style="flex:1; display:flex; align-items:center; gap:14px;">
                    <i class="fa fa-folder"></i> Category
                </a>
                <i class="fa fa-chevron-down" style="transition:0.3s;"></i>
            </div>
            <ul class="dropdown-menu">
                <li><a href="{{route('Admin.category')}}"><i class="fa fa-plus"></i> Add Product Category</a></li>
                <li><a href="{{route('Admin.CityCategory')}}"><i class="fa fa-plus"></i> Add City Category</a></li>
                <li><a href="{{route('Admin.StatusCategory')}}"><i class="fa fa-plus"></i> Add Status Category</a></li>
            </ul>
        </li>

        <li><a href="#"><i class="fa fa-user"></i> Users</a></li>
        <li><a href="{{route('Admin.Service')}}"><i class="fa fa-briefcase"></i> Services</a></li>
        <li><a href="{{route('Admin.Project')}}"><i class="fa fa-image"></i> Projects</a></li>
        <li><a href="{{route('Admin.CityProject')}}"><i class="fa fa-envelope"></i> City Project</a></li>
        <li><a href="{{route('Admin.StatusProject')}}"><i class="fa fa-envelope"></i> Status Project</a></li>
        <li><a href="{{route('Admin.Clients')}}"><i class="fa fa-envelope"></i>Add Clients</a></li>
        <li><a href="#"><i class="fa fa-envelope"></i>UserEmail</a></li>
        <li><a href="#"><i class="fa fa-gear"></i> Settings</a></li>
     
<li>
    <form id="logoutForm" action="{{route('Admin.Logout')}}" method="POST" style="display:inline;">
        @csrf
        <button type="button" onclick="confirmLogout()" style="background:none;border:none;color:inherit;cursor:pointer;">
            <i class="fa fa-right-from-bracket"></i> Logout
        </button>
    </form>
</li>
    </ul>
</div>

<!-- MAIN CONTENT -->
<div class="main">
    <div class="topbar">
        <i class="fa fa-bars menu-toggle" id="menu-toggle"></i>
        <h1>Admin Dashboard</h1>
       <div class="admin-profile">
    <img src="{{url('User/image/41.DNG')}}" alt="" id="adminImg">
    <span>Admin</span>
</div>
    </div>

    <div class="stats">
        <div class="stat-card">
            <i class="fa fa-users"></i>
            <h3>Total Users</h3>
             <p>{{ DB::table('users')->count() }}</p>
        </div>
        <div class="stat-card">
            <i class="fa fa-briefcase"></i>
            <h3>Services</h3>
            <p>6</p>
        </div>
        @php
            $totalProjects = DB::table('statusproject')->count();
        @endphp

        <div class="stat-card">
            <i class="fa fa-image"></i>
            <h3>Projects</h3>
            
            <p>{{ $totalProjects }}</p>
            
        </div>
        @php
            $totalEnquiries = DB::table('enquiries')->count();
        @endphp

        <div class="stat-card">
            <i class="fa fa-envelope"></i>
            <h3>Enquiries</h3>

            <p>{{ $totalEnquiries }}</p>

        </div>
        
    </div>


   
    <div class="table-box">
        <h2>Latest Enquiries</h2>
        <table>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Mobile</th>
                <th>Message</th>
                <th>Action</th>
            </tr>
             @foreach($inquiredy as $data)
            <tr>
                <td>{{$data->name}}</td>
                <td>{{$data->email}}</td>
                <td>{{$data->phone}}</td>
                <td>
                    <div class="message-container">
                        <span class="hide-icon" onclick="toggleMessage(this)" title="Click to show/hide message">
                            <i class="fa fa-eye-slash"></i>
                        </span>
                        <span class="message-text">{{$data->message}}</span>
                    </div>
                </td>
                <td><a href="{{route('Admin.Enquiries', $data->id)}}">
                    <span class="badge" style="background:red;color:white;">Delete</span>
                </td>
            </tr>
            @endforeach
        </table>
    </div>
</div>
<!-- IMAGE ZOOM MODAL -->
<div class="img-modal" id="imgModal">
    <img id="zoomImg">
</div>
<script>
    // Mobile Menu Toggle
    const toggleBtn = document.getElementById('menu-toggle');
    const sidebar = document.getElementById('sidebar');

    toggleBtn.addEventListener('click', () => {
        sidebar.classList.toggle('active');
    });

    // Close sidebar when clicking outside
    document.addEventListener('click', function(event) {
        if (window.innerWidth <= 992) {
            if (!sidebar.contains(event.target) && !toggleBtn.contains(event.target)) {
                sidebar.classList.remove('active');
            }
        }
    });

    // Category Dropdown (Improved)
    const dropdown = document.getElementById('categoryDropdown');
    
    dropdown.addEventListener('click', function(e) {
        if (e.target.closest('.dropdown-toggle')) {
            e.preventDefault();
            dropdown.classList.toggle('active');
        }
    });
</script>

<script>
    // IMAGE ZOOM
const adminImg = document.getElementById('adminImg');
const imgModal = document.getElementById('imgModal');
const zoomImg = document.getElementById('zoomImg');

adminImg.addEventListener('click', () => {
    zoomImg.src = adminImg.src;
    imgModal.classList.add('active');
});

// CLICK OUTSIDE TO CLOSE
imgModal.addEventListener('click', () => {
    imgModal.classList.remove('active');
});
</script>

<script>
// Hide/Show Message Function
function toggleMessage(icon) {
    const messageText = icon.parentElement.querySelector('.message-text');
    
    if (messageText.classList.contains('show')) {
        messageText.classList.remove('show');
        icon.innerHTML = '<i class="fa fa-eye-slash"></i>';
        icon.title = "Click to show message";
    } else {
        messageText.classList.add('show');
        icon.innerHTML = '<i class="fa fa-eye"></i>';
        icon.title = "Click to hide message";
    }
}

// By default all messages are hidden (only admin can see by clicking eye icon)
</script>

<script>
function confirmLogout() {
    Swal.fire({
        title: "Logout?",
        text: "Logout now?",
        icon: "warning",
        width: "260px",              // 👈 aur chhota width
        padding: "0.8em",            // 👈 height kam
        showCancelButton: true,
        confirmButtonText: "Yes",
        cancelButtonText: "No",
        confirmButtonColor: "#ff4757",
        cancelButtonColor: "#6c757d",
        customClass: {
            popup: 'small-popup',   // 👈 custom CSS
            title: 'small-title',
            htmlContainer: 'small-text',
            confirmButton: 'small-btn',
            cancelButton: 'small-btn'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('logoutForm').submit();
        }
    });
}
</script>
</body>
</html>