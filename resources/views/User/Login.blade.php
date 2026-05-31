<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Brahmbhatt Consultancy | Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">


    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
    <style>
        *{
            box-sizing:border-box;
        }
        body{
            margin:0;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg,#eef2f7,#ffffff);
            min-height:100vh;
            display:flex;
            align-items:center;
            justify-content:center;
        }

        .auth-box{
            background:#ffffff;
            width:430px;
            padding:35px 30px;
            border-radius:14px;
            box-shadow:0 20px 50px rgba(0,0,0,0.12);
        }

        .auth-box h2{
            text-align:center;
            margin:0;
            color:#2c3e50;
            font-size:26px;
            letter-spacing:.5px;
        }

        .auth-box p{
            text-align:center;
            font-size:14px;
            color:#6c757d;
            margin:8px 0 30px;
        }

        .auth-box form{
            display:flex;
            flex-direction:column;
            gap:15px;
        }

        .auth-box input{
            width:100%;
            padding:13px 14px;
            border-radius:9px;
            border:1px solid #dcdcdc;
            font-size:14px;
            transition:0.3s ease;
        }

        .auth-box input:focus{
            outline:none;
            border-color:#3498db;
            box-shadow:0 0 0 3px rgba(52,152,219,0.15);
        }

        .auth-box button{
            margin-top:10px;
            width:100%;
            padding:13px;
            background:linear-gradient(135deg,#3498db,#2980b9);
            border:none;
            border-radius:9px;
            color:#fff;
            font-size:16px;
            font-weight:600;
            cursor:pointer;
            transition:0.3s ease;
        }

        .auth-box button:hover{
            transform:translateY(-1px);
            box-shadow:0 10px 25px rgba(52,152,219,0.3);
        }

        .extra{
            display:flex;
            justify-content:space-between;
            align-items:center;
            font-size:13px;
            margin-top:5px;
            color:#555;
        }

        .extra label{
            display:flex;
            align-items:center;
            gap:6px;
            cursor:pointer;
        }

        .extra a{
            text-decoration:none;
            color:#3498db;
            font-weight:500;
        }

        .extra a:hover{
            text-decoration:underline;
        }

        .link{
            text-align:center;
            margin-top:22px;
            font-size:14px;
            color:#555;
        }

        .link a{
            color:#3498db;
            text-decoration:none;
            font-weight:600;
        }

        .link a:hover{
            text-decoration:underline;
        }

        @media(max-width:480px){
            .auth-box{
                width:92%;
                padding:28px 22px;
            }
        }

        
        .back-btn{
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 22px;
    background: #2C86C1;
    color: #fff;
    text-decoration: none;
    border-radius: 30px;
    font-size: 15px;
    font-weight: 600;
    letter-spacing: 0.3px;
    box-shadow: 0 10px 25px rgba(79,172,254,0.35);
    transition: all 0.3s ease;
}

.back-btn:hover{
    background: linear-gradient(135deg, #00c6ff, #4facfe);
    transform: translateY(-2px);
    box-shadow: 0 15px 35px rgba(79,172,254,0.5);
}

.back-btn:active{
    transform: scale(0.96);
}

    </style>
</head>

<body>

<div class="auth-box">
    
    <h2>Welcome Back</h2>
    <p>Login to Brahmbhatt Consultancy</p>

    <form action="javascript:void(0)" method="post" id="Login">
        @csrf
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="password" name="password" placeholder="Password" required>

        <div class="extra">
            <label>
                <input type="checkbox">
                Remember me
            </label>
        
        </div>

        <button type="submit">Login</button>
    </form>

    <div class="link">
        Don’t have an account?
        <a href="{{route('User.Register')}}">Create Account</a>
    </div>
</div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>

      <script>
        $(document).ready(function() {
            $('#Login').on('submit', function(event) {
                event.preventDefault(); // Prevent default form submission
        
                var url = "{{ route('User.GetLogin') }}";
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
