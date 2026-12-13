<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\Foundation\Application;
use Illuminate\Database\DatabaseManager;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(
        private DatabaseManager $database,
        private Application $application,
    ) {}

    public function __invoke(): View
    {
        $connection = $this->database->connection();
        $connection->selectOne('SELECT 1');
        $databaseName = $connection->getDatabaseName();

        if ($connection->getDriverName() === 'sqlite') {
            $databaseName = 'SQLite ('.basename($databaseName).')';
        }

        return view('welcome', [
            'laravelVersion' => $this->application->version(),
            'databaseName' => $databaseName,
            'studentIdentity' => [
                'npm' => '24312112',
                'class' => 'IF 24 Cx',
                'university' => 'Universitas Teknokrat Indonesia',
                'birthDate' => '11 Agustus 2006',
            ],
        ]);
    }
}
