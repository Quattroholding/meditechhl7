<?php

use App\Http\Controllers\Api\AppointmentController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BranchController;
use App\Http\Controllers\Api\ConsultingRoomController;
use App\Http\Controllers\Api\HemoScreenController;
use App\Http\Controllers\Api\HemoScreenStandaloneController;
use App\Http\Controllers\Api\MedicalSpecialityController;
use App\Http\Controllers\Api\MedicationRequestController;
use App\Http\Controllers\Api\MedicineController;
use App\Http\Controllers\Api\PatientController;
use App\Http\Controllers\Api\PractitionerAuthorizationController;
use App\Http\Controllers\Api\PractitionerController;
use App\Http\Controllers\Api\Recepy\AdministrationRouteController;
use App\Http\Controllers\Api\Recepy\RecepyDoctorProfileController;
use App\Http\Controllers\Api\Recepy\RecepyMedicationTypeController;
use App\Http\Controllers\Api\Recepy\RecepyPrescriptionController;
use App\Http\Controllers\Api\Recepy\RecepyPrescriptionMedicationController;
use App\Http\Controllers\Api\SurveyController;
use App\Http\Controllers\Api\ZoomWebhookController;
use App\Models\State;
use Illuminate\Support\Facades\Route;

// Public routes
Route::post('/auth/login', [AuthController::class, 'login']);
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('/auth/reset-password', [AuthController::class, 'resetPassword']);

// Public data endpoints
Route::get('/countries/{country}/states', function ($countryId) {
    return State::where('country_id', $countryId)
        ->orderBy('name')
        ->get(['id', 'name']);
});

// Twilio Webhook - Public route (Twilio will call this)
// Route::post('/webhooks/twilio/whatsapp', [TwilioWebhookController::class, 'handleIncomingMessage']);

// Survey endpoints - Public routes (WhatsApp integration using survey response token)
Route::prefix('surveys')->group(function () {
    Route::get('/{surveyResponseId}/next-question', [SurveyController::class, 'getNextQuestion']);
    Route::post('/save-response', [SurveyController::class, 'saveQuestionResponse']);
    Route::get('/{surveyResponseId}/progress', [SurveyController::class, 'getSurveyProgress']);
});

// Zoom Webhooks - Public route (Zoom will call this)
Route::post('/webhooks/zoom', [ZoomWebhookController::class, 'handle']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // Authentication
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::post('/auth/refresh', [AuthController::class, 'refresh']);
    Route::get('/auth/user', [AuthController::class, 'user']);
    Route::delete('/auth/account', [AuthController::class, 'deactivateAccount']);

    // Appointments
    Route::apiResource('appointments', AppointmentController::class);
    Route::get('/appointments/{appointment}/availability', [AppointmentController::class, 'checkAvailability']);

    // Patient profile management
    Route::get('/patient/profile', [PatientController::class, 'profile']);
    Route::put('/patient/personal-data', [PatientController::class, 'updatePersonalData']);
    Route::put('/patient/credentials', [PatientController::class, 'updateCredentials']);
    Route::post('/patient/profile-picture', [PatientController::class, 'updateProfilePicture']);

    // Patient medical history
    Route::get('/patient/medical-history', [PatientController::class, 'medicalHistory']);
    Route::get('/patient/medical-history/{section}', [PatientController::class, 'medicalHistorySection']);

    // Medication Requests
    Route::apiResource('medication-requests', MedicationRequestController::class);

    // Medicines
    Route::apiResource('medicines', MedicineController::class);
    Route::get('/clients/{clientId}/medicines', [MedicineController::class, 'getByClient']);

    // Branches
    Route::apiResource('branches', BranchController::class);
    Route::get('/clients/{clientId}/branches', [BranchController::class, 'getByClient']);

    // Consulting Rooms
    Route::apiResource('consulting-rooms', ConsultingRoomController::class);
    Route::get('/branches/{branchId}/consulting-rooms', [ConsultingRoomController::class, 'getByBranch']);
    Route::get('/clients/{clientId}/consulting-rooms', [ConsultingRoomController::class, 'getByClient']);

    // Support resources
    Route::get('/practitioners', [PractitionerController::class, 'index']);
    Route::get('/practitioners/{practitioner}/availability', [PractitionerController::class, 'availability']);
    Route::get('/practitioners/{practitioner}/next-available-slots', [PractitionerController::class, 'nextAvailableSlots']);
    Route::get('/practitioners/{practitioner}/consulting-rooms', [PractitionerController::class, 'consultingRooms']);
    Route::get('/practitioners/{practitioner}/service-catalog', [PractitionerController::class, 'serviceCatalog']);
    Route::get('/medical-specialities', [MedicalSpecialityController::class, 'index']);

    // Practitioner Authorization
    Route::get('/practitioner/prescription-authorization/status', [PractitionerAuthorizationController::class, 'getPrescriptionAuthorizationStatus']);
    Route::post('/practitioner/prescription-authorization', [PractitionerAuthorizationController::class, 'updatePrescriptionAuthorization']);

    // Recepy System - Prescription Management
    Route::prefix('recepy')->group(function () {
        // Doctor Profiles
        Route::delete('doctor-profiles/delete-file', [RecepyDoctorProfileController::class, 'deleteFile']);
        Route::apiResource('doctor-profiles', RecepyDoctorProfileController::class);
        Route::get('users/{userId}/doctor-profile', [RecepyDoctorProfileController::class, 'getByUser']);

        // File Management for Doctor Profiles
        Route::post('doctor-profiles/upload-file', [RecepyDoctorProfileController::class, 'uploadFile']);

        // Prescriptions
        Route::apiResource('prescriptions', RecepyPrescriptionController::class);
        Route::patch('prescriptions/{id}/status', [RecepyPrescriptionController::class, 'updateStatus']);
        Route::get('doctor-profiles/{doctorProfileId}/prescriptions', [RecepyPrescriptionController::class, 'getByDoctorProfile']);

        // PDF Generation (original methods - use prescription's doctor profile)
        Route::get('prescriptions/{id}/pdf/download', [RecepyPrescriptionController::class, 'downloadPdf']);
        Route::get('prescriptions/{id}/pdf/stream', [RecepyPrescriptionController::class, 'streamPdf']);
        Route::get('prescriptions/{id}/pdf/url', [RecepyPrescriptionController::class, 'generatePdfUrl']);

        // PDF Generation with custom doctor profile (receives doctor_profile_id parameter)
        Route::post('prescriptions/{id}/pdf/download-with-profile', [RecepyPrescriptionController::class, 'downloadPdfWithProfile']);
        Route::post('prescriptions/{id}/pdf/stream-with-profile', [RecepyPrescriptionController::class, 'streamPdfWithProfile']);
        Route::post('prescriptions/{id}/pdf/url-with-profile', [RecepyPrescriptionController::class, 'generatePdfUrlWithProfile']);

        // Prescription Medications (nested under prescriptions)
        Route::prefix('prescriptions/{prescriptionId}/medications')->group(function () {
            Route::get('/', [RecepyPrescriptionMedicationController::class, 'index']);
            Route::post('/', [RecepyPrescriptionMedicationController::class, 'store']);
            Route::get('/{medicationId}', [RecepyPrescriptionMedicationController::class, 'show']);
            Route::put('/{medicationId}', [RecepyPrescriptionMedicationController::class, 'update']);
            Route::delete('/{medicationId}', [RecepyPrescriptionMedicationController::class, 'destroy']);
            Route::patch('/{medicationId}/toggle-active', [RecepyPrescriptionMedicationController::class, 'toggleActive']);
            Route::put('/order', [RecepyPrescriptionMedicationController::class, 'updateOrder']);
            Route::post('/bulk-update', [RecepyPrescriptionMedicationController::class, 'bulkUpdate']);
        });

        // Medication Types
        Route::get('medication-types', [RecepyMedicationTypeController::class, 'index']);

        // Administration Routes
        Route::get('administration-routes', [AdministrationRouteController::class, 'index']);
    });
});

