<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\DashboardModel;
use App\Models\Product;
use Illuminate\Http\Request;

class DashBoardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $bookCount = Product::count();
        $categoryCount = Category::count();
        $stockCount = (int) Product::sum('qty');
        $lowStockCount = Product::where('qty', '<=', 5)->count();
        $books = Product::with('category')->orderByDesc('proid')->limit(6)->get();

        return view('dashboard.index', compact(
            'bookCount',
            'categoryCount',
            'stockCount',
            'lowStockCount',
            'books'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(DashboardModel $dashboardModel)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(DashboardModel $dashboardModel)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, DashboardModel $dashboardModel)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DashboardModel $dashboardModel)
    {
        //
    }
}
