<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class RandomUserJob extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'randomuser:job';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Make HTTP request to randomuser.me/api every six hours';

    public function __construct()
    {
        parent::__construct();
    }
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $url = 'https://randomuser.me/api';
        $response = Http::get($url);

        if ($response->successful()) {
            $data = $response->json();
            $results = $data['results'];

            if ($results) {
                $this->info('Results: '.json_encode($results));
            } else {
                $this->error('Results object not found in the response.');
            }
        } else {
            $this->error('Failed to make the request. Status code: '.$response->status());
        }
    }
}
