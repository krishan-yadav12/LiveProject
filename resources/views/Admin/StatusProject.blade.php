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
            background: linear-gradient(135deg, #f8fafc 0%, #e0e7ff 100%);
            padding: 20px;
            min-height: 100vh;
            color: #1e2937;
        }
        .header {
            max-width: 1100px;
            margin: 0 auto 25px;
        }
        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 12px 20px;
            background: #ffffff;
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            color: #334155;
            font-weight: 600;
            font-size: 15px;
            text-decoration: none;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
            transition: all 0.3s ease;
        }
        .back-btn:hover {
            background: #f1f5f9;
            transform: translateY(-3px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
        }
        .wrapper {
            max-width: 1100px;
            margin: 0 auto;
            background: #ffffff;
            padding: 35px;
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.12);
            overflow: hidden;
        }
        h1 {
            text-align: center;
            margin-bottom: 35px;
            color: #1e2937;
            font-size: 2.2rem;
            font-weight: 700;
        }
        .form {
            display: grid;
            gap: 24px;
        }
        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .form-group label {
            font-size: 14.5px;
            font-weight: 600;
            color: #374151;
        }
        input, textarea, select {
            padding: 15px 18px;
            border-radius: 14px;
            border: 2px solid #e2e8f0;
            width: 100%;
            font-size: 15.5px;
            transition: all 0.3s ease;
        }
        input:focus, textarea:focus, select:focus {
            outline: none;
            border-color: #6366f1;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.15);
        }
        textarea {
            min-height: 130px;
            resize: vertical;
        }
        button {
            padding: 16px;
            border: none;
            border-radius: 14px;
            background: linear-gradient(135deg, #6366f1, #4f46e5);
            color: #fff;
            font-weight: 700;
            font-size: 16.5px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.3s ease;
            margin-top: 10px;
        }
        button:hover {
            background: linear-gradient(135deg, #4f46e5, #4338ca);
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(99, 102, 241, 0.3);
        }

        /* Search Box Styling */
        .search-container {
            margin: 15px 0 30px 0;
        }
        .search-box {
            position: relative;
        }
        .search-box input {
            padding-left: 50px;
            font-size: 16px;
        }
        .search-box i {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
            font-size: 18px;
        }

        /* Table Styling */
        .table-container {
            margin-top: 20px;
            overflow-x: auto;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        }
        table {
            width: 100%;
            min-width: 900px;
            border-collapse: collapse;
        }
        th, td {
            padding: 16px 14px;
            text-align: left;
            border-bottom: 1px solid #f1f5f9;
        }
        th {
            background: #f8fafc;
            font-weight: 600;
            color: #374151;
            text-transform: uppercase;
            font-size: 13.5px;
            letter-spacing: 0.5px;
        }
        td {
            font-size: 15px;
            color: #1e2937;
        }
        img {
            width: 62px;
            height: 62px;
            object-fit: cover;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid #e2e8f0;
        }
        img:hover {
            transform: scale(1.12);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .edit-btn {
            background: #10b981;
            color: white;
            border: none;
            padding: 9px 16px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .edit-btn:hover {
            background: #059669;
            transform: translateY(-2px);
        }

        .delete-btn {
            background: #ef4444;
            color: white;
            border: none;
            padding: 9px 16px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .delete-btn:hover {
            background: #dc2626;
            transform: translateY(-2px);
        }

        /* No Result Message */
        .no-result {
            text-align: center;
            padding: 40px 20px;
            color: #64748b;
            font-size: 16px;
            display: none;
        }

        /* ===================== IMAGE MODAL ===================== */
        .image-modal {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.92);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 2000;
            padding: 20px;
        }
        .image-modal-content {
            position: relative;
            width: 100%;
            max-width: 480px;
            height: 480px;
            background: #fff;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 25px 70px rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .image-modal-content img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            padding: 15px;
        }
        .image-modal span {
            position: absolute;
            top: -18px;
            right: -18px;
            font-size: 42px;
            color: #fff;
            background: #6366f1;
            width: 52px;
            height: 52px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.4);
            transition: 0.3s;
        }
        .image-modal span:hover {
            background: #4f46e5;
            transform: rotate(90deg);
        }

        /* ==================== RESPONSIVE DESIGN ==================== */
        @media (max-width: 768px) {
            .wrapper {
                padding: 25px;
            }
            h1 {
                font-size: 2rem;
            }
            img {
                width: 55px;
                height: 55px;
            }
        }
        @media (max-width: 480px) {
            body {
                padding: 12px;
            }
            .wrapper {
                padding: 22px 18px;
                border-radius: 20px;
            }
            input, textarea, select, button {
                padding: 14px 16px;
                font-size: 15px;
            }
            th, td {
                padding: 14px 10px;
                font-size: 14.5px;
            }
        }
        @media (max-width: 360px) {
            .image-modal-content {
                max-width: 320px;
                height: 320px;
            }
        }
    </style>
</head>
<body>

    <div class="header">
        <a href="{{ route('Admin.Deshbourd') }}" class="back-btn">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>

    <div class="wrapper">
        <h1>Add New City</h1>

        <!-- FORM -->
        <form class="form" action="{{route('Admin.GetStatusProject')}}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label>Project Image</label>
                <input type="file" name="image" accept="image/png, image/jpeg, image/jpg, image/webp">
            </div>
            <div class="form-group">
                <label>Project Name</label>
                <input type="text" name="project_name" placeholder="Enter Project Name" required>
            </div>
            <div class="form-group full">
                <label>City</label>
                <input type="text" name="city" placeholder="Enter project city">
            </div>

            <div class="form-group">
                <label>Select Category</label>
                <select name="category_status_id" required>
                    <option value="">-- Select Category --</option>
                    @foreach($status_category as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->category_status }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Project Details</label>
                <textarea name="project_details" placeholder="Enter detailed description..." required></textarea>
            </div>
            <button type="submit">
                <i class="fa fa-plus"></i> Add City
            </button>
        </form>

        <!-- SEARCH BOX - Add City button ke niche -->
        <div class="search-container">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" id="projectSearch" placeholder="Search by Project Name..." onkeyup="searchProject()">
            </div>
        </div>

        <!-- TABLE -->
        <div class="table-container">
            <table id="projectTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Project Name</th>
                        <th>Status</th>
                        <th>City</th>
                        <th>Details</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($statusproject as $data)
                    <tr>
                        <td><strong>#{{$data->id}}</strong></td>
                        <td>
                            <img src="{{ asset($data->image) }}" onclick="openImage(this.src)" alt="Project Image">
                        </td>
                        <td class="project-name">{{$data->project_name}}</td>
                        <td>{{$data->category_status}}</td>
                        <td>{{$data->city}}</td>
                        <td style="max-width: 280px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                            {{$data->project_details}}
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{route('Admin.EditStatusProject', $data->id)}}">
                                    <button class="edit-btn">
                                        <i class="fas fa-edit"></i> Edit
                                    </button>
                                </a>
                                <a href="{{route('Admin.DeleteStatus', $data->id)}}" 
                                   onclick="return confirm('Are you sure you want to delete this project?')">
                                    <button class="delete-btn">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            <div class="no-result" id="noResult">
                <i class="fas fa-search" style="font-size: 40px; margin-bottom: 15px; opacity: 0.3;"></i><br>
                No project found with this name
            </div>
        </div>
    </div>

    <!-- ==================== IMAGE MODAL ==================== -->
    <div class="image-modal" id="imgModal">
        <div class="image-modal-content">
            <span onclick="closeImage()">×</span>
            <img id="modalImg" alt="Enlarged Image">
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

        // Live Search Function - Only by Project Name
        function searchProject() {
            let input = document.getElementById("projectSearch").value.toLowerCase().trim();
            let rows = document.querySelectorAll("#projectTable tbody tr");
            let noResult = document.getElementById("noResult");
            let found = false;

            rows.forEach(row => {
                let projectName = row.querySelector(".project-name").textContent.toLowerCase().trim();

                if (projectName.includes(input)) {
                    row.style.display = "";
                    found = true;
                } else {
                    row.style.display = "none";
                }
            });

            // Show "No Result" message
            if (input === "") {
                noResult.style.display = "none";
            } else {
                noResult.style.display = found ? "none" : "block";
            }
        }

        // Keyboard escape support for modal
        document.addEventListener('keydown', function(e) {
            if (e.key === "Escape") {
                let modal = document.getElementById("imgModal");
                if (modal.style.display === "flex") closeImage();
            }
        });

        // Click outside to close modal
        document.getElementById("imgModal").addEventListener('click', function(e) {
            if (e.target === this) closeImage();
        });
    </script>

</body>
</html>