<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\CartService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function __construct(private CartService $cartService) {}

    public function showLogin(): View
    {
        return view('store.auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Those details do not match an account.'])->withInput();
        }

        $request->session()->regenerate();
        $this->cartService->mergeGuestCartOnLogin(Auth::user());

        // Merge guest wishlist into user wishlist
        $guestWishlist = (array) $request->session()->get('guest_wishlist', []);
        foreach ($guestWishlist as $productId) {
            Auth::user()->wishlists()->firstOrCreate(['product_id' => $productId]);
        }
        if ($guestWishlist) {
            $request->session()->forget('guest_wishlist');
        }

        return redirect()->intended('/account')->with('success', 'Welcome back, ' . Auth::user()->name . '.');
    }

    public function showRegister(): View
    {
        return view('store.auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'is_admin' => false,
        ]);

        Auth::login($user);
        $request->session()->regenerate();
        $this->cartService->mergeGuestCartOnLogin($user);

        $guestWishlist = (array) $request->session()->get('guest_wishlist', []);
        foreach ($guestWishlist as $productId) {
            $user->wishlists()->firstOrCreate(['product_id' => $productId]);
        }
        if ($guestWishlist) {
            $request->session()->forget('guest_wishlist');
        }

        return redirect('/account')->with('success', 'Your account is ready. Welcome to EDIT.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/')->with('success', 'You have been signed out.');
    }
}
