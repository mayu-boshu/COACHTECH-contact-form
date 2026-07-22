<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TagController extends Controller
{
    // タグ追加 (POST /admin/tags)
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:50|unique:tags,name',

        ], [
            // a. 未入力の場合
            'name.required' => 'タグ名を入力してください',
            // b. 50文字を超えた場合
            'name.max' => 'タグ名は50文字以内で入力してください',
            // c. 重複している場合
            'name.unique' => 'そのタグ名は既に使用されています',
        ]);

        // DBへの保存処理
        Tag::create([
            'name' => $request->name,
        ]);

        return redirect()->route('admin.index')->with('message', 'タグを追加しました');
    }

    // タグ編集画面表示 (GET /admin/tags/{tag}/edit)
    public function edit($id)
    {
        $tag = Tag::findOrFail($id);
        return view('admin.tags.edit', compact('tag'));
    }

    // タグ更新 (PUT /admin/tags/{tag})
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:50|unique:tags,name,' . $id,
        ], [
            // a. 未入力の場合
            'name.required' => 'タグ名を入力してください',
            // b. 50文字を超えた場合
            'name.max' => 'タグ名は50文字以内で入力してください',
            // c. 重複している場合
            'name.unique' => 'そのタグ名は既に使用されています',
        ]);

        $tag = Tag::findOrFail($id);
        $tag->update([
            'name' => $request->name,
        ]);

        return redirect()->route('admin.index')->with('message', 'タグを更新しました');
    }

    // タグ削除 (DELETE /admin/tags/{tag})
    public function destroy($id)
    {
        $tag = Tag::findOrFail($id);
        $tag->delete();

        return redirect()->route('admin.index')->with('message', 'タグを削除しました');
    }
}