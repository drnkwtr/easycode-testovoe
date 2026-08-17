<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Actions\Dialog\AnalyzeDialogAction;
use App\Repositories\DialogRepository;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Throwable;

class ScanDialogsJob implements ShouldBeUnique, ShouldQueue
{
    use Queueable;

    public int $uniqueFor = 300;

    public function handle(DialogRepository $dialogs, AnalyzeDialogAction $analyze): void
    {
        $events = 0;
        $ids = $dialogs->ids();

        foreach ($ids as $id) {
            try {
                $events += $analyze->do($id)->count();
            } catch (Throwable $exception) {
                Log::error('Скан диалога упал', [
                    'dialog_id' => $id,
                    'exception' => $exception,
                ]);
            }
        }

        Log::info('Скан диалогов завершён', [
            'dialogs' => $ids->count(),
            'events' => $events,
        ]);
    }
}
