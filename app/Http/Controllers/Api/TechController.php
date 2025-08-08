<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTechRequest;
use App\Http\Requests\UpdateTechRequest;
use App\Http\Traits\HasApiResponse;
use App\Models\Tech;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Throwable;

class TechController extends Controller
{
    use HasApiResponse;
    
    /**
     * Cache duration in minutes (fallback value)
     */
    protected const CACHE_DURATION = 60;
    
    /**
     * Get cache duration from config with fallback
     */
    private function getCacheDuration(): int
    {
        return config('cache.ttl.techs', self::CACHE_DURATION);
    }
    
    /**
     * Display a listing of all techs.
     */
    public function index(): JsonResponse
    {
        try {
            $techs = Cache::tags(Tech::getCacheTags())
                ->remember(
                    Tech::getCacheKeys()['all'],
                    $this->getCacheDuration(),
                    fn() => Tech::with('skill:id,name')
                        ->selectFields()
                        ->orderBy('name')
                        ->get()
                );
            
            return $this->successResponse($techs);
            
        } catch (Throwable $e) {
            return $this->handleException($e, 'fetch techs');
        }
    }
    
    /**
     * Store a newly created tech in storage.
     */
    public function store(StoreTechRequest $request): JsonResponse
    {
        try {
            $tech = DB::transaction(function () use ($request) {
                $tech = Tech::create($request->validated());
                
                // Clear relevant caches after successful creation
                Tech::clearAllCaches();
                
                return $tech->load('skill:id,name');
            });
            
            return $this->successResponse(
                $tech,
                'Tech created successfully',
                201
            );
            
        } catch (Throwable $e) {
            return $this->handleException(
                $e, 
                'create tech', 
                null,
                ['input' => $request->except(['password', 'token'])]
            );
        }
    }
    
    /**
     * Update the specified tech in storage.
     */
    public function update(UpdateTechRequest $request, int $id): JsonResponse
    {
        try {
            $tech = DB::transaction(function () use ($request, $id) {
                $tech = Tech::findOrFail($id);
                $tech->update($request->validated());
                
                // Clear relevant caches after successful update
                Tech::clearAllCaches();
                
                return $tech->load('skill:id,name');
            });
            
            return $this->successResponse(
                $tech,
                'Tech updated successfully'
            );
            
        } catch (ModelNotFoundException $e) {
            return $this->errorResponse('Tech not found', 404);
        } catch (Throwable $e) {
            return $this->handleException(
                $e, 
                'update tech', 
                $id,
                ['input' => $request->except(['password', 'token'])]
            );
        }
    }
    
    /**
     * Remove the specified tech from storage.
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            DB::transaction(function () use ($id) {
                $tech = Tech::findOrFail($id);
                $tech->delete();
                
                // Clear relevant caches after successful deletion
                Tech::clearAllCaches();
            });
            
            return $this->successResponse(
                null,
                'Tech deleted successfully'
            );
            
        } catch (ModelNotFoundException $e) {
            return $this->errorResponse('Tech not found', 404);
        } catch (Throwable $e) {
            return $this->handleException(
                $e,
                'delete tech',
                $id
            );
        }
    }
}
