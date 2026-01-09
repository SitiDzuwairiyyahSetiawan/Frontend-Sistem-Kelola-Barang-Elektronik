<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use GuzzleHttp\Client;

class DashboardController extends Controller
{
    private $client;
    private $apiBaseUrl;

    public function __construct()
    {
        $this->client = new Client();
        $this->apiBaseUrl = env('API_BASE_URL', 'http://localhost:8000');
    }

    /**
     * Menampilkan semua data barang dari API
     */
    public function index()
    {
        try {
            // TAMBAH: Parameter timestamp untuk hindari cache browser
            $cacheBuster = 'nocache=' . time();
            
            $response = $this->client->get($this->apiBaseUrl . '/barang?' . $cacheBuster, [
                'headers' => [
                    'Cache-Control' => 'no-cache, no-store, must-revalidate',
                    'Pragma' => 'no-cache',
                ]
            ]);
            
            $barangs = json_decode($response->getBody()->getContents(), true);
            
            // Hitung statistics untuk cards dashboard
            $stats = $this->calculateStats($barangs);
            
            return view('Dashboard.index', [
                "data" => $barangs,
                "stats" => $stats
            ]);
            
        } catch (\Exception $e) {
            return view('Dashboard.index', [
                "data" => [], 
                "stats" => [
                    'total' => 0,
                    'total_value' => 0,
                    'categories' => 0,
                    'average_price' => 0
                ],
                "error" => "Gagal mengambil data dari API: " . $e->getMessage()
            ]);
        }
    }

    /**
     * Fungsi untuk menghitung statistics dari data barang
     */
    private function calculateStats($barangs)
    {
        if (empty($barangs)) {
            return [
                'total' => 0,
                'total_value' => 0,
                'categories' => 0,
                'average_price' => 0
            ];
        }
        
        $total = count($barangs);
        $totalValue = 0;
        $categories = [];
        
        foreach ($barangs as $barang) {
            $totalValue += $barang['harga'] ?? 0;
            
            $category = $barang['kategori_barang'] ?? 'Unknown';
            if (!in_array($category, $categories)) {
                $categories[] = $category;
            }
        }
        
        $averagePrice = $total > 0 ? round($totalValue / $total) : 0;
        
        return [
            'total' => $total,
            'total_value' => $totalValue,
            'categories' => count($categories),
            'average_price' => $averagePrice
        ];
    }

    /**
     * Menampilkan form tambah data barang
     */
    public function create()
    {
        return view('Dashboard.create');
    }

    /**
     * Menyimpan data barang baru ke API
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'kategori_barang' => 'required|string|max:100',
            'satuan' => 'required|string|max:50',
            'harga' => 'required|numeric|min:0',
            'deskripsi' => 'required|string'
        ]);

        try {
            $response = $this->client->post($this->apiBaseUrl . '/barang', [
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                ],
                'json' => [
                    'nama_barang' => $request->nama_barang,
                    'kategori_barang' => $request->kategori_barang,
                    'satuan' => $request->satuan,
                    'harga' => $request->harga,
                    'deskripsi' => $request->deskripsi
                ]
            ]);

            if ($response->getStatusCode() == 201) {
                return redirect()->route('dashboardindex')->with('success', 'Data barang berhasil ditambahkan!');
            }
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menambah data: ' . $e->getMessage());
        }
    }

    /**
     * Menampilkan form edit data barang
     */
    public function edit($id)
    {
        try {
            $response = $this->client->get($this->apiBaseUrl . '/detail/' . $id);
            $barang = json_decode($response->getBody()->getContents(), true);
            
            return view('Dashboard.edit', ["data" => $barang]);
        } catch (\Exception $e) {
            return redirect()->route('dashboardindex')->with('error', 'Data tidak ditemukan');
        }
    }

    /**
     * Update data barang ke API
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'kategori_barang' => 'required|string|max:100',
            'satuan' => 'required|string|max:50',
            'harga' => 'required|numeric|min:0',
            'deskripsi' => 'required|string'
        ]);

        try {
            $response = $this->client->put($this->apiBaseUrl . '/update/' . $id, [
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                ],
                'json' => [
                    'nama_barang' => $request->nama_barang,
                    'kategori_barang' => $request->kategori_barang,
                    'satuan' => $request->satuan,
                    'harga' => $request->harga,
                    'deskripsi' => $request->deskripsi
                ]
            ]);

            if ($response->getStatusCode() == 200) {
                return redirect()->route('dashboardindex')->with('success', 'Data barang berhasil diupdate!');
            }
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal update data: ' . $e->getMessage());
        }
    }

    /**
     * Hapus data barang dari API
     */
    public function destroy($id)
    {
        try {
            $response = $this->client->delete($this->apiBaseUrl . '/delete/' . $id);
            
            if ($response->getStatusCode() == 200) {
                return redirect()->route('dashboardindex')->with('success', 'Data barang berhasil dihapus!');
            }
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}