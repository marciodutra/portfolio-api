<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Experience;
use Illuminate\Http\Request;

class ExperienceController extends Controller
{
    /**
     * Lista as experiências ativas.
     */
    public function index()
    {
        $experiences = Experience::where('active', true)
            ->orderBy('order')
            ->get();

        return response()->json($experiences);
    }

    /**
     * Mostra uma experiência específica.
     */
    public function show(Experience $experience)
    {
        return response()->json($experience);
    }

    /**
     * Cria uma nova experiência.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'company' => ['required', 'string', 'max:255'],
            'role' => ['required', 'string', 'max:255'],
            'period' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'technologies' => ['nullable', 'array'],
            'technologies.*' => ['string', 'max:100'],
            'active' => ['nullable', 'boolean'],
            'order' => ['nullable', 'integer'],
        ]);

        $experience = Experience::create($data);

        return response()->json([
            'message' => 'Experiência criada com sucesso.',
            'experience' => $experience,
        ], 201);
    }

    /**
     * Atualiza uma experiência.
     */
    public function update(Request $request, Experience $experience)
    {
        $data = $request->validate([
            'company' => ['sometimes', 'required', 'string', 'max:255'],
            'role' => ['sometimes', 'required', 'string', 'max:255'],
            'period' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['sometimes', 'required', 'string'],
            'technologies' => ['nullable', 'array'],
            'technologies.*' => ['string', 'max:100'],
            'active' => ['nullable', 'boolean'],
            'order' => ['nullable', 'integer'],
        ]);

        $experience->update($data);

        return response()->json([
            'message' => 'Experiência atualizada com sucesso.',
            'experience' => $experience->fresh(),
        ]);
    }

    /**
     * Exclui uma experiência.
     */
    public function destroy(Experience $experience)
    {
        $experience->delete();

        return response()->json([
            'message' => 'Experiência excluída com sucesso.',
        ]);
    }
}