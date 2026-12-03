<?php

namespace App\Filament\DeskWidgets;

use App\Models\InvoiceProfessionalRecord;
use App\Models\InvoiceProfessionalParty;
use App\Models\InvoiceProfessionalCash;
use App\Models\InvoiceProfessionalCrew;
use App\Models\InvoiceProfessionalSupply;
use App\Models\InvoiceProfessionalDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Invoice Professional', (string) InvoiceProfessionalRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Invoice Professional', (string) InvoiceProfessionalParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live party rows')->color('primary'),            Stat::make('Money · Summitgate', (string) InvoiceProfessionalCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Santiago', (string) InvoiceProfessionalCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Invoice Professional', (string) InvoiceProfessionalSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Summitgate', (string) InvoiceProfessionalDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live diary rows')->color('primary'),
        ];
    }
}
