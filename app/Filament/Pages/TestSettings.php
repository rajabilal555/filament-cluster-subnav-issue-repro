<?php

namespace App\Filament\Pages;

use App\Enums\SubNavigationGroup;
use App\Filament\Clusters\Settings\SettingsCluster;
use Filament\Pages\Page;

class TestSettings extends Page
{
    protected static ?string $cluster = SettingsCluster::class;

    protected static string|\UnitEnum|null $navigationGroup = SubNavigationGroup::ThirtyThree;

    protected string $view = 'filament.pages.test-settings';
}
