<?php



use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\FuelTransactionController;

Route::get('/', fn () => view('welcome'));


Route::middleware([
    'auth',
    \App\Http\Middleware\RoleMiddleware::class . ':supervisor,director',
])->group(function () {
    Route::resource('vehicles', VehicleController::class)->except(['show']);
});



// Route::middleware(['auth', 'role:supervisor'])->group(function () {
//    Route::resource('vehicles', VehicleController::class)->except(['show']);
//});



// ---- Auth (minimal) ----
Route::get('/login', fn () => view('login'))->name('login');

Route::post('/login', function (Request $request) {
    $credentials = $request->only('email', 'password');

    if (Auth::attempt($credentials, $request->boolean('remember'))) {
        $request->session()->regenerate();

        // Redirect based on role
        $role = Auth::user()->role;
        if (in_array($role, ['supervisor', 'director'])) {
            return redirect()->route('admin.users.index');
        }

        return redirect()->intended('/fuel-transactions');
    }

    return back()->withErrors(['login' => 'Invalid credentials.']);
})->name('login');


Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('login');
})->name('logout');

Route::get('/dashboard', function () {
    $users = User::select('id','name','email','role','created_at')
        ->orderBy('id')
        ->get();

    return view('dashboard', compact('users'));
})->middleware('auth')->name('dashboard');

// ---- Admin: Users (auth + role) ----
Route::middleware([
    'auth',
    \App\Http\Middleware\RoleMiddleware::class . ':supervisor,director',
])->prefix('admin')->name('admin.')->group(function () {

    // List
    Route::get('/users', function () {
        $users = User::select('id','name','email','role','created_at')
            ->orderBy('id')
            ->get();

        return view('admin.users.index', compact('users'));
    })->name('users.index');


// Show Create form
Route::get('/users/create', function () {
    return view('admin.users.create');
})->name('users.create');

// Handle Create
Route::post('/users', function (Request $request) {
    $validated = $request->validate([
        'name'  => ['required','string','max:255'],
        'email' => ['required','email','max:255','unique:users'],
        'role'  => ['required', Rule::in(['user','supervisor','director'])],
        'password' => ['required','string','min:6'],
    ]);

    $validated['password'] = bcrypt($validated['password']);

    User::create($validated);

    return redirect()->route('admin.users.index')
        ->with('status', 'User created successfully.');
})->name('users.store');



    // Edit
    Route::get('/users/{user}/edit', function (User $user) {
        return view('admin.users.edit', compact('user'));
    })->name('users.edit');

    // Update
    Route::patch('/users/{user}', function (Request $request, User $user) {
        $validated = $request->validate([
            'name'  => ['required','string','max:255'],
            'email' => ['required','email','max:255', Rule::unique('users','email')->ignore($user->id)],
            'role'  => ['required', Rule::in(['user','supervisor','director'])],
        ]);

        $user->update($validated);

        return redirect()->route('admin.users.index')
            ->with('status', 'User updated successfully.');
    })->name('users.update');

    // Delete
    Route::delete('/users/{user}', function (Request $request, User $user) {
        if ($request->user()->id === $user->id) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('status', 'User deleted successfully.');
    })->name('users.destroy');
});

// (Optional) Debug — remove when done
Route::get('/debug-admin-users-mw', function () {
    return response()->json(
        Route::getRoutes()->getByName('admin.users.index')->gatherMiddleware()
    );
});

// routes/web.php


Route::middleware('auth')->group(function () {
    Route::resource('fuel-transactions', FuelTransactionController::class);

    Route::post('fuel-transactions/{fuelTransaction}/submit', [FuelTransactionController::class,'submit'])
        ->name('fuel-transactions.submit');

    Route::post('fuel-transactions/{fuelTransaction}/approve-supervisor', [FuelTransactionController::class,'approveSupervisor'])
        ->name('fuel-transactions.approveSupervisor');

    Route::post('fuel-transactions/{fuelTransaction}/approve-director', [FuelTransactionController::class,'approveDirector'])
        ->name('fuel-transactions.approveDirector');

    Route::post('fuel-transactions/{fuelTransaction}/reject', [FuelTransactionController::class,'reject'])
        ->name('fuel-transactions.reject');

    Route::post('fuel-transactions/{fuelTransaction}/mark-paid', [FuelTransactionController::class,'markPaid'])
        ->name('fuel-transactions.markPaid');
});




