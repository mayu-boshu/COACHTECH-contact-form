<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactRequest;
use App\Models\Contact;
use App\Models\Category;

class ContactController extends Controller
{
    public function index()
    {
        $categories = Category::all();

        return view('contact.index', compact('categories'));

    }
    public function confirm(StoreContactRequest $request)
    {

        $validated = $request->validated();

        $category = Category::find($validated['category_id']);

        return view('contact.confirm', compact('validated', 'category'));

    }
    public function store(StoreContactRequest $request)
    {
        Contact::create($request->validated());

        $validated = $request->validated();

        return view('contact.thanks', compact('validated'));
    }
}









