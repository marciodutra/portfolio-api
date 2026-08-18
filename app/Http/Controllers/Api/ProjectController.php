<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ProjectController extends Controller
{
    /**
     * Lista os projetos ativos.
     */
    public function index()
    {
        $projects = Project::where('active', true)
            ->orderBy('order')
            ->get();

        return response()->json($projects);
    }

    /**
     * Mostra um projeto específico.
     */
    public function show(Project $project)
    {
        return response()->json($project);
    }

    /**
     * Cria um novo projeto.
     */
    public function store(Request $request)
    {
        try {
            $data = $request->validate([
                'title' => ['required', 'string', 'max:255'],
                'image' => ['nullable', 'url', 'max:1000'],
                'description' => ['required', 'string'],
                'technologies' => ['nullable', 'array'],
                'technologies.*' => ['string', 'max:100'],
                'link' => ['nullable', 'url', 'max:255'],
                'github' => ['nullable', 'url', 'max:255'],
                'active' => ['nullable', 'boolean'],
                'order' => ['nullable', 'integer'],
            ]);

            $project = Project::create($data);

            return response()->json([
                'message' => 'Projeto criado com sucesso.',
                'project' => $project,
            ], 201);

        } catch (\Throwable $e) {

            Log::error('Erro ao criar projeto', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'message' => 'Erro ao criar projeto.',
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ], 500);
        }
    }

    /**
     * Atualiza um projeto.
     */
    public function update(Request $request, Project $project)
    {
        $data = $request->validate([
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'image' => ['nullable', 'url', 'max:1000'],
            'description' => ['sometimes', 'required', 'string'],
            'technologies' => ['nullable', 'array'],
            'technologies.*' => ['string', 'max:100'],
            'link' => ['nullable', 'url', 'max:255'],
            'github' => ['nullable', 'url', 'max:255'],
            'active' => ['nullable', 'boolean'],
            'order' => ['nullable', 'integer'],
        ]);

        $project->update($data);

        return response()->json([
            'message' => 'Projeto atualizado com sucesso.',
            'project' => $project->fresh(),
        ]);
    }

    /**
     * Exclui um projeto.
     */
    public function destroy(Project $project)
    {
        $project->delete();

        return response()->json([
            'message' => 'Projeto excluído com sucesso.',
        ]);
    }
}