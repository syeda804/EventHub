<?php
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\EventController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AIController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\VenueController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\AiPlannerController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\BudgetPlannerController;



Route::get('/', function () {
    $karachiEvents = \App\Models\Event::where('status', 'approved')
                    ->where('event_date', '>=', today())
                    ->where('venue', 'like', '%Karachi%')
                    ->take(3)->get();

    $lahoreEvents = \App\Models\Event::where('status', 'approved')
                   ->where('event_date', '>=', today())
                   ->where('venue', 'like', '%Lahore%')
                   ->take(3)->get();

    $islamabadEvents = \App\Models\Event::where('status', 'approved')
                      ->where('event_date', '>=', today())
                      ->where('venue', 'like', '%Islamabad%')
                      ->take(3)->get();

    $upcomingEvents = \App\Models\Event::where('status', 'approved')
                     ->where('event_date', '>=', today())
                     ->latest()->take(3)->get();

    return view('welcome', compact('karachiEvents', 'lahoreEvents', 'islamabadEvents', 'upcomingEvents'));
});

Route::get('/dashboard', function () {
    $upcomingEvents = \App\Models\Event::where('status', 'approved')
                     ->where('event_date', '>=', today())
                     ->latest()
                     ->take(3)
                     ->get();
    return view('dashboard', compact('upcomingEvents'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // Profile Routes (Breeze default)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    // Event Routes
    Route::resource('events', EventController::class);
});

Route::middleware('auth')->group(function () {
    // Browse events (for attendees)
    Route::get('/browse', [BookingController::class, 'browse'])->name('events.browse');
    Route::get('/browse/{event}', [BookingController::class, 'detail'])->name('events.detail');
    // Booking
    Route::post('/book/{event}', [BookingController::class, 'store'])->name('booking.store');
    Route::get('/my-bookings', [BookingController::class, 'myBookings'])->name('booking.index');
    Route::post('/booking/cancel/{booking}', [BookingController::class, 'cancel'])->name('booking.cancel');
});

// QR & Attendance Routes
Route::get('/ticket/{booking}', [AttendanceController::class, 'ticket'])->name('ticket.show');
Route::get('/scan', [AttendanceController::class, 'scanPage'])->name('attendance.scan');
Route::post('/verify-qr', [AttendanceController::class, 'verify'])->name('attendance.verify');

// Public QR scan route
Route::get('/verify/{reference}', function ($reference) {
    $booking = \App\Models\Booking::where('booking_reference', $reference)
                                  ->with(['user', 'event'])
                                  ->first();
    if (!$booking) {
        abort(404, 'Invalid QR Code');
    }
    return view('attendance.verify-public', compact('booking'));
})->name('ticket.verify.public');

// Admin Routes
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Events approval
    Route::get('/events', [AdminController::class, 'events'])->name('events');
    Route::post('/events/{event}/approve', [AdminController::class, 'approveEvent'])->name('events.approve');
    Route::post('/events/{event}/reject', [AdminController::class, 'rejectEvent'])->name('events.reject');

    // Vendors approval
    Route::get('/vendors', [AdminController::class, 'vendors'])->name('vendors');
    Route::post('/vendors/{vendor}/approve', [AdminController::class, 'approveVendor'])->name('vendors.approve');
    Route::post('/vendors/{vendor}/reject', [AdminController::class, 'rejectVendor'])->name('vendors.reject');

    // Venues approval
    Route::get('/venues', [AdminController::class, 'venues'])->name('venues');
    Route::post('/venues/{venue}/approve', [AdminController::class, 'approveVenue'])->name('venues.approve');
    Route::post('/venues/{venue}/reject', [AdminController::class, 'rejectVenue'])->name('venues.reject');

    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::post('/users/{user}/role', [AdminController::class, 'updateRole'])->name('users.role');
});

// AI Routes - Guest bhi use kar sake
Route::post('/ai/chatbot', [AIController::class, 'chatbot'])->name('ai.chatbot');

// Baaki AI routes auth ke saath
Route::middleware('auth')->group(function () {
   Route::post('/ai/generate-description', [AIController::class, 'generateDescription'])->name('ai.description');
});

// Payments Routes
Route::middleware('auth')->group(function () {
    Route::get('/checkout/{event}', [PaymentController::class, 'checkout'])->name('payment.checkout');
    Route::post('/checkout/{event}', [PaymentController::class, 'createSession'])->name('payment.session');
    Route::get('/payment/success', [PaymentController::class, 'success'])->name('payment.success');
    Route::get('/payment/cancel/{event}', [PaymentController::class, 'cancel'])->name('payment.cancel');
});

// Reviews
Route::middleware('auth')->group(function () {
    Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');

    // Wishlist
    Route::post('/wishlist/toggle', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markRead'])->name('notifications.markRead');
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllRead'])->name('notifications.markAllRead');

    // Budget Planner
    Route::get('/budget-planner', [BudgetPlannerController::class, 'index'])->name('budget.planner');
    Route::post('/budget-planner', [BudgetPlannerController::class, 'calculate'])->name('budget.calculate');

    // My Event Bookings (progress + countdown)
    Route::get('/my-event-bookings', [VenueController::class, 'myEventBookings'])->name('event-bookings.my');
    Route::post('/venue-bookings/{venueBooking}/invitations-sent', [VenueController::class, 'markInvitationsSent'])->name('venue-bookings.invitations-sent');

    // Compare
    Route::get('/venues/compare', [VenueController::class, 'compare'])->name('venues.compare');
    Route::get('/vendors/compare', [VendorController::class, 'compare'])->name('vendors.compare');
});

Route::middleware('auth')->group(function () {
    // Vendors
    Route::resource('vendors', VendorController::class);
    Route::get('/my-vendors', [VendorController::class, 'myVendors'])->name('vendors.my');
    Route::post('/vendors/{vendor}/hire', [VendorController::class, 'hire'])->name('vendors.hire');
    Route::get('/vendors/{vendor}/check-availability', [VendorController::class, 'checkAvailability'])->name('vendors.check-availability');

    // Venues
    Route::resource('venues', VenueController::class);
    Route::get('/my-venues', [VenueController::class, 'myVenues'])->name('venues.my');
    Route::post('/venues/{venue}/book', [VenueController::class, 'book'])->name('venues.book');

    // Packages
    Route::get('/packages', [PackageController::class, 'index'])->name('packages.index');
    Route::get('/packages/{package}', [PackageController::class, 'show'])->name('packages.show');

    // AI Planner
    Route::get('/ai-planner', [AiPlannerController::class, 'index'])->name('ai.planner');
    Route::post('/ai-planner', [AiPlannerController::class, 'generate'])->name('ai.planner.generate');
});
Route::get('/packages/{package}/checkout', [PackageController::class, 'checkout'])->name('packages.checkout');
Route::post('/packages/{package}/book', [PackageController::class, 'book'])->name('packages.book');
Route::get('/packages/{package}/success', [PackageController::class, 'success'])->name('packages.success');
Route::get('/my-packages', [PackageController::class, 'myPackages'])->name('packages.mine');

require __DIR__.'/auth.php';