<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Brahmbhatt Consultancy</title>
    <link rel="icon" type="image/png" href="{{ asset('User/image/logo.PNG') }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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
            display:flex;
            justify-content:center;
            align-items:center;
            padding:20px;
        }

        .service-wrapper{
            width:100%;
            max-width:950px;
            background:#fff;
            padding:35px;
            border-radius:20px;
            box-shadow:0 15px 40px rgba(0,0,0,0.1);
        }

        h1{
            text-align:center;
            margin-bottom:25px;
            color: #1e3a8a;
        }

        .service-form{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
            gap:20px;
        }

        .form-group{
            display:flex;
            flex-direction:column;
        }

        .form-group.full{
            grid-column:1/-1;
        }

        label{
            margin-bottom:6px;
            font-weight:600;
            color: #374151;
        }

        input, select, textarea{
            padding:12px;
            border:1px solid #ccc;
            border-radius:10px;
            font-size:14px;
            transition: all 0.3s;
        }

        input:focus, select:focus, textarea:focus{
            outline:none;
            border-color:#2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        textarea{
            resize:none;
            height:120px;
        }

        .submit-btn{
            padding:14px;
            border:none;
            background:#2563eb;
            color:#fff;
            border-radius:12px;
            cursor:pointer;
            font-weight:600;
            font-size:16px;
            transition: all 0.3s;
        }

        .submit-btn:hover{
            background:#1e40af;
            transform: translateY(-2px);
        }

        .current-image img{
            width:130px;
            height:130px;
            border-radius:10px;
            object-fit:cover;
            border: 3px solid #e5e7eb;
        }

        .back-btn{
            display:inline-block;
            margin-bottom:15px;
            text-decoration:none;
            color:#4b5563;
            font-weight:500;
        }

        .back-btn:hover{
            color:#1e40af;
        }
    </style>
</head>

<body>

<div class="service-wrapper">

    <a href="javascript:history.back()" class="back-btn">← Back</a>

    <h1><i class="fa fa-edit"></i> Update Service</h1>

    <form action="{{ route('Admin.NowUpdateProduct') }}" method="POST" enctype="multipart/form-data" class="service-form">
        @csrf

        <!-- Hidden ID -->
        <input type="hidden" name="id" value="{{ $Edit->id }}">

        <!-- Current Image -->
        <div class="form-group full">
            <label>Current Image</label>
            <div class="current-image">
                @if($Edit->image)
                    <img src="{{ asset($Edit->image) }}" alt="Current Image">
                @else
                    <img src="https://via.placeholder.com/130x130?text=No+Image" alt="No Image">
                @endif
            </div>
        </div>

        <!-- Upload New Image -->
        <div class="form-group full">
            <label>New Image (Optional)</label>
            <input type="file" name="image" accept="image/jpeg,image/png,image/webp">
        </div>

        <!-- Project Name -->
        <div class="form-group full">
            <label>Project Name</label>
            <input type="text" name="project_name" value="{{ old('project_name', $Edit->project_name) }}" required>
        </div>

        <!-- Category -->
        <div class="form-group full">
            <label>Select Category</label>
            <select name="category_id" required>
                <option value="">-- Select Category --</option>
                @foreach($category as $cat)
                    <option value="{{ $cat->id }}" 
                        {{ old('category_id', $Edit->category_id) == $cat->id ? 'selected' : '' }}>
                        {{ $cat->category }}
                    </option>
                @endforeach
            </select>
        </div>


            <div class="form-group full">
                <label>City</label>
                <input type="text" name="city" value="{{$Edit->city}}"  placeholder="Enter project city ">
            </div>

<div class="form-group full">
    <label>Project Status</label>
    <select name="status" value="{{$Edit->status}}">
        <option value="">Select Project Status</option>
        <option value="Successful Completions">Successful Completions</option>
        <option value="Ongoing Projects">Ongoing Projects</option>
        <option value="Under Planning Projects">Under Planning Projects</option>
    </select>
</div>



        <!-- Project Details -->
        <div class="form-group full">
            <label>Project Details</label>
            <textarea name="project_details" required>{{ old('project_details', $Edit->project_details) }}</textarea>
        </div>

        <!-- Submit Button -->
        <div class="form-group full">
            <button type="submit" class="submit-btn">
                <i class="fa fa-save"></i> Update Service
            </button>
        </div>

    </form>

</div>

<!-- ====================== SweetAlert Script ====================== -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Success!',
        text: "{{ session('success') }}",
        timer: 2500,                    // 2.5 seconds tak dikhega
        timerProgressBar: true,
        showConfirmButton: false,
        position: 'top-end',
        toast: true,                    // Chhota toast style popup
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    }).then(() => {
        // Popup band hone ke baad redirect
        window.location.href = "{{ route('Admin.Project') }}";
    });
</script>
@endif

</body>
</html>