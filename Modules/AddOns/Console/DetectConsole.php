<?php

namespace Modules\AddOns\Console;

use Illuminate\Console\Command;
use Modules\AddOns\Services\DetectAddonsService;
use Modules\AddOns\Exceptions\DetectAddonsProviderException;
use Illuminate\Support\Facades\Storage;

class DetectConsole extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'addon:detect';

    /**
     * The console command description.
     */
    protected $description = 'Detecting and installing automation add-ons.';

    /**
     * Create a new command instance.
     */
    public function __construct(
        private DetectAddonsService $detectAddonsService
    )
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     */
    public function handle() 
    {
        try
        {
            $this->detectAddonsService->process();
            Storage::disk('local')
                ->put('vite-addons-data.json', json_encode($this->detectAddonsService->prepareVitoComponents()));

            Storage::disk('local')
                ->put('addon-providers.php', $this->detectAddonsService->prepareProviders());
            
        } catch(DetectAddonsProviderException $err) {

            $this->error( $err->getMessage() ); 
        }
    }

}
