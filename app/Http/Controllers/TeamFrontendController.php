<?php

namespace App\Http\Controllers;

use App\Models\TeamMember;
use Illuminate\Http\Request;

class TeamFrontendController extends Controller
{
    public function show(string $slug)
    {
        $member = TeamMember::where('slug', $slug)->where('is_active', true)->firstOrFail();
        
        // Other active team members for sidebar / recommendations
        $otherMembers = TeamMember::where('id', '!=', $member->id)
            ->where('is_active', true)
            ->orderBy('order', 'asc')
            ->take(3)
            ->get();

        return view('team.show', compact('member', 'otherMembers'));
    }
}
