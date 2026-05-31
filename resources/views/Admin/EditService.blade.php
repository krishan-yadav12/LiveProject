<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Brahmbhatt Consultancy</title>
    <link rel="icon" type="image/png" href="{{ asset('User/image/logo.PNG') }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
 <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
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
            background:#ffffff;
            padding:35px;
            border-radius:25px;
            box-shadow:0 15px 40px rgba(0,0,0,0.15);
            border:1px solid #e5e7eb;
        }

        .service-wrapper h1{
            font-size:26px;
            font-weight:800;
            margin-bottom:30px;
            color:#111827;
            text-align:center;
        }

        .service-form{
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

        .form-group input{
            padding:13px 15px;
            border-radius:14px;
            border:1px solid #d1d5db;
            font-size:14px;
            transition:0.3s;
        }

        .form-group input:focus{
            outline:none;
            border-color:#ff6b6b;
            box-shadow:0 0 0 3px rgba(255,107,107,0.25);
        }

        .submit-btn{
            margin-top:10px;
            padding:15px;
            border:none;
            border-radius:16px;
            background:#2563eb;
            color:#fff;
            font-size:16px;
            font-weight:700;
            cursor:pointer;
            transition:0.3s;
        }

        .submit-btn:hover{
            background:#1e40af;
            transform:translateY(-3px);
        }

        /* Image Preview */
        .current-image{
            margin-bottom:15px;
        }
        .current-image img{
            width:120px;
            height:120px;
            object-fit:cover;
            border-radius:12px;
            border:2px solid #e5e7eb;
        }

        .header{
            max-width:950px;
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

        @media(max-width:576px){
            .service-wrapper{
                padding:25px 20px;
                border-radius:20px;
            }
            .service-wrapper h1{
                font-size:23px;
            }
        }
    </style>
</head>
<body>

    <div class="service-wrapper">
        <div class="header">
            <a href="javascript:history.back()" class="back-btn">
                ← Back
            </a>
        </div>
        
        <h1><i class="fa fa-edit"></i> Update Service</h1>

        <form  action="javascript:void(0)" method="post" id="updatenow" enctype="multipart/form-data" class="service-form">
            @csrf
         

            <!-- Current Image Preview -->
            <div class="form-group full">
                <label>Current Service Image</label>
                <div class="current-image">
                    
                    @if($Edit->image)
                    
                        <img src="{{ asset($Edit->image) }}" alt="Service Image">
                    @else
                        <img src="https://via.placeholder.com/120" alt="No Image">
                    @endif

                </div>
            </div>

            <!-- New Image Upload -->
            <div class="form-group full">
                <label>New Service Image (Optional)</label>
                
                <input type="file" name="image" accept="image/png, image/jpeg, image/jpg, image/webp">
                <small style="color:#6b7280; margin-top:5px;">Upload new image if you want to change</small>
            </div>

            <div class="form-group full">
                <label>Service Title</label>
                <input type="hidden" name="id" value="{{$Edit->id}}">
                <input type="text" name="title" value="{{$Edit->title}}" placeholder="Enter service title" required>
            </div>

            <div class="form-group">
                <label>One Line</label>
                <input type="text" name="oneline" value="{{$Edit->oneline}}">
            </div>

            <div class="form-group">
                <label>Two Line</label>
                <input type="text" name="twoline" value="{{$Edit->twoline}}">
            </div>

            <div class="form-group">
                <label>Three Line</label>
                <input type="text" name="threeline" value="{{$Edit->threeline}}">
            </div>

            <div class="form-group">
                <label>Four Line</label>
                <input type="text" name="fourline" value="{{$Edit->fourline}}">
            </div>

            <div class="form-group">
                <label>Five Line</label>
                <input type="text" name="fiveline" value="{{$Edit->fiveline}}">
            </div>

            <div class="form-group">
                <label>Six Line</label>
                <input type="text" name="sixline" value="{{$Edit->sixline}}">
            </div>
            <div class="form-group">
                <label>Seven Line</label>
                <input type="text" name="sevenline" value="{{$Edit->sevenline}}">
            </div>                        

            <div class="form-group full">
                <button type="submit" class="submit-btn">
                    <i class="fa fa-save"></i> Update Service
                </button>
            </div>
        </form>
    </div>


   <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>

 <script>
$(document).ready(function() {
    $('#updatenow').on('submit', function(event) {
        event.preventDefault();

        var url = "{{route('Admin.UpdateService')}}";

        $.ajax({
            url: url,
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: new FormData(this),
            contentType: false,
            cache: false,
            processData: false,
            dataType: 'json',

            success: function(result) {

                if (result.status_code === 1) {

                    $('#updatenow').trigger("reset");

                    // ✅ Success Toast
                    Toastify({
                        text: result.message,
                        duration: 3000,
                        gravity: "top",
                        position: "right",
                        style:{
                            background:"green",
                            color: "white",
                        }
                    }).showToast(); // ❗ important

                                            setTimeout(function() {
                                window.location.href = result.redirect_url; // This will reload the page after 2 seconds
                            }, 1000);

                } else if (result.status_code === 2) {

                    Toastify({
                        text: result.message,
                        duration: 3000,
                        gravity: "top",
                        position: "right",
                        style:{
                            background:"orange",
                            color: "white",
                        }
                    }).showToast();

                } else {

                    Toastify({
                        text: result.message,
                        duration: 3000,
                        gravity: "top",
                        position: "right",
                        style:{
                            background:"red",
                            color: "white",
                        }
                    }).showToast();
                }
            },

            error: function(xhr, status, error) {
                console.error('AJAX Error:', error);

                Toastify({
                    text: 'An error occurred. Please try again.',
                    duration: 3000,
                    gravity: "top",
                    position: "right",
                    style:{
                        background:"red",
                        color: "white",
                    }
                }).showToast();
            }
        });
    });
});
</script>
</body>
</html>