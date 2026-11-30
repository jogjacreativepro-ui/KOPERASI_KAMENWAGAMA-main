<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class WhatsAppController extends Controller
{
    public function edit()
    {
        return view('admin.whatsapp.edit');
    }

    public function update(Request $request)
    {
        $request->validate([
            'whatsapp_number' => 'required|numeric|regex:/^[0-9]+$/',
        ], [
            'whatsapp_number.required' => 'Nomor WhatsApp tidak boleh kosong.',
            'whatsapp_number.numeric' => 'Nomor WhatsApp harus berupa angka.',
            'whatsapp_number.regex' => 'Format nomor tidak valid, pastikan tanpa tanda + dan tanpa spasi.',
        ]);

        SiteSetting::set('whatsapp_number', $request->whatsapp_number);

        return redirect()->route('admin.whatsapp.edit')->with('status', 'Nomor WhatsApp berhasil diperbarui.');
    }
}
