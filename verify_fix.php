try {
    $user = new App\Models\User();
    $user->role = 'user';
    $user->id = 99999; 
    Illuminate\Support\Facades\Auth::login($user);
    
    echo "Testing Non-Admin Access...\n";
    try {
        app(App\Http\Controllers\AdminUserController::class)->index();
        echo "❌ FAILED: Non-admin was able to access index.\n";
    } catch (\Symfony\Component\HttpKernel\Exception\HttpException $e) {
        if ($e->getStatusCode() === 403) {
             echo "✅ PASSED: Non-admin blocked with 403.\n";
        } else {
             echo "❌ FAILED: Caught exception but wrong status: " . $e->getStatusCode() . "\n";
        }
    }

    $user->role = 'admin';
    echo "Testing Admin Access...\n";
    try {
        app(App\Http\Controllers\AdminUserController::class)->index();
        echo "✅ PASSED: Admin allowed access.\n";
    } catch (\Exception $e) {
        echo "❌ FAILED: Admin was blocked: " . $e->getMessage() . "\n";
    }

} catch (\Exception $e) {
    echo "❌ ERROR: Script failed: " . $e->getMessage() . "\n";
}
