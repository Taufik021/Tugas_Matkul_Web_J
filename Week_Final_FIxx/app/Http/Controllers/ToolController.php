<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\RentalRequest;
use App\Models\Tool;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ToolController extends Controller
{
    public function index(Request $request): View
    {
        $keyword = $request->filled('q') ? $request->string('q')->trim()->toString() : null;
        $categorySlug = $request->filled('category') ? $request->string('category')->trim()->toString() : null;

        $categories = Category::query()
            ->withCount('tools')
            ->orderBy('name')
            ->get();

        $allTools = Tool::query()
            ->with(['category', 'blockingRentals'])
            ->orderBy('name')
            ->get();

        $tools = Tool::query()
            ->with(['category', 'blockingRentals'])
            ->when($categorySlug, function ($query) use ($categorySlug) {
                $query->whereHas('category', function ($categoryQuery) use ($categorySlug) {
                    $categoryQuery->where('slug', $categorySlug);
                });
            })
            ->when($keyword, function ($query) use ($keyword) {
                $query->where(function ($toolQuery) use ($keyword) {
                    $toolQuery
                        ->where('name', 'like', "%{$keyword}%")
                        ->orWhere('description', 'like', "%{$keyword}%")
                        ->orWhereHas('category', function ($categoryQuery) use ($keyword) {
                            $categoryQuery->where('name', 'like', "%{$keyword}%");
                        });
                });
            })
            ->orderBy('id')
            ->get();

        $minPrice = $allTools->min('price_per_day') ?? 0;
        $totalUnits = (int) $allTools->sum('stock');
        $availableUnitsNow = (int) $allTools->sum(fn (Tool $tool) => $tool->available_now);
        $activeRentalsCount = RentalRequest::query()
            ->whereIn('status', Tool::BLOCKING_STATUSES)
            ->count();

        $selectedToolId = old('tool_id', $request->query('tool_id'));

        return view('tools.index', compact(
            'tools',
            'allTools',
            'categories',
            'keyword',
            'categorySlug',
            'minPrice',
            'totalUnits',
            'availableUnitsNow',
            'activeRentalsCount',
            'selectedToolId'
        ));
    }

    public function show(Tool $tool): View
    {
        $tool->load(['category', 'blockingRentals']);

        $otherTools = Tool::query()
            ->with(['category', 'blockingRentals'])
            ->whereKeyNot($tool->id)
            ->orderBy('id')
            ->limit(3)
            ->get();

        return view('tools.show', compact('tool', 'otherTools'));
    }
}
