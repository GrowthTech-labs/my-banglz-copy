<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PageSetting;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;   // 👈 Add this


class PageSettingController extends Controller
{

  public function get_page_list(Request $request)
{
    $query = PageSetting::query();

    // Handle search (OR across multiple columns)
    if ($search = $request->input('search_custom') ?: $request->input('search.value')) {
        $query->where(function ($q) use ($search) {
            $q->where('heading', 'LIKE', "%{$search}%")
            ->orWhere('sub_heading', 'LIKE', "%{$search}%")
            ->orWhere('page_name', 'LIKE', "%{$search}%");
        });
    }

    // Handle sorting
    $sortBy = $request->input('sort_by', 'id');
    $sortDir = $request->input('sort_dir', 'desc');
    $query->orderBy($sortBy, $sortDir);

    // Records count
    $recordsTotal = PageSetting::count();
    $recordsFiltered = $query->count();

    // Handle pagination
    $start = $request->input('start', 0);
    $length = $request->input('length', 10);
    $pageData = $query->skip($start)->take($length)->get();

    $result = [];
    foreach ($pageData as $row) {
        $actions = '
            <a href="' . route('admin.page-settings.details', ['id' => $row->id]) . '">
                <button type="button" class="btn btn-primary">View</button>
            </a>
            <button type="button" class="btn btn-danger" onclick="confirmDelete(' . $row->id . ')">Delete</button>
            <a href="' . route('admin.page-settings.edit', ['id' => $row->id]) . '">
                <button type="button" class="btn btn-info">Edit</button>
            </a>
        ';

        $result[] = [
            'image'       => $row->image,
            'heading'     => $row->heading,
            'sub_heading' => $row->sub_heading,
            'description' => $row->description ?? 'null',
            'page_name'   => $row->page_name,
            'action'      => $actions,
        ];
    }

    return response()->json([
        'draw'            => intval($request->input('draw')), // required for DataTables
        'recordsTotal'    => $recordsTotal,
        'recordsFiltered' => $recordsFiltered,
        'data'            => $result,
    ]);
}

     public function create()
    {
        $pages = PageSetting::all()->keyBy('page_name');
        return view('admin.pages-settings.add-setting', compact('pages'));
    }








public function store(Request $request)
{

    $id = $request->input('id');
    $pageName = $request->input('page_name');

    // ✅ Prevent duplicate page names
    $exists = PageSetting::where('page_name', $pageName)
        ->when($id, fn($q) => $q->where('id', '!=', $id))
        ->exists();

    if ($exists) {
        return response()->json([
            'status' => false,
            'message' => "Page '{$pageName}' already exists. You cannot save duplicate pages."
        ], 422);
    }

    // Map key
    $pageKeyMap = [
        'home' => 'home',
        'about_us' => 'about',
        'contact_us' => 'contact',
        'resource' => 'resource',
    ];
    $key = $pageKeyMap[$pageName] ?? $pageName;

    // Create or update
    $page = $id ? PageSetting::findOrFail($id) : new PageSetting();
    $page->page_name   = $pageName;
    $page->heading     = $request->input("$key.heading") ?? '';
    $page->sub_heading = $request->input("$key.sub_heading") ?? '';
    $page->description = $request->input("$key.description") ?? '';

    // ✅ Handle Home Page (2 images with positions)
    if ($pageName === 'home') {
        $images = $page->images ? json_decode($page->images, true) : [];

        // Image1
        if ($request->hasFile("$key.image1")) {
            $file1 = $request->file("$key.image1");
            $filename1 = time().'_'.Str::random(5).'.'.$file1->getClientOriginalExtension();
            $file1->move(public_path('assets/images/pages'), $filename1);
            $images[0]['src'] = $filename1;
        } elseif (!isset($images[0]['src'])) {
            $images[0]['src'] = 'default-placeholder.png';
        }

        // ✅ Save transform (drag/zoom/rotate)
        $images[0]['transform'] = $request->input("$key.image1_transform") ?? ($images[0]['transform'] ?? '');

        // Image2
        if ($request->hasFile("$key.image2")) {
            $file2 = $request->file("$key.image2");
            $filename2 = time().'_'.Str::random(5).'.'.$file2->getClientOriginalExtension();
            $file2->move(public_path('assets/images/pages'), $filename2);
            $images[1]['src'] = $filename2;
        } elseif (!isset($images[1]['src'])) {
            $images[1]['src'] = 'default-placeholder.png';
        }

        $images[1]['transform'] = $request->input("$key.image2_transform") ?? ($images[1]['transform'] ?? '');

        $page->images = json_encode($images);
        $page->image = 'home-placeholder.png'; // satisfy column
    } else {
         // Other pages: single image with transform
    $images = $page->images ? json_decode($page->images, true) : [];

    if ($request->hasFile("$key.image")) {
        $file = $request->file("$key.image");
        $filename = time().'_'.Str::random(5).'.'.$file->getClientOriginalExtension();
        $file->move(public_path('assets/images/pages'), $filename);
        $images[0]['src'] = $filename;
    } elseif (!isset($images[0]['src'])) {
        $images[0]['src'] = 'default-placeholder.png';
    }

    $images[0]['transform'] = $request->input("$key.image_transform") ?? ($images[0]['transform'] ?? '');

    $page->images = json_encode($images);

    // ✅ Set a placeholder for the image column to satisfy DB constraint
    $page->image = $images[0]['src'];
    }

    $page->save();

    return response()->json([
        'status' => true,
        'message' => 'Page saved successfully!',
        'redirect_route' => route('admin.page-setting')
    ]);
}




  public function details($id)
    {
        $page = PageSetting::findOrFail($id);

        $image = null;
        if (!empty($page->images)) {
            $image = is_string($page->images) ? $page->images : null;
        }

        return view('admin.pages-settings.setting-detail', compact('page', 'image'));

    }


     public function delete($id)
    {
        try {
            $collection = PageSetting::findOrFail($id);
            $collection->delete();

            return response()->json([
                'message' => 'Category deleted successfully',
                'status'  => true
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Category not found',
                'status'  => false
            ], 404);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Something went wrong: ' . $e->getMessage(),
                'status'  => false
            ], 500);
        }
    }


public function createOrEdit()
{
    // Fetch all page settings and key them by page_name
    $pages = PageSetting::all()->keyBy('page_name');

    // Pass $pages to the view
    return view('admin.pages-settings.add-setting', compact('pages'));
}




}