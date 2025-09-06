<?php

namespace Tests\Unit\V1\Collections;

use App\Constants\SyncActions;
use App\Features\Collections\Models\Collection;
use App\Features\Collections\Services\CollectionCoverService;
use App\Features\DocTypes\Models\DocType;
use App\Features\Publications\Models\Publication;
use App\Features\Users\Models\User;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class CollectionCoverServiceTest extends TestCase
{
    use RefreshDatabase;

    protected User $intelsatAdmin;

    protected DocType $docTypes;

    protected Collection $collection;

    protected EloquentCollection $publications;

    protected function setUp(): void
    {
        parent::setUp();

        $this->intelsatAdmin = $this->actingAsIntelsatAdmin();

        $this->docTypes = DocType::factory()->create();
        $this->collection = Collection::factory()->create();
        $this->publications = Publication::factory()->count(3)->create();
    }

    private function service()
    {
        return new CollectionCoverService();
    }

    public function test_sync_with_valid_action_sync()
    {
        $result = app()->call([$this->service(), 'sync'], [
            'collection' => $this->collection,
            'payload' => [
                'publication_ids' => $this->publications->pluck('id')->toArray(),
            ],
            'action' => 'sync',
        ]);

        $this->assertInstanceOf(Collection::class, $result);
        $this->assertEquals($this->collection->id, $result->id);
        $this->assertCount(3, $result->covers);
    }

    public function test_sync_with_invalid_action()
    {
        $invalidAction = 'invalid_action';
        $validActions = SyncActions::VALID_ACTIONS;

        $message = __('exceptions.invalid-sync-action', [
            'action' => $invalidAction, 
            'actions' => implode(', ', $validActions)
        ]);

        $this->expectException(HttpException::class);
        $this->expectExceptionMessage($message);

        app()->call([$this->service(), 'sync'], [
            'collection' => $this->collection,
            'payload' => [
                'publication_ids' => $this->publications->pluck('id')->toArray(),
            ],
            'action' => $invalidAction,
        ]);
    }

    public function test_sync_with_single_publication_instance()
    {
        $publication = Publication::factory()->create();

        $result = app()->call([$this->service(), 'sync'], [
            'collection' => $this->collection,
            'payload' => [
                'publication_ids' => [$publication->id],
            ],
            'action' => 'attach',
        ]);

        $this->assertCount(1, $result->covers);
        $this->assertTrue($result->covers->contains($publication));
    }

    public function test_cover_cannot_exceed_maximum_limit()
    {
        $publications = Publication::factory()->count(7)->create();

        $this->expectException(HttpException::class);
        $this->expectExceptionMessage(__('exceptions.collection-covers.limit-reached'));

        app()->call([$this->service(), 'sync'], [
            'collection' => $this->collection,
            'payload' => [
                'publication_ids' => $publications->toArray(),
            ],
            'action' => 'attach',
        ]);
    }
}
