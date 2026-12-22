<?php

namespace App\Http\Controllers;

use App\Models\Member;

class LoanController extends Controller
{
    public function index(Member $member)
    {
        $loans = $member->loans;
        return view('loans.index', compact('member', 'loans'));
    }
}
