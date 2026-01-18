<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
   public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'company_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'type' => ['required', 'in:law_firm,private_lawyer'], // Добавили в валидацию
        ]);

        // 1. Создаем компанию
        $company = \App\Models\Company::create([
            'name' => $request->company_name,
            'type' => $request->type,
        ]);

        // 2. Создаем пользователя (УДАЛИЛИ правила валидации из массива и ДОБАВИЛИ компанию)
        $user = \App\Models\User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'company_id' => $company->id, // КРИТИЧНО: Привязываем юзера к созданной компании
            'role' => ($request->type === 'law_firm') ? 'director' : 'lawyer', // Назначаем роль директора
        ]);

        // 3. Обновляем владельца в компании
        $company->update(['owner_id' => $user->id]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard'));
    }
}
