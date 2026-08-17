<?php

declare(strict_types=1);

namespace Tests\Feature\Dialog;

use App\DTO\Dialog\DialogDTO;
use App\Models\User;
use App\Repositories\ClientRepository;
use App\Repositories\DialogRepository;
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

        $this->seed();

        $this->repository = app(DialogRepository::class);
        $this->admin = $this->user('admin@easycode.test');
        $this->manager = $this->user('ivanov@easycode.test');
        $this->otherManager = $this->user('petrova@easycode.test');
    }

    public function test_manager_sees_only_own_dialogs(): void
    {
        $own = $this->dialog($this->manager);
        $this->dialog($this->otherManager);

        $dialogs = $this->repository->indexFor($this->manager);

        $this->assertCount(1, $dialogs);
        $this->assertSame($own->id, $dialogs->first()->id);
    }

    public function test_admin_sees_all_dialogs(): void
    {
        $this->dialog($this->manager);
        $this->dialog($this->otherManager);

        $this->assertCount(2, $this->repository->indexFor($this->admin));
    }

    public function test_foreign_dialog_is_not_found_for_manager(): void
    {
        $foreign = $this->dialog($this->otherManager);

        $this->expectException(ModelNotFoundException::class);

        $this->repository->showFor($this->manager, $foreign->id);
    }

    public function test_admin_opens_foreign_dialog(): void
    {
        $foreign = $this->dialog($this->otherManager);

        $dialog = $this->repository->showFor($this->admin, $foreign->id);

        $this->assertSame($foreign->id, $dialog->id);
        $this->assertSame($this->otherManager->getKey(), $dialog->manager->id);
        $this->assertNotNull($dialog->client);
        $this->assertNotNull($dialog->messages);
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
