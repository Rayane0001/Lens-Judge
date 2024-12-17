<?php

namespace App\Http\Controllers;

use App\Models\DiscussionThread;
use Illuminate\Http\Request;
use Illuminate\View\View;
use phpDocumentor\Reflection\Types\Integer;

class DiscussionThreadController extends Controller
{
    /**
     * Display the specified discussion thread.
     *
     * @param int $id The ID of the discussion thread to retrieve.
     * @return View The view displaying the discussion thread.
     */
    public function index(int $id): View
    {
        $thread = DiscussionThread::query()->find($id);
        return view('discussion-thread', compact('thread'));
    }
}
