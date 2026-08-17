<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Actions\Dialog\AnalyzeDialogAction;
use App\Repositories\DialogRepository;
use Illuminate\Console\Command;

class AnalyzeDialogsCommand extends Command
{
    protected $signature = 'analysis:run {dialog? : ID диалога, по умолчанию — все}';

    protected $description = 'Прогнать анализ по диалогам и пересобрать события';

    public function handle(DialogRepository $dialogs, AnalyzeDialogAction $analyze): int
    {
        $ids = $this->argument('dialog') !== null
            ? [(int) $this->argument('dialog')]
            : $dialogs->ids()->all();

        $events = 0;

        foreach ($ids as $id) {
            $events += $analyze->do($id)->count();
        }

        $this->info(sprintf('Диалогов: %d, событий: %d.', count($ids), $events));

        return self::SUCCESS;
    }
}
