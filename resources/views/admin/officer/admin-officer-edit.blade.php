<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Officer</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body{
  background:#f4f7fb;
  padding:25px;
  font-family:'Segoe UI',sans-serif;
}

.card{
  background:#fff;
  border-radius:16px;
  padding:25px;
  max-width:900px;
  margin:auto;
  box-shadow:0 14px 40px rgba(0,0,0,0.08);
}

h2{
  margin-bottom:20px;
  font-size:26px;
  font-weight:700;
  color:#1f2a37;
}

.form-group{
  margin-bottom:18px;
}

label{
  font-weight:600;
  margin-bottom:6px;
  display:block;
}

input{
  width:100%;
  padding:12px;
  border-radius:8px;
  border:1px solid #dce1e7;
  font-size:15px;
}

input:focus{
  outline:none;
  border-color:#0d6efd;
}

.image-preview{
  width:140px;
  height:140px;
  border-radius:50%;
  border:2px dashed #cfd8dc;
  display:flex;
  align-items:center;
  justify-content:center;
  overflow:hidden;
  margin-top:10px;
}

.image-preview img{
  width:100%;
  height:100%;
  object-fit:cover;
}

.actions{
  display:flex;
  justify-content:flex-end;
  gap:10px;
  margin-top:25px;
}

.btn{
  padding:10px 20px;
  border-radius:8px;
  font-weight:600;
  text-decoration:none;
  border:none;
  cursor:pointer;
}

.btn-back{
  background:#e0e0e0;
  color:#333;
}

.btn-save{
  background:#0d6efd;
  color:#fff;
}
</style>
</head>

<body>

<div class="card">
<h2>Edit Officer</h2>

<form action="{{ route('admin.officer.update',$officer->id) }}"
      method="POST"
      enctype="multipart/form-data">
@csrf
@method('PUT')

<div class="form-group">
  <label>Officer Name</label>
  <input type="text" name="name" value="{{ $officer->name }}" required>
</div>

<div class="form-group">
  <label>Designation / Title</label>
  <input type="text" name="title" value="{{ $officer->title }}" required>
</div>

<div class="form-group">
  <label>Mobile Number</label>
  <input type="text" name="mobile" value="{{ $officer->mobile }}" >
</div>

<div class="form-group">
  <label>Officer Image</label>
  <input type="file" name="image" onchange="previewImage(this)">
</div>

<div class="image-preview" id="preview">
  <img src="{{ asset('upload/officers/'.$officer->image) }}"
       onerror="this.src='https://via.placeholder.com/140'">
</div>

<div class="actions">
  <a href="{{ route('admin.officer') }}" class="btn btn-back">Cancel</a>
  <button type="submit" class="btn btn-save">Update Officer</button>
</div>

</form>
</div>

<script>
function previewImage(input){
  const preview = document.getElementById('preview');
  preview.innerHTML = '';

  if(input.files && input.files[0]){
    const reader = new FileReader();
    reader.onload = e => {
      const img = document.createElement('img');
      img.src = e.target.result;
      preview.appendChild(img);
    };
    reader.readAsDataURL(input.files[0]);
  }
}
</script>

</body>
</html>
