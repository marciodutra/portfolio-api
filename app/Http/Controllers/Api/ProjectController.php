<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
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
        if ($request->hasFile('image')) {
            $file = $request->file('image');

            $path = Storage::disk('supabase')->putFile(
                'projects',
                $file
            );

            $supabaseUrl = env('SUPABASE_URL');

            $bucket = env('SUPABASE_BUCKET');

            $data['image'] = rtrim($supabaseUrl, '/')
                . '/storage/v1/object/public/'
                . $bucket
                . '/'
                . $path;
        }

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
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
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
        if ($request->hasFile('image')) {
            $file = $request->file('image');

            $path = Storage::disk('supabase')->putFile(
                'projects',
                $file
            );

            $supabaseUrl = env('SUPABASE_URL');

            $bucket = env('SUPABASE_BUCKET');

            $data['image'] = rtrim($supabaseUrl, '/')
                . '/storage/v1/object/public/'
                . $bucket
                . '/'
                . $path;
        }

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