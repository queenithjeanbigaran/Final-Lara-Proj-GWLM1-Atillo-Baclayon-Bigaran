<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMemberTypeRequest;
use App\Http\Requests\UpdateMemberTypeRequest;
use App\Models\MemberType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MemberTypeController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $types = MemberType::withCount('members')->when($q, fn ($b) => $b->where(fn ($s) => $s->where('name', 'like', "%{$q}%")->orWhere('code', 'like', "%{$q}%")))->orderBy('name')->paginate(10)->withQueryString();

        return view('member2.member-types.index', compact('types', 'q'));
    }

    public function create(): View
    {
        return view('member2.member-types.create');
    }

    public function store(StoreMemberTypeRequest $request): RedirectResponse
    {
        MemberType::create($request->validated());

        return redirect()->route('member-types.index')->with('success', 'Member type created.');
    }

    public function show(MemberType $member_type): View
    {
        $member_type->loadCount('members');

        return view('member2.member-types.show', ['type' => $member_type]);
    }

    public function edit(MemberType $member_type): View
    {
        return view('member2.member-types.edit', ['type' => $member_type]);
    }

    public function update(UpdateMemberTypeRequest $request, MemberType $member_type): RedirectResponse
    {
        $member_type->update($request->validated());

        return redirect()->route('member-types.index')->with('success', 'Member type updated.');
    }

    public function destroy(MemberType $member_type): RedirectResponse
    {
        if ($member_type->members()->exists()) {
            return back()->with('error', 'This member type is assigned to library members. Reassign them before deleting it.');
        }
        $member_type->delete();

        return back()->with('success','Member type deleted.');
    }
}
