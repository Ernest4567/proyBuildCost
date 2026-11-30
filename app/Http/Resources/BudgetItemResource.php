<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BudgetItemResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'name' => $this->name,
            'allocated_amount' => (float) $this->allocated_amount,
            'allocated_amount_formatted' => '$' . number_format($this->allocated_amount, 2),
            'expenses_count' => $this->expenses_count('expenses'),
            'expenses' => ExpenseResource::collection($this->whenLoaded('expenses')),
            'created_at' => $this->created_at?->toIso8601String(),
            ];

    }
}
