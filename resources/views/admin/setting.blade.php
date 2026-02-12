<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Profile</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    background:linear-gradient(135deg,#4e73df,#1cc88a);
}
.profile-card{
    background:#fff;
    max-width:420px;
    width:100%;
    padding:30px;
    border-radius:12px;
    box-shadow:0 15px 40px rgba(0,0,0,.15);
}
.profile-header{text-align:center;margin-bottom:25px;}
.profile-header h2{color:#333;font-weight:600;}
.profile-header p{font-size:14px;color:#777;}
.info-group{margin-bottom:15px;}
.info-group label{font-size:13px;color:#555;}
.info-group input{
    width:100%;
    padding:10px;
    border:1px solid #ddd;
    border-radius:6px;
    background:#f9f9f9;
}
.profile-actions{display:flex;gap:10px;}
.btn{
    flex:1;
    padding:10px;
    border:none;
    border-radius:6px;
    cursor:pointer;
}
.btn-reset{background:#4e73df;color:#fff;}
.btn-back{background:#e0e0e0;}
/* Modal */
.modal{
    position:fixed;
    inset:0;
    background:rgba(0,0,0,.5);
    display:none;
    align-items:center;
    justify-content:center;
}
.modal-box{
    background:#fff;
    width:100%;
    max-width:360px;
    padding:25px;
    border-radius:10px;
}
.modal-box h3{margin-bottom:10px;}
.modal-box input{
    width:100%;
    padding:10px;
    margin-bottom:10px;
    border:1px solid #ddd;
    border-radius:6px;
}
.modal-actions{display:flex;gap:10px;}
</style>
</head>

<body>

<div class="profile-card">
    <div class="profile-header">
        <h2>User Profile</h2>
        <p>Manage your account</p>
    </div>

    @if(session('success'))
        <p style="color:green;text-align:center">{{ session('success') }}</p>
    @endif

    <div class="info-group">
        <label>Name</label>
        <input type="text" value="{{ $user->name }}" disabled>
    </div>

    <div class="info-group">
        <label>Email</label>
        <input type="email" value="{{ $user->email }}" disabled>
    </div>

    <div class="profile-actions">
        <button class="btn btn-reset" onclick="openModal()">Reset Password</button>
        <button class="btn btn-back" onclick="history.back()">Back</button>
    </div>
</div>

<!-- RESET PASSWORD MODAL -->
<div class="modal" id="passwordModal">
    <div class="modal-box">
        <h3>Reset Password</h3>

        <form method="POST" action="{{ route('reset.password') }}">
            @csrf

            <input type="password" name="password" placeholder="New Password" required>
            <input type="password" name="password_confirmation" placeholder="Confirm Password" required>

            <div class="modal-actions">
                <button class="btn btn-reset" type="submit">Save</button>
                <button type="button" class="btn btn-back" onclick="closeModal()">Cancel</button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal(){
    document.getElementById('passwordModal').style.display='flex';
}
function closeModal(){
    document.getElementById('passwordModal').style.display='none';
}
</script>

</body>
</html>
