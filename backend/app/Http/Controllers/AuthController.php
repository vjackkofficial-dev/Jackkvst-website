<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Auth\Events\Registered;

class AuthController extends Controller
{
    // "jv_in" is only a UI hint for the pages (show Log in or My Account). It is not trusted for security.
    private function flag(JsonResponse $r, bool $on, bool $remember = false): JsonResponse
    {
        return $r->withCookie($on
            ? cookie('jv_in', '1', $remember ? 60 * 24 * 30 : 0, '/', null, null, false)
            : Cookie::forget('jv_in'));
    }

    private function cleanEmail(Request $request): void
    {
        if ($request->has('email')) {
            $request->merge(['email' => strtolower(trim((string) $request->input('email')))]);
        }
    }

    private function passwordRule(): PasswordRule
    {
        return PasswordRule::min(8)->letters()->numbers();
    }

    public function register(Request $request): JsonResponse
    {
        $this->cleanEmail($request);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:190', 'unique:users,email'],
            'password' => ['required', $this->passwordRule()],
            'terms' => ['accepted'],
        ], [
            'email.unique' => 'An account with this email already exists. Please log in.',
            'terms.accepted' => 'Please accept the terms.',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => strtolower($data['email']),
            'password' => $data['password'], // hashed by the model cast
        ]);
        event(new Registered($user));
        Auth::login($user);
        $request->session()->regenerate();

        return $this->flag(response()->json(['ok' => true, 'user' => $this->publicUser($user)]), true);
    }

    public function login(Request $request): JsonResponse
    {
        $this->cleanEmail($request);
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt(['email' => strtolower($data['email']), 'password' => $data['password']], $request->boolean('remember'))) {
            return response()->json(['message' => 'Wrong email or password.', 'errors' => ['email' => ['Wrong email or password.']]], 422);
        }
        $request->session()->regenerate();

        return $this->flag(response()->json(['ok' => true, 'user' => $this->publicUser($request->user())]), true, $request->boolean('remember'));
    }

    public function logout(Request $request): JsonResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return $this->flag(response()->json(['ok' => true]), false);
    }

    public function me(Request $request): JsonResponse
    {
        return response()->json(['user' => $request->user() ? $this->publicUser($request->user()) : null]);
    }

    public function forgot(Request $request): JsonResponse
    {
        $this->cleanEmail($request);
        $data = $request->validate(['email' => ['required', 'email']]);
        Password::sendResetLink(['email' => strtolower($data['email'])]);

        // Same answer whether the email exists or not (no account guessing).
        return response()->json(['ok' => true]);
    }

    public function reset(Request $request): JsonResponse
    {
        $this->cleanEmail($request);
        $data = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', $this->passwordRule()],
        ]);

        $status = Password::reset(
            ['email' => strtolower($data['email']), 'password' => $data['password'], 'password_confirmation' => $request->input('password_confirmation'), 'token' => $data['token']],
            function (User $user, string $password) {
                $user->forceFill(['password' => Hash::make($password), 'remember_token' => Str::random(60)])->save();
                event(new PasswordReset($user));
            }
        );

        if ($status !== Password::PASSWORD_RESET) {
            return response()->json(['message' => 'This reset link is not valid or has expired. Please ask for a new one.', 'errors' => ['token' => ['This reset link is not valid or has expired.']]], 422);
        }

        return response()->json(['ok' => true]);
    }

    public function profile(Request $request): JsonResponse
    {
        $this->cleanEmail($request);
        $user = $request->user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:190', Rule::unique('users', 'email')->ignore($user->id)],
            'phone_cc' => ['nullable', 'string', 'max:6'],
            'phone' => ['nullable', 'regex:/^\d{6,14}$/'],
            'country' => ['nullable', 'string', 'max:60'],
        ], ['phone.regex' => 'Enter a valid phone number.', 'email.unique' => 'This email is already used by another account.']);
        $data['phone'] = ($data['phone'] ?? '') !== '' ? $data['phone'] : null;
        $user->fill($data)->save();

        return response()->json(['ok' => true, 'user' => $this->publicUser($user)]);
    }

    public function password(Request $request): JsonResponse
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', $this->passwordRule()],
        ], ['current_password.current_password' => 'Your current password is not correct.']);
        $request->user()->forceFill(['password' => Hash::make($data['password']), 'remember_token' => Str::random(60)])->save();

        return response()->json(['ok' => true]);
    }

    private function publicUser(User $u): array
    {
        return ['name' => $u->name, 'email' => $u->email, 'phone_cc' => $u->phone_cc, 'phone' => $u->phone, 'country' => $u->country];
    }
}
