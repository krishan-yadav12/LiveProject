<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Brahmbhatt Consultancy</title>
    <link rel="icon" type="image/png" href="{{ asset('User/image/logo.PNG') }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Poppins', sans-serif;
        }

        body{
            min-height:100vh;
            background:#f3f4f6;
            padding:20px;
        }

        /* ===== HEADER ===== */
        .header {
            max-width: 1200px;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .back-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 18px;
            background: #fff;
            color: #374151;
            border: 1px solid #d1d5db;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        .back-btn:hover {
            background: #f3f4f6;
            transform: translateY(-2px);
            border-color: #9ca3af;
        }

        /* ===== FORM WRAPPER ===== */
        .project-wrapper{
            width:100%;
            max-width:900px;
            margin: 0 auto;
            background:#ffffff;
            padding:35px;
            border-radius:25px;
            box-shadow:0 15px 40px rgba(0,0,0,0.15);
            border:1px solid #e5e7eb;
        }

        .project-wrapper h1{
            font-size:26px;
            font-weight:800;
            margin-bottom:30px;
            color:#111827;
            text-align:center;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
        }

        /* ===== FORM GRID ===== */
        .project-form{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
            gap:22px;
        }

        .form-group{
            display:flex;
            flex-direction:column;
        }

        .form-group.full{
            grid-column:1/-1;
        }

        .form-group label{
            font-size:14px;
            font-weight:600;
            margin-bottom:8px;
            color:#374151;
        }

        .form-group input,
        .form-group textarea,
        .form-group select{
            padding:13px 15px;
            border-radius:14px;
            border:1px solid #d1d5db;
            font-size:14px;
            transition:0.3s;
            resize:none;
            width: 100%;
        }

        .form-group textarea{
            min-height:120px;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus{
            outline:none;
            border-color:#ff6b6b;
            box-shadow:0 0 0 3px rgba(255,107,107,0.25);
        }

        /* ===== BUTTONS ===== */
        .submit-btn{
            margin-top:10px;
            padding:15px;
            border:none;
            border-radius:16px;
            background:#ff6b6b;
            color:#fff;
            font-size:16px;
            font-weight:700;
            cursor:pointer;
            transition:0.3s;
            width: 100%;
        }

        .submit-btn i{
            margin-right:6px;
        }

        .submit-btn:hover{
            background:#e85050;
            transform:translateY(-3px);
        }

        .edit-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            background: #3b82f6;
            color: white;
            border-radius: 12px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .edit-btn:hover {
            background: #2563eb;
            transform: translateY(-2px);
        }

        /* ===== PROJECT TABLE ===== */
        .project-table-wrapper{
            margin-top:40px;
        }

        .project-table-wrapper h2{
            font-size:20px;
            font-weight:700;
            margin-bottom:18px;
            color:#111827;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .project-table{
            width:100%;
            border-collapse:collapse;
            font-size:14px;
            background:#ffffff;
            border-radius:15px;
            overflow:hidden;
            box-shadow:0 10px 25px rgba(0,0,0,0.08);
        }

        .project-table thead{
            background:#f9fafb;
        }

        .project-table th,
        .project-table td{
            padding:14px 16px;
            text-align:left;
            border-bottom:1px solid #e5e7eb;
            vertical-align:top;
        }

        .project-table th{
            font-weight:700;
            color:#374151;
        }

        .project-table td{
            color:#4b5563;
        }

        .project-table img{
            width:55px;
            height:55px;
            object-fit:cover;
            border-radius:10px;
            border:1px solid #e5e7eb;
            cursor:pointer;
            transition: transform 0.3s;
        }

        .project-table img:hover{
            transform: scale(1.08);
        }

        .project-table tr:hover{
            background:#fef2f2;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        /* ===== IMAGE PREVIEW MODAL ===== */
        .image-modal{
            position:fixed;
            inset:0;
            background:rgba(0,0,0,0.85);
            display:none;
            align-items:center;
            justify-content:center;
            z-index:9999;
        }

        .image-modal img{
            max-width:92%;
            max-height:92%;
            border-radius:20px;
            box-shadow:0 25px 60px rgba(0,0,0,0.6);
        }

        .image-modal span{
            position:absolute;
            top:25px;
            right:35px;
            font-size:38px;
            color:#fff;
            cursor:pointer;
            font-weight:bold;
            text-shadow: 0 2px 10px rgba(0,0,0,0.5);
        }

        .delete-btn{
            display:inline-flex;
            align-items: center;
            gap: 5px;
            padding:6px 14px;
            font-size:13px;
            color:#dc2626;
            background:#fee2e2;
            border-radius:12px;
            text-decoration:none;
            font-weight:600;
            transition:0.3s ease;
            border:1px solid #fecaca;
        }

        .delete-btn:hover{
            background:#dc2626;
            color:#fff;
            border-color:#dc2626;
            transform:scale(1.05);
        }

        /* ===== RESPONSIVE DESIGN ===== */
        @media(max-width:768px){
            .project-wrapper{
                padding:25px 20px;
                border-radius:20px;
            }
            
            .project-wrapper h1{
                font-size:23px;
            }

            .header {
                padding: 0 10px;
            }

            .project-table{
                font-size:13px;
            }

            .project-table th,
            .project-table td{
                padding:12px 10px;
            }

            .project-table img{
                width:45px;
                height:45px;
            }
        }

        @media(max-width:576px){
            body{
                padding:15px;
            }
            
            .project-wrapper{
                padding:20px 15px;
            }

            .project-wrapper h1{
                font-size:21px;
            }

            .project-form{
                gap:18px;
            }

            .submit-btn{
                padding:14px;
                font-size:15px;
            }
        }

        /* For very small screens - make table scrollable horizontally */
        @media(max-width:480px){
            .project-table-wrapper {
                overflow-x: auto;
            }
            
            .project-table {
                min-width: 800px;
            }
        }
.delete-modal{
    position:fixed;
    inset:0;
    background:rgba(0,0,0,0.5);
    display:none;
    align-items:center;
    justify-content:center;
    z-index:9999;
}

.delete-box{
    background:#fff;
    padding:25px;
    border-radius:16px;
    width:90%;
    max-width:350px;
    text-align:center;
    box-shadow:0 20px 50px rgba(0,0,0,0.25);
    animation:popup 0.3s ease;
}

.delete-box h3{
    font-size:18px;
    margin-bottom:10px;
    color:#111827;
}

.delete-box p{
    font-size:14px;
    color:#6b7280;
    margin-bottom:20px;
}

.delete-actions{
    display:flex;
    justify-content:center;
    gap:10px;
}

.cancel-btn{
    padding:7px 14px;
    border:none;
    background:#e5e7eb;
    color:#374151;
    border-radius:10px;
    cursor:pointer;
    font-size:13px;
}

.confirm-btn{
    padding:7px 14px;
    background:#dc2626;
    color:#fff;
    border-radius:10px;
    text-decoration:none;
    font-size:13px;
}

.confirm-btn:hover{
    background:#b91c1c;
}

@keyframes popup{
    from{
        transform:scale(0.8);
        opacity:0;
    }
    to{
        transform:scale(1);
        opacity:1;
    }
}
.header{
    max-width:900px;
    margin:0 auto 20px;
}

.back-btn{
    display:inline-flex;
    align-items:center;
    gap:8px;
    padding:10px 16px;
    background:#fff;
    border:1px solid #d1d5db;
    border-radius:10px;
    color:#374151;
    font-size:14px;
    font-weight:600;
    box-shadow:0 2px 8px rgba(0,0,0,0.08);
    transition:0.3s;
}

.back-btn:hover{
    background:#f1f5f9;
    transform:translateY(-2px);
}
a{
    text-decoration:none;
}
    </style>
</head>
<body>

    <!-- Back Button Header -->
<div class="header">
    <a href="{{ route('Admin.Deshbourd') }}" class="back-btn">
        ← Back
    </a>
</div>

    <div class="project-wrapper">
        <h1><i class="fa fa-image"></i> Add New Project</h1>

        <form action="{{route('Admin.GetProject')}}" method="post" enctype="multipart/form-data" class="project-form">
            @csrf

            <div class="form-group full">
                <label>Project Image</label>
                <input type="file" name="image" accept="image/png, image/jpeg, image/jpg, image/webp">
            </div>

            <div class="form-group full">
                <label>Project Name</label>
                <input type="text" name="project_name" placeholder="Enter project name">
            </div>

            <div class="form-group full">
                <label>City</label>
                <input type="text" name="city" placeholder="Enter project city">
            </div>

            
<div class="form-group full">
    <label>Project Status</label>
    <select name="status">
        <option value="">Select Project Status</option>
        <option value="Successful Completions">Successful Completions</option>
        <option value="Ongoing Projects">Ongoing Projects</option>
        <option value="Under Planning Projects">Under Planning Projects</option>
    </select>
</div>

            <div class="form-group full">
                <label>Select Category</label>
                <select name="category_id">
                    <option value="">-- Select Category --</option>
                    @foreach($category as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->category }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group full">
                <label>Project Details</label>
                <textarea name="project_details" placeholder="Enter project details"></textarea>
            </div>

            <div class="form-group full">
                <button type="submit" class="submit-btn">
                    <i class="fa fa-plus"></i> Add Project
                </button>
            </div>

        </form>

        <!-- Project List Table -->
        <div class="project-table-wrapper">
            <h2><i class="fa fa-list"></i> Project List</h2>

            <table class="project-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Category</th>
                        <th>Image</th>
                        <th>Project Name</th>
                        <th>city</th>
                        <th>status</th>
                        <th>Project Details</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($project as $data)
                    <tr>
                        <td>{{$data->id}}</td>
                        <td>{{$data->category_name}}</td>
                        <td>
                            <img src="{{ asset($data->image) }}" 
                                 onclick="openImage(this.src)" 
                                 alt="Project Image">
                        </td>
                        <td>{{$data->project_name}}</td>
                         <td>{{$data->city}}</td>
                          <td>{{$data->status}}</td>

                        <td style="max-width:300px; white-space:pre-wrap;">{{$data->project_details}}</td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{route('Admin.ProjectEdit', $data->id)}}" class="edit-btn">
                                    <i class="fa fa-edit"></i> Edit
                                </a>
                                
                                <a href="{{route('Admin.DeleteProject', $data->id)}}" 
                                    class="delete-btn" 
                                    onclick="openDeletePopup(this.href); return false;">
                                        <i class="fa fa-trash"></i> Delete
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
<div class="delete-modal" id="deleteModal">
    <div class="delete-box">
        <h3>Confirm Delete</h3>
        <p>Are you sure you want to delete this project?</p>

        <div class="delete-actions">
            <button onclick="closeDeletePopup()" class="cancel-btn">Cancel</button>
            <a href="#" id="confirmDeleteBtn" class="confirm-btn">Yes, Delete</a>
        </div>
    </div>
</div>
    <!-- IMAGE PREVIEW MODAL -->
    <div class="image-modal" id="imageModal">
        <span onclick="closeImage()">&times;</span>
        <img id="modalImage" src="">
    </div>

    <script>
        function openImage(src){
            document.getElementById('modalImage').src = src;
            document.getElementById('imageModal').style.display = 'flex';
        }

        function closeImage(){
            document.getElementById('imageModal').style.display = 'none';
        }

        // Close modal when clicking outside image
        document.getElementById('imageModal').addEventListener('click', function(e){
            if(e.target === this){
                closeImage();
            }
        });

        // Delete confirmation
      
        

        // Optional: Make table header sticky on scroll for better UX (if table is long)
        window.addEventListener('scroll', function() {
            // You can add more JS enhancements here if needed
        });
    </script>
<script>
function openDeletePopup(url){
    document.getElementById("deleteModal").style.display = "flex";
    document.getElementById("confirmDeleteBtn").href = url;
}

function closeDeletePopup(){
    document.getElementById("deleteModal").style.display = "none";
}
</script>
</body>
</html>