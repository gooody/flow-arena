<?php

namespace Modules\Automations\Console;

use Illuminate\Console\Command;

class RunConsole extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'automation:run';

    /**
     * The console command description.
     */
    protected $description = 'Run automation.';

    /**
     * Create a new command instance.
     */
    public function __construct(
        ///private DetectAddonsService $detectAddonsService
    )
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     */
    public function handle() 
    {
        // handle
    }

}
