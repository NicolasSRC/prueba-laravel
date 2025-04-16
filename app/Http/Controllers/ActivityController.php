<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Http\Requests\ActivityRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Controlador para gestionar actividades a través de la API.
 */
class ActivityController extends Controller
{
    /**
     * Lista las actividades con paginación y filtros.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        $query = Activity::where('user_id', Auth::id())
            ->with('project');

        // Filtros opcionales
        if ($request->has('title')) {
            $query->where('title', 'like', '%' . $request->title . '%');
        }
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $activities = $query->paginate(10);

        return response()->json($activities);
    }

    /**
     * Crea una nueva actividad.
     *
     * @param ActivityRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(ActivityRequest $request)
    {
        $activity = Activity::create(array_merge(
            $request->validated(),
            ['user_id' => Auth::id()]
        ));

        return response()->json($activity, 201);
    }

    /**
     * Muestra los detalles de una actividad.
     *
     * @param Activity $activity
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(Activity $activity)
    {
        if ($activity->user_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        return response()->json($activity->load('project'));
    }

    /**
     * Actualiza una actividad existente.
     *
     * @param ActivityRequest $request
     * @param Activity $activity
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(ActivityRequest $request, Activity $activity)
    {
        if ($activity->user_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $activity->update($request->validated());

        return response()->json($activity);
    }

    /**
     * Elimina una actividad.
     *
     * @param Activity $activity
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(Activity $activity)
    {
        if ($activity->user_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $activity->delete();

        return response()->json(null, 204);
    }
}
