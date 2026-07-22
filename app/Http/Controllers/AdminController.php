<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use App\Models\Category;
use App\Models\Tag;


class AdminController extends Controller
{
    public function index(Request $request)
    {

        // クエリビルダ
        $query = Contact::with(['category', 'tags']);

        // 1. お名前・メールアドレス検索（部分一致）
        // ※ orWhere を使う場合は closure (関数) で囲む必要があります！
        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where(function ($q) use ($keyword) {
                $q->where('first_name', 'like', "%{$keyword}%")
                    ->orWhere('last_name', 'like', "%{$keyword}%")
                    ->orWhere('email', 'like', "%{$keyword}%");
            });
        }

        // 2. 性別検索
        if ($request->filled('gender') && $request->gender != '0') {
            $query->where('gender', $request->gender);
        }

        // 3. カテゴリ検索（完全一致）
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // 4. 日付検索
        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        //7件ずつページネーション
        $contacts = $query->paginate(7)->appends($request->all());
        $categories = Category::all();
        $tags = Tag::all();

        return view('admin.index', compact('contacts', 'categories', 'tags'));
    }

    // 詳細表示 (GET /admin/contacts/{contact})
    public function show($id)
    {
        $contact = Contact::with('category', 'tags')->findOrFail($id);

        // 詳細ページへ遷移する場合
        return view('admin.show', compact('contact'));

        // ※もしモーダル表示等でJSONを返す場合はこちら↓
        // return response()->json($contact);
    }

    // 削除処理
    public function destroy($id)
    {
        $contact = Contact::findOrFail($id);
        $contact->delete();

        return redirect()->route('admin.index')->with('message', '削除しました');

    }


}

