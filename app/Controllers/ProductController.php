<?php

namespace App\Controllers;

use App\Models\ProductModel;

class ProductController extends BaseController
{
    protected $productModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
    }

    public function index()
    {
        timer()->start('search_perf'); 
        
        $keyword = $this->request->getGet('keyword');
        
        if (!empty($keyword)) {
            $products = $this->productModel->like('name', $keyword)
                                           ->orLike('category', $keyword)
                                           ->findAll();
        } else {
            $products = $this->productModel->orderBy('id', 'DESC') 
                                           ->findAll();
        }

        timer()->stop('search_perf');
        $executionTime = timer()->getElapsedTime('search_perf') * 1000;
        
        // Baris ini untuk Logging aktivitas pencarian dan performa eksekusi
        log_message('info', "Product List/Search Accessed. Keyword: '{$keyword}' | Speed: " . round($executionTime, 2) . "ms");

        return view('dashboard/index.php', [
            'products' => $products,
            'keyword'  => $keyword
        ]);
    }

    public function store()
    {
        try { 
            $file = $this->request->getFile('image');
            $imageName = null;

            $data = $this->request->getPost();

            if ($file && $file->isValid() && !$file->hasMoved()) {
                $imageName = $file->getRandomName();
                $data['image'] = $imageName; 
            }

            if (!$this->productModel->insert($data)) {
                return redirect()->back()->withInput()->with('errors', $this->productModel->errors());
            }
            if ($file && $file->isValid() && !$file->hasMoved()) {
                $file->move(ROOTPATH . 'public/uploads', $imageName);
            }

            log_message('info', "Produk baru berhasil disimpan: " . $this->request->getPost('name'));
            return redirect()->to('/products')->with('success', 'Produk berhasil ditambahkan.');
            
        } catch (\Exception $e) {
            log_message('error', "Gagal menyimpan produk baru. Alasan System Error: " . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan sistem internal: ' . $e->getMessage());
        }
    }

    public function update($id = null)
    {
        try {
            $product = $this->productModel->find($id);
            if (!$product) {
                return redirect()->to('/products')->with('error', 'Produk tidak ditemukan.');
            }

            $data = [
                'name'     => $this->request->getPost('name'),
                'category' => $this->request->getPost('category'),
                'price'    => $this->request->getPost('price'), // Pastikan sudah berupa angka murni
                'stock'    => $this->request->getPost('stock'),
            ];

            $file = $this->request->getFile('image');
            if ($file && $file->isValid() && !$file->hasMoved()) {
                $imageName = $file->getRandomName();
                $data['image'] = $imageName;
            }

            if (!$this->productModel->update($id, $data)) {
                return redirect()->back()->withInput()->with('errors', $this->productModel->errors());
            }

            if ($file && $file->isValid() && !$file->hasMoved()) {
                $file->move(ROOTPATH . 'public/uploads', $imageName);
                if ($product['image'] && file_exists(ROOTPATH . 'public/uploads/' . $product['image'])) {
                    unlink(ROOTPATH . 'public/uploads/' . $product['image']);
                }
            }

            return redirect()->to('/products')->with('success', 'Data produk berhasil diperbarui.');
        } catch (\Exception $e) {
            log_message('error', "Gagal menyimpan produk baru. Alasan System Error: " . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan sistem internal: ' . $e->getMessage());
        }
    }


    public function delete($id = null)
    {
        $product = $this->productModel->find($id);
        if ($product) {
    
            if ($product['image'] && file_exists(ROOTPATH . 'public/uploads/' . $product['image'])) {
                unlink(ROOTPATH . 'public/uploads/' . $product['image']);
            }
            $this->productModel->delete($id);
            log_message('info', "Product ID {$id} successfully deleted.");
            return redirect()->to('/products')->with('success', 'Produk berhasil dihapus.');
        }
        
        return redirect()->to('/products')->with('error', 'Produk tidak ditemukan.');
    }
}
