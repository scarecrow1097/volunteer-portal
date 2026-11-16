<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function index(OpportunityController $opportunityController)
    {
        $opportunityCount = $opportunityController->countOpportunities();

        return view('home', [
            'opportunityCount' => $opportunityCount,
        ]);
    }
}