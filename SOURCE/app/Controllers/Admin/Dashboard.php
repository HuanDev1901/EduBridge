<?php

class Dashboard extends Controller
{
    public function index()
    {
        $dashboardData = [
            'revenue' => '2.480.000.000 ₫',
            'tickets' => '18.842',
            'customers' => '12.540',
            'showtimes' => '342',
            'revenueChange' => '+12.5%',
            'ticketChange' => '+8.2%',
            'customerChange' => '+5.7%',
            'showtimeChange' => '+3.1%',
        ];

        $this->view('layout/admin', [
            'content' => 'admin/dashboard/index',
            'sub' => $dashboardData,
        ]);
    }
}
