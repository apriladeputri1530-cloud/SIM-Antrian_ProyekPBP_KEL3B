<?php

namespace App\Controllers;

class SoapService extends BaseController
{
    public function index()
    {
        $data = [
            'status' => 'success',
            'message' => 'SOAP Service Aktif'
        ];

        header("Content-Type: text/xml");

        echo "<?xml version='1.0'?>
        <response>
            <status>{$data['status']}</status>
            <message>{$data['message']}</message>
        </response>";
    }
}