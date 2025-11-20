<?php

namespace App\Http\Controllers;

use App\Mail\SalesEmail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class SalesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $karyawan = [
            [
                "no" => 3,
                "nama" => "Beni",
                "target" => 1000000,
                "output" => 1100000,
                "persentase" => 110.00
            ],
            [
                "no" => 8,
                "nama" => "Fajar",
                "target" => 1000000,
                "output" => 1053000,
                "persentase" => 105.30
            ],
            [
                "no" => 5,
                "nama" => "Romi",
                "target" => 1000000,
                "output" => 1000500,
                "persentase" => 100.05
            ],
            [
                "no" => 11,
                "nama" => "Dermawan",
                "target" => 1000000,
                "output" => 989000,
                "persentase" => 98.90
            ],
            [
                "no" => 1,
                "nama" => "Abdul",
                "target" => 1000000,
                "output" => 960000,
                "persentase" => 96.00
            ],
            [
                "no" => 7,
                "nama" => "Krisna",
                "target" => 1000000,
                "output" => 953000,
                "persentase" => 95.30
            ],
            [
                "no" => 4,
                "nama" => "Rian",
                "target" => 1000000,
                "output" => 950000,
                "persentase" => 95.00
            ],
            [
                "no" => 9,
                "nama" => "Heri",
                "target" => 1000000,
                "output" => 876300,
                "persentase" => 87.63
            ],
            [
                "no" => 6,
                "nama" => "Farhan",
                "target" => 1000000,
                "output" => 550000,
                "persentase" => 55.00
            ],
            [
                "no" => 2,
                "nama" => "Budi",
                "target" => 1000000,
                "output" => 420000,
                "persentase" => 42.00
            ],
            [
                "no" => 10,
                "nama" => "Nopri",
                "target" => 1000000,
                "output" => 300000,
                "persentase" => 30.00
            ],
        ];

        // Ambil labels (nama) dan data (persentase) tanpa ubah array asli
        $labels = json_encode(array_column($karyawan, 'nama'));
        $output = json_encode(array_column($karyawan, 'output'));


        return view('pages.sales', compact('karyawan', 'labels', 'output'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function sendMail(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|email',
            ]);
            $recipientEmail = $request->input('email');
            Mail::to($recipientEmail)->send(new SalesEmail());
            return response()->json([
                'success' => true,
                'message' => 'Email sent successfully to ' . $recipientEmail
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to send email. Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
