<?php

namespace App\Filament\DeskWidgets;

use App\Models\EventManagementCompanyRecord;
use App\Models\EventManagementCompanyParty;
use App\Models\EventManagementCompanyCash;
use App\Models\EventManagementCompanyCrew;
use App\Models\EventManagementCompanySupply;
use App\Models\EventManagementCompanyDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Event Management Company', (string) EventManagementCompanyRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Event Management Company', (string) EventManagementCompanyParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Ridgedock', (string) EventManagementCompanyCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Paris', (string) EventManagementCompanyCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Event Management Company', (string) EventManagementCompanySupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Ridgedock', (string) EventManagementCompanyDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}
