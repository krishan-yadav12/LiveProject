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
            display:flex;
            align-items:center;
            justify-content:center;
            background: linear-gradient(135deg, #1f2937, #111827);
        }

        .login-box{
            width:100%;
            max-width:420px;
            background: rgba(255,255,255,0.08);
            backdrop-filter: blur(15px);
            border-radius:20px;
            padding:35px 30px;
            box-shadow:0 20px 45px rgba(0,0,0,0.4);
            color:#fff;
        }

        .login-box h2{
            text-align:center;
            font-size:28px;
            font-weight:800;
            margin-bottom:8px;
            color:#ff6b6b;
        }

        .login-box p{
            text-align:center;
            font-size:14px;
            opacity:0.8;
            margin-bottom:30px;
        }

        .input-group{
            margin-bottom:22px;
            position:relative;
        }

        .input-group i{
            position:absolute;
            top:50%;
            left:14px;
            transform:translateY(-50%);
            color:#ff6b6b;
            font-size:16px;
        }

        .input-group input{
            width:100%;
            padding:14px 14px 14px 44px;
            border-radius:12px;
            border:none;
            outline:none;
            font-size:15px;
            background:rgba(255,255,255,0.15);
            color:#fff;
        }

        .input-group input::placeholder{
            color:#ddd;
        }

        .remember{
            display:flex;
            justify-content:space-between;
            align-items:center;
            font-size:14px;
            margin-bottom:25px;
        }

        .remember label{
            display:flex;
            align-items:center;
            gap:6px;
            cursor:pointer;
        }

        .remember a{
            color:#ff6b6b;
            text-decoration:none;
        }

        .remember a:hover{
            text-decoration:underline;
        }

        .btn-login{
            width:100%;
            padding:14px;
            border:none;
            border-radius:14px;
            background: linear-gradient(135deg,#ff6b6b,#ff4757);
            color:#fff;
            font-size:16px;
            font-weight:700;
            cursor:pointer;
            transition:0.3s;
        }

        .btn-login:hover{
            transform:translateY(-2px);
            box-shadow:0 10px 25px rgba(255,107,107,0.5);
        }

        .footer-text{
            margin-top:25px;
            text-align:center;
            font-size:13px;
            opacity:0.7;
        }

        @media(max-width:480px){
            .login-box{
                padding:28px 22px;
            }
            .login-box h2{
                font-size:24px;
            }
        }
    </style>
</head>
<body>

<div class="login-box">
    <h2>BRAHMBHATT</h2>
    <p>Admin Panel Login</p>

    <form action="javascript:void(0)" method="post" id="Login">
        @csrf

        <div class="input-group">
            <i class="fa fa-envelope"></i>
            <input type="email" name="email" placeholder="Admin Email" required>
        </div>

        <div class="input-group">
            <i class="fa fa-lock"></i>
            <input type="password" name="password" placeholder="Password" required>
        </div>

        <div class="remember">
            <label>
                <input type="checkbox"> Remember me
            </label>
        </div>

        <button type="submit" class="btn-login">
            <i class="fa fa-right-to-bracket"></i> Login
        </button>
    </form>

    <div class="footer-text">
        © 2026 Brahmbhatt Consultancy
    </div>
</div>


    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>

      <script>
        $(document).ready(function() {
            $('#Login').on('submit', function(event) {
                event.preventDefault(); // Prevent default form submission
        
                var url = "{{ route('Admin.GetLogin') }}";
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
                            $('#Login').trigger("reset");
                            Toastify({
                                text: result.message,
                                duration: 3000,
                                gravity: "top",
                                position: "right",
                                style:{
                                    background:"green",
                                    color: "white",
                                }
                            }).showToast();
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
                                    background:"red",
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
