<?php

use App\Http\Controllers\BloodBankController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ComponentTestingMasterController;
use App\Http\Controllers\CampController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\DonorController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\PatientDiseaseRegistrationController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\SerologyController;
use App\Http\Controllers\PatientJourneyController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\inventorystockController;

use App\Http\Controllers\DonorBloodStockController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\BloodBankBannerController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\DonorBulkStockController;
use App\Http\Controllers\LegalReportController;
use App\Http\Controllers\ComponentDiscardRegisterController;
use App\Http\Controllers\QcReportController;
use App\Http\Controllers\NewQcReportController;
use App\Http\Controllers\CouponController;
use App\Http\Controllers\DonorImportController;
use App\Http\Controllers\AbhaController;

/*
|--------------------------------------------------------------------------
| Component Discard Register
|--------------------------------------------------------------------------
*/







Route::resource('blood-bank-banners', BloodBankBannerController::class)
        ->parameter('blood-bank-banners', 'blood_bank_banner') 
        ->only(['index', 'store', 'edit', 'update', 'destroy']);


Route::get('/', function () {
    return view('auth.login');
});
Route::get('{company}/testing-serology-isssue-report-qr/{id}', [PatientJourneyController::class, 'showissueReportQR'])->name('patientIndex.isssue-report-qr');
 Route::get('{company}/donor-print/{id}', [DonorController::class, 'printQr'])->name('donorPrintqr');
Route::get('/allocation/next-subname', [PatientJourneyController::class, 'ajaxNextSubName']);

Route::get('/setting-analytics', function () {
    return view('setting-analytics.index');
});

Route::get('/dashboard/voluntary-donors-data/{days}', [DashboardController::class, 'getVoluntaryDonorData']);


