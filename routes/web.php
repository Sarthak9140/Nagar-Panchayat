<?php
use App\Http\Controllers\AboutController;
use App\Http\Controllers\admin\AdminAuthLoginController;
use App\Http\Controllers\admin\AdminDashboardController;
use App\Http\Controllers\admin\AdminGalleryController;
use App\Http\Controllers\admin\AdminServiceController;
use App\Http\Controllers\admin\AdminTenderController;
use App\Http\Controllers\admin\AdminComplaintController ;
use App\Http\Controllers\admin\AdminContactController;
use App\Http\Controllers\admin\AdminOfficerController;
use App\Http\Controllers\admin\SettingController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ServicesController;
use App\Http\Controllers\TendorController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\admin\SliderController;
use App\Http\Controllers\OfficerController;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

Route::get("/", [DashboardController::class,"index"])->name("acc.dasboard");
Route::get('/about' , [AboutController::class,'about'])->name('acc.about');
Route::get('/services',[ServicesController::class,'services'])->name('acc.services');
Route::get('/tender',[TendorController::class,'tender'])->name('acc.tender');
Route::get('/contact' , [ContactController::class,'contact'])->name('acc.contact');
Route::post('/contact/store' , [ContactController::class,'store'])->name('acc.contactStore');
Route::get('/gallery', [GalleryController::class,'gallery'])->name('acc.gallery');
Route::get('/complaint' , [ComplaintController::class,'index'])->name('acc.complaint');
Route::post('/complaint/store' , [ComplaintController::class,'store'])->name('complaintStore');
ROute::get('/officer' , [OfficerController::class,'index'])->name('acc.officer');

Route::get('/login', [LoginController::class,'login'])->name('acc.login');
Route::post('processRegister' , [LoginController::class,'processRegister'])->name('acc.processRegister');
Route::post('/login/authenticate', [LoginController::class,'Accauthenticate'])->name('account.authenticate');
Route::get('/register', [LoginController::class,'register'])->name('account.register');

// admin dashboard
// Route::get('/admin/dashboard',[AdminDashboardController::class, 'adminDashboard'])->name('adminDashboard');
// Route::get('/admin/setting',[SettingController::class , 'index'])->name('admin.profile');
// Route::post('/admin/setting/reset',[SettingController::class , 'resetPassword'])->name('reset.password');

// admin complaint dashboard
Route::prefix('admin/complaint')->middleware('checkauth')->group(function(){
Route::get('/' , [AdminComplaintController::class, 'index'])->name('complaint.show');
Route::put('/{id}' , [AdminComplaintController::class, 'markDone'])->name('complaint.done');
Route::delete('/{id}', [AdminComplaintController::class, 'destroy'])->name('complaint.delete');
});

//admin tender
Route::prefix('admin/tender')->middleware('checkauth')->group(function(){
    Route::get('/' , [AdminTenderController::class, 'tender'])->name('adminTender');
Route::get('/create' , [AdminTenderController::class, 'index'])->name('adminTenderCreate');
Route::put('/update/{id}' , [AdminTenderController::class,'update'])->name('adminTenderUpdate');
Route::post('/store' , [AdminTenderController::class,'store'])->name('adminTenderStore');
Route::get('/edit/{id}' , [AdminTenderController::class,'edit'])->name('adminTenderEdit');
Route::delete('/delete/{id}' , [AdminTenderController::class,'delete'])->name('adminTenderDelete');
});



//admin gallery
Route::prefix('admin/gallery')->middleware('checkauth')->group(function(){
    Route::get('/' , [AdminGalleryController::class,'gallery'])->name('adminGallery');
Route::get('/create' , [AdminGalleryController::class,'galleryCreate'])->name('adminGalleryCreate');
Route::put('/update/{id}' , [AdminGalleryController::class,'update'])->name("adminGalleryUpdate");
Route::post('/store' , [AdminGalleryController::class,'store'])->name("adminGalleryStore");
Route::get('/edit/{id}' , [AdminGalleryController::class,'galleryEdit'])->name("adminGalleryEdit");
Route::delete('/delete/{id}' , [AdminGalleryController::class,'delete'])->name("adminGalleryDelete");
});


//admin service

Route::prefix('admin/service')->middleware('checkauth')->group(function(){
Route::get('/',[AdminServiceController::class , 'service'])->name('adminService');
Route::get('/create' , [AdminServiceController::class , 'index'])->name('adminServiceCreate');
Route::post('/store' , [AdminServiceController::class , 'store'])->name('adminServiceStore');
Route::get('/edit/{id}' , [AdminServiceController::class,'edit'])->name('adminServiceEdit');
Route::put('/update/{id}' , [AdminServiceController::class,'update'])->name('adminServiceUpdate');
Route::delete('/delete/{id}' , [AdminServiceController::class,'delete'])->name('adminServiceDelete');
});

//admin auth
Route::get('admin/register' , [AdminAuthLoginController::class,'register'])->name('adminRegister');
Route::get('admin/login' , [AdminAuthLoginController::class,'index'])->name('adminLogin');
Route::post('/processAdminRegister' , [AdminAuthLoginController::class,'processRegister'])->name('AdminprocessRegister');
Route::post('/Adminauthenticate',[AdminAuthLoginController::class,'Adminauthenticate'])->name('Adminauthenticate');
Route::post('admin/logout', [AdminAuthLoginController::class,'logout'])->name('adminLogout');

//image slider
Route::prefix('admin')->middleware('checkauth')->group(function () {
    Route::get('/slider', [SliderController::class, 'index'])->name('admin.slider.index');
    Route::get('/slider/create', [SliderController::class, 'create'])->name('admin.slider.create');
    Route::post('/slider', [SliderController::class, 'store'])->name('admin.slider.store');
    Route::delete('/slider/{id}', [SliderController::class, 'destroy'])->name('admin.slider.destroy');
});

Route::get('/lang/{locale}', function ($locale) {

    if (!in_array($locale, ['en','hi'])) {
        abort(404);
    }

    Session::put('locale', $locale);
    App::setLocale($locale);

    return redirect()->back();
});

// main dashboard
Route::prefix('admin')->middleware('checkauth')->group(function(){
Route::get('/dashboard',[AdminDashboardController::class, 'adminDashboard'])->name('adminDashboard');
Route::get('/setting',[SettingController::class , 'index'])->name('admin.profile');
Route::post('/setting/reset',[SettingController::class , 'resetPassword'])->name('reset.password');
});

Route::get('admin/contact',[AdminContactController::class ,'index'])->name('admin.contact');
Route::get('admin/contact/sms/{id}',[AdminContactController::class ,'sms'])->name('admin.sms');
Route::post('admin/contact/sms/sent',[AdminContactController::class ,'processSms'])->name('admin.smsSend');
Route::delete('admin/contact/{id}', [AdminContactController::class, 'destroy'])->name('admin.contact.delete');

Route::get('/admin/officer' , [AdminOfficerController::class , 'index'])->name('admin.officer');
Route::post('/admin/officer/store' , [AdminOfficerController::class , 'store'])->name('admin.officer.store');
Route::get('/admin/officer/create' , [AdminOfficerController::class , 'create'])->name('admin.officer.create');
Route::put('/admin/officer/update/{id}' , [AdminOfficerController::class , 'update'])->name('admin.officer.update');
Route::get('/admin/officer/edit/{id}' , [AdminOfficerController::class , 'edit'])->name('admin.officer.edit');
Route::delete('/admin/officer/delete/{id}' , [AdminOfficerController::class , 'delete'])->name('admin.officer.delete');