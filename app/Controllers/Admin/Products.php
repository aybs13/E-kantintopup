<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProductModel;

class Products extends BaseController
{
    private const UPLOADS = FCPATH . 'uploads';

    public function new()
    {
        return view('admin/product_form', ['title' => 'Tambah produk', 'product' => null]);
    }

    public function create()
    {
        if (! $this->validate($this->rules(true))) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        (new ProductModel())->insert([
            'product_name' => trim((string) $this->request->getPost('product_name')),
            'price'        => (int) $this->request->getPost('price'),
            'image'        => $this->storeImage(),
        ]);

        return redirect()->to('admin')->with('message', 'Produk ditambahkan.');
    }

    public function edit(int $id)
    {
        $product = (new ProductModel())->find($id);

        if ($product === null) {
            return redirect()->to('admin')->with('error', 'Produk tidak ditemukan.');
        }

        return view('admin/product_form', ['title' => 'Ubah produk', 'product' => $product]);
    }

    public function update(int $id)
    {
        $model   = new ProductModel();
        $product = $model->find($id);

        if ($product === null) {
            return redirect()->to('admin')->with('error', 'Produk tidak ditemukan.');
        }

        if (! $this->validate($this->rules(false))) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'product_name' => trim((string) $this->request->getPost('product_name')),
            'price'        => (int) $this->request->getPost('price'),
        ];

        $image = $this->storeImage();
        if ($image !== null) {
            $this->deleteImage($product['image']);
            $data['image'] = $image;
        }

        $model->update($id, $data);

        return redirect()->to('admin')->with('message', 'Produk diperbarui.');
    }

    public function delete(int $id)
    {
        $model   = new ProductModel();
        $product = $model->find($id);

        if ($product !== null) {
            $model->delete($id);
            $this->deleteImage($product['image']);
        }

        return redirect()->to('admin')->with('message', 'Produk dihapus.');
    }

    private function rules(bool $imageRequired): array
    {
        $image = 'is_image[image]|mime_in[image,image/jpeg,image/png,image/webp]|max_size[image,2048]';

        return [
            'product_name' => 'required|max_length[120]',
            'price'        => 'required|is_natural_no_zero|less_than_equal_to[10000000]',
            'image'        => $imageRequired ? 'uploaded[image]|' . $image : 'permit_empty|' . $image,
        ];
    }

    private function storeImage(): ?string
    {
        $file = $this->request->getFile('image');

        if ($file === null || ! $file->isValid() || $file->hasMoved()) {
            return null;
        }

        $name = $file->getRandomName();
        $file->move(self::UPLOADS, $name);

        return $name;
    }

    private function deleteImage(?string $name): void
    {
        $path = self::UPLOADS . DIRECTORY_SEPARATOR . basename((string) $name);

        if ($name && is_file($path)) {
            unlink($path);
        }
    }
}
