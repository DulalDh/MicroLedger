<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Member;
use Illuminate\Contracts\View\View;

class MemberController extends Controller
{
    public function index(): View
    {
        $members = Member::all();

        return view('members.index', compact('members'));
    }
    public function create(): View
    {
        return view('members.create');
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'unique:members,email'],
            'phone' => ['required', 'string', 'max:20', 'unique:members,phone'],
            'address' => ['nullable', 'string'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        Member::create($validated);

        return redirect()
            ->route('members.index')
            ->with('success', 'Member created successfully.');
    }
    public function edit(int $id): View
    {
        $member = Member::findOrFail($id);

        return view('members.edit', compact('member'));
    }
}
