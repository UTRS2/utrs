<?php

namespace Tests\Feature;

use App\Http\Controllers\StatsController;
use App\Models\Appeal;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Mockery;
use Tests\TestCase;

class StatsChartTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_controller_supplies_chart_data()
    {
        config([
            'database.default' => 'stats_test',
            'database.connections.stats_test' => [
                'driver' => 'sqlite',
                'database' => ':memory:',
                'prefix' => '',
            ],
        ]);
        Schema::create('appeals', function (Blueprint $table) {
            $table->id();
            $table->dateTime('submitted');
            $table->integer('wiki_id');
            $table->string('status');
        });
        DB::table('appeals')->insert([
            ['submitted' => now()->subDay(), 'wiki_id' => 1, 'status' => Appeal::STATUS_ACCEPT],
            ['submitted' => now()->subDay(), 'wiki_id' => 1, 'status' => Appeal::STATUS_OPEN],
        ]);

        $user = Mockery::mock(User::class)->makePartial();
        $user->shouldReceive('can')->once()->with('viewAny', Appeal::class)->andReturnTrue();
        $this->be($user);

        $view = (new StatsController())->display_appeals_chart(Request::create('/', 'GET', [
            'name' => 'appstate',
            'wiki' => 'enwiki',
            'length' => '7d',
        ]));

        $this->assertSame('BarChart', $view->getData()['chartData']['type']);
        $this->assertSame([
            ['Total appeals in time period', 2],
            ['Accepted', 1],
            ['Declined', 0],
            ['Expired', 0],
            ['Still under review', 1],
        ], $view->getData()['chartData']['rows']);
    }

    public function test_chart_data_is_rendered_safely()
    {
        $view = $this->view('stats.appeals', [
            'chart' => 'apppd',
            'wiki' => 'enwiki',
            'chartlinks' => [],
            'timelinks' => [],
            'wikilinks' => [],
            'chartData' => [
                'type' => 'ColumnChart',
                'columns' => [['date', 'Date'], ['number', 'Appeals']],
                'rows' => [['2026-01-02', 3]],
                'options' => [
                    'title' => '</script><script>alert(1)</script>',
                    'width' => 1000,
                    'height' => 500,
                    'colors' => ['#0000FF'],
                ],
            ],
        ]);

        $view->assertSee('stats-chart');
        $view->assertSee('2026-01-02');
        $view->assertSee('View chart data');
        $view->assertDontSee('</script><script>alert(1)</script>', false);
        $view->assertDontSee('google.com');
        $view->assertDontSee('gstatic.com');
    }

    public function test_all_wikis_block_reason_page_does_not_load_a_chart()
    {
        $view = $this->view('stats.appeals', [
            'chart' => 'blkreason',
            'wiki' => 'all',
            'chartlinks' => [],
            'timelinks' => [],
            'wikilinks' => [],
            'chartData' => null,
        ]);

        $view->assertSee('this chart is not available');
        $view->assertDontSee('stats-chart');
    }

    public function test_bar_chart_data_is_rendered()
    {
        $view = $this->view('stats.appeals', [
            'chart' => 'blkadm',
            'wiki' => 'enwiki',
            'chartlinks' => [],
            'timelinks' => [],
            'wikilinks' => [],
            'chartData' => [
                'type' => 'BarChart',
                'columns' => [['string', 'Administrator'], ['number', 'Appeals']],
                'rows' => [['Example', 30]],
                'options' => [
                    'title' => 'Blocking administrators',
                    'width' => 1000,
                    'height' => 500,
                    'colors' => ['#0000FF'],
                ],
            ],
        ]);

        $view->assertSee('Example');
        $view->assertSee('Blocking administrators');
        $view->assertSee('View chart data');
    }

    public function test_empty_chart_shows_no_data()
    {
        $view = $this->view('stats.appeals', [
            'chart' => 'blkadm',
            'wiki' => 'enwiki',
            'chartlinks' => [],
            'timelinks' => [],
            'wikilinks' => [],
            'chartData' => [
                'type' => 'BarChart',
                'columns' => [['string', 'Administrator'], ['number', 'Appeals']],
                'rows' => [],
                'options' => [
                    'title' => 'Blocking administrators',
                    'width' => 1000,
                    'height' => 500,
                    'colors' => ['#0000FF'],
                ],
            ],
        ]);

        $view->assertSee('No data available');
        $view->assertDontSee('stats-chart');
    }
}
