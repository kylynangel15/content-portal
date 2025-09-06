<?php

namespace Tests\Unit\V1\Favorites;

use App\Features\Collections\Models\Collection;
use App\Features\DocTypes\Models\DocType;
use App\Features\Favorites\Models\Favorite;
use App\Features\Favorites\Services\FavoriteService;
use App\Features\Publications\Models\Publication;
use App\Features\Users\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class FavoriteServiceTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private DocType $docType;

    public function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $this->docType = DocType::factory()->create();
    }

    private function service()
    {
        return new FavoriteService();
    }

    public function test_get_type_favorites()
    {
        $this->actingAs($this->user);

        $collection = Collection::factory()->create();

        Favorite::factory()->create([
            'favoritable_id' => $collection->id,
            'favoritable_type' => Collection::class,
            'user_id' => $this->user->id,
        ]);

        $response = app()->call([$this->service(), 'index'], [
            'parameters' => ['type' => 'collection'],
            'getAllFavorites' => false,
        ]);

        $this->assertCount(1, $response);
        $this->assertEquals($collection->id, $response[0]->id);
    }

    public function test_all_favorites()
    {
        $this->actingAs($this->user);

        $collection = Collection::factory()->create();
        $publication = Publication::factory()->create();

        Favorite::factory()->create([
            'favoritable_id' => $collection->id,
            'favoritable_type' => Collection::class,
            'user_id' => $this->user->id,
        ]);

        Favorite::factory()->create([
            'favoritable_id' => $publication->id,
            'favoritable_type' => Publication::class,
            'user_id' => $this->user->id,
        ]);

        $response = app()->call([$this->service(), 'index'], [
            'parameters' => [],
            'getAllFavorites' => true,
        ]);

        $this->assertCount(2, $response);
    }

    public function test_it_can_create_a_favorite_when_no_existing_favorite()
    {
        Auth::shouldReceive('user')->andReturn($this->user);
        Auth::shouldReceive('check')->andReturn(true);
        Auth::shouldReceive('id')->andReturn($this->user->id);

        $publication = Publication::factory()->create();

        $result = app()->call([$this->service(), 'toggle'], [
            'payload' => [
                'type' => 'publication',
                'id' => $publication->id,
            ],
        ]);

        $this->assertInstanceOf(Favorite::class, $result);
        $this->assertEquals($this->user->id, $result->user_id);
        $this->assertEquals(Publication::class, $result->favoritable_type);
        $this->assertEquals($publication->id, $result->favoritable_id);
    }

    public function test_it_can_remove_an_existing_favorite_using_app_call()
    {
        Auth::shouldReceive('user')->andReturn($this->user);
        Auth::shouldReceive('check')->andReturn(true);
        Auth::shouldReceive('id')->andReturn($this->user->id);

        $publication = Publication::factory()->create();

        $favorite = Favorite::factory()->create([
            'user_id' => $this->user->id,
            'favoritable_type' => Publication::class,
            'favoritable_id' => $publication->id,
        ]);

        $result = app()->call([$this->service(), 'toggle'], [
            'payload' => [
                'type' => 'publication',
                'id' => $publication->id,
            ],
        ]);

        $this->assertNull($result);
        $this->assertDatabaseMissing('favorites', ['id' => $favorite->id]);
    }

    public function test_it_throws_an_exception_for_invalid_model_using_app_call()
    {
        Auth::shouldReceive('user')->andReturn($this->user);
        Auth::shouldReceive('check')->andReturn(true);
        Auth::shouldReceive('id')->andReturn($this->user->id);

        $this->expectException(ModelNotFoundException::class);

        app()->call([$this->service(), 'toggle'], [
            'payload' => [
                'type' => 'publication',
                'id' => 9999,
            ],
        ]);
    }
}
