<?php

use App\Mcp\Servers\CdeServer;
use App\Mcp\Servers\WeatherServer;
use Laravel\Mcp\Facades\Mcp;

Mcp::local('weather', WeatherServer::class);

Mcp::local('cde', CdeServer::class);