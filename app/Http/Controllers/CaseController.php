<?php

namespace App\Http\Controllers;

use App\Models\LegalCase;
use App\Models\CaseType; // Добавили импорт, чтобы не писать через \
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CaseController extends Controller
{
    // Список всех дел компании
    public function index()
    {
        $caseTypes = CaseType::all();

        // Используем Auth::user() вместо auth()->user()
        $cases = LegalCase::where('company_id', Auth::user()->company_id)
            ->with(['caseType', 'user'])
            ->latest()
            ->get();

        return view('cases.index', compact('cases', 'caseTypes'));
    }

    // Сохранение нового дела
    public function store(Request $request)
    {
        $request->validate([
            'client_name' => 'required|string|max:255',
            'case_type_id' => 'required|exists:case_types,id',
        ]);

        $generatedTitle = now()->format('Y.m.d') . '_' . $request->client_name;

        LegalCase::create([
            'company_id' => Auth::user()->company_id, // Заменили auth() на Auth
            'user_id' => Auth::id(),                  // Заменили auth()->id() на Auth::id()
            'case_type_id' => $request->case_type_id,
            'title' => $generatedTitle,
            'client_name' => $request->client_name,
            'status' => 'active',
        ]);

        return redirect()->back()->with('status', 'Дело заведено: ' . $generatedTitle);
    }

    public function show(LegalCase $case)
    {
        // Проверка доступа
        if ($case->company_id !== Auth::user()->company_id) {
            abort(403);
        }

        return view('cases.show', compact('case'));
    }
}
