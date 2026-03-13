<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProductMessage;
use App\Models\Product;
use Session;

class ProductChatController extends Controller
{

public function chat($id)
{

$product = Product::find($id);

$messages = ProductMessage::where('product_id',$id)->get();

return view('chat',compact('messages','product'));

}

public function send(Request $request)
{

$user = Session::get('user');

ProductMessage::create([
'product_id'=>$request->product_id,
'sender'=>$user->name,
'message'=>$request->message
]);

return back();

}

}