<?php

namespace App\Filament\DeskWidgets;

use App\Models\MachineMaintenanceLogRecord;
use App\Models\MachineMaintenanceLogParty;
use App\Models\MachineMaintenanceLogCash;
use App\Models\MachineMaintenanceLogCrew;
use App\Models\MachineMaintenanceLogSupply;
use App\Models\MachineMaintenanceLogDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Machine Maintenance Log', (string) MachineMaintenanceLogRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Machine Maintenance Log', (string) MachineMaintenanceLogParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Brighthouse', (string) MachineMaintenanceLogCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Lisbon', (string) MachineMaintenanceLogCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Machine Maintenance Log', (string) MachineMaintenanceLogSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Brighthouse', (string) MachineMaintenanceLogDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}
