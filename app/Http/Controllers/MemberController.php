<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $query = Member::query();

        if ($search) {
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('phone', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('address', 'like', "%{$search}%");
        }

        // Filter Members by Status
        if (in_array($status, ['active', 'inactive'], true)) {
            $query->where('status', $status);
        }

        $members = $query->latest()->paginate(10)->withQueryString();

        return view('members.index', compact('members', 'search', 'status'));
    }

    public function create(): View
    {
        return view('members.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'unique:members,email'],
            'phone' => ['required', 'string', 'max:20', 'unique:members,phone'],
            'address' => ['nullable', 'string'],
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

    public function update(Request $request, int $id): RedirectResponse
    {
        $member = Member::findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'unique:members,email,'.$member->id],
            'phone' => ['required', 'string', 'max:20', 'unique:members,phone,'.$member->id],
            'address' => ['nullable', 'string'],
        ]);

        $member->update($validated);

        $redirectRoute = $request->input('return_to') === 'show'
            ? 'members.show'
            : 'members.index';

        return redirect()
            ->route($redirectRoute, $redirectRoute === 'members.show' ? ['id' => $member->id] : [])
            ->with('success', 'Member updated successfully.');
    }

    public function toggleStatus(int $id): RedirectResponse
    {
        $member = Member::findOrFail($id);

        $member->update([
            'status' => $member->status === 'active'
                ? 'inactive'
                : 'active',
        ]);

        return redirect()
            ->route('members.index')
            ->with('success', 'Member status updated successfully.');
    }

    public function show(int $id): View
    {
        $member = Member::with('loans')->findOrFail($id);

        return view('members.show', compact('member'));
    }
}
