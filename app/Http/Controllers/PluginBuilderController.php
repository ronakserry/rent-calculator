<?php

namespace App\Http\Controllers;

use App\Plugins\PluginDefinitionRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PluginBuilderController extends Controller
{
    public function store(
        Request $request,
        PluginDefinitionRepository $repository
    ): JsonResponse {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100'],

            'description' => ['nullable', 'string', 'max:500'],

            'category' => [
                'required',
                Rule::in([
                    'utility',
                    'management',
                    'analytics',
                    'communication',
                    'interface',
                    'other',
                ]),
            ],

            'icon' => ['nullable', 'string', 'max:50'],

            'kind' => [
                'required',
                Rule::in([
                    'tool',
                    'page',
                    'report',
                    'automation',
                    'integration',
                ]),
            ],

            'operation' => [
                'nullable',
                Rule::in([
                    'sum',
                    'subtract',
                    'multiply',
                    'divide',
                    'average',
                    'percentage',
                ]),
            ],

            'result_label' => ['nullable', 'string', 'max:100'],

            'trigger' => [
                'required',
                Rule::in(['manual', 'event', 'schedule']),
            ],

            'visibility' => [
                'required',
                Rule::in(['all', 'admin', 'selected']),
            ],

            'fields' => ['nullable', 'array', 'max:20'],

            'fields.*.name' => [
                'required',
                'string',
                'min:1',
                'max:60',
            ],

            'fields.*.type' => [
                'required',
                Rule::in([
                    'text',
                    'number',
                    'date',
                    'select',
                    'textarea',
                    'toggle',
                ]),
            ],

            'fields.*.required' => ['nullable', 'boolean'],
        ]);

        $plugin = $repository->create($validated);

        return response()->json([
            'success' => true,
            'message' => 'پلاگین با موفقیت ساخته شد.',
            'plugin' => $plugin,
        ], 201);
    }
}
