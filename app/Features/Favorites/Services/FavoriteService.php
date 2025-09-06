<?php

namespace App\Features\Favorites\Services;

use App\Features\Favorites\Models\Favorite;
use App\Features\Favorites\Services\Interfaces\FavoriteServiceInterface;
use App\Features\Publications\Helpers\FilterPublicationsHelper;
use App\Helpers\DateRangeFilterHelper;
use App\Http\Helpers\SearchModelHelper;
use App\Logger\SpatieLogger;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Response;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Symfony\Component\HttpKernel\Exception\HttpException;

class FavoriteService implements FavoriteServiceInterface
{
    public function index(array $parameters, bool $getAllFavorites = false)
    {
        if (array_key_exists('type', $parameters)) {
            return $this->getTypeFavorites($parameters['type'], $parameters);
        }

        return $this->getAllFavorites($parameters);
    }

    private function getTypeFavorites(string $type, array $parameters): LengthAwarePaginator
    {
        $userId = Auth::id();
        $model = $this->resolveModel($type);

        return $this->getFavoritesQuery($model, $userId, $parameters, true);
    }

    private function getAllFavorites(array $parameters): LengthAwarePaginator
    {
        $userId = Auth::id();

        $query = Favorite::where('user_id', $userId);
        $favorites = SearchModelHelper::getResults($query, $parameters);

        $favorites->load('favoritable');

        return $favorites;
    }

    public function toggle(array $payload): ?Favorite
    {
        /** do not allow favoriting collections */
        if ($payload['type'] === 'collection') {
            throw new HttpException(Response::HTTP_FORBIDDEN, __('exceptions.publications.only-documents-are-favoritable'));
        }

        $model = $this->resolveModel($payload['type']);
        $favoritable = $model::findOrFail($payload['id']);

        $user = Auth::user();
        $favorite = $this->findExistingFavorite($user->id, $model, $payload['id']);

        $action = $favorite ? 'removed' : 'added';
        SpatieLogger::log(
            $favoritable,
            "favorites.{$action}",
            $favorite 
                ? 'removed a publication from favorites'
                : 'added a publication as favorite'
        );

        if ($favorite) {
            $favorite->delete();
            return null;
        }

        return $this->createFavorite($favoritable, $user->id);
    }

    private function resolveModel(string $type): string
    {
        $type = ucfirst($type);
        $typePlural = Str::plural($type);

        return "App\Features\\{$typePlural}\Models\\{$type}";
    }

    private function findExistingFavorite(string $userId, string $model, string $id): ?Favorite
    {
        return Favorite::where('user_id', $userId)
            ->where('favoritable_type', $model)
            ->where('favoritable_id', $id)
            ->first();
    }

    private function getFavoritesQuery(string $model, string $userId, array $parameters, bool $paginate = false): Builder|LengthAwarePaginator
    {
        $query = $model::whereRelation('favorites', 'user_id', $userId);

        if ($model === 'App\Features\Publications\Models\Publication') {
            [$query, $parameters] = FilterPublicationsHelper::filter($query, $parameters);
        }

        if ($model === 'App\Features\Collections\Models\Collection') {
            $query = DateRangeFilterHelper::filter($query, $parameters, 'updated_at');
        }

        $query = SearchModelHelper::getResults($query, $parameters, $paginate);

        return $query;
    }

    private function createFavorite($favoritable, string $userId): Favorite
    {
        return $favoritable->favorites()->create(['user_id' => $userId]);
    }
}