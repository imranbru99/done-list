<?php

namespace App\Filament\Desk\FinishedWorkResource\Pages;

use App\Filament\Desk\FinishedWorkResource;
use Filament\Resources\Pages\ListRecords as BasePage;

class ListRecords extends BasePage
{
    protected static string $resource = FinishedWorkResource::class;
}
