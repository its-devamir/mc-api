<?php

namespace App\Mcp\Servers;

use App\Mcp\Tools\GetCourseTool;
use App\Mcp\Tools\ListBookletsTool;
use App\Mcp\Tools\ListCoursesTool;
use Laravel\Mcp\Server;
use Laravel\Mcp\Server\Attributes\Instructions;
use Laravel\Mcp\Server\Attributes\Name;

#[Name('milad_chem_catalog')]
#[Instructions('Read-only catalog tools for milad_chem chemistry courses and booklets.')]
class CatalogServer extends Server
{
    protected string $name = 'milad_chem Catalog';

    protected string $version = '1.0.0';

    protected array $tools = [
        ListCoursesTool::class,
        GetCourseTool::class,
        ListBookletsTool::class,
    ];
}
