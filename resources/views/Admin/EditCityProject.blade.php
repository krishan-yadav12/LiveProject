<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Brahmbhatt Consultancy</title>
    <link rel="icon" type="image/png" href="{{ asset('User/image/logo.PNG') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #f8fafc;
            font-family: 'Poppins', sans-serif;
            padding: 40px 20px;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .service-wrapper {
            width: 100%;
            max-width: 720px;
            background: #ffffff;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
            border: 1px solid #f1f5f9;
        }

        .form-header {
            text-align: center;
            margin-bottom: 35px;
        }

        .form-header h2 {
            color: #1e2937;
            font-size: 28px;
            font-weight: 600;
        }

        .form-header p {
            color: #64748b;
            font-size: 15px;
            margin-top: 6px;
        }

        .service-form {
            display: grid;
            grid-template-columns: 1fr;
            gap: 24px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        label {
            font-size: 15px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 8px;
        }

        input[type="text"],
        input[type="file"],
        select,
        textarea {
            padding: 14px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 15px;
            transition: all 0.3s ease;
            background: #fff;
        }

        input[type="text"]:focus,
        input[type="file"]:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.15);
        }

        textarea {
            height: 130px;
            resize: vertical;
            font-family: inherit;
        }

        /* Current Image */
        .current-image {
            margin-top: 6px;
        }

        .current-image img {
            width: 140px;
            height: 140px;
            object-fit: cover;
            border-radius: 14px;
            border: 3px solid #f1f5f9;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
        }

        /* File Input Styling */
        input[type="file"] {
            padding: 10px 12px;
            background: #f8fafc;
            cursor: pointer;
        }

        /* Button */
        .submit-btn {
            margin-top: 10px;
            padding: 16px 32px;
            background: linear-gradient(135deg, #2563eb, #3b82f6);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 10px 25px rgba(37, 99, 235, 0.25);
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 30px rgba(37, 99, 235, 0.35);
            background: linear-gradient(135deg, #1e40af, #2563eb);
        }

        /* Responsive */
        @media (max-width: 600px) {
            .service-wrapper {
                padding: 30px 25px;
            }
        }
    </style>
</head>

<body>

<div class="service-wrapper">

    <div class="form-header">
        <h2>Update Project</h2>
        <p>Modify the project details below</p>
    </div>

    <form action="{{ route('Admin.NowUpdateCityProject') }}" method="POST" enctype="multipart/form-data" class="service-form">
        @csrf
        <input type="hidden" name="id" value="{{ $Edit->id }}">

        <!-- Current Image -->
        <div class="form-group">
            <label>Current Image</label>
            <div class="current-image">
                @if($Edit->image)
                    <img src="{{ asset($Edit->image) }}" alt="Current Image">
                @else
                    <img src="https://via.placeholder.com/140" alt="No Image">
                @endif
            </div>
        </div>
        

        <!-- New Image -->
        <div class="form-group">
            <label>New Image</label>
            <input type="file" name="image" accept="image/*">
           
        </div>

        <!-- Project Name -->
        <div class="form-group">
            <label>Project Name</label>
            <input type="text" name="project_name" value="{{ $Edit->project_name }}" required>
        </div>

        <!-- Category -->
                         <div class="form-group full">
                <label>City</label>
                <input type="text" name="city" value="{{ $Edit->city }}" placeholder="Enter project city">
            </div>

            
            <div class="form-group full">
                <label>Project Status</label>
                <select name="status" value="{{ $Edit->status }}">
                    <option value="">Select Project Status</option>
                    <option value="Successful Completions">Successful Completions</option>
                    <option value="Ongoing Projects">Ongoing Projects</option>
                    <option value="Under Planning Projects">Under Planning Projects</option>
                </select>
            </div>

        <!-- Project Details -->
        <div class="form-group">
            <label>Project Details</label>
            <textarea name="project_details" required>{{ $Edit->project_details }}</textarea>
        </div>

        <!-- Submit Button -->
        <button type="submit" class="submit-btn">Update Project</button>
    </form>

</div>

</body>
</html>