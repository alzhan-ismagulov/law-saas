<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class StaffController extends Controller
{
    // Показать список всех сотрудников фирмы
    public function index()
    {
        // Берем только тех пользователей, у которых такой же company_id, как у Директора
        $staff = User::where('company_id', Auth::user()->company_id)->get();

        return view('staff.index', compact('staff'));
    }

    // Сохранить нового Юридического консультанта
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'position' => 'required|string',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'company_id' => Auth::user()->company_id, // Привязываем к фирме директора
            'role' => 'employee', // Роль: Юридический консультант
            'position' => $request->position, // Сохраняем: Стажер, Помощник и т.д.
        ]);

        return redirect()->back()->with('status', 'Сотрудник успешно добавлен!');
    }
}
