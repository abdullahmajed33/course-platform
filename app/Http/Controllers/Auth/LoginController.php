<?php
namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

// Handle user login and logout
class LoginController extends Controller{
    // Show the login page
    public function create(): View
    {
        return view('auth.login');
    }

    // Validate and authenticate the user
    public function store(LoginRequest $request): RedirectResponse {
        // Get validated login data
        $credentials = $request->validated();

        // Check if remember me was selected
        $remember = (bool) (
            $credentials['remember'] ?? false
        );

        // Remove remember from login credentials
        unset($credentials['remember']);

        // Attempt to log the user in
        if (!Auth::attempt($credentials, $remember)) {
            return back()
                // Keep the entered email
                ->withInput(
                    $request->only('email')
                )
                // Return an authentication error
                ->withErrors([
                    'email' =>'The login information is incorrect.']);
        }

        // Generate a new session ID after login      for securty
        $request->session()->regenerate();

        // Redirect to the requested page or home
        return redirect()->intended(
            route('home')
        );
    }

    // Log the user out
    public function destroy( Request $request): RedirectResponse {
        // End the authenticated session
        Auth::logout();

        // Delete session data
        $request->session()->invalidate();

        // Generate a new CSRF token            for securty
        $request->session()->regenerateToken();

        // Return to the login page
        return redirect()
            ->route('login')->with('success','logged out successfully');
    }
}