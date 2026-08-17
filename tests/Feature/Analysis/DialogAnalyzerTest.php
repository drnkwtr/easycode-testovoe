<?php

declare(strict_types=1);

namespace Tests\Feature\Analysis;

use App\Actions\Dialog\AnalyzeDialogAction;
use App\DTO\Dialog\DialogEventDTO;
use App\Models\AnalysisRule;
use App\Models\Dialog;
use App\Models\DialogEvent;
use App\Services\Analysis\RuleRegistry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Collection;
use Tests\TestCase;

class DialogAnalyzerTest extends TestCase
{
    use RefreshDatabase;

    private AnalyzeDialogAction $analyze;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();

        $this->analyze = app(AnalyzeDialogAction::class);
    }

    public function test_seeder_leaves_every_dialog_analyzed(): void
    {
        $this->assertGreaterThan(0, DialogEvent::query()->count());
        $this->assertSame(0, Dialog::query()->whereNull('analyzed_at')->count());
    }

    public function test_ghosting_case_from_the_specification(): void
    {
        $events = $this->eventsOf($this->ghostingDialog());

        $this->assertCount(1, $events);
        $this->assertSame('client_ghosting', $events->first()->getAttribute('rule_code'));
        $this->assertStringContainsString('№14', $events->first()->getAttribute('title'));
    }

    public function test_evidence_messages_belong_to_the_same_dialog(): void
    {
        $dialog = $this->ghostingDialog();
        $event = $this->eventsOf($dialog)->first();

        $this->assertNotEmpty($event->messages);
        $this->assertSame(
            [$dialog->getKey()],
            $event->messages->pluck('dialog_id')->unique()->all(),
        );
    }

    public function test_reanalysis_is_idempotent(): void
    {
        $dialog = $this->ghostingDialog();
        $before = $this->eventsOf($dialog)->pluck('title')->all();

        $this->analyze->do($dialog->getKey());
        $this->analyze->do($dialog->getKey());

        $this->assertSame($before, $this->eventsOf($dialog)->pluck('title')->all());
        $this->assertSame(
            $this->eventsOf($dialog)->count(),
            DialogEvent::query()->where('dialog_id', $dialog->getKey())->count(),
        );
    }

    public function test_disabled_rule_stops_producing_events(): void
    {
        $dialog = $this->ghostingDialog();

        AnalysisRule::query()->where('code', 'client_ghosting')->update(['is_enabled' => false]);
        $this->analyze->do($dialog->getKey());

        $this->assertCount(0, $this->eventsOf($dialog));
    }

    public function test_unknown_handler_is_skipped_without_breaking_analysis(): void
    {
        AnalysisRule::query()->where('code', 'client_ghosting')->update(['handler' => 'ghost_handler']);

        $events = $this->analyze->do($this->slowResponseDialog()->getKey());

        $this->assertTrue($events->contains(
            fn (DialogEventDTO $event) => $event->ruleCode === 'slow_response'
        ));
    }

    public function test_broken_rule_does_not_stop_the_others(): void
    {
        config(['analysis.handlers' => [
            ...config('analysis.handlers'),
            'boom' => ThrowingRule::class,
        ]]);
        $this->app->forgetInstance(RuleRegistry::class);

        AnalysisRule::query()->where('code', 'client_ghosting')->update(['handler' => 'boom']);

        $events = app(AnalyzeDialogAction::class)->do($this->slowResponseDialog()->getKey());

        $this->assertTrue($events->contains(
            fn (DialogEventDTO $event) => $event->ruleCode === 'slow_response'
        ));
    }

    private function ghostingDialog(): Dialog
    {
        return Dialog::query()->where('messages_count', 14)->firstOrFail();
    }

    private function slowResponseDialog(): Dialog
    {
        return Dialog::query()
            ->whereIn('id', DialogEvent::query()->where('rule_code', 'slow_response')->select('dialog_id'))
            ->firstOrFail();
    }

    private function eventsOf(Dialog $dialog): Collection
    {
        return DialogEvent::query()
            ->with('messages')
            ->where('dialog_id', $dialog->getKey())
            ->orderBy('id')
            ->get();
    }
}
