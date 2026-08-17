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
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DialogScopeTest extends TestCase
{
    use RefreshDatabase;

    private DialogRepository $repository;

    private User $admin;

    private User $manager;

    private User $otherManager;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seedUsers();

        $this->repository = app(DialogRepository::class);
        $this->admin = $this->user('admin@easycode.test');
        $this->manager = $this->user('ivanov@easycode.test');
        $this->otherManager = $this->user('petrova@easycode.test');
    }

    public function test_manager_sees_only_own_dialogs(): void
    {
        $own = $this->dialog($this->manager);
        $this->dialog($this->otherManager);

        $this->actingAs($this->manager);
        $dialogs = $this->repository->index($this->dialogQuery());

        $this->assertCount(1, $dialogs->collection);
        $this->assertSame(1, $dialogs->pagination->total);
        $this->assertSame($own->id, $dialogs->collection->first()->id);
    }

    public function test_admin_sees_all_dialogs(): void
    {
        $this->dialog($this->manager);
        $this->dialog($this->otherManager);

        $this->actingAs($this->admin);

        $this->assertCount(2, $this->repository->index($this->dialogQuery())->collection);
    }

    public function test_console_context_sees_all_dialogs(): void
    {
        $this->dialog($this->manager);
        $this->dialog($this->otherManager);

        $this->assertCount(2, $this->repository->index($this->dialogQuery())->collection);
    }

    public function test_foreign_dialog_is_not_found_for_manager(): void
    {
        $foreign = $this->dialog($this->otherManager);

        $this->actingAs($this->manager);

        $this->expectException(ModelNotFoundException::class);

        $this->repository->show($foreign->id);
    }

    public function test_admin_opens_foreign_dialog(): void
    {
        $foreign = $this->dialog($this->otherManager);

        $this->actingAs($this->admin);
        $dialog = $this->repository->show($foreign->id, $this->dialogQuery(['manager', 'client', 'messages']));

        $this->assertSame($foreign->id, $dialog->id);
        $this->assertSame($this->otherManager->getKey(), $dialog->manager->id);
        $this->assertNotNull($dialog->client);
        $this->assertNotNull($dialog->messages);
    }

    public function test_manager_cannot_update_foreign_dialog(): void
    {
        $foreign = $this->dialog($this->otherManager);

        $this->actingAs($this->manager);

        $this->expectException(ModelNotFoundException::class);

        $this->repository->update($foreign->id, ['outcome' => DialogOutcomeType::NOT_PURCHASED]);
    }

    public function test_query_loads_only_requested_relations(): void
    {
        $own = $this->dialog($this->manager);

        $this->actingAs($this->manager);
        $dialog = $this->repository->show($own->id, $this->dialogQuery(['client']));

        $this->assertNotNull($dialog->client);
        $this->assertNull($dialog->manager);
        $this->assertNull($dialog->messages);
    }

    public function test_unknown_relation_is_ignored(): void
    {
        $own = $this->dialog($this->manager);

        $this->actingAs($this->manager);
        $dialog = $this->repository->show($own->id, $this->dialogQuery(['secrets']));

        $this->assertSame($own->id, $dialog->id);
        $this->assertNull($dialog->messages);
    }

    private function dialogQuery(array $relations = []): DialogQuery
    {
        return new DialogQuery(new IndexRequestDTO(relations: $relations));
    }

    private function user(string $email): User
    {
        return User::query()->where('email', $email)->firstOrFail();
    }

    private function dialog(User $manager): DialogDTO
    {
        $client = app(ClientRepository::class)->store([
            'name' => 'ООО «Ромашка»',
        ]);

        return $this->repository->store([
            'manager_id' => $manager->getKey(),
            'client_id' => $client->id,
            'outcome' => DialogOutcomeType::IN_PROGRESS,
            'started_at' => now()->subDay(),
            'last_message_at' => now()->subHour(),
            'messages_count' => 0,
        ]);
    }
}
