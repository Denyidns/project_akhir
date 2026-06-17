<?php

namespace App\Http\Controllers;

use App\Models\Reminder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReminderController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $reminders = Reminder::where('user_id', $user->id)
            ->orderBy('remind_at', 'asc')
            ->get();

        return view('reminders.index', compact('reminders'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'nullable|string',
            'remind_at' => 'required|date_format:Y-m-d\TH:i',
        ]);

        Reminder::create([
            'title' => $request->title,
            'body' => $request->body,
            'remind_at' => $request->remind_at,
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('reminders.index')->with('success', 'Pengingat baru berhasil dibuat.');
    }

    public function destroy($id)
    {
        $reminder = Reminder::findOrFail($id);

        if ($reminder->user_id === Auth::id()) {
            $reminder->delete();
            return redirect()->route('reminders.index')->with('success', 'Pengingat berhasil dihapus.');
        }

        return redirect()->route('reminders.index')->with('error', 'Anda tidak memiliki akses untuk menghapus pengingat ini.');
    }
}
