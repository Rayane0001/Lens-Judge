<?php

namespace App\Http\Controllers;

use App\Models\DiscussionThread;
use Illuminate\Http\Request;
use phpDocumentor\Reflection\Types\Integer;

class DiscussionThreadController extends Controller
{
    public function index($id){
        $thread = DiscussionThread::query()->find($id);
        return view('discussion-thread', compact('thread'));
    }
}
