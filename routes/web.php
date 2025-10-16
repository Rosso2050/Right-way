<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\ReferralDoctorController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\ServiceTypeController;
use App\Http\Controllers\PaymentWayController;
use App\Http\Controllers\ExpenseTypeController;
use App\Http\Controllers\AllergyController;
use App\Http\Controllers\SurgeryController;
use App\Http\Controllers\ChronicDiseaseController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Public routes
Route::get('/', function () {
    return redirect()->route('login');
});

Auth::routes();

// Protected routes
Route::middleware(['auth'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/home', function() { return redirect()->route('dashboard'); })->name('home');
    
    // Dashboard AJAX routes
    Route::get('/dashboard/stats', [DashboardController::class, 'getStats'])->name('dashboard.stats');
    Route::get('/dashboard/today-sessions', [DashboardController::class, 'getTodaySessions'])->name('dashboard.today-sessions');
    Route::get('/dashboard/recent-transactions', [DashboardController::class, 'getRecentTransactions'])->name('dashboard.recent-transactions');
    Route::get('/dashboard/alerts', [DashboardController::class, 'getAlerts'])->name('dashboard.alerts');
    Route::get('/dashboard/revenue-chart', [DashboardController::class, 'getRevenueChart'])->name('dashboard.revenue-chart');
    Route::get('/dashboard/sessions-chart', [DashboardController::class, 'getSessionsChart'])->name('dashboard.sessions-chart');
    
    // Patients Management
    Route::middleware(['permission:view patients'])->group(function () {
        Route::get('/patients', [PatientController::class, 'index'])->name('patients.index');
        Route::get('/patients/data', [PatientController::class, 'getData'])->name('patients.data');
        Route::get('/patients/search', [PatientController::class, 'search'])->name('patients.search');
        Route::get('/patients/statistics', [PatientController::class, 'getStatistics'])->name('patients.statistics');
        Route::get('/patients/export', [PatientController::class, 'export'])->name('patients.export');
        Route::get('/patients/{patient}', [PatientController::class, 'show'])->name('patients.show');
        Route::get('/patients/{patient}/balance', [PatientController::class, 'getBalance'])->name('patients.balance');
        Route::get('/patients/{patient}/orders', [PatientController::class, 'getOrders'])->name('patients.orders');
        Route::get('/patients/{patient}/sessions', [PatientController::class, 'getSessions'])->name('patients.sessions');
        Route::get('/patients/{patient}/medical-history', [PatientController::class, 'getMedicalHistory'])->name('patients.medical-history');
    });
    
    Route::middleware(['permission:create patients'])->group(function () {
        Route::get('/patients/create', [PatientController::class, 'create'])->name('patients.create');
        Route::post('/patients', [PatientController::class, 'store'])->name('patients.store');
    });
    
    Route::middleware(['permission:edit patients'])->group(function () {
        Route::get('/patients/{patient}/edit', [PatientController::class, 'edit'])->name('patients.edit');
        Route::put('/patients/{patient}', [PatientController::class, 'update'])->name('patients.update');
    });
    
    Route::middleware(['permission:delete patients'])->group(function () {
        Route::delete('/patients/{patient}', [PatientController::class, 'destroy'])->name('patients.destroy');
    });
    
    // Patient Orders
    Route::middleware(['permission:view orders'])->group(function () {
        Route::get('/patients/{patient}/orders/create', [PatientController::class, 'createOrder'])->name('patients.orders.create');
        Route::post('/patients/{patient}/orders', [PatientController::class, 'storeOrder'])->name('patients.orders.store');
    });
    

    
    // Transactions Management
    Route::middleware(['permission:view transactions'])->group(function () {
        Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
        Route::get('/transactions/data', [TransactionController::class, 'getData'])->name('transactions.data');
        Route::get('/transactions/statistics', [TransactionController::class, 'getStatistics'])->name('transactions.statistics');
        Route::get('/transactions/{transaction}', [TransactionController::class, 'show'])->name('transactions.show');
        Route::get('/transactions/{transaction}/receipt', [TransactionController::class, 'printReceipt'])->name('transactions.receipt');
    });
    
    Route::middleware(['permission:create transactions'])->group(function () {
        Route::get('/transactions/create', [TransactionController::class, 'create'])->name('transactions.create');
        Route::post('/transactions', [TransactionController::class, 'store'])->name('transactions.store');
        Route::post('/transactions/{transaction}/refund', [TransactionController::class, 'refund'])->name('transactions.refund');
        Route::post('/transactions/{transaction}/duplicate', [TransactionController::class, 'duplicate'])->name('transactions.duplicate');
    });
    
    Route::middleware(['permission:edit transactions'])->group(function () {
        Route::get('/transactions/{transaction}/edit', [TransactionController::class, 'edit'])->name('transactions.edit');
        Route::put('/transactions/{transaction}', [TransactionController::class, 'update'])->name('transactions.update');
        Route::post('/transactions/{transaction}/reverse', [TransactionController::class, 'reverse'])->name('transactions.reverse');
        Route::post('/transactions/{transaction}/note', [TransactionController::class, 'addNote'])->name('transactions.note');
    });
    
    Route::middleware(['permission:delete transactions'])->group(function () {
        Route::delete('/transactions/{transaction}', [TransactionController::class, 'destroy'])->name('transactions.destroy');
    });
    
    // Sessions Management
    Route::middleware(['permission:view sessions'])->group(function () {
        Route::get('/sessions', [SessionController::class, 'index'])->name('sessions.index');
        Route::get('/sessions/data', [SessionController::class, 'getData'])->name('sessions.data');
        Route::get('/sessions/statistics', [SessionController::class, 'getStatistics'])->name('sessions.statistics');
        Route::get('/sessions/calendar', [SessionController::class, 'calendar'])->name('sessions.calendar');
        Route::get('/sessions/available-slots', [SessionController::class, 'getAvailableSlots'])->name('sessions.available-slots');
        Route::get('/sessions/{session}', [SessionController::class, 'show'])->name('sessions.show');
        Route::get('/sessions/{session}/report', [SessionController::class, 'printReport'])->name('sessions.report');
    });
    
    Route::middleware(['permission:create sessions'])->group(function () {
        Route::get('/sessions/create', [SessionController::class, 'create'])->name('sessions.create');
        Route::post('/sessions', [SessionController::class, 'store'])->name('sessions.store');
    });
    
    Route::middleware(['permission:edit sessions'])->group(function () {
        Route::get('/sessions/{session}/edit', [SessionController::class, 'edit'])->name('sessions.edit');
        Route::put('/sessions/{session}', [SessionController::class, 'update'])->name('sessions.update');
        Route::post('/sessions/{session}/confirm', [SessionController::class, 'confirm'])->name('sessions.confirm');
        Route::post('/sessions/{session}/start', [SessionController::class, 'start'])->name('sessions.start');
        Route::post('/sessions/{session}/complete', [SessionController::class, 'complete'])->name('sessions.complete');
        Route::post('/sessions/{session}/cancel', [SessionController::class, 'cancel'])->name('sessions.cancel');
        Route::post('/sessions/{session}/no-show', [SessionController::class, 'markNoShow'])->name('sessions.no-show');
        Route::post('/sessions/{session}/reschedule', [SessionController::class, 'reschedule'])->name('sessions.reschedule');
    });
    
    Route::middleware(['permission:delete sessions'])->group(function () {
        Route::delete('/sessions/{session}', [SessionController::class, 'destroy'])->name('sessions.destroy');
    });
    
    // Services Management
    Route::middleware(['permission:view services'])->group(function () {
        Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
        Route::get('/services/data', [ServiceController::class, 'getData'])->name('services.data');
        Route::get('/services/{service}', [ServiceController::class, 'show'])->name('services.show');
        Route::get('/services/{service}/price', [ServiceController::class, 'getPrice'])->name('services.price');
    });
    
    Route::middleware(['permission:create services'])->group(function () {
        Route::get('/services/create', [ServiceController::class, 'create'])->name('services.create');
        Route::post('/services', [ServiceController::class, 'store'])->name('services.store');
    });
    
    Route::middleware(['permission:edit services'])->group(function () {
        Route::get('/services/{service}/edit', [ServiceController::class, 'edit'])->name('services.edit');
        Route::put('/services/{service}', [ServiceController::class, 'update'])->name('services.update');
    });
    
    Route::middleware(['permission:delete services'])->group(function () {
        Route::delete('/services/{service}', [ServiceController::class, 'destroy'])->name('services.destroy');
    });
    
    // Packages Management
    Route::middleware(['permission:view packages'])->group(function () {
        Route::get('/packages', [PackageController::class, 'index'])->name('packages.index');
        Route::get('/packages/data', [PackageController::class, 'getData'])->name('packages.data');
        Route::get('/packages/{package}', [PackageController::class, 'show'])->name('packages.show');
    });
    
    Route::middleware(['permission:create packages'])->group(function () {
        Route::get('/packages/create', [PackageController::class, 'create'])->name('packages.create');
        Route::post('/packages', [PackageController::class, 'store'])->name('packages.store');
    });
    
    Route::middleware(['permission:edit packages'])->group(function () {
        Route::get('/packages/{package}/edit', [PackageController::class, 'edit'])->name('packages.edit');
        Route::put('/packages/{package}', [PackageController::class, 'update'])->name('packages.update');
    });
    
    Route::middleware(['permission:delete packages'])->group(function () {
        Route::delete('/packages/{package}', [PackageController::class, 'destroy'])->name('packages.destroy');
    });
    
    // Users Management (Admin only)
    Route::middleware(['permission:manage users'])->group(function () {
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/data', [UserController::class, 'getData'])->name('users.data');
        Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
        Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
        Route::post('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');
    });
    
    // Referral Doctors Management
    Route::middleware(['permission:view referral doctors'])->group(function () {
        Route::get('/referral-doctors', [ReferralDoctorController::class, 'index'])->name('referral-doctors.index');
        Route::get('/referral-doctors/data', [ReferralDoctorController::class, 'getData'])->name('referral-doctors.data');
        Route::get('/referral-doctors/{referralDoctor}', [ReferralDoctorController::class, 'show'])->name('referral-doctors.show');
        Route::get('/referral-doctors/{referralDoctor}/statistics', [ReferralDoctorController::class, 'getStatistics'])->name('referral-doctors.statistics');
    });
    
    Route::middleware(['permission:create referral doctors'])->group(function () {
        Route::get('/referral-doctors/create', [ReferralDoctorController::class, 'create'])->name('referral-doctors.create');
        Route::post('/referral-doctors', [ReferralDoctorController::class, 'store'])->name('referral-doctors.store');
    });
    
    Route::middleware(['permission:edit referral doctors'])->group(function () {
        Route::get('/referral-doctors/{referralDoctor}/edit', [ReferralDoctorController::class, 'edit'])->name('referral-doctors.edit');
        Route::put('/referral-doctors/{referralDoctor}', [ReferralDoctorController::class, 'update'])->name('referral-doctors.update');
    });
    
    Route::middleware(['permission:delete referral doctors'])->group(function () {
        Route::delete('/referral-doctors/{referralDoctor}', [ReferralDoctorController::class, 'destroy'])->name('referral-doctors.destroy');
    });
    
    // Reports
    Route::middleware(['permission:view reports'])->group(function () {
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/financial', [ReportController::class, 'financial'])->name('reports.financial');
        Route::get('/reports/patients', [ReportController::class, 'patients'])->name('reports.patients');
        Route::get('/reports/sessions', [ReportController::class, 'sessions'])->name('reports.sessions');
        Route::get('/reports/doctors', [ReportController::class, 'doctors'])->name('reports.doctors');
        Route::post('/reports/export', [ReportController::class, 'export'])->name('reports.export');
    });
    
    // Profile Management
    Route::get('/profile', [UserController::class, 'profile'])->name('profile.show');
    Route::put('/profile', [UserController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/password', [UserController::class, 'updatePassword'])->name('profile.password');
    Route::get('/balance', [UserController::class, 'balance'])->name('balance.show');
    Route::get('/notifications', [UserController::class, 'notifications'])->name('notifications.index');
Route::post('/notifications/{id}/mark-as-read', [UserController::class, 'markNotificationAsRead'])->name('notifications.mark-as-read');
Route::get('/notifications/unread-count', [UserController::class, 'getUnreadNotificationCount'])->name('notifications.unread-count');
    Route::get('/settings/account', [UserController::class, 'accountSettings'])->name('settings.account');
    
    // Settings Management Routes
    Route::middleware(['permission:manage settings'])->group(function () {
        // Payment Ways Management
        Route::get('/payment-ways', [PaymentWayController::class, 'index'])->name('payment-ways.index');
        Route::get('/payment-ways/data', [PaymentWayController::class, 'getData'])->name('payment-ways.data');
        Route::get('/payment-ways/create', [PaymentWayController::class, 'create'])->name('payment-ways.create');
        Route::post('/payment-ways', [PaymentWayController::class, 'store'])->name('payment-ways.store');
        Route::get('/payment-ways/{paymentWay}', [PaymentWayController::class, 'show'])->name('payment-ways.show');
        Route::get('/payment-ways/{paymentWay}/edit', [PaymentWayController::class, 'edit'])->name('payment-ways.edit');
        Route::put('/payment-ways/{paymentWay}', [PaymentWayController::class, 'update'])->name('payment-ways.update');
        Route::delete('/payment-ways/{paymentWay}', [PaymentWayController::class, 'destroy'])->name('payment-ways.destroy');
        Route::patch('/payment-ways/{paymentWay}/toggle-status', [PaymentWayController::class, 'toggleStatus'])->name('payment-ways.toggle-status');
        
        // Service Types Management
        Route::get('/service-types', [ServiceTypeController::class, 'index'])->name('service-types.index');
        Route::get('/service-types/data', [ServiceTypeController::class, 'getData'])->name('service-types.data');
        Route::get('/service-types/create', [ServiceTypeController::class, 'create'])->name('service-types.create');
        Route::post('/service-types', [ServiceTypeController::class, 'store'])->name('service-types.store');
        Route::get('/service-types/{serviceType}', [ServiceTypeController::class, 'show'])->name('service-types.show');
        Route::get('/service-types/{serviceType}/edit', [ServiceTypeController::class, 'edit'])->name('service-types.edit');
        Route::put('/service-types/{serviceType}', [ServiceTypeController::class, 'update'])->name('service-types.update');
        Route::delete('/service-types/{serviceType}', [ServiceTypeController::class, 'destroy'])->name('service-types.destroy');
        Route::patch('/service-types/{serviceType}/toggle-status', [ServiceTypeController::class, 'toggleStatus'])->name('service-types.toggle-status');
        
        // Expense Types Management
        Route::get('/expense-types', [ExpenseTypeController::class, 'index'])->name('expense-types.index');
        Route::get('/expense-types/data', [ExpenseTypeController::class, 'getData'])->name('expense-types.data');
        Route::get('/expense-types/create', [ExpenseTypeController::class, 'create'])->name('expense-types.create');
        Route::post('/expense-types', [ExpenseTypeController::class, 'store'])->name('expense-types.store');
        Route::get('/expense-types/{expenseType}', [ExpenseTypeController::class, 'show'])->name('expense-types.show');
        Route::get('/expense-types/{expenseType}/edit', [ExpenseTypeController::class, 'edit'])->name('expense-types.edit');
        Route::put('/expense-types/{expenseType}', [ExpenseTypeController::class, 'update'])->name('expense-types.update');
        Route::delete('/expense-types/{expenseType}', [ExpenseTypeController::class, 'destroy'])->name('expense-types.destroy');
        Route::patch('/expense-types/{expenseType}/toggle-status', [ExpenseTypeController::class, 'toggleStatus'])->name('expense-types.toggle-status');
        
        // Allergies Management
        Route::get('/allergies', [AllergyController::class, 'index'])->name('allergies.index');
        Route::get('/allergies/data', [AllergyController::class, 'getData'])->name('allergies.data');
        Route::get('/allergies/create', [AllergyController::class, 'create'])->name('allergies.create');
        Route::post('/allergies', [AllergyController::class, 'store'])->name('allergies.store');
        Route::get('/allergies/{allergy}', [AllergyController::class, 'show'])->name('allergies.show');
        Route::get('/allergies/{allergy}/edit', [AllergyController::class, 'edit'])->name('allergies.edit');
        Route::put('/allergies/{allergy}', [AllergyController::class, 'update'])->name('allergies.update');
        Route::delete('/allergies/{allergy}', [AllergyController::class, 'destroy'])->name('allergies.destroy');
        Route::patch('/allergies/{allergy}/toggle-status', [AllergyController::class, 'toggleStatus'])->name('allergies.toggle-status');
        
        // Surgeries Management
        Route::get('/surgeries', [SurgeryController::class, 'index'])->name('surgeries.index');
        Route::get('/surgeries/data', [SurgeryController::class, 'getData'])->name('surgeries.data');
        Route::get('/surgeries/create', [SurgeryController::class, 'create'])->name('surgeries.create');
        Route::post('/surgeries', [SurgeryController::class, 'store'])->name('surgeries.store');
        Route::get('/surgeries/{surgery}', [SurgeryController::class, 'show'])->name('surgeries.show');
        Route::get('/surgeries/{surgery}/edit', [SurgeryController::class, 'edit'])->name('surgeries.edit');
        Route::put('/surgeries/{surgery}', [SurgeryController::class, 'update'])->name('surgeries.update');
        Route::delete('/surgeries/{surgery}', [SurgeryController::class, 'destroy'])->name('surgeries.destroy');
        Route::patch('/surgeries/{surgery}/toggle-status', [SurgeryController::class, 'toggleStatus'])->name('surgeries.toggle-status');
        
        // Chronic Diseases Management
        Route::get('/chronic-diseases', [ChronicDiseaseController::class, 'index'])->name('chronic-diseases.index');
        Route::get('/chronic-diseases/data', [ChronicDiseaseController::class, 'getData'])->name('chronic-diseases.data');
        Route::get('/chronic-diseases/create', [ChronicDiseaseController::class, 'create'])->name('chronic-diseases.create');
        Route::post('/chronic-diseases', [ChronicDiseaseController::class, 'store'])->name('chronic-diseases.store');
        Route::get('/chronic-diseases/{chronicDisease}', [ChronicDiseaseController::class, 'show'])->name('chronic-diseases.show');
        Route::get('/chronic-diseases/{chronicDisease}/edit', [ChronicDiseaseController::class, 'edit'])->name('chronic-diseases.edit');
        Route::put('/chronic-diseases/{chronicDisease}', [ChronicDiseaseController::class, 'update'])->name('chronic-diseases.update');
        Route::delete('/chronic-diseases/{chronicDisease}', [ChronicDiseaseController::class, 'destroy'])->name('chronic-diseases.destroy');
        Route::patch('/chronic-diseases/{chronicDisease}/toggle-status', [ChronicDiseaseController::class, 'toggleStatus'])->name('chronic-diseases.toggle-status');
    });
    
    // User Management Routes
    Route::middleware(['permission:manage users'])->group(function () {
        Route::get('/users', [UserManagementController::class, 'index'])->name('users.index');
        Route::get('/users/create', [UserManagementController::class, 'create'])->name('users.create');
        Route::post('/users', [UserManagementController::class, 'store'])->name('users.store');
        Route::get('/users/{user}', [UserManagementController::class, 'show'])->name('users.show');
        Route::get('/users/{user}/edit', [UserManagementController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [UserManagementController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [UserManagementController::class, 'destroy'])->name('users.destroy');
    });
    
    // Role Management Routes
    Route::middleware(['permission:manage roles'])->group(function () {
        Route::get('/user-management/roles', [UserManagementController::class, 'roles'])->name('user-management.roles.index');
        Route::get('/user-management/roles/create', [UserManagementController::class, 'createRole'])->name('user-management.roles.create');
        Route::post('/user-management/roles', [UserManagementController::class, 'storeRole'])->name('user-management.roles.store');
        Route::get('/user-management/roles/{role}', [UserManagementController::class, 'showRole'])->name('user-management.roles.show');
        Route::get('/user-management/roles/{role}/edit', [UserManagementController::class, 'editRole'])->name('user-management.roles.edit');
        Route::put('/user-management/roles/{role}', [UserManagementController::class, 'updateRole'])->name('user-management.roles.update');
        Route::delete('/user-management/roles/{role}', [UserManagementController::class, 'destroyRole'])->name('user-management.roles.destroy');
    });
    
    // Permission Management Routes
    Route::middleware(['permission:manage permissions'])->group(function () {
        Route::get('/user-management/permissions', [UserManagementController::class, 'permissions'])->name('user-management.permissions.index');
    });
    
    // User Management Routes
    Route::middleware(['permission:manage users'])->group(function () {
        Route::get('/user-management/users', [UserManagementController::class, 'index'])->name('user-management.users.index');
        Route::get('/user-management/users/create', [UserManagementController::class, 'create'])->name('user-management.users.create');
        Route::post('/user-management/users', [UserManagementController::class, 'store'])->name('user-management.users.store');
        Route::get('/user-management/users/{user}', [UserManagementController::class, 'show'])->name('user-management.users.show');
        Route::get('/user-management/users/{user}/edit', [UserManagementController::class, 'edit'])->name('user-management.users.edit');
        Route::put('/user-management/users/{user}', [UserManagementController::class, 'update'])->name('user-management.users.update');
        Route::delete('/user-management/users/{user}', [UserManagementController::class, 'destroy'])->name('user-management.users.destroy');
    });
    
});
