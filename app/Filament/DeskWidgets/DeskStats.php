<?php

namespace App\Filament\DeskWidgets;

use App\Models\SpaTreatmentTrackerRecord;
use App\Models\SpaTreatmentTrackerParty;
use App\Models\SpaTreatmentTrackerCash;
use App\Models\SpaTreatmentTrackerCrew;
use App\Models\SpaTreatmentTrackerSupply;
use App\Models\SpaTreatmentTrackerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Spa Treatment Tracker', (string) SpaTreatmentTrackerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'KRW') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Spa Treatment Tracker', (string) SpaTreatmentTrackerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'KRW') . ' · live party rows')->color('primary'),            Stat::make('Money · Kindredloft', (string) SpaTreatmentTrackerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'KRW') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Busan', (string) SpaTreatmentTrackerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'KRW') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Spa Treatment Tracker', (string) SpaTreatmentTrackerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'KRW') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Kindredloft', (string) SpaTreatmentTrackerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'KRW') . ' · live diary rows')->color('primary'),
        ];
    }
}
