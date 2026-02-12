<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Officer</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

<style>
body{
  background:#f5f7fb;
  font-family:'Poppins',sans-serif;
}

/* CARD */
.admin-card{
  border:none;
  border-radius:14px;
  box-shadow:0 15px 40px rgba(0,0,0,0.08);
}

/* INPUT */
.custom-input{
  height:48px;
  border-radius:8px;
  border:1px solid #dce1e7;
  font-size:15px;
}
.custom-input:focus{
  box-shadow:none;
  border-color:#0d6efd;
}

.form-label{
  font-weight:600;
  color:#333;
}

/* IMAGE PREVIEW */
.image-preview{
  width:140px;
  height:140px;
  border-radius:50%;
  border:2px dashed #cfd8dc;
  display:flex;
  align-items:center;
  justify-content:center;
  color:#90a4ae;
  font-size:14px;
  overflow:hidden;
  background:#f8fafc;
}
.image-preview img{
  width:100%;
  height:100%;
  object-fit:cover;
}

/* BUTTONS */
.btn-primary{
  background:#0d6efd;
  border:none;
  border-radius:8px;
}
.btn-secondary,.btn-light{
  border-radius:8px;
}

/* ===== MOBILE RESPONSIVE ===== */
@media (max-width: 768px){

  .container{
    padding-left:12px;
    padding-right:12px;
  }

  .card-body{
    padding:22px !important;
  }

  h4{
    text-align:center;
  }

  .image-preview{
    width:120px;
    height:120px;
  }

  .text-end{
    text-align:center !important;
  }

  .text-end button{
    width:100%;
    margin-top:10px;
  }

  .btn-primary{
    margin-left:0 !important;
  }
}
</style>
</head>

<body>

<div class="container py-4">

  <!-- Back Button -->
  <div class="mb-3">
    <a href="{{ route('admin.officer') }}" class="btn btn-secondary w-100 w-md-auto">
      ← Back
    </a>
  </div>

  <div class="card admin-card">
    <div class="card-body p-4">

      <h4 class="mb-4 fw-semibold">Add Officer</h4>

      <form action="{{ route('admin.officer.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row g-4">

          <div class="col-md-6">
            <label class="form-label">Officer Name</label>
            <input type="text" name="name" value="{{ old('name') }}"
                   class="form-control custom-input"
                   placeholder="Enter officer name" required>
          </div>

          <div class="col-md-6">
            <label class="form-label">Designation / Title</label>
            <input type="text" name="title" value="{{ old('title') }}"
                   class="form-control custom-input"
                   placeholder="e.g. Executive Officer" required>
          </div>

          <div class="col-md-6">
            <label class="form-label">Mobile Number</label>
            <input type="text" name="mobile" value="{{ old('mobile') }}"
                   class="form-control custom-input"
                   placeholder="Optional">
          </div>

          <div class="col-md-6">
            <label class="form-label">Officer Image</label>
            <input type="file" name="image"
                   class="form-control custom-input"
                   accept="image/*"
                   onchange="previewImage(this)">
          </div>

          <div class="col-12 d-flex justify-content-center">
            <div class="image-preview" id="imagePreview">
              <span>Image Preview</span>
            </div>
          </div>

          <div class="col-12 text-end mt-3">
            <button type="reset" class="btn btn-light px-4">
              Cancel
            </button>
            <button type="submit" class="btn btn-primary px-4 ms-2">
              Save Officer
            </button>
          </div>

        </div>
      </form>

    </div>
  </div>
</div>

<script>
function previewImage(input){
  const preview = document.getElementById('imagePreview');
  preview.innerHTML = "";

  if(input.files && input.files[0]){
    const reader = new FileReader();
    reader.onload = e => {
      const img = document.createElement('img');
      img.src = e.target.result;
      preview.appendChild(img);
    };
    reader.readAsDataURL(input.files[0]);
  } else {
    preview.innerHTML = "<span>Image Preview</span>";
  }
}
</script>

</body>
</html>
