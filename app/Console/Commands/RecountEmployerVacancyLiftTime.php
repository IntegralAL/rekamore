<?php

namespace App\Console\Commands;

use App\Jobs\RecountEmployerVacancyLiftTimeJob;
use Illuminate\Console\Command;

class RecountEmployerVacancyLiftTime extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'vacancy:recount_lift_time';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        dispatch(new RecountEmployerVacancyLiftTimeJob());
        return Command::SUCCESS;
    }
}