// API Token routes - Full access with IP restrictions
Route::middleware(['api.token', 'whatsapp.client'])->prefix('v1')->group(function () {
    // All endpoints with full access
    Route::get('/practitioners', [PractitionerController::class, 'index']);
    Route::get('/practitioners/{practitioner}/availability', [PractitionerController::class, 'availability']);
    Route::get('/practitioners/{practitioner}/next-available-slots', [PractitionerController::class, 'nextAvailableSlots']);
    Route::get('/practitioners/{practitioner}/consulting-rooms', [PractitionerController::class, 'consultingRooms']);
    Route::get('/practitioners/{practitioner}/service-catalog', [PractitionerController::class, 'serviceCatalog']);

    // Patients
    Route::get('/patients', [PatientController::class, 'index']);
    Route::post('/patients', [PatientController::class, 'store']);
    Route::get('/patients/{patientId}/medical-history', [PatientController::class, 'getMedicalHistory']);
    Route::get('/patients/search', [PatientController::class, 'search'])->name('patients.search');
    Route::post('/patients/{patientId}/profile-picture', [PatientController::class, 'updateProfilePictureByPatient']);

    // Appointments with v1-specific methods
    Route::get('/appointments', [AppointmentController::class, 'indexV1']);
    Route::post('/appointments', [AppointmentController::class, 'storeV1']);
    Route::get('/appointments/{appointment}', [AppointmentController::class, 'showV1']);
    Route::put('/appointments/{appointment}', [AppointmentController::class, 'updateV1']);
    Route::patch('/appointments/{appointment}', [AppointmentController::class, 'updateV1']);
    Route::delete('/appointments/{appointment}', [AppointmentController::class, 'destroyV1']); // Keep original destroy method
    Route::get('/appointments/{appointment}/availability', [AppointmentController::class, 'checkAvailabilityV1']);

    // Medicines routes removed - duplicated on line 65-66
    // Branches and consulting-rooms routes removed - duplicated on lines 70-76

    Route::get('/medical-specialities', [MedicalSpecialityController::class, 'index']);
    Route::get('/administration-routes', [AdministrationRouteController::class, 'index']);

    // HemoScreen routes moved to routes/webhooks.php (webhooks.meditecpty.com subdomain)
    // Moved on 2026-03-16 due to Cloudflare IP restrictions
    // See: routes/webhooks.php for HemoScreen API endpoints

    // Route::post('/lab/hemoscreen', HemoScreenController::class)->middleware('api.token:hemoscreen,integrated');
    // Route::get('/lab/hemoscreen/service-request/{hemo_identification}', [HemoScreenController::class, 'getServiceRequest'])->middleware('api.token:hemoscreen,integrated');
    // Route::post('/lab/hemoscreen-standlone', HemoScreenStandaloneController::class)->middleware('api.token:hemoscreen-standalone,standalone');

});
