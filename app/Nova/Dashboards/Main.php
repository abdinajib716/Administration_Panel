<?php

namespace App\Nova\Dashboards;

use App\Nova\Metrics\ActivityByEvent;
use App\Nova\Metrics\ActiveLanguages;
use App\Nova\Metrics\RecentActivity;
use App\Nova\Metrics\TotalActivityLogs;
use App\Nova\Metrics\TotalPermissions;
use App\Nova\Metrics\TotalRoles;
use App\Nova\Metrics\TotalSettings;
use App\Nova\Metrics\TotalUsers;
use App\Nova\Metrics\UserRegistrations;
use App\Nova\Metrics\UsersByRole;
use Laravel\Nova\Card;
use Laravel\Nova\Dashboards\Main as Dashboard;

class Main extends Dashboard
{
    /**
     * Get the displayable name of the dashboard.
     */
    public function name(): string
    {
        return 'Dashboard';
    }

    /**
     * Get the cards for the dashboard.
     *
     * @return array<int, Card>
     */
    public function cards(): array
    {
        return [
            TotalUsers::make()->width(Card::ONE_QUARTER_WIDTH),
            TotalRoles::make()->width(Card::ONE_QUARTER_WIDTH),
            TotalPermissions::make()->width(Card::ONE_QUARTER_WIDTH),
            ActiveLanguages::make()->width(Card::ONE_QUARTER_WIDTH),

            TotalSettings::make()->width(Card::ONE_HALF_WIDTH),
            TotalActivityLogs::make()->width(Card::ONE_HALF_WIDTH),

            UserRegistrations::make()->width(Card::ONE_HALF_WIDTH),
            UsersByRole::make()->width(Card::ONE_HALF_WIDTH),

            ActivityByEvent::make()->width(Card::ONE_HALF_WIDTH),
            RecentActivity::make()->width(Card::ONE_HALF_WIDTH),
        ];
    }
}
