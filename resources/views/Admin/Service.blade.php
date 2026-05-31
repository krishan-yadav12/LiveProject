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
            display:flex;
            justify-content:center;
            align-items:center;
            padding:20px;
        }

        /* ===== FORM BOX ===== */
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

        /* ===== FORM GRID ===== */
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

        /* ===== SUBMIT BUTTON ===== */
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
        }

        .submit-btn i{
            margin-right:6px;
        }

        .submit-btn:hover{
            background:#e85050;
            transform:translateY(-3px);
        }

        /* ===== SERVICE TABLE ===== */
        .service-table-wrapper{
            margin-top:40px;
        }

        .service-table-wrapper h2{
            font-size:18px;
            font-weight:700;
            margin-bottom:15px;
            color:#111827;
        }

        .service-table{
            width:100%;
            border-collapse:separate;
            border-spacing:0;
            background:#ffffff;
            border-radius:16px;
            overflow:hidden;
            box-shadow:0 8px 25px rgba(0,0,0,0.08);
            font-size:13px;
        }

        .service-table thead{
            background:#f9fafb;
        }

        .service-table th,
        .service-table td{
            padding:12px 10px;
            text-align:left;
            border-bottom:1px solid #e5e7eb;
            vertical-align:middle;
        }

        .service-table th{
            font-weight:700;
            color:#374151;
            white-space:nowrap;
        }

        .service-table td{
            color:#4b5563;
            word-break:break-word;
        }

        .service-table img{
            width:48px;
            height:48px;
            object-fit:cover;
            border-radius:10px;
            border:1px solid #ddd;
            cursor:pointer;
            transition:0.3s;
        }

        .service-table img:hover{
            transform:scale(1.08);
            box-shadow:0 4px 12px rgba(0,0,0,0.15);
        }

        /* ===== STYLISH ACTION BUTTONS WITH <a> TAGS ===== */
        .action-btns{
            display:flex;
            align-items:center;
            gap:8px;
            flex-wrap: nowrap;
            justify-content: flex-start;
        }

        .action-btns a{
            display:flex;
            align-items:center;
            justify-content:center;
            gap:5px;
            padding:7px 12px;
            border:none;
            border-radius:10px;
            font-size:12.5px;
            font-weight:600;
            cursor:pointer;
            transition:all 0.3s ease;
            box-shadow:0 2px 6px rgba(0,0,0,0.1);
            white-space:nowrap;
            min-width: 85px;
            text-decoration: none;
            color: #fff;
        }

        .action-btns .btn-update{
            background:#2563eb;
        }

        .action-btns .btn-update:hover{
            background:#1e40af;
            transform:translateY(-2px);
        }

        .action-btns .btn-delete{
            background:#dc2626;
        }

        .action-btns .btn-delete:hover{
            background:#b91c1c;
            transform:translateY(-2px);
        }

        .action-btns a i{
            font-size:13px;
        }

        /* ===== RESPONSIVE DESIGN ===== */
        @media(max-width:992px){
            .service-wrapper{
                padding:30px 25px;
            }
        }

        @media(max-width:768px){
            .service-table{
                display:block;
                overflow-x:auto;
                white-space:nowrap;
                -webkit-overflow-scrolling:touch;
            }
            .service-table th,
            .service-table td{
                padding:10px 8px;
                font-size:12.5px;
            }
            .action-btns a{
                padding:6px 10px;
                font-size:12px;
                min-width: 78px;
                gap:4px;
            }
        }

        @media(max-width:576px){
            .service-wrapper{
                padding:22px 18px;
                border-radius:20px;
            }
            .service-wrapper h1{
                font-size:23px;
            }
            .service-table th,
            .service-table td{
                padding:9px 6px;
                font-size:12px;
            }
            .action-btns{
                gap:6px;
            }
            .action-btns a{
                padding:5px 9px;
                font-size:11.5px;
                min-width: 72px;
            }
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

        a{
            text-decoration:none;
        }

        /* Image Modal */
        #imgModal{
            display:none;
            position:fixed;
            top:0; left:0;
            width:100%; height:100%;
            background:rgba(0,0,0,0.85);
            justify-content:center;
            align-items:center;
            z-index:9999;
            backdrop-filter:blur(5px);
        }
        #imgModal span{
            position:absolute;
            top:25px; right:30px;
            font-size:38px;
            color:#fff;
            cursor:pointer;
            transition:0.3s;
        }
        #imgModal span:hover{
            transform:rotate(90deg);
            color:#ff6b6b;
        }
        #modalImg{
            max-width:92%;
            max-height:92%;
            border-radius:12px;
            box-shadow:0 15px 40px rgba(0,0,0,0.5);
        }
    </style>
</head>
<body>

    <div class="service-wrapper">
        <div class="header">
    <a href="{{ route('Admin.Deshbourd') }}" class="back-btn">
        ← Back
    </a>
</div>
        
        <h1><i class="fa fa-briefcase"></i> Add New Service</h1>

        <form action="{{route('Admin.GetService')}}" method="post" enctype="multipart/form-data" class="service-form">
            @csrf
            <div class="form-group full">
                <label>Service Image</label>
                <input type="file" name="image" accept="image/png, image/jpeg, image/jpg, image/webp">
            </div>

            <div class="form-group full">
                <label>Service Title</label>
                <input type="text" name="title" placeholder="Enter service title">
            </div>

            <div class="form-group">
                <label>One Line</label>
                <input type="text" name="oneline" placeholder="One line description">
            </div>

            <div class="form-group">
                <label>Two Line</label>
                <input type="text" name="twoline" placeholder="Two line description">
            </div>

            <div class="form-group">
                <label>Three Line</label>
                <input type="text" name="threeline" placeholder="Three line description">
            </div>

            <div class="form-group">
                <label>Four Line</label>
                <input type="text" name="fourline" placeholder="Four line description">
            </div>

            <div class="form-group">
                <label>Five Line</label>
                <input type="text" name="fiveline" placeholder="Five line description">
            </div>

            <div class="form-group">
                <label>Six Line</label>
                <input type="text" name="sixline" placeholder="six line description">
            </div>   
            
                        <div class="form-group">
                <label>Seven Line</label>
                <input type="text" name="sevenline" placeholder="seven line description">
            </div>

            <div class="form-group full">
                <button type="submit" class="submit-btn">
                    <i class="fa fa-plus"></i> Add Service
                </button>
            </div>
        </form>

        <div class="service-table-wrapper">
            <h2><i class="fa fa-list"></i> Service List</h2>

            <table class="service-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Image</th>
                        <th>Title</th>
                        <th>One Line</th>
                        <th>Two Line</th>
                        <th>Three Line</th>
                        <th>Four Line</th>
                        <th>Five Line</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($services as $data)
                    <tr>
                        <td>{{$data->id}}</td>
                        <td>
                            <img 
                                src="{{ asset($data->image) }}" 
                                onclick="openImage(this.src)"
                            >
                        </td>
                        <td>{{$data->title}}</td>
                        <td>{{$data->oneline}}</td>
                        <td>{{$data->twoline}}</td>
                        <td>{{$data->threeline}}</td>
                        <td>{{$data->fourline}}</td>
                        <td>{{$data->fiveline}}</td>
                        <td class="action-btns">
                            <!-- Changed to <a> tags as requested -->
                            <a href="{{route('Admin.EditService',$data->id)}}" class="btn-update" title="Update Service">
                                <i class="fa fa-pen"></i> Edit
                            </a>
                            <a href="{{route('Admin.DeleteService',$data->id)}}" class="btn-delete" title="Delete Service">
                                <i class="fa fa-trash"></i> Delete
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Image Modal -->
        <div id="imgModal">
            <span onclick="closeImage()">&times;</span>
            <img id="modalImg" alt="Service Image">
        </div>
    </div>

<script>
function openImage(src) {
    document.getElementById("imgModal").style.display = "flex";
    document.getElementById("modalImg").src = src;
}

function closeImage() {
    document.getElementById("imgModal").style.display = "none";
}
</script>

</body>
</html>