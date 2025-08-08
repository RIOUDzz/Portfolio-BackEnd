<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSkillRequest;
use App\Http\Requests\UpdateSkillRequest;
use App\Http\Traits\HasApiResponse;
use App\Models\Skill;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Throwable;

class SkillController extends Controller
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
        return config('cache.ttl.skills', self::CACHE_DURATION);
    }
    
    /**
     * Display a listing of all skills.
     */
    public function index(): JsonResponse
    {
        try {
            $skills = Cache::tags(Skill::getCacheTags())
                ->remember(
                    Skill::getCacheKeys()['all'],
                    $this->getCacheDuration(),
                    fn() => Skill::selectFields()
                        ->orderBy('name')
                        ->get()
                );
            
            return $this->successResponse($skills);
            
        } catch (Throwable $e) {
            return $this->handleException($e, 'fetch skills');
        }
    }
    
    /**
     * Store a newly created skill in storage.
     */
    public function store(StoreSkillRequest $request): JsonResponse
    {
        try {
            $skill = DB::transaction(function () use ($request) {
                $skill = Skill::create($request->validated());
                
                // Clear relevant caches after successful creation
                Skill::clearAllCaches();
                
                return $skill;
            });
            
            return $this->successResponse(
                $skill,
                'Skill created successfully',
                201
            );
            
        } catch (Throwable $e) {
            return $this->handleException(
                $e, 
                'create skill', 
                null,
                ['input' => $request->except(['password', 'token'])]
            );
        }
    }
    
    /**
     * Display the specified skill.
     */
    public function show(int $id): JsonResponse
    {
        try {
            $skill = Skill::findOrFail($id);
            return $this->successResponse($skill);
            
        } catch (ModelNotFoundException $e) {
            return $this->errorResponse('Skill not found', 404);
        } catch (Throwable $e) {
            return $this->handleException($e, 'fetch skill', $id);
        }
    }
    
    /**
     * Update the specified skill in storage.
     */
    public function update(UpdateSkillRequest $request, int $id): JsonResponse
    {
        try {
            $skill = DB::transaction(function () use ($request, $id) {
                $skill = Skill::findOrFail($id);
                $skill->update($request->validated());
                
                // Clear relevant caches after successful update
                Skill::clearAllCaches();
                
                return $skill;
            });
            
            return $this->successResponse(
                $skill,
                'Skill updated successfully'
            );
            
        } catch (ModelNotFoundException $e) {
            return $this->errorResponse('Skill not found', 404);
        } catch (Throwable $e) {
            return $this->handleException(
                $e, 
                'update skill', 
                $id,
                ['input' => $request->except(['password', 'token'])]
            );
        }
    }
    
    /**
     * Remove the specified skill from storage.
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            DB::transaction(function () use ($id) {
                $skill = Skill::withCount('techs')->findOrFail($id);
                
                if ($skill->techs_count > 0) {
                    throw new \RuntimeException('Cannot delete skill with associated techs');
                }
                
                $skill->delete();
                
                // Clear relevant caches after successful deletion
                Skill::clearAllCaches();
            });
            
            return $this->successResponse(
                null,
                'Skill deleted successfully'
            );
            
        } catch (ModelNotFoundException $e) {
            return $this->errorResponse('Skill not found', 404);
        } catch (\RuntimeException $e) {
            return $this->errorResponse($e->getMessage(), 422);
        } catch (Throwable $e) {
            return $this->handleException(
                $e,
                'delete skill',
                $id
            );
        }
    }
    
    /**
     * Get all skills with their associated techs.
     */
    public function skillsWithTechs(): JsonResponse
    {
        try {
            $skills = Cache::tags(Skill::getCacheTags())
                ->remember(
                    Skill::getCacheKeys()['with_techs'],
                    $this->getCacheDuration(),
                    function () {
                        return Skill::with(['techs' => function($query) {
                            $query->selectFields()->orderBy('name');
                        }])
                        ->orderBy('name')
                        ->get()
                        ->map(function ($skill) {
                            return [
                                'skill_id' => $skill->id,
                                'skill_name' => $skill->name,
                                'techs' => $skill->techs->map(function($tech) {
                                    return [
                                        'id' => $tech->id,
                                        'name' => $tech->name,
                                        'skill_id' => $tech->skill_id
                                    ];
                                })
                            ];
                        });
                    }
                );
            
            return $this->successResponse($skills);
            
        } catch (Throwable $e) {
            return $this->handleException($e, 'fetch skills with techs');
        }
    }
}
