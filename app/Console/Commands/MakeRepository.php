<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Symfony\Component\Console\Attribute\AsCommand;

#[AsCommand(name: 'make:repository')]
class MakeRepository extends Command
{
    protected $signature = 'make:repository {name}';
    protected $description = 'Create Repository and Interface';

    public function handle()
    {
        $name = str_replace('Repository', '', $this->argument('name'));

        $repositoryName = "{$name}Repository";
        $interfaceName = "{$name}RepositoryInterface";

        $repositoryPath = app_path("Repositories/{$repositoryName}.php");
        $interfacePath = app_path("Interfaces/{$interfaceName}.php");

        File::ensureDirectoryExists(app_path('Repositories'));
        File::ensureDirectoryExists(app_path('Interfaces'));

        if (!File::exists($interfacePath)) {
            File::put($interfacePath, $this->interfaceStub($interfaceName));
            $this->info("✔ Interface created.");
        }

        if (!File::exists($repositoryPath)) {
            File::put($repositoryPath, $this->repositoryStub($repositoryName, $interfaceName));
            $this->info("✔ Repository created.");
        }

        $this->newLine();
        $this->info("Repository {$name} successfully created.");
    }

    protected function interfaceStub($interface)
    {
        return <<<PHP
<?php

namespace App\Interfaces;

interface {$interface}
{
    public function getAll();

    public function getById(\$id);

    public function create(array \$data);

    public function update(\$id, array \$data);

    public function delete(\$id);
}

PHP;
    }

    protected function repositoryStub($repository, $interface)
    {
        return <<<PHP
<?php

namespace App\Repositories;

use App\Interfaces\\{$interface};

class {$repository} implements {$interface}
{
    public function getAll()
    {
        //
    }

    public function getById(\$id)
    {
        //
    }

    public function create(array \$data)
    {
        //
    }

    public function update(\$id, array \$data)
    {
        //
    }

    public function delete(\$id)
    {
        //
    }
}

PHP;
    }
}
