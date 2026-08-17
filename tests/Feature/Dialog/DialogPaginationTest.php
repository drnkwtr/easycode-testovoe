<?php

declare(strict_types=1);

namespace Tests\Feature\Dialog;

use App\Core\DTO\Request\IndexRequestDTO;
use App\DTO\Dialog\DialogDTO;
use App\Models\User;
use App\Repositories\ClientRepository;
use App\Repositories\DialogRepository;
use App\Repositories\Queries\DialogQuery;
use App\Types\DialogOutcomeType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Collection;
use Tests\TestCase;

class DialogPaginationTest extends TestCase
{
    use RefreshDatabase;

    private DialogRepository $repository;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seedUsers();

        $this->repository = app(DialogRepository::class);
        $this->admin = User::query()->where('email', 'admin@easycode.test')->firstOrFail();

        $this->actingAs($this->admin);
    }

    public function test_second_page_returns_remaining_dialogs(): void
    {
        $this->dialogs(5);

        $list = $this->repository->index($this->dialogQuery(page: 2, perPage: 2));

        $this->assertCount(2, $list->collection);
        $this->assertSame(2, $list->pagination->page);
        $this->assertSame(2, $list->pagination->perPage);
        $this->assertSame(5, $list->pagination->total);
        $this->assertSame(3, $list->pagination->pageCount());
    }

    public function test_per_page_minus_one_returns_everything(): void
    {
        $this->dialogs(5);

        $list = $this->repository->index(
            $this->dialogQuery(perPage: IndexRequestDTO::ALL_PER_PAGE),
        );

        $this->assertCount(5, $list->collection);
        $this->assertSame(1, $list->pagination->page);
        $this->assertSame(5, $list->pagination->total);
        $this->assertSame(1, $list->pagination->pageCount());
    }

    public function test_freshest_dialog_goes_first(): void
    {
        $dialogs = $this->dialogs(3);

        $list = $this->repository->index($this->dialogQuery());

        $this->assertSame($dialogs->last()->id, $list->collection->first()->id);
    }

    private function dialogQuery(int $page = 1, int $perPage = 10): DialogQuery
    {
        return new DialogQuery(new IndexRequestDTO(page: $page, perPage: $perPage));
    }

    /**
     * @return Collection<int, DialogDTO> от старого диалога к свежему
     */
    private function dialogs(int $count): Collection
    {
        $client = app(ClientRepository::class)->store([
            'name' => 'ООО «Ромашка»',
        ]);

        return collect(range($count, 1))->map(fn (int $hoursAgo) => $this->repository->store([
            'manager_id' => $this->admin->getKey(),
            'client_id' => $client->id,
            'outcome' => DialogOutcomeType::IN_PROGRESS,
            'started_at' => now()->subDay(),
            'last_message_at' => now()->subHours($hoursAgo),
            'messages_count' => 0,
        ]));
    }
}
