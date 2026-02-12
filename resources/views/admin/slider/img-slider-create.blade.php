<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Slider Image</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Segoe UI', sans-serif;
        }

        .container {
            max-width: 700px;
        }

        .card {
            border-radius: 14px;
            overflow: hidden;
            margin-top: 40px;
        }

        .card-header {
            padding: 1rem 1.25rem;
        }

        .card-header h5 {
            font-weight: 600;
            letter-spacing: 0.3px;
        }

        .card-body {
            padding: 1.75rem;
        }

        .form-label {
            font-size: 0.9rem;
            color: #333;
        }

        .form-control {
            border-radius: 10px;
            padding: 10px 12px;
        }

        .form-control:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.15rem rgba(13,110,253,.15);
        }

        .btn-primary {
            border-radius: 22px;
            font-size: 0.9rem;
            padding: 6px 20px;
        }

        .alert {
            border-radius: 10px;
            font-size: 0.9rem;
        }

        small.text-muted {
            font-size: 0.8rem;
        }

        /* Responsive */
        @media (max-width: 576px) {
            .card-body {
                padding: 1.25rem;
            }

            .btn-primary {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="container">
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Upload Slider Image</h5>
        </div>

        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" enctype="multipart/form-data" action="{{ route('admin.slider.store') }}">
                @csrf

                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Slider Image
                    </label>
                    <input 
                        type="file" 
                        name="image" 
                        class="form-control"
                        accept="image/*"
                        required
                    >
                    <small class="text-muted">
                        Allowed formats: JPG, PNG, WEBP (Max 2MB)
                    </small>
                </div>

                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-upload"></i> Upload Image
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>
