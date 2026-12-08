<?php

namespace App\Http\Controllers;

use App\Exceptions\GeminiServiceException;
use App\Models\Shipment;
use App\Services\GeminiShipmentAssistant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ShipmentAiController extends Controller
{
    /**
     * Generate a structured Gemini AI operational briefing for a shipment.
     */
    public function briefing(Request $request, Shipment $shipment, GeminiShipmentAssistant $assistant): JsonResponse
    {
        $this->authorizeShipmentAccess($request, $shipment);

        try {
            $result = $assistant->analyzeShipment($shipment, $request->user());
        } catch (GeminiServiceException $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
            ], $exception->statusCode);
        }

        return response()->json(['data' => $result]);
    }

    /**
     * Ask a stateful follow-up question about a shipment using Gemini Interactions API.
     */
    public function followUp(Request $request, Shipment $shipment, GeminiShipmentAssistant $assistant): JsonResponse
    {
        $this->authorizeShipmentAccess($request, $shipment);

        $validated = $request->validate([
            'question' => ['required', 'string', 'min:3', 'max:1000'],
            'previous_interaction_id' => ['nullable', 'string', 'max:255'],
        ]);

        try {
            $result = $assistant->askFollowUp(
                $shipment,
                $validated['question'],
                $validated['previous_interaction_id'] ?? null,
                $request->user()
            );
        } catch (GeminiServiceException $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
            ], $exception->statusCode);
        }

        return response()->json(['data' => $result]);
    }

    protected function authorizeShipmentAccess(Request $request, Shipment $shipment): void
    {
        if ($request->is('api/*')) {
            abort_unless($request->user()->can('view', $shipment), 404);

            return;
        }

        $this->authorize('view', $shipment);
    }
}
