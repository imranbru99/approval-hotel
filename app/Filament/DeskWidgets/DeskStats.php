<?php

namespace App\Filament\DeskWidgets;

use App\Models\ApprovalHotelRecord;
use App\Models\ApprovalHotelParty;
use App\Models\ApprovalHotelCash;
use App\Models\ApprovalHotelCrew;
use App\Models\ApprovalHotelSupply;
use App\Models\ApprovalHotelDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Approval Hotel', (string) ApprovalHotelRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'QAR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Approval Hotel', (string) ApprovalHotelParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'QAR') . ' · live party rows')->color('primary'),            Stat::make('Money · Crownmill', (string) ApprovalHotelCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'QAR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Doha', (string) ApprovalHotelCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'QAR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Approval Hotel', (string) ApprovalHotelSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'QAR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Crownmill', (string) ApprovalHotelDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'QAR') . ' · live diary rows')->color('primary'),
        ];
    }
}
