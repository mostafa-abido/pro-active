<?php

namespace App\Filament\Widgets;

use App\Repositories\Contracts\GalleryRepositoryInterface;
use App\Repositories\Contracts\ServiceRepositoryInterface;
use App\Repositories\Contracts\TestimonialRepositoryInterface;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Services', app(ServiceRepositoryInterface::class)->all()->count())
                ->description('Physiotherapy services')
                ->icon('heroicon-o-clipboard-document-list')
                ->color('primary'),

            Stat::make('Testimonials', app(TestimonialRepositoryInterface::class)->all()->count())
                ->description('Patient reviews')
                ->icon('heroicon-o-chat-bubble-left-right')
                ->color('success'),

            Stat::make('Gallery Images', app(GalleryRepositoryInterface::class)->all()->count())
                ->description('Photos in gallery')
                ->icon('heroicon-o-photo')
                ->color('warning'),
        ];
    }
}
