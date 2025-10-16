<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;

class MakeServiceCommand extends Command
{
    protected $signature   = 'make:service {name}';
    protected $description = 'Create a new service class';

    public function handle()
    {
        $name = $this->argument('name');
        $path = app_path('Services/' . $name . '.php');

        $this->makeDirectory($path);

        $stub = file_get_contents(__DIR__ . '/stubs/service.stub');
        $stub = str_replace('DummyService', $name, $stub);

        file_put_contents($path, $stub);

        $this->info("Service {$name} created successfully.");
    }

    protected function makeDirectory($path)
    {
        if (! is_dir(dirname($path))) {
            mkdir(dirname($path), 0755, true);
        }
    }
}
