<?php

namespace App\Http\Controllers;

use App\Models\Program;
use Illuminate\Http\Request;

class ToolController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->filled('q') ? $request->string('q')->trim()->toString() : null;

        $programs = Program::query()
            ->when($keyword, function ($query) use ($keyword) {
                $query->where(function ($programQuery) use ($keyword) {
                    $programQuery
                        ->where('nama', 'like', "%{$keyword}%")
                        ->orWhere('deskripsi', 'like', "%{$keyword}%");
                });
            })
            ->orderBy('id', 'desc')
            ->get();

        return view('tools.index', compact('programs'));
    }
}
