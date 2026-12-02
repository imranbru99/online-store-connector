<?php

namespace App\Filament\DeskWidgets;

use App\Models\OnlineStoreConnectorRecord;
use App\Models\OnlineStoreConnectorParty;
use App\Models\OnlineStoreConnectorCash;
use App\Models\OnlineStoreConnectorCrew;
use App\Models\OnlineStoreConnectorSupply;
use App\Models\OnlineStoreConnectorDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Online Store Connector', (string) OnlineStoreConnectorRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Online Store Connector', (string) OnlineStoreConnectorParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live party rows')->color('primary'),            Stat::make('Money · Nimbuslane', (string) OnlineStoreConnectorCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Penang', (string) OnlineStoreConnectorCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Online Store Connector', (string) OnlineStoreConnectorSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Nimbuslane', (string) OnlineStoreConnectorDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live diary rows')->color('primary'),
        ];
    }
}
