<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBudgetItemRequest;
use App\Http\Resources\BudgetItemResource; // Importación del Request corregida
use App\Http\Resources\ProjectResource;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // Importación de JsonResponse corregida

class ProjectBudgetController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBudgetItemRequest $request, Project $project): JsonResponse
    {
        $validate = $request->validated(); // Nota: Usar validated() si usas Form Requests

        $budgetItem = DB::transaction(function () use ($project, $validate) {
            $item = $project->budgetItems()->create($validate);
            $project->update([
                'total_budget' => $project->budgetItems()->sum('allocated_amount'),
            ]);

            return $item;
        });

        return (new BudgetItemResource($budgetItem))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project): ProjectResource
    {
        $project->load(['budgetItems' => function ($q) {
            return $q->withCount('expenses');
        }]);

        return new ProjectResource($project);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}