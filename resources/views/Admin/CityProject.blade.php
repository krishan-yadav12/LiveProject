<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Brahmbhatt Consultancy</title>
    <link rel="icon" type="image/png" href="{{ asset('User/image/logo.PNG') }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        body {
            background: #f3f4f6;
            padding: 15px;
            min-height: 100vh;
        }
        .header {
            max-width: 1200px;
            margin: 0 auto 20px;
        }
        .back-btn {
            padding: 10px 18px;
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 12px;
            text-decoration: none;
            color: #333;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-weight: 500;
        }
        .wrapper {
            max-width: 900px;
            margin: 0 auto;
            background: #fff;
            padding: 25px;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }
        h1 {
            text-align: center;
            margin-bottom: 25px;
            color: #1f2937;
        }
        .form {
            display: grid;
            gap: 20px;
        }
        input, textarea, select {
            padding: 14px;
            border-radius: 12px;
            border: 1px solid #ccc;
            width: 100%;
            font-size: 15px;
        }
        textarea {
            min-height: 120px;
            resize: vertical;
        }
        button {
            padding: 15px;
            border: none;
            border-radius: 12px;
            background: #ff6b6b;
            color: #fff;
            font-weight: bold;
            cursor: pointer;
            font-size: 16px;
            transition: 0.3s;
        }
        button:hover {
            background: #ff5252;
            transform: translateY(-2px);
        }

        /* Table Styling */
        .table-container {
            overflow-x: auto;
            margin-top: 30px;
            border-radius: 12px;
            border: 1px solid #eee;
        }
        table {
            width: 100%;
            min-width: 700px;
            border-collapse: collapse;
        }
        th, td {
            padding: 14px 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
            vertical-align: middle;
        }
        th {
            background: #f8fafc;
            font-weight: 600;
            color: #374151;
        }
        img {
            width: 55px;
            height: 55px;
            object-fit: cover;
            border-radius: 10px;
            cursor: pointer;
            transition: 0.3s;
        }
        img:hover {
            transform: scale(1.08);
        }

        /* Form Group */
        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }
        .form-group label {
            font-size: 14px;
            font-weight: 600;
            color: #374151;
        }

        /* Action Buttons - Chhote aur Gap ke saath */
        .action-btn {
            padding: 6px 12px;
            font-size: 13px;
            border: none;
            border-radius: 6px;
            color: #fff;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            margin-right: 8px;
            transition: 0.3s;
            white-space: nowrap;
        }
        
        .edit-btn {
            background: #3b82f6;
        }
       
        .edit-btn:hover {
            background: #2563eb;
            transform: translateY(-1px);
        }
        
        .delete-btn {
            background: #ef4444;
        }
       
        .delete-btn:hover {
            background: #dc2626;
            transform: translateY(-1px);
        }

        /* ===================== IMAGE MODAL ===================== */
        .image-modal {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.9);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            padding: 15px;
        }
        .image-modal-content {
            position: relative;
            width: 100%;
            max-width: 420px;
            height: 420px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.4);
        }
        .image-modal-content img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
        .image-modal span {
            position: absolute;
            top: -15px;
            right: -15px;
            font-size: 40px;
            color: #fff;
            background: #ff6b6b;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
            z-index: 1001;
        }

        /* ==================== RESPONSIVE DESIGN ==================== */
        @media (max-width: 768px) {
            .wrapper {
                padding: 20px;
            }
            h1 {
                font-size: 1.8rem;
            }
            img {
                width: 50px;
                height: 50px;
            }
        }
        @media (max-width: 480px) {
            .action-btn {
                padding: 5px 10px;
                font-size: 12px;
                margin-right: 6px;
            }
        }
        @media (max-width: 360px) {
            .image-modal-content {
                width: 300px;
                height: 300px;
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
    </style>
</head>
<body>
 <div class="header">
    <a href="{{ route('Admin.Deshbourd') }}" class="back-btn">
        ← Back
    </a>
</div>
    <div class="wrapper">
        <h1>Add City</h1>
        
        <!-- FORM -->
        <form class="form" action="{{route('Admin.GetCityProject')}}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="file" name="image" accept="image/png, image/jpeg, image/jpg, image/webp">
            <input type="text" name="project_name" placeholder="Enter Project Name">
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
            
            <div class="form-group">
                <label>Select City</label>
                <select name="category_city_id">
                    <option value="">-- Select Category --</option>
                    @foreach($city_category as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->category_city }}</option>
                    @endforeach
                </select>
            </div>
            
            <textarea name="project_details" placeholder="Enter Details"></textarea>
            
            <button type="submit">
                <i class="fa fa-plus"></i> Add City
            </button>
        </form>

        <!-- TABLE -->
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Project Name</th>
                        <th>City</th>
                         <th>Status</th>
                        <!-- <th>Details</th> -->
                        <th>Action</th>
                    </tr>
                </thead>
              <tbody>
   @foreach($projects as $data)
    <tr>
        <td>{{ $data->id }}</td>

        <td>
            <img src="{{ asset($data->image) }}" onclick="openImage(this.src)" alt="City Image">
        </td>

        <td>{{ $data->project_name }}</td>

        <!-- ✅ Yahan change -->
        <td>{{ $data->city }}</td>
         <td>{{ $data->status }}</td>

        <!-- <td>{{ Str::limit($data->project_details, 80) }}</td> -->

        <td>
            <a href="{{route('Admin.EditCityProject', $data->id)}}" class="action-btn edit-btn">
                <i class="fa fa-edit"></i> Edit
            </a>

            <a href="{{ route('Admin.DeleteCityProject', $data->id) }}" 
               onclick="return confirm('Are you sure you want to delete this?')">
                <button class="action-btn delete-btn">
                    <i class="fa fa-trash"></i> Delete
                </button>
            </a>
        </td>
    </tr>
@endforeach
</tbody>
            </table>
        </div>
    </div>

    <!-- IMAGE MODAL -->
    <div class="image-modal" id="imgModal">
        <div class="image-modal-content">
            <span onclick="closeImage()">×</span>
            <img id="modalImg">
        </div>
    </div>

    <script>
        function openImage(src) {
            document.getElementById("modalImg").src = src;
            document.getElementById("imgModal").style.display = "flex";
        }
        function closeImage() {
            document.getElementById("imgModal").style.display = "none";
        }

        document.getElementById("imgModal").addEventListener('click', function(e) {
            if (e.target === this) closeImage();
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === "Escape") closeImage();
        });
    </script>
</body>
</html>