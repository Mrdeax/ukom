<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index()
    {
        $members = Member::paginate(15);
        return view('members.index', ['members' => $members]);
    }

    public function create()
    {
        return view('members.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:members',
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
        ]);

        $memberNumber = $this->generateMemberNumber();
        
        Member::create([
            'member_number' => $memberNumber,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('members.index')->with('success', 'Member berhasil ditambahkan');
    }

    public function show(Member $member)
    {
        $transactions = $member->transactions()->paginate(10);
        return view('members.show', ['member' => $member, 'transactions' => $transactions]);
    }

    public function generateMemberNumber()
    {
        $count = Member::count() + 1;
        return 'MBR-' . date('Y') . '-' . str_pad($count, 5, '0', STR_PAD_LEFT);
    }
}