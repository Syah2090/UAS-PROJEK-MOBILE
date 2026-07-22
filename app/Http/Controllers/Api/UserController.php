<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreUserRequest;
use App\Http\Requests\Api\UpdateUserRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Traits\ApiFilterable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class UserController extends Controller
{
    use ApiFilterable;

    public function index(Request $request): AnonymousResourceCollection
    {
        $query = User::query();

        $this->applySearch($query, $request, ['name', 'email']);
        $this->applyFilters($query, $request, [
            'role' => 'exact',
        ]);
        $this->applySort($query, $request, ['name', 'email', 'role', 'created_at'], 'created_at', 'desc');

        return UserResource::collection($this->applyPagination($query, $request, 15));
    }

    public function store(StoreUserRequest $request): UserResource
    {
        $user = User::create($request->validated());
        return new UserResource($user);
    }

    public function show(User $user): UserResource
    {
        $user->load(['dosen', 'mahasiswa']);
        return new UserResource($user);
    }

    public function update(UpdateUserRequest $request, User $user): UserResource
    {
        $user->update($request->validated());
        return new UserResource($user->fresh());
    }

    public function destroy(User $user): JsonResponse
    {
        $user->delete();
        return response()->json(['message' => 'Deleted successfully']);
    }
}
