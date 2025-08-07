<?php

namespace App\Nova\Dashboards;

use App\Nova\Metrics\ApprovedFiles;
use App\Nova\Metrics\RegisteredAdmins;
use App\Nova\Metrics\RegisteredDCAs;
use App\Nova\Metrics\RegisteredExporters;
use App\Nova\Metrics\RejectedFiles;
use App\Nova\Metrics\SubmittedFiles;
use Laravel\Nova\Cards\Help;
use Laravel\Nova\Dashboards\Main as Dashboard;

class Main extends Dashboard
{
    /**
     * Get the cards for the dashboard.
     *
     * @return array
     */
    public function cards()
    {

        return array_merge($this->exporterDashboard(), $this->adminDashboard(), $this->dcaDashboard());
    }

    public function exporterDashboard(): array
    {
        if(!auth()->user()->isExporter()) {
            return [];
        }

        return [
            new SubmittedFiles(),
            new ApprovedFiles(),
            new RejectedFiles(),
        ];
    }

    public function adminDashboard(): array
    {
        if(!auth()->user()->isAdmin()) {
            return [];
        }

        return [
            new RegisteredAdmins(),
            new RegisteredDCAs(),
            new RegisteredExporters(),
            new SubmittedFiles(),
            new ApprovedFiles(),
            new RejectedFiles(),
        ];
    }

    public function dcaDashboard(): array
    {
        if(!auth()->user()->isDca()) {
            return [];
        }

        return [
            new SubmittedFiles(),
            new ApprovedFiles(),
            new RejectedFiles(),
        ];

    }

}
