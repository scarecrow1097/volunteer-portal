<?php

namespace App\Http\Controllers\Volunteer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\OpportunityController;

class RegistrationController extends Controller
{
    public function create(OpportunityController $opportunityController, $id)
    {
        $opportunities = $opportunityController->getOpportunities();

        foreach ($opportunities as $opportunity) {
            if ($opportunity['id'] == $id) {
                return view('opportunities.register', [
                    'selectedId' => $id,
                    'opportunities' => $opportunities,
                ]);
            }
        }

        abort(404);
    }

    public function store(Request $request, $id)
    {
        dd([
            'route_opportunity_id' => $id,
            'submitted_fields' => $request->except('_token'),
            'email_received' => $request->input('email'),
        ]);
    }
}
