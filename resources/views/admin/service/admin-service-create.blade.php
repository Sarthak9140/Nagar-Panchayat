<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Service Create Form</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Font Awesome Icons -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(135deg,#eef2f3,#dfe9f3);
    min-height:100vh;
    font-family:"Segoe UI", Tahoma, sans-serif;
}
.card{
    border-radius:18px;
    transition:0.3s;
}
.card:hover{
    transform: translateY(-5px);
    box-shadow:0 15px 35px rgba(0,0,0,0.1);
}
.form-control{
    border-radius:10px;
    padding:12px;
}
.form-control:focus{
    border-color:#198754;
    box-shadow:0 0 0 0.2rem rgba(25,135,84,.25);
}
.btn{
    border-radius:10px;
    padding:10px 18px;
    font-weight:500;
}
.preview-img{
    max-width:160px;
    border-radius:12px;
    margin-top:12px;
    border:3px solid #e9ecef;
    padding:4px;
    background:white;
}
.form-actions{
    display:flex;
    justify-content:space-between;
    gap:12px;
}
.right-btns{
    display:flex;
    gap:10px;
}
@media (max-width:768px){
    .form-actions,
    .right-btns{
        flex-direction:column;
    }
    .form-actions a,
    .form-actions button{
        width:100%;
    }
}
</style>
</head>

<body>

<div class="container py-5">
    <div class="text-center mb-4">
        <h2 class="fw-bold"><i class="fa-solid fa-plus-circle text-success"></i> Publish Service</h2>
        <p class="text-muted">Create a new service</p>
    </div>

    <div class="card shadow-lg border-0">
        <div class="card-body p-4">

        <form action="{{ route('adminServiceStore') }}" method="POST">
@csrf

<div class="mb-3">
    <label class="form-label">Service Name</label>
    <input type="text" name="name" class="form-control" required>
</div>

<div class="mb-3">
    <label class="form-label">Service URL</label>
    <input type="url" name="url" class="form-control" placeholder="https://example.com" required>
</div>

<button class="btn btn-primary">Save Service</button>
</form>


        </div>
    </div>
</div>

<script>
function previewService(event){
    const reader = new FileReader();
    reader.onload = () => {
        const img = document.getElementById('previewService');
        img.src = reader.result;
        img.classList.remove('d-none');
    }
    reader.readAsDataURL(event.target.files[0]);
}
</script>

</body>
</html>
