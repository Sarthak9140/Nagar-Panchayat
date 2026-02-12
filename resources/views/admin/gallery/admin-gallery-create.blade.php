<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Gallery Create Form</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(135deg,#eef2f3,#dfe9f3);
    min-height:100vh;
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

/* Heading */
h2{
    letter-spacing:0.5px;
}
</style>

</head>

<body>

<div class="container py-5">

    <!-- Page Heading -->
    <div class="text-center mb-4">
        <h2 class="fw-bold">Create Gallery</h2>
        <p class="text-muted">Add beautiful memories to your gallery</p>
    </div>

    <div class="card shadow-lg border-0">
        <div class="card-body p-4">

            <form method="post" enctype="multipart/form-data" action="{{ route('adminGalleryStore') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold">Gallery Name</label>
                    <input type="text" class="form-control form-control-lg" 
                           placeholder="Enter gallery name" name="name" required>
                </div>

                <!-- Description -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Description</label>
                    <textarea class="form-control" rows="4" 
                              placeholder="Write something about this gallery..."
                              name="description" required></textarea>
                </div>

                <!-- Image Upload -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Upload Image</label>
                    <input type="file" class="form-control" 
                           name="image" accept="image/*"
                           onchange="previewImage(event)" required>

                    <img id="preview" class="preview-img d-none"/>
                </div>

                <!-- Buttons -->
                <!-- Buttons -->
    <div class="d-flex flex-column flex-md-row gap-2 justify-content-md-between">
        
        <button type="reset" 
                class="btn btn-outline-secondary btn-lg w-100 w-md-auto">
            Reset
        </button>

        <button type="submit" 
                class="btn btn-primary btn-lg px-4 w-100 w-md-auto">
            Save Gallery
        </button>

    </div>


            </form>

        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
function previewImage(event){
    const reader = new FileReader();
    reader.onload = function(){
        const output = document.getElementById('preview');
        output.src = reader.result;
        output.classList.remove('d-none');
    }
    reader.readAsDataURL(event.target.files[0]);
}
</script>

</body>
</html>
