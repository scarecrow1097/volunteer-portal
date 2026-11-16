<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OpportunityController extends Controller
{
    private $opportunities = [
        [
            'id' => 1,
            'title' => 'Park Cleanup',
            'category' => 'Environment',
            'location' => 'Community Park',
            'description' => 'Help collect litter and clean the park paths.',
            'available_seats' => 10,
        ],
        [
            'id' => 2,
            'title' => 'Food Parcel Packing',
            'category' => 'Community Support',
            'location' => 'Community Centre',
            'description' => 'Pack food parcels for families who need support.',
            'available_seats' => 5,
        ],
        [
            'id' => 3,
            'title' => 'Library Organization',
            'category' => 'Education',
            'location' => 'Public Library',
            'description' => 'Sort donated books and organize library shelves.',
            'available_seats' => 0,
        ],
        [
            'id' => 4,
            'title' => 'School Garden',
            'category' => 'Environment',
            'location' => 'Local School',
            'description' => 'Help plant flowers and maintain the school garden.',
            'available_seats' => 8,
        ],
        [
            'id' => 5,
            'title' => 'Computer Basics Workshop',
            'category' => 'Education',
            'location' => 'Youth Centre',
            'description' => 'Help beginners practise typing and basic computer skills.',
            'available_seats' => 4,
        ],
    ];

    public function index()
    {
        return view('opportunities', [
            'opportunities' => $this->opportunities,
        ]);
    }

    public function show($id)
    {
        foreach ($this->opportunities as $opportunity) {
            if ($opportunity['id'] == $id) {
                return view('opportunity-details', [
                    'opportunity' => $opportunity,
                ]);
            }
        }

        abort(404);
    }

    public function countOpportunities()
    {
        return count($this->opportunities);
    }

    public function getOpportunities()
    {
        return $this->opportunities;
    }
}
