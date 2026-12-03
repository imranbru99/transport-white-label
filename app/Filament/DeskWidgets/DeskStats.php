<?php

namespace App\Filament\DeskWidgets;

use App\Models\TransportWhiteLabelRecord;
use App\Models\TransportWhiteLabelParty;
use App\Models\TransportWhiteLabelCash;
use App\Models\TransportWhiteLabelCrew;
use App\Models\TransportWhiteLabelSupply;
use App\Models\TransportWhiteLabelDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Transport White Label', (string) TransportWhiteLabelRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'MAD') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Transport White Label', (string) TransportWhiteLabelParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'MAD') . ' · live party rows')->color('primary'),            Stat::make('Money · Marrowline', (string) TransportWhiteLabelCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'MAD') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Casablanca', (string) TransportWhiteLabelCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'MAD') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Transport White Label', (string) TransportWhiteLabelSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'MAD') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Marrowline', (string) TransportWhiteLabelDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'MAD') . ' · live diary rows')->color('primary'),
        ];
    }
}
