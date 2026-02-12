<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Service Form</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(135deg,#eef2f3,#dfe9f3);
    min-height:100vh;
    font-family:"Segoe UI", Tahoma, sans-serif;
}

/* Card Styling */
.card{
    border-radius:18px;
    transition:0.3s;
}
.card:hover{
    transform: translateY(-5px);
    box-shadow:0 15px 35px rgba(0,0,0,0.1);
}

/* Inputs */
.form-control{
    border-radius:10px;
    padding:12px;
}
.form-control:focus{
    border-color:#198754;
    box-shadow:0 0 0 0.2rem rgba(25,135,84,.25);
}

/* Buttons */
.btn{
    border-radius:10px;
    padding:10px 18px;
    font-weight:500;
}

/* Image Preview */
.preview-img{
    max-width:160px;
    border-radius:12px;
    margin-top:12px;
    border:3px solid #e9ecef;
    padding:4px;
    background:white;
}

/* ===== BUTTON RESPONSIVE FIX ===== */
.form-actions{
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:12px;
}

.right-actions{
    display:flex;
    gap:10px;
}

/* Mobile */
@media (max-width:768px){
    .form-actions{
        flex-direction:column;
        align-items:stretch;
    }

    .form-actions a,
    .form-actions button{
        width:100%;
    }

    .right-actions{
        flex-direction:column;
        width:100%;
    }
}
</style>
</head>

<body>

<div class="container py-5">

    <div class="text-center mb-4">
        <h2 class="fw-bold">Update Service</h2>
        <p class="text-muted">Update Your Service</p>
    </div>

    <div class="card shadow-lg border-0">
        <div class="card-body p-4">

        <form action="{{ route('adminServiceUpdate',$service->id) }}" method="POST">
@csrf
@method('PUT')

<div class="mb-3">
    <label class="form-label">Service Name</label>
    <input type="text" name="name" value="{{ $service->name }}" class="form-control" required>
</div>

<div class="mb-3">
    <label class="form-label">Service URL</label>
    <input type="url" name="url" value="{{ $service->url }}" class="form-control" required>
</div>

<button class="btn btn-primary">Update Service</button>
</form>

        </div>
    </div>

</div>

</body>
</html>
