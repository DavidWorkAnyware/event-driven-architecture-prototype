<?php

namespace App\Http\Controllers;

use App\EventHandlers\EventDispatchHandler;
use App\Listeners\ParseMetadata;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class EventDispatchController extends Controller
{
    public function dispatch(Request $request)
    {
        $data = $request->all();

        EventDispatchHandler::handle($data['type'], $data);

        return response()->json(['status' => 'ok', 'data' => $data]);
    }
}
