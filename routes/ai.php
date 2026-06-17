<?php

use App\Mcp\Servers\CatalogServer;
use Laravel\Mcp\Facades\Mcp;

Mcp::web('/mcp/catalog', CatalogServer::class)->middleware('auth:sanctum');
