<?php

namespace App\Filament\Widgets;

use App\Models\Experience;
use App\Models\Page;
use App\Models\Room;
use Filament\Widgets\ChartWidget;

class ContentDistributionChart extends ChartWidget
{
    protected ?string $heading = 'Content Distribution';

    protected ?string $description = 'Published content across the main website sections.';

    protected string $color = 'warning';

    protected int|string|array $columnSpan = 1;

    protected static ?int $sort = 2;

    protected ?string $maxHeight = '220px';

    protected function getData(): array
    {
        $roomsCount = Room::query()->published()->count();
        $experiencesCount = Experience::query()->published()->count();
        $pagesCount = Page::query()->published()->count();

        return [
            'datasets' => [
                [
                    'label' => 'Published items',
                    'data' => [$roomsCount, $experiencesCount, $pagesCount],
                    'backgroundColor' => [
                        '#d97706',
                        '#0f766e',
                        '#1d4ed8',
                    ],
                ],
            ],
            'labels' => ['Rooms', 'Experiences', 'Pages'],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
