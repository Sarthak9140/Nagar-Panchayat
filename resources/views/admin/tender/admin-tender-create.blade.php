<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Tender Create Form</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(135deg,#eef2f3,#dfe9f3);
    min-height:100vh;
}

/* Layout */
.container{
    max-width: 820px;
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

h2{
    letter-spacing:0.5px;
}

@media (max-width: 576px){
    body{
        background: #eef2f3;
    }

    .container{
        padding-left:16px;
        padding-right:16px;
    }

    .card{
        border-radius:14px;
    }

    .card-body{
        padding:20px;
    }

    .form-control{
        padding:10px;
        font-size:15px;
    }

    .btn{
        width:100%;
    }

    .action-buttons{
        gap:10px;
        flex-direction:column;
        align-items:stretch;
    }

    #previewTender{
        height:260px !important;
    }
}

</style>

</head>

<body>

<div class="container py-5">

<div class="text-center mb-4">
<h2 class="fw-bold">Publish Tender</h2>
<p class="text-muted">Publish Your Tender</p>
</div>

<div class="card shadow-lg border-0">
<div class="card-body p-4">

<form method="POST"
      action="{{ route('adminTenderStore') }}"
      enctype="multipart/form-data">
@csrf
<div class="mb-3">
<label class="form-label fw-semibold">Tender Name</label>
<input type="text" class="form-control form-control-lg" placeholder="Enter Tender name" name="name" required>
</div>

<div class="mb-3">
<label class="form-label fw-semibold">Tender Ref_no</label>
<input type="text" class="form-control form-control-lg" placeholder="Enter Tender Ref_no" name="ref_no" required>
</div>

<div class="mb-3">
<label class="form-label fw-semibold">Description</label>
<textarea class="form-control" rows="4" name="description" required></textarea>
</div>

<div class="mb-3">
    <label class="form-label fw-semibold">Upload Tender (PDF)</label>

    <input type="file"
           name="tender_file"
           class="form-control"
           accept="application/pdf"
           onchange="previewTender(event)"
           required>

    <iframe id="previewTender"
            class="w-100 mt-2 d-none"
            style="height: 400px; border: 1px solid #ddd;">
    </iframe>
</div>


<div class="d-flex justify-content-between action-buttons">

    <div>
        <button type="reset" class="btn btn-outline-secondary me-2">
            Reset
        </button>

        <button type="submit" class="btn btn-success px-4">
            Save Tender
        </button>
    </div>

</div>

</form>

</div>
</div>

</div>

<script>
function previewTender(event) {
    const file = event.target.files[0];
    const preview = document.getElementById('previewTender');

    if (file && file.type === "application/pdf") {
        const fileURL = URL.createObjectURL(file);
        preview.src = fileURL;
        preview.classList.remove('d-none');
    } else {
        preview.classList.add('d-none');
        alert("Please upload a PDF file only");
    }
}


</script>

</body>
</html>