Route::middleware(['auth'])->group(function () {
    Route::post('/donor-blood-stock/move', [DonorBloodStockController::class, 'moveToStock'])
        ->name('donorBloodStock.move');

    Route::get('/donor-import/{company}', [DonorImportController::class, 'index'])->name('donor.import.index');
    Route::post('/donor-import/{company}', [DonorImportController::class, 'import'])->name('donor.import');
    Route::post('/donor-import/{company}/confirm', [DonorImportController::class, 'confirm'])->name('donor.import.confirm');
    Route::get('/donor-import/download/{id}', [DonorImportController::class, 'download'])->name('donor.import.download');
    Route::match(['post', 'delete'], '/donor-import/{company}/delete/{id}', [DonorImportController::class, 'destroy'])->name('donor.import.delete');

    Route::post('/serology-store-test', [SerologyController::class, 'storetest'])
        ->name('serology.storetest');

    Route::delete('/serology/delete-bag/{id}', [SerologyController::class, 'deleteBag'])->name('serology.deleteBag');

    Route::post('/ttd-validate', [SerologyController::class, 'validateTTD'])
        ->name('ttd.validate');
        
    Route::post('/ttd/validate-single/{company}', [SerologyController::class, 'validateSingleTTD'])
        ->name('ttd.validate.single');
});

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'company.prefix'])->prefix('{company}')->group(function () {
    
    Route::get('/search-unit', [App\Http\Controllers\SearchController::class, 'searchUnit'])->name('search.unit');

    Route::get('/admin', function () {
        return view('admin-settings.index');
    });

    Route::resource('permissions', PermissionController::class);

    Route::delete(
        'blood-bank/cleanup',
        [BloodBankController::class, 'cleanup']
    )->name('bloodbank.cleanup');

    Route::get('whatsapp-form', [AdminController::class, 'showWhatsupPage'])->name('whatsapp.form');
    Route::post('whatsapp-message', [AdminController::class, 'MessageSend'])->name('whatsapp.send');
    Route::post('whatsapp-recharge', [AdminController::class, 'requestRecharge'])->name('whatsapp.recharge.request');
    Route::get('whatsapp-recharges', [AdminController::class, 'viewRecharges'])->name('whatsapp.recharges');
    Route::post('whatsapp-recharge/{id}/approve', [AdminController::class, 'approveRecharge'])->name('whatsapp.recharge.approve');
    Route::post('whatsapp-recharge/{id}/reject', [AdminController::class, 'rejectRecharge'])->name('whatsapp.recharge.reject');
    Route::post('whatsapp-manual-recharge', [AdminController::class, 'manualRecharge'])->name('whatsapp.recharge.manual');
    Route::post('whatsapp-access/{id}/toggle', [AdminController::class, 'toggleWhatsappAccess'])->name('whatsapp.access.toggle');

    Route::resource('roles', RoleController::class);
    Route::get('/inventory', [inventorystockController::class, 'index'])->name('inventory.index');
    Route::get('inventory/main-index', [inventorystockController::class, 'mainIndex'])->name('inventory.mainIndex');
    Route::get('inventory/consumable-stock-index', [inventorystockController::class, 'consumableStockIndex'])->name('inventory.consumableStockIndex');
    Route::get('inventory/consumable-stock-create', [inventorystockController::class, 'consumableStockCreate'])->name('inventory.consumableStockCreate');
    Route::post('inventory/consumables-stock', [inventorystockController::class, 'store'])->name('consumables.stock.store');

Route::get('inventory/consumables/stock/{id}', [inventorystockController::class, 'showconsumableStock'])
    ->name('consumables.stock.show');
Route::get('inventory/consumables-stock/{id}/edit', [inventorystockController::class, 'edit'])->name('consumables.stock.edit');
Route::put('inventory/consumables-stock/{id}', [inventorystockController::class, 'update'])->name('consumables.stock.update');

Route::delete('inventory/consumables-stock/{id}', [inventorystockController::class, 'destroy'])->name('consumables.stock.destroy');

Route::get('inventory/issue-stock/index', [inventorystockController::class, 'issueStockIndex'])->name('inventory.issueStockIndex');
Route::get('inventory/issue-stock/create', [inventorystockController::class, 'createIssueStock'])->name('inventory.issueStockCreate');
Route::post('inventory/consumables-issue-stock/store', [inventorystockController::class, 'storeIssueStock'])->name('consumables.issuestock.store');

Route::get('/inventory/{id}', [inventorystockController::class, 'show'])->name('inventory.show');

Route::post('/products', [inventorystockController::class, 'storeProduct']);
Route::get('/products/list', [inventorystockController::class, 'listProduct']);

Route::post('/testing/serology/store', [SerologyController::class, 'storeJourney'])
    ->name('testing.serology.store-journey');
Route::post('/testing/serology/store-validate', [SerologyController::class, 'validateDonor'])
    ->name('testing.serology.validate-donor-bloodgroup');
  Route::post('/testing/serology/store-component', [SerologyController::class, 'Componentinitial'])
    ->name('testing.serology.component-initial-bloodgroup'); 
    
    Route::post('/testing/serology/component-child-update', 
    [SerologyController::class, 'updateChildMbVol']
)->name('testing.serology.component-child-update');

    
     Route::post('/testing/serology/complete-component', [SerologyController::class, 'ComponentStatus'])
    ->name('testing.serology.component-processing-complete'); 

Route::get('testing-serology/index', [SerologyController::class, 'indexView'])->name('serology.indexView');
Route::get('testing-serology/patient-index', [PatientJourneyController::class, 'patientIndex'])->name('patientIndex.view');

Route::get('completed/patient-index', [PatientJourneyController::class, 'CompletedPatientIndex'])->name('completed.patientIndex');

Route::get('/completed-patient-view/{id}', [PatientJourneyController::class, 'showCompletedPatients'])->name('completed-patient.showCompleted');

Route::get('testing-serology/patient-create', [PatientJourneyController::class, 'patientCreate'])->name('patientIndex.create');
Route::post('/testing-serology/store', [PatientJourneyController::class, 'storePatientJourney'])->name('testing.serology.store');

Route::get('/testing-serology-stiker1/{id}/{issue}', [PatientJourneyController::class, 'showstiker1'])->name('patientIndex.showstiker1');
Route::get('/testing-serology-stiker2/{id}/{issue}', [PatientJourneyController::class, 'showstiker2'])->name('patientIndex.showstiker2');
Route::get('/testing-serology-isssue-report/{id}/{issue}', [PatientJourneyController::class, 'showissueReport'])->name('patientIndex.isssue-report');

Route::post('/testing-serology/patientjourneycomplete/{id}/complete', [PatientJourneyController::class, 'markPatientCompleted'])
    ->name('patient.markCompleted');



Route::get('testing-serology/donor-index', [SerologyController::class, 'DonorIndex'])->name('donorSerology.DonorIndex');

Route::get('completed/donor-index', [SerologyController::class, 'CompletedDonorIndex'])->name('donorSerology.CompletedDonorIndex');
Route::get('completed/donor-view/{id}', [SerologyController::class, 'CompletedDonorView'])->name('donorSerology.CompletedDonorview');

Route::get('testing-serology/donor-create/{id}', [SerologyController::class, 'DonorCreate'])->name('donorSerology.DonorCreate');

Route::post('/testing-serology/donor-store', [SerologyController::class, 'storeDonorJourney'])->name('donorSerology.storeDonorJourney');


// store hospitals  
  Route::post('/hospitals', [PatientController::class, 'storeHospital'])->name('hospitals.store');
    Route::get('/hospitals/list', [PatientController::class, 'list'])->name('hospitals.list');
   Route::get('patient/print/{id}', [PatientController::class, 'print'])->name('patientPrint');
   Route::get('patient/barcode/{id}', [PatientController::class, 'printBarcode'])->name('patient.barcode');

    // patient dieases registration


Route::resource('report-analytics/disease-registrations', PatientDiseaseRegistrationController::class)
    ->names([
        'index' => 'patient-disease-registrations.index',
        'create' => 'patient-disease-registrations.create',
        'store' => 'patient-disease-registrations.store',
        'show' => 'patient-disease-registrations.show',
        'edit' => 'patient-disease-registrations.edit',
        'update' => 'patient-disease-registrations.update',
        'destroy' => 'patient-disease-registrations.destroy',
    ]);
    
    
  Route::get('/patients-by-disease', [PatientDiseaseRegistrationController::class, 'getPatientsByDisease'])
    ->name('getPatientsByDisease');

// report and analytics

Route::get('report-counter', [ReportController::class, 'counterReportFilter'])
    ->name('counterReportFilter');

Route::get('report-tti', [ReportController::class, 'ttiReportFilter'])
    ->name('ttiReportFilter');

Route::get('report-analytics', [ReportController::class, 'reportIndex'])
    ->name('reportIndex');

Route::get('report-patient-all', [ReportController::class, 'patientReportIndex'])
    ->name('patientReportIndex');

Route::get('report-patient-filter', [ReportController::class, 'patientReportFilter'])
    ->name('patientReportFilter');

Route::get('report-donor-all', [ReportController::class, 'donorReportIndex'])
    ->name('donorReportIndex');

Route::get('report-component-all', [ReportController::class, 'componentReportIndex'])
    ->name('componentReportIndex');

Route::get('report-MIS-all', [ReportController::class, 'MISReportIndex'])
    ->name('MISReportIndex');

Route::get('report-loan-all', [ReportController::class, 'loanReportIndex'])
    ->name('loanReportIndex');

Route::get('report-blood-bag-history', [ReportController::class, 'bloodBagHistoryIndex'])
    ->name('bloodBagHistoryIndex');
    
 
// Camp Management routes
Route::get('camp-management', [CampController::class, 'campManagement'])->name('camp.management');
Route::get('camp-management/camp-registration', [CampController::class, 'campRegistration'])->name('camp.registration');
Route::get('camp-management/barcode-generate', [CampController::class, 'barcodeGenerateView'])->name('camp.barcode.generate');
Route::post('camp-management/barcode-print', [CampController::class, 'barcodePrint'])->name('camp.barcode.print');
Route::post('/camps/store-unit', [CampController::class, 'storeUnit'])->name('camps.storeUnit');

Route::get('/camp-donor-download-file/{id}', [CampController::class, 'download'])->name('camp-donor.download');

Route::get('camp-management/camp-index', [CampController::class, 'campIndex'])->name('camp.index');
Route::get('camp-management/view-camp', [CampController::class, 'viewCamp'])->name('camp.view');

Route::post('/organisers/store', [CampController::class, 'storeOrganizer'])->name('organisers.store');
    Route::post('/camps/store', [CampController::class, 'store'])->name('camps.store');
    Route::get('camp-management/camps/{id}', [CampController::class, 'show'])->name('camps.show');        // View a single camp
    Route::get('camp-management/camps/{id}/edit', [CampController::class, 'edit'])->name('camps.edit');   // Edit camp
    Route::put('camps/{id}', [CampController::class, 'update'])->name('camps.update');    // Update camp
    Route::delete('camps/{id}', [CampController::class, 'destroy'])->name('camps.destroy'); // Delete camp
    
    
    // camp checkpoint
    Route::get('camp-management/camp-checklist-view', [CampController::class, 'campChecklistView'])->name('camp.checklist.view');
    Route::get('camp-management/camp-checklist', [CampController::class, 'campChecklist'])->name('camp.checklist');
    Route::post('/camp-checkpoints/store', [CampController::class, 'storeChecklist'])->name('camp.checklist.store');
    Route::get('camp-management/camp-checkpoints/{id}/edit', [CampController::class, 'editChecklist'])->name('camps.checklist.edit'); 
      Route::put('camp-checkpoints/{id}', [CampController::class, 'updateChecklist'])->name('camps.checklist.update'); 
       Route::get('camp-management/camp-checkpoints/{id}', [CampController::class, 'showChecklist'])->name('camps.checklist.show');  
    Route::delete('camp-checkpoints/{id}', [CampController::class, 'destroyChecklist'])->name('camps.checklist.destroy');
    
    // camp duty route
        Route::get('camp-management/camp-duty-view', [CampController::class, 'campDutyView'])->name('camp.duty.view');
        Route::get('camp-management/camp-duty-create', [CampController::class, 'campDutyCreate'])->name('camp.duty.create');
     Route::post('/camp-duty/store', [CampController::class, 'storeDuty'])->name('camps.duty.store');
    Route::get('camp-management/camp-duty/{id}/edit', [CampController::class, 'editDuty'])->name('camps.duty.edit'); 
      Route::put('camp-duty/{id}', [CampController::class, 'updateDuty'])->name('camps.duty.update'); 
       Route::get('camp-management/camp-duty/{id}', [CampController::class, 'showDuty'])->name('camps.duty.show');  
    Route::delete('camp-duty/{id}', [CampController::class, 'destroyDuty'])->name('camps.duty.destroy');
    
  /* ================= CREATE / STORE ================= */

Route::get('/legal-report', [LegalReportController::class, 'index'])
    ->name('legal.report.index');

Route::get('/legal-report-create', [LegalReportController::class, 'create'])
    ->name('legal.report.create');

Route::post('/legal-report', [LegalReportController::class, 'store'])
    ->name('legal.report.store');

Route::post('/legal-report-staff-doc', [LegalReportController::class, 'storeStaffDoc'])
    ->name('legal.report.Staff.doc');

Route::post('/legal-report-calibration-doc', [LegalReportController::class, 'storeCalibrationDoc'])
    ->name('legal.report.calibration.doc');

Route::post('/approval-type/store', [LegalReportController::class, 'storeApprovalType'])
    ->name('approval.type.store');
    
  
     Route::post('/store', [NewQcReportController::class, 'storeNewQC'])
        ->name('newqc.store');

    Route::get('/edit/{id}', [NewQcReportController::class, 'editNewQC'])
        ->name('newqc.edit');

    Route::post('/update/{id}', [NewQcReportController::class, 'updateNewQC'])
        ->name('newqc.update');

    Route::delete('/delete/{id}', [NewQcReportController::class, 'destroyNewQC'])
        ->name('newqc.delete');




    Route::post('qc-report/store', [LegalReportController::class, 'storeQC'])
        ->name('qc.report.store');
        
        Route::get('qc-report/{id}/edit', [LegalReportController::class, 'editQc'])
    ->name('qc.report.edit');
        
        Route::put('/qc-report/{id}', [LegalReportController::class, 'updateQC'])
    ->name('qc.report.update');

Route::delete('/qc-report/{id}', [LegalReportController::class, 'destroyQC'])
    ->name('qc.report.destroy');

Route::get('bulk-coupons',
    [CouponController::class,'index']
)->name('coupons.index');

Route::post('bulk-coupons/store',
    [CouponController::class,'storeBulk']
)->name('coupons.store.bulk');

Route::get('bulk-coupons/download/{camp}/{date}',
    [CouponController::class,'downloadExcel']
)->name('coupons.download');





/* ================= GOVERNMENT APPROVAL ================= */

Route::get('/legal-report/{id}/edit', [LegalReportController::class, 'edit'])
    ->name('legal.report.edit');

Route::put('/legal-report/{id}', [LegalReportController::class, 'update'])
    ->name('legal.report.update');

Route::delete('/legal-report/{id}', [LegalReportController::class, 'destroy'])
    ->name('legal.report.destroy');



/* ================= STAFF DOCUMENT ================= */

Route::get('/staff-document/{id}/edit', [LegalReportController::class, 'editStaff'])
    ->name('staff.document.edit');

Route::put('/staff-document/{id}', [LegalReportController::class, 'updateStaff'])
    ->name('staff.document.update');

Route::delete('/staff-document/{id}', [LegalReportController::class, 'destroyStaff'])
    ->name('staff.document.destroy');



/* ================= CALIBRATION DOCUMENT ================= */

Route::get('/calibration/{id}/edit', [LegalReportController::class, 'editCalibration'])
    ->name('calibration.edit');

Route::put('/calibration/{id}', [LegalReportController::class, 'updateCalibration'])
    ->name('calibration.update');

Route::delete('/calibration/{id}', [LegalReportController::class, 'destroyCalibration'])
    ->name('calibration.destroy');


Route::get(
    '/component-discard/search',
    [ComponentDiscardRegisterController::class, 'search']
)->name('component.discard.search');

Route::post('/check-coupon', [CouponController::class, 'check'])
     ->name('coupon.check');


    // Create – show discard form
    Route::get('component-discard/create', 
        [ComponentDiscardRegisterController::class, 'create']
    )->name('component.discard.create');

    // Store – save discard entry
    Route::post('component-discard/store', 
        [ComponentDiscardRegisterController::class, 'store']
    )->name('component.discard.store');
// Route::get('patient', [PatientController::class, 'index'])->name('patient.index');
// Route::get('patient/create-patient', [PatientController::class, 'create'])->name('patient.create');
// Route::get('patient/edit-patient', [PatientController::class, 'edit'])->name('patient.edit');
// Route::get('patient/view-patient', [PatientController::class, 'show'])->name('patient.show');

Route::resource('patient', PatientController::class);
Route::post('patient/refund/{id}', [PatientController::class, 'processRefund'])->name('patient.refund');

Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard.index');


Route::get('loan/index-view', [LoanController::class, 'loanIndexView'])->name('loan.loanIndexView');

Route::get('loan', [LoanController::class, 'loanDetailsIndex'])->name('loan.loanDetailsIndex');
Route::get('loan/create-loan', [LoanController::class, 'loanDetailsCreate'])->name('loan.loanDetailsCreate');
Route::post('loan/loan-master/store', [LoanController::class, 'storeLoanMaster'])->name('loan-master.store');
    Route::get('loan/{id}/edit', [LoanController::class, 'editLoanMaster'])->name('loan-master.edit');
      Route::put('loan/{id}', [LoanController::class, 'updateLoanMaster'])->name('loan-master.update');
    Route::get('loan/{id}', [LoanController::class, 'showLoanMaster'])->name('loan-master.show');
    Route::delete('loan/{id}', [LoanController::class, 'destroyLoanMaster'])->name('loan-master.destroy');

// Allocate for fractionation route
Route::get('loan-fractionation/allocateForFractionation', [LoanController::class, 'allocateForFractionationIndex'])->name('allocateForFractionation.allocateForFractionationIndex');
Route::get('loan-fractionation-create', [LoanController::class, 'allocateForFractionationCreate'])->name('allocateForFractionation.allocateForFractionationCreate');
Route::post('loan-fractionation/store', [LoanController::class, 'allocateForFractionationStore'])->name('loan-outwards.store');
Route::get('loan-fractionation/edit-allocateForFractionation/{id}', 
    [LoanController::class, 'allocateForFractionationEdit'])
    ->name('allocateForFractionation.allocateForFractionationEdit');
Route::put('loan-fractionation/{loanOutward}', 
    [LoanController::class, 'allocateForFractionationUpdate'])
    ->name('allocateForFractionation.update');
    
Route::get('loan-fractionation/{id}', [LoanController::class, 'allocateForFractionationShow'])
    ->name('allocateForFractionation.show');
    
 Route::delete('loan-fractionation/{id}', [LoanController::class, 'allocateForFractionationDestroy'])
    ->name('allocateForFractionation.destroy');
    
// send for fractionation route
Route::get('loan-sendForFractionation', [LoanController::class, 'sendForFractionationIndex'])->name('sendForFractionation.sendForFractionationIndex');
Route::get('loan-create-sendForFractionation', [LoanController::class, 'sendForFractionationCreate'])->name('sendForFractionation.sendForFractionationCreate');
Route::get('loan-edit-sendForFractionation', [LoanController::class, 'sendForFractionationEdit'])->name('sendForFractionation.sendForFractionationEdit');
Route::get('loan-view-sendForFractionation', [LoanController::class, 'sendForFractionationShow'])->name('sendForFractionation.sendForFractionationShow');
Route::post('allocate-for-fractionation/send-bags/', [LoanController::class, 'sendBags'])
     ->name('allocateForFractionation.sendBags');


// Receive Request route
Route::get('loan-receive-request', [LoanController::class, 'receiveRequestIndex'])->name('receiveRequest.receiveRequestIndex');
Route::get('loan-create-receive-request', [LoanController::class, 'receiveRequestCreate'])->name('receiveRequest.receiveRequestCreate');
Route::get('loan-edit-receive-request', [LoanController::class, 'receiveRequestEdit'])->name('receiveRequest.receiveRequestEdit');
Route::get('loan-view-receive-request/{id}', [LoanController::class, 'receiveRequestShow'])->name('receiveRequest.receiveRequestShow');
Route::post('loan-received-request/store', [LoanController::class, 'receiveRequestStore'])->name('received-request.store');
Route::delete('loan-receive-request/{id}/delete', [LoanController::class, 'receiveRequestDestroy'])
    ->name('receiveRequest.destroy');

// loan outward
Route::get('loan-outward', [LoanController::class, 'loanOutwardIndex'])->name('loan.loanOutwardIndex');
Route::get('loan-create-loan-outward', [LoanController::class, 'loanOutwardCreate'])->name('loan.loanOutwardCreate');
Route::get('profile', [AdminController::class, 'profile'])
    ->name('profile');
Route::post('profile/update-settings', [AdminController::class, 'updateProfileSettings'])
    ->name('profile.update_settings');

 Route::get(
        'change-password',
        [AdminController::class, 'showChangePasswordForm']
    )->name('password.change');

    // Update password
    Route::post(
        'change-password',
        [AdminController::class, 'updatePassword']
    )->name('password.update');

Route::get('donor', [DonorController::class, 'index'])->name('donor.index');
// web.php
Route::get('/donor/next-number', [DonorController::class, 'getNextNumber'])->name('donor.getNextNumber');

Route::get('donor-voluntary', [DonorController::class, 'voluntaryindex'])->name('donor.voluntary');
Route::get('donor/create-donor', [DonorController::class, 'create'])->name('donor.create');
Route::get('donor/scan-barcode', [DonorController::class, 'scanCampBarcode'])->name('donor.scan');
Route::post('/donor/store-basic', [DonorController::class, 'storeBasic'])->name('donors.store.basic');
Route::post('/donor/abha/create', [AbhaController::class, 'createAbha'])->name('donor.abha.create');
Route::post('/donor/update-medical/{id?}', [DonorController::class, 'updateMedical'])->name('donors.update.medical');
Route::post('/donor/update-bag/{id?}', [DonorController::class, 'updateBag'])->name('donors.update.bag');
Route::post('/donor/save-signature', [DonorController::class, 'saveSignature'])->name('donors.save.signature');
Route::post('/donor/delete-signature', [DonorController::class, 'deleteSignature'])->name('donors.delete.signature');
   Route::get('donor/print/{id}', [DonorController::class, 'print'])->name('donorPrint');
   Route::get('donor/barcode/{id}', [DonorController::class, 'printBarcode'])->name('donor.barcode');
  // View Donor
    Route::get('donor-view/{id}', [DonorController::class, 'show'])
        ->name('donor.show');

    // Edit Donor
    Route::get('donor-edit/{id}', [DonorController::class, 'edit'])
        ->name('donor.edit');

    // Update Donor (for AJAX or form submission)
 Route::post('update-donor/{id}', [DonorController::class, 'update'])
    ->name('donor.update');

    // Delete Donor
    Route::delete('delete-donor/{id}', [DonorController::class, 'destroy'])
        ->name('donor.destroy');

    // Admin Permanent Delete Donor with Pre-check
    Route::get('donor/{id}/check-delete-status', [DonorController::class, 'checkDeleteStatus'])
        ->name('donor.checkDeleteStatus');
    Route::delete('donor/{id}/force-destroy', [DonorController::class, 'forceDestroy'])
        ->name('donor.forceDestroy');
        
        
    Route::get('bulk', [DonorBulkStockController::class, 'create'])
     ->name('donor.bulk.create');

// Handle CSV submit

Route::post('bulk/bulk-confirm', [DonorBulkStockController::class, 'confirm'])
    ->name('bulk.confirm');

Route::post('bulk', [DonorBulkStockController::class, 'store'])
     ->name('donor.bulk.store');

Route::get('bulk/download-history/{id}', [DonorBulkStockController::class, 'downloadHistory'])
     ->name('bulk.history.download');

        // web.php
Route::get('/donors/list', [DonorController::class, 'getAllDonors'])->name('donors.list');
Route::get('/donors/{id}', [DonorController::class, 'getDonorDetails'])->name('donors.details');


Route::get('/admin-index/expenses', [App\Http\Controllers\ExpenseController::class, 'index'])->name('expenses.index');
Route::post('/admin-index/expenses', [App\Http\Controllers\ExpenseController::class, 'store'])->name('expenses.store');
Route::delete('/admin-index/expenses/{id}', [App\Http\Controllers\ExpenseController::class, 'destroy'])->name('expenses.destroy');
Route::get('/admin-index/expenses/print/{id}', [App\Http\Controllers\ExpenseController::class, 'printVoucher'])->name('expenses.print');

Route::get('/admin-index', [AdminController::class, 'index'])->name('admin.index');
Route::get('/admin-index/barcode-manual', [AdminController::class, 'manualBarcodeView'])->name('admin.barcode.manual');
Route::post('/admin-index/barcode-manual-print', [AdminController::class, 'manualBarcodePrint'])->name('admin.barcode.print');
Route::get('admin-index/pricing', [AdminController::class, 'indexPricing'])->name('pricing.indexPricing');
Route::get('admin-index/pricing/create', [AdminController::class, 'createPricing'])->name('pricing.createPricing');
Route::post('admin-index/pricing/store', [AdminController::class, 'storePricing'])->name('pricing.storePricing');

  Route::get('admin-index/pricing/edit/{id}', [AdminController::class, 'editPricing'])->name('pricing.editPricing');
    Route::put('admin-index/pricing/update/{id}', [AdminController::class, 'updatePricing'])->name('pricing.updatePricing');

    // Dynamic Component & Testing Master Routes
    Route::get('admin-index/component-testing-master', [ComponentTestingMasterController::class, 'index'])->name('component-testing-master.index');
    Route::post('admin-index/component-testing-master', [ComponentTestingMasterController::class, 'store'])->name('component-testing-master.store');
    Route::put('admin-index/component-testing-master/{id}', [ComponentTestingMasterController::class, 'update'])->name('component-testing-master.update');
    Route::delete('admin-index/component-testing-master/{id}', [ComponentTestingMasterController::class, 'destroy'])->name('component-testing-master.destroy');
    Route::delete('admin-index/pricing/delete/{id}', [AdminController::class, 'destroyPricing'])->name('pricing.destroyPricing');
    Route::get('admin-index/pricing/show/{id}', [AdminController::class, 'showPricing'])->name('pricing.showPricing');

Route::prefix('admin')->group(function () {
Route::resource('staff', StaffController::class)
    ->names([
        'index'   => 'staff.index',
        'create'  => 'staff.create',
        'store'   => 'staff.store',
        'show'    => 'staff.show',
        'edit'    => 'staff.edit',
        'update'  => 'staff.update',
        'destroy' => 'staff.destroy',
    ]);
});
Route::resource('admin/blood-banks', BloodBankController::class);

});
