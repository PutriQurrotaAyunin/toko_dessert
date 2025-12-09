<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\OrderModel;
use App\Models\ProductModel;
use CodeIgniter\HTTP\ResponseInterface;

class OrderController extends BaseController
{
    protected $orderModel;
    protected $productModel;

    public function __construct()
    {
        $this->orderModel = new OrderModel();
        $this->productModel = new ProductModel();
    }

    public function index()
    {
        return redirect()->to('/cart');
    }

    public function addToCart()
    {
        $productId = $this->request->getPost('product_id');
        $quantity = $this->request->getPost('quantity') ?? 1;
        $notes = $this->request->getPost('notes');

        $product = $this->productModel->find($productId);
        if (!$product) {
            return redirect()->back()->with('error', 'Produk tidak ditemukan');
        }

        $cart = session()->get('cart') ?? [];

        // cek kalo produk dah ada di keranjang
        $found = false;
        foreach ($cart as &$item) {
            if ($item['id'] == $productId) {
                $item['quantity'] += $quantity;
                $item['notes'] = $notes;
                $found = true;
                break;
            }
        }

        if (!$found) {
            $cart[] = [
                'id' => $product['id'],
                'name' => $product['name'],
                'price' => $product['price'],
                'quantity' => $quantity,
                'notes' => $notes,
            ];
        }

        session()->set('cart', $cart);

        return redirect()->to('/cart')->with('success', 'Produk berhasil ditambahkan ke keranjang');
    }

    public function viewCart()
    {
        $cart = session()->get('cart') ?? [];
        $total = 0;

        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        $data = [
            'title' => 'Keranjang Belanja - Sweet Delights',
            'cart' => $cart,
            'total' => $total,
        ];

        return view('cart', $data);
    }

    public function updateCart()
    {
        $quantities = $this->request->getPost('quantity');
        $cart = session()->get('cart') ?? [];

        foreach ($quantities as $index => $quantity) {
            if (isset($cart[$index])) {
                $cart[$index]['quantity'] = max(1, (int)$quantity);
            }
        }

        session()->set('cart', $cart);

        return redirect()->to('/cart')->with('success', 'Keranjang berhasil diperbarui');
    }

    public function removeFromCart($index)
    {
        $cart = session()->get('cart') ?? [];

        if (isset($cart[$index])) {
            unset($cart[$index]);
            $cart = array_values($cart); // Reindex array
        }

        session()->set('cart', $cart);

        return redirect()->to('/cart')->with('success', 'Produk berhasil dihapus dari keranjang');
    }

    public function checkout()
    {
        $cart = session()->get('cart') ?? [];

        if (empty($cart)) {
            return redirect()->to('/cart')->with('error', 'Keranjang kosong');
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        if ($this->request->getMethod() === 'POST') {
            $validation = \Config\Services::validation();

            $rules = [
                'customer_name' => 'required|min_length[2]',
                'customer_email' => 'required|valid_email',
                'customer_phone' => 'required|min_length[10]',
            ];

            if (!$this->validate($rules)) {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }

            $orderData = [
                'customer_name' => $this->request->getPost('customer_name'),
                'customer_email' => $this->request->getPost('customer_email'),
                'customer_phone' => $this->request->getPost('customer_phone'),
                'total_amount' => $total,
                'status' => 'pending',
                'notes' => $this->request->getPost('notes'),
            ];

            $orderId = $this->orderModel->createOrder($orderData, $cart);

            if ($orderId) {
                session()->remove('cart');
                return redirect()->to('/cashier/' . $orderId)->with('success', 'Pesanan berhasil dibuat! Silakan lakukan pembayaran ke kasir di toko kami.');
            } else {
                return redirect()->back()->with('error', 'Gagal membuat pesanan. Silakan coba lagi.');
            }
        }

        $data = [
            'title' => 'Checkout - Sweet Delights',
            'cart' => $cart,
            'total' => $total,
        ];

        return view('checkout', $data);
    }

    public function cashier($orderId)
    {
        $order = $this->orderModel->find($orderId);
        if (!$order) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $orderItems = $this->orderModel->getOrderItems($orderId);

        if ($this->request->getMethod() === 'POST') {
            $action = $this->request->getPost('action');

            if ($action === 'confirm') {
                $this->orderModel->update($orderId, ['status' => 'confirmed']);
                return redirect()->back()->with('success', 'Pesanan dikonfirmasi');
            } elseif ($action === 'pay') {
                $this->orderModel->update($orderId, ['status' => 'paid']);
                return redirect()->back()->with('success', 'Pembayaran berhasil');
            }
        }

        $data = [
            'title' => 'Kasir - Sweet Delights',
            'order' => $order,
            'orderItems' => $orderItems,
        ];

        return view('cashier', $data);
    }
}
