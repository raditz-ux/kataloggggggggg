<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment;

class CommentController extends Controller
{

public function store(Request $request)
{

Comment::create([
'product_id'=>$request->product_id,
'nama'=>$request->nama,
'komentar'=>$request->komentar
]);

return back();

}

}