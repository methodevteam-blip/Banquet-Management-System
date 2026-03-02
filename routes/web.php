<?php 
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AdminLoginRegister;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\SubCategoryController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FAQCategoryController;
use App\Http\Controllers\FAQController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\ReceiptController;
use App\Http\Controllers\ApplicationFormController;
use App\Http\Controllers\ReceiptVoucherController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ExpenseCategoryController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\CalenderController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\OnlineBookingController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\PurchasePaymentController;
use App\Http\Controllers\ChartOfAccountController;
use App\Http\Controllers\OpeningBalanceController;
use App\Http\Controllers\PortionController;
use App\Http\Controllers\OccasionController;
use App\Http\Controllers\ServiceCardItemController;
use App\Http\Controllers\EstimateController;
use App\Http\Controllers\RefundVoucherController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\InvoiceFooterController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\LoginLeadController;

    Route::group(['middleware' => ['guest']], function () {
      
            Route::post('/admin/login-lead', [LoginLeadController::class, 'store'])
        ->name('login.lead.store');
    
        Route::get('/admin/login', [AdminLoginRegister::class, 'showLoginForm'])->name('admin.login');
        Route::post('/admin/login', [AdminLoginRegister::class, 'login'])
        ->middleware('throttle.login');
        Route::get('/admin/register', [AdminLoginRegister::class, 'showRegisterForm'])->name('admin.register');
        Route::post('/admin/register', [AdminLoginRegister::class, 'register']);
    });

    Route::prefix('admin')->middleware(['admin', 'auth'])->name('admin.')->group(function () {
    Route::post('logout', [AdminLoginRegister::class, 'logout'])->name('logout');
    Route::get('dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('receipts/print/{id}', [ReceiptController::class, 'printInvoice'])->name('receipts.print');
    Route::resource('applications', ApplicationFormController::class);
    Route::resource('receipts', ReceiptController::class);
    Route::resource('refund_vouchers', RefundVoucherController::class);
    Route::resource('sub-categories', SubCategoryController::class);
    Route::resource('articles', ArticleController::class);
    Route::resource('faq_categories', FAQCategoryController::class);
    Route::patch('update-password', [ProfileController::class, 'updatePassword'])->name('updatePassword');
    Route::patch('update-name', [ProfileController::class, 'updateName'])->name('updateName');
    Route::patch('update-phone', [ProfileController::class, 'updatePhone'])->name('updatePhone');
    Route::get('profile', [ProfileController::class, 'showProfile'])->name('profile.show');
    Route::resource('faqs', FAQController::class);
    Route::resource('feedbacks', FeedbackController::class);
    Route::resource('receipt_vouchers', ReceiptVoucherController::class);
    Route::resource('roles', RoleController::class);
    Route::resource('users', UserController::class);
    
    Route::get('users', [UserController::class, 'index'])->name('users.index');
    Route::get('users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('users', [UserController::class, 'store'])->name('users.store');
    
    Route::get('users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('users/{id}', [UserController::class, 'update'])->name('users.update');

    Route::resource('estimates', EstimateController::class);
    Route::resource('purchases', PurchaseController::class);
    Route::get('purchases/{id}/invoice', [PurchaseController::class, 'invoice'])->name('purchases.invoice');
    
    Route::resource('purchase_payments', PurchasePaymentController::class);
    Route::get('purchase_payments/get-receipt/{id}', [PurchasePaymentController::class, 'getPaymentReceipt'])->name('purchase_payments.get-receipt');
    Route::get('ledger/suppliers', [ReportController::class, 'allSupplierLedger'])->name('ledger.suppliers');
    Route::get('balance-sheet', [ChartOfAccountController::class, 'balanceSheet'])->name('balance-sheet');

    Route::resource('opening_balances', OpeningBalanceController::class)->names('opening_balances');
    Route::resource('expense_categories', ExpenseCategoryController::class);
    Route::resource('expense_categories', ExpenseCategoryController::class);
    Route::resource('suppliers', SupplierController::class);
    Route::resource('expenses', ExpenseController::class);
    Route::get('bookings/get-receipt/{id}', [BookingController::class, 'getReceipt'])->name('bookings.get-receipt');
    Route::get('bookings/receipt-summary/{id}', [BookingController::class, 'getReceiptSummary'])->name('bookings.receipt_summary');

    Route::get('event-date', [CalenderController::class, 'index'])->name('event-date');
    Route::get('invoice-footer', [InvoiceFooterController::class, 'index'])
    ->name('invoice-footer');
    Route::post('invoice-footer', [InvoiceFooterController::class, 'store'])
    ->name('invoice-footer.store');

    Route::get('reports/expense', [ReportController::class, 'expenseReport'])->name('reports.expense');
    Route::get('reports/event', [ReportController::class, 'eventReport'])->name('reports.event');
    Route::get('reports/service', [ReportController::class, 'serviceReport'])->name('reports.service');

    Route::get('reports/sound', [ReportController::class, 'getPortionWiseSoundBookings'])->name('reports.sound');
    Route::get('reports/waiters', [ReportController::class, 'waiter_report'])->name('reports.waiters');

    Route::get('online-booking', [OnlineBookingController::class, 'index'])->name('online-booking');
    Route::post('update-status/{id}', [OnlineBookingController::class, 'updateStatus'])->name('update-status');
    Route::delete('delete-booking/{id}', [OnlineBookingController::class, 'destroy'])->name('delete-booking');
    Route::post('bookings/update-status/{id}', [BookingController::class, 'updateStatus'])->name('bookings.update-status');
    Route::get('bookings/complete-event', [BookingController::class, 'complete_event'])->name('bookings.complete-event');
    // Cancel Event page view
    Route::get('bookings/cancel-event', [BookingController::class, 'cancel_event'])
    ->name('bookings.cancel-event');
    // Shift Event page
    Route::get('bookings/shift-event', [BookingController::class, 'shift_event'])
    ->name('bookings.shift-event');
    Route::get('bookings/customers', [BookingController::class, 'customerList'])
    ->name('bookings.customers');

    Route::resource('chart-of-accounts', ChartOfAccountController::class)
    ->names('chart_of_accounts');
    
    Route::get('journal-entries', [ChartOfAccountController::class, 'journal_entries'])->name('journal-entries');
    Route::get('create-journal-entries', [ChartOfAccountController::class, 'create_journal_entries'])->name('create-journal-entries');
    Route::post('store-journal-entries', [ChartOfAccountController::class, 'store_JE'])->name('store-journal-entries');
    Route::get('/journal-entries/{id}/edit', [ChartOfAccountController::class, 'edit_JE'])
     ->name('journal-entries.edit');

    Route::post('/journal-entries/{id}/update', [ChartOfAccountController::class, 'update_JE'])->name('journal-entries.update');
    Route::delete('/journal-entries/{id}/delete', [ChartOfAccountController::class, 'destroy_JE'])->name('journal-entries.delete');


    Route::get('service-card', [ServiceCardItemController::class, 'index'])->name('service-card.index');
    Route::post('service-card', [ServiceCardItemController::class, 'store'])->name('service-card.store');
    Route::get('service-card/{id}/edit', [ServiceCardItemController::class, 'edit'])->name('service-card.edit'); // ajax
    Route::put('service-card/{id}', [ServiceCardItemController::class, 'update'])->name('service-card.update');
    Route::delete('service-card/{id}', [ServiceCardItemController::class, 'destroy'])->name('service-card.destroy');


    Route::get('ledger', [ChartOfAccountController::class, 'ledger'])->name('ledger');
    Route::get('trial-balance', [ChartOfAccountController::class, 'trialBalance'])->name('trial-balance');
    Route::get('profit-loss', [ChartOfAccountController::class, 'profitLoss'])->name('profit-loss');
    
    Route::get('/occasions', [OccasionController::class, 'index'])->name('occasions.index');
    Route::post('/occasions', [OccasionController::class, 'store'])->name('occasions.store');
    Route::put('/occasions/{id}', [OccasionController::class, 'update'])->name('occasions.update');
    Route::get('/occasions/status/{id}', [OccasionController::class, 'toggleStatus'])->name('occasions.status');


    Route::get('/portions', [PortionController::class, 'index'])->name('portions.index');
    Route::post('/portions', [PortionController::class, 'store'])->name('portions.store');
    Route::put('/portions/{id}', [PortionController::class, 'update'])->name('portions.update');
    Route::get('/portions/status/{id}', [PortionController::class, 'toggleStatus'])->name('portions.status');
    Route::resource('bookings', BookingController::class);
    
    Route::get('/products', [ProductController::class, 'index'])
    ->name('products.index');

    Route::post('/products', [ProductController::class, 'store'])
        ->name('products.store');
    
    Route::put('/products/{id}', [ProductController::class, 'update'])
        ->name('products.update');
    
    Route::get('/products/status/{id}', [ProductController::class, 'toggleStatus'])
        ->name('products.status');
    
    });

    Route::post('get-booked-search', [BookingController::class, 'search'])->name('getBookedSearch');
    Route::post('get-booked-portions', [BookingController::class, 'getBookedPortions'])->name('getBookedPortions');
    Route::post('online-booking', [OnlineBookingController::class, 'store'])->name('online-booking');
    Route::get('get-data', [BookingController::class, 'data'])->name('getData');
    Route::get('get-data-complete', [BookingController::class, 'CompleteEventdata'])->name('getDataComplete');
    Route::get('/', function () { 
        return redirect('/admin/login');
        });
    Route::get('/notifications/pending-bookings', [OnlineBookingController::class, 'getNotifications'])->name('notifications.pending');
