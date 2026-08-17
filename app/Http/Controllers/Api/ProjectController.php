<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;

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

    \Log::info('PROJECT STORE IMAGE', [
        'image' => $request->input('image'),
    ]);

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

        /*
         * Upload da imagem para o Supabase Storage.
         */
        

        $project = Project::create($data);

        return response()->json([
            'message' => 'Projeto criado com sucesso.',
            'project' => $project,
        ], 201);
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

        /*
         * Se uma nova imagem foi enviada,
         * fazemos o upload para o Supabase.
         */
        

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