<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLibraryMemberRequest;
use App\Http\Requests\UpdateLibraryMemberRequest;
use App\Models\Borrowing;
use App\Models\LibraryMember;
use App\Models\MemberType;
use App\Models\Reservation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LibraryMemberController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $members = LibraryMember::with('memberType')->when($q, fn ($b) => $b->where(fn ($s) => $s->where('member_code', 'like', "%{$q}%")->orWhere('full_name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%")->orWhere('contact_number', 'like', "%{$q}%")->orWhereHas('memberType', fn ($t) => $t->where('name', 'like', "%{$q}%"))))->orderBy('full_name')->paginate(10)->withQueryString();

        return view('member2.library-members.index', compact('members', 'q'));
    }

    public function create(): View
    {
        return view('member2.library-members.create', ['types' => MemberType::orderBy('name')->get()]);
    }

    public function store(StoreLibraryMemberRequest $request): RedirectResponse
    {
        LibraryMember::create($request->validated());

        return redirect()->route('library-members.index')->with('success', 'Library member registered.');
    }

    public function show(LibraryMember $library_member): View
    {
        $library_member->load('memberType');

        return view('member2.library-members.show', ['member' => $library_member]);
    }

    public function edit(LibraryMember $library_member): View
    {
        return view('member2.library-members.edit', ['member' => $library_member, 'types' => MemberType::orderBy('name')->get()]);
    }

    public function update(UpdateLibraryMemberRequest $request, LibraryMember $library_member): RedirectResponse
    {
        $library_member->update($request->validated());

        return redirect()->route('library-members.index')->with('success', 'Library member updated.');
    }

    public function destroy(LibraryMember $library_member): RedirectResponse
    {
        if (class_exists(Borrowing::class) && Borrowing::where('library_member_id', $library_member->id)->exists()) {
            return back()->with('error', 'This member has borrowing history and cannot be deleted.');
        }
        if (class_exists(Reservation::class) && Reservation::where('library_member_id', $library_member->id)->exists()) {
            return back()->with('error', 'This member has reservation history and cannot be deleted.');
        }
        $library_member->delete();

        return back()->with('success','Library member deleted.');
    }
}
