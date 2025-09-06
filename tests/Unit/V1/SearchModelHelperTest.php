<?php

namespace Tests\Unit\V1;

use App\Http\Helpers\SearchModelHelper;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use Mockery;
use Tests\TestCase;

class SearchModelHelperTest extends TestCase
{
    public function test_search_with_no_query_and_filters()
    {
        $mockModel = Mockery::mock(Model::class);
        $mockQuery = Mockery::mock(Builder::class);

        $mockModel->shouldReceive('query')->once()->andReturn($mockQuery);

        $mockQuery->shouldReceive('getModel')->once()->andReturn($mockModel);

        $parameters = [
            'per_page' => 10,
            'current_page' => 1,
            'sort_by' => 'name',
            'sort_order' => 'asc',
            'query' => '',
            'filters' => ['status' => 'active'],
        ];

        $mockQuery->shouldReceive('where')
            ->once()
            ->with('status', 'active')
            ->andReturnSelf();

        $mockQuery->shouldReceive('orderBy')
            ->once()
            ->with('name', 'asc')
            ->andReturnSelf();

        $mockQuery->shouldReceive('paginate')
            ->once()
            ->with(10, ['*'], 'page', 1)
            ->andReturn(new \Illuminate\Pagination\LengthAwarePaginator([], 0, 10, 1));

        // Verify the return type is LengthAwarePaginator
        $result = SearchModelHelper::getResults($mockModel::query(), $parameters);
        $this->assertInstanceOf(\Illuminate\Pagination\LengthAwarePaginator::class, $result);

        // Verify the pagination result contains expected structure
        $this->assertEquals(10, $result->perPage());
        $this->assertEquals(1, $result->currentPage());
        $this->assertEquals(0, $result->total());
    }
}
