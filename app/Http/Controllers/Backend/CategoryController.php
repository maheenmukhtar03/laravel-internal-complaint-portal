<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Http\Requests\Backend\CreateCategoryRequest;
use App\Http\Requests\Backend\UpdateCategoryRequest;
use Illuminate\Support\Arr;



class CategoryController extends Controller
{
    public function addForm()
    {
        return view('backend.categories.create');
    }

    public function createCategory(CreateCategoryRequest $request)
    {
        $categories = Category::orderby('name', 'asc')->get();
        $category   = new Category;

        $validateValues = $request->validated();
        $name           = Arr::get($validateValues,'name');

        $data = [
            'name'      => $name,
        ];

        $created    = $category->createCategory($data);

        if($created)
        {
            return redirect()->route('categories.index')->with('success', 'Category has been created successfully.');
        }
        else
        {
            return redirect()->back()->withErrors(['error' => "Whoops, looks like something went wrong."]);
        }
    }

    public function index(Request $request)
    {

        $categoryObject = new Category;

        $categories = Category::select('categories.id', 'categories.name');

        $name = $request->input('name');

        if (!empty($name)) {
            $categories->where('categories.name', 'like', '%' . $name . '%');
        }

        $categories = $categories->paginate(config('constants.per_page'));

        $filterData = [
            'name' => $name,
        ];

        $data = [
            'categories'       => $categories,
            'filterData'       => $filterData,
        ];

        return view('backend.categories.index', $data);

    }

    public function destroy($categoryId)
    {
        $category   = new Category;
        $deleted    = $category->deleteCategory($categoryId);

        if($deleted)
        {
            return redirect()->route('categories.index')->with('success', 'Category has been deleted successfully.');
        }
        else
        {
            return redirect()->back()->withErrors(['error' => "Whoops, looks like something went wrong."]);

        }
    }

    public function show(Request $request)
    {

        $categoryObject             = new Category;
        $categoryId                 = $request->route('categoryId');
        $categoryData               = $categoryObject->getComplaintDataById($categoryId);

        //Full data of category
        $data['categoryData']       = $categoryData;

        return view('backend.categories.show')->with($data);
    }

    public function editForm($categoryId)
    {
        $categoryObject     = new Category;
        $categoryData       = $categoryObject->getCategoryDataById($categoryId);
        $data['categoryData']   = $categoryData;

        return view('backend.categories.edit')->with($data);
    }

    public function edit(UpdateCategoryRequest $request)
    {
        $categoryObject = new Category;
        $categoryId     = $request->input('categoryId');
        $validateValues = $request->validated();
        $name           = Arr::get($validateValues,'name');

        $data = [
            'name'      => $name,
        ];

        $updated = $categoryObject->updateCategory($categoryId, $data);

        if($updated)
        {
            return redirect()->route('categories.index')->with('success', 'Category has been updated successfully.');
        }
        else
        {
            return redirect()->back()->withErrors(['error' => "Whoops, looks like something went wrong."]);
        }

    }


	public function report_index()
    {
        $data = array();
        return view('backend.reports.categories')->with($data);
    }
}
