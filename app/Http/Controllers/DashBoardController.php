<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\DashboardModel;
use App\Models\Product;
use App\Models\User;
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
        $outOfStockCount = Product::where('qty', '<=', 0)->count();
        $inventoryValue = (float) Product::query()
            ->selectRaw('COALESCE(SUM(price * qty), 0) as total')
            ->value('total');

        $userCount = User::count();
        $verifiedUserCount = User::whereNotNull('email_verified_at')->count();

        $lowStockBooks = Product::with('category')
            ->where('qty', '<=', 5)
            ->orderBy('qty', 'asc')
            ->orderBy('proname')
            ->limit(5)
            ->get();

        $categoryBreakdown = Category::withCount('products')
            ->orderByDesc('products_count')
            ->orderBy('catetitle')
            ->limit(8)
            ->get();

        $recentUsers = User::query()
            ->select('id', 'name', 'email', 'email_verified_at', 'is_admin', 'created_at')
            ->latest()
            ->limit(5)
            ->get();

        $books = Product::with('category')->orderByDesc('proid')->limit(6)->get();
        $categories = Category::orderBy('catetitle')->get();

        return view('dashboard.index', compact(
            'bookCount',
            'categoryCount',
            'stockCount',
            'lowStockCount',
            'outOfStockCount',
            'inventoryValue',
            'userCount',
            'verifiedUserCount',
            'lowStockBooks',
            'categoryBreakdown',
            'recentUsers',
            'books',
            'categories'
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
