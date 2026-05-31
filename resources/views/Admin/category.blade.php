<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Brahmbhatt Consultancy</title>
    <link rel="icon" type="image/png" href="{{ asset('User/image/logo.PNG') }}">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #f8fafc;
            color: #1e293b;
            padding: 20px 15px;
            min-height: 100vh;
        }

        .container {
            max-width: 900px;
            margin: auto;
        }

        .header {
            max-width: 900px;
            margin: 0 auto 20px;
        }

        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 16px;
            background: #fff;
            border: 1px solid #d1d5db;
            border-radius: 10px;
            color: #374151;
            font-size: 14px;
            font-weight: 600;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            transition: 0.3s;
        }

        .back-btn:hover {
            background: #f1f5f9;
            transform: translateY(-2px);
        }

        .card {
            background: #fff;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            margin-bottom: 25px;
        }

        h2 {
            margin-bottom: 20px;
            font-size: 24px;
            font-weight: 600;
        }

        .input-group {
            margin-bottom: 18px;
        }

        .input-group label {
            display: block;
            margin-bottom: 6px;
            font-size: 14.5px;
            font-weight: 500;
        }

        .input-group input {
            width: 100%;
            padding: 12px 14px;
            border-radius: 8px;
            border: 1px solid #ddd;
            outline: none;
            font-size: 15px;
        }

        .input-group input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        button {
            background: #2563eb;
            color: #fff;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 15px;
            font-weight: 600;
        }

        button:hover {
            background: #1e40af;
        }

        /* Delete Link Style */
        .btn-delete {
            background: #ef4444;
            color: white;
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 13.5px;
            font-weight: 500;
            text-decoration: none;
            display: inline-block;
            transition: 0.3s;
        }

        .btn-delete:hover {
            background: #dc2626;
            transform: translateY(-1px);
        }

        /* Table */
        .table-card {
            overflow-x: auto;
            border-radius: 12px;
        }

        table {
            width: 100%;
            min-width: 650px;
            border-collapse: collapse;
        }

        table th, table td {
            padding: 14px 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        table th {
            background: #f1f5f9;
            font-weight: 600;
        }

        tr:hover {
            background: #f9fafb;
        }

        /* Responsive */
        @media (max-width: 768px) {
            body { padding: 15px 12px; }
            .card { padding: 20px; }
            h2 { font-size: 22px; }
            table th, table td { padding: 12px 8px; font-size: 14px; }
        }
    </style>
</head>
<body>

<div class="header">
    <a href="{{ route('Admin.Deshbourd') }}" class="back-btn">
        ← Back
    </a>
</div>

<div class="container">

    <!-- Add Form -->
    <div class="card">
        <h2>Add Category</h2>
        <form action="javascript:void(0)" method="post" id="category">
            @csrf
            <div class="input-group">
                <label>Category Name</label>
                <input type="text" name="category" placeholder="Enter category name" required>
            </div>
            <button type="submit">Add Category</button>
        </form>
    </div>

    <!-- Category List -->
    <div class="card">
        <h2>Category List</h2>
        
        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Category</th>
                        <th>Created At</th>
                        <th>Updated At</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($category as $data)
                    <tr>
                        <td>{{ $data->id }}</td>
                        <td>{{ $data->category }}</td>
                        <td>{{ $data->created_at }}</td>
                        <td>{{ $data->updated_at }}</td>
                        <td>
                            <a href="{{route('Admin.DeleteCategory', $data->id)}}" 
                               class="btn-delete"
                               onclick="return confirm('Are you sure you want to delete this category?')">
                                Delete
                            </a>
                        </td>
                    </tr>
                    
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>

<script>
    // Add Category AJAX (same as before)
    $(document).ready(function() {
        $('#category').on('submit', function(event) {
            event.preventDefault();

            $.ajax({
                url: "{{route('Admin.Getcategory')}}",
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
                        $('#category').trigger("reset");
                        Toastify({ text: result.message, duration: 3000, gravity: "top", position: "right", style: { background:"green", color: "white" } }).showToast();
                        setTimeout(() => location.reload(), 1000);
                    } else {
                        Toastify({ text: result.message, duration: 3000, gravity: "top", position: "right", style: { background:"red", color: "white" } }).showToast();
                    }
                }
            });
        });
    });
</script>

</body>
</html>