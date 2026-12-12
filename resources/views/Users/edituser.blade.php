<!doctype html>
<html lang="en" data-bs-theme="dark">

<head>
    <title>Add User</title>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <!-- Bootstrap CSS v5.3.8 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous" />
</head>

<body>

    <div class="bg-dark text-center text-white py-1">
        <h1 class="h3">Laravel CRUD</h1>
    </div>

    <div class="container">
            <div class="row d-flex justify-content-center">
                <div class="col-md-10 mt-3">
                    <div class="card">
                        <div class="card-header">
                            <h4>Edit User</h4>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="{{ url('/editdata/' .$edituser->id) }}">
                                @csrf
                                
                               <div class="mb-3">
                                 <label>Name</label>
                                 <input type="text" class="form-control" name="name" value="{{ $edituser->name }}" placeholder="Enter Name" required>
                               </div>
                               <div class="mb-3">
                                 <label>Email</label>
                                 <input type="email" class="form-control" name="email" value="{{ $edituser->email }}" placeholder="Enter Email Address" required> 
                               </div>
                               <div class="mb-3">
                                 <label>Password</label>
                                 <input type="password" class="form-control" name="password" value="{{ $edituser->password }}" placeholder="Enter Password" required>
                               </div>
                               
                               <button type="submit" class="btn btn-primary" name="sub">Update</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <!-- Bootstrap JavaScript Bundle (includes Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
</body>

</html>

