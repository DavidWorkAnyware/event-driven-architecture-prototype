<?php

namespace App\Http\Controllers;

use App\Models\DocumentUpload;
use Bschmitt\Amqp\Facades\Amqp;
use Carbon\Carbon;

class DocumentController extends Controller
{
    public function upload()
    {
        $upload = new DocumentUpload();
        $upload->fill(['filepath' => "/uploads/".Carbon::now()->toAtomString().".txt"]);
        $upload->save();

        $message = [
            'type' => 'document.upload',
            'data' => [
                'id' => $upload->id
            ]
        ];

        Amqp::publish('document.upload', json_encode($message), ['queue' => 'default']);

        return view('index');
    }
}
