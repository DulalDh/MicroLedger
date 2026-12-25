<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search', ''));
        $allowedSortColumns = ['name', 'phone', 'status', 'created_at'];
        $sort = $request->query('sort', 'created_at');
        $direction = $request->query('direction', 'desc');

        if (! in_array($sort, $allowedSortColumns, true)) {
            $sort = 'created_at';
        }

        if (! in_array($direction, ['asc', 'desc'], true)) {
            $direction = 'desc';
        }

        $members = Member::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->orderBy($sort, $direction)
            ->paginate(10)
            ->withQueryString();

        $memberCount = Member::count();
        $activeMemberCount = Member::whereRaw('LOWER(status) = ?', ['active'])->count();

        return view('members.index', compact(
            'members',
            'search',
            'sort',
            'direction',
            'memberCount',
            'activeMemberCount',
        ));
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
