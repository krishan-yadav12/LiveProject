<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Brahmbhatt Consultancy</title>
    <link rel="icon" type="image/png" href="{{ asset('User/image/logo.PNG') }}">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}
a{
    text-decoration:none;
}

body{
    font-family:'Poppins', sans-serif;
    background:#f8fafc;
    padding:30px;
    color:#1e293b;
}

.container{
    max-width:900px;
    margin:auto;
}

.card{
    background:#fff;
    padding:25px;
    border-radius:15px;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
    margin-bottom:30px;
}

h2{
    margin-bottom:15px;
}

.input-group{
    margin-bottom:15px;
}

.input-group label{
    display:block;
    margin-bottom:5px;
    font-size:14px;
}

.input-group input{
    width:100%;
    padding:10px;
    border-radius:8px;
    border:1px solid #ddd;
    outline:none;
}

.input-group input:focus{
    border-color:#2563eb;
}

button{
    background:#2563eb;
    color:#fff;
    border:none;
    padding:10px 20px;
    border-radius:8px;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    background:#1e40af;
}

/* DELETE BUTTON */
.delete-btn{
    background:#dc2626;
    color:#fff;
    padding:6px 12px;
    border:none;
    border-radius:6px;
    cursor:pointer;
    font-size:13px;
}

.delete-btn:hover{
    background:#b91c1c;
}

/* TABLE */
.table-wrapper{
    width:100%;
    overflow-x:auto;
}

table{
    width:100%;
    border-collapse:collapse;
    min-width:600px;
}

table th, table td{
    padding:12px;
    border-bottom:1px solid #eee;
    text-align:left;
    white-space:nowrap;
}

table th{
    background:#f1f5f9;
}

tr:hover{
    background:#f9fafb;
}

/* RESPONSIVE */
@media(max-width:768px){
    body{
        padding:20px;
    }

    .card{
        padding:20px;
        border-radius:12px;
    }

    h2{
        font-size:18px;
    }

    button{
        width:100%;
        padding:12px;
    }
}

@media(max-width:480px){
    body{
        padding:15px;
    }

    .card{
        padding:15px;
    }

    h2{
        font-size:16px;
    }

    .input-group input{
        padding:9px;
        font-size:14px;
    }

    table th, table td{
        padding:10px;
        font-size:13px;
    }

    .delete-btn{
        padding:5px 10px;
        font-size:12px;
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
<div class="container">

    <!-- FORM -->
    <div class="card">
        <h2>Add City</h2>

         <form action="javascript:void(0)" method="post" id="category" >
            @csrf
            <div class="input-group">
                <label> City  Name</label>
                <input type="text" name="category_city" placeholder="Enter category name">
            </div>

            <button type="submit">Add Category</button>
        </form>
    </div>

    <!-- TABLE -->
<div class="card">
    <h2>Category List</h2>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Category City</th>
                    <th>Created At</th>
                    <th>Updated At</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>

                @foreach($city_category as $data)
                <tr>
                    <td>{{ $data->id }}</td>
                    <td>{{ $data->category_city }}</td>
                    <td>{{ $data->created_at }}</td>
                    <td>{{ $data->updated_at }}</td>
                    <td>
                        <a href="{{ route('Admin.Deletecitycategory', $data->id) }}" class="delete-btn">Delete</a>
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
        $(document).ready(function() {
            $('#category').on('submit', function(event) {
                event.preventDefault(); // Prevent default form submission
        
                var url = "{{route('Admin.Getcitycategory')}}";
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
                            $('#category').trigger("reset");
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
                              location.reload();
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