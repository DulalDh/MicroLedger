<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search', ''));
        $members = Member::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->get();

        return view('members.index', compact('members', 'search'));
    }

    public function create()
    {
        return view('members.create');
    }

    public function store(Request $request)
    {
        dump($request->all());
    }

    public function edit($id)
    {
        $members = [
            ['name' => 'Dulal', 'phone' => '1234567890', 'address' => '123 Main St', 'status' => 'Active', 'id' => 1],
            ['name' => 'Nasrin', 'phone' => '0987654321', 'address' => '456 Oak Ave', 'status' => 'Active', 'id' => 2],
            ['name' => 'Rimon', 'phone' => '1111111111', 'address' => '789 Pine Rd', 'status' => 'Inactive', 'id' => 3],
            ['name' => 'Rifat', 'phone' => '2222222222', 'address' => '321 Elm St', 'status' => 'Active', 'id' => 4],
        ];

        $member = collect($members)->firstWhere('id', $id);

        if (! $member) {
            abort(404);
        }

        return view('members.edit', compact('member'));
    }

    public function update(Request $request, $id)
    {
        dump($request->all());
        dump($id);
    }
}
