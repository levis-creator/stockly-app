<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class SwaggerController extends Controller
{
    /**
     * Display Swagger UI
     */
    public function index(): Response
    {
        $htmlPath = base_path('swagger-ui.html');
        
        if (!file_exists($htmlPath)) {
            abort(404, 'Swagger UI not found');
        }
        
        return response(file_get_contents($htmlPath), 200)
            ->header('Content-Type', 'text/html; charset=utf-8');
    }

    /**
     * Serve OpenAPI specification
     */
    public function spec(): Response
    {
        $specPath = base_path('openapi.yaml');
        
        if (!file_exists($specPath)) {
            return response()->json(['error' => 'OpenAPI spec not found'], 404);
        }
        
        $spec = file_get_contents($specPath);
        
        return response($spec, 200)
            ->header('Content-Type', 'application/yaml; charset=utf-8')
            ->header('Access-Control-Allow-Origin', '*')
            ->header('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS')
            ->header('Access-Control-Allow-Headers', 'Content-Type, Authorization');
    }

    /**
     * Test route to verify routing works
     */
    public function test(): Response
    {
        return response()->json([
            'message' => 'Swagger routes are working!',
            'timestamp' => now()->toDateTimeString(),
            'routes' => [
                'ui' => route('swagger-ui'),
                'spec' => route('api-spec'),
            ]
        ]);
    }
}

