<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        return view('admin.categories', ['categories' => Category::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        Category::create($request->validate(['name' => ['required', 'string', 'max:60', 'unique:categories']]));

        return back()->with('status', 'Đã thêm danh mục.');
    }

    public function destroy(Category $category)
    {
        $category->delete(); // Các mẫu thuộc danh mục này chuyển về "chưa phân loại"

        return back()->with('status', 'Đã xóa danh mục.');
    }
}
