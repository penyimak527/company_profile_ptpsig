<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->helper('url');
	}

	public function index()
	{
		$data['title'] = 'PT Pyramidsoft Indonesia Group';
		$data['whatsapp'] = 'https://api.whatsapp.com/send?phone=6285157720203';
		$data['email'] = 'marketing@ptpsig.com';
		$data['phone'] = '+62 851 5772 0203';

		$data['services'] = array(
			array(
				'title' => 'Konsultasi Profesional',
				'description' => 'Merancang strategi digital yang efektif dan memilih teknologi yang tepat untuk kebutuhan bisnis.',
				'image' => 'service-1.jpg',
				'icon' => 'service-icon-1.png'
			),
			array(
				'title' => 'Pengembangan Kustom',
				'description' => 'Solusi aplikasi web dan mobile yang dirancang sesuai proses kerja dan target pertumbuhan bisnis.',
				'image' => 'service-2.jpg',
				'icon' => 'service-icon-2.png'
			),
			array(
				'title' => 'Integrasi Sistem',
				'description' => 'Menghubungkan berbagai sistem dan aplikasi dalam satu platform yang lebih efisien.',
				'image' => 'service-3.jpg',
				'icon' => 'service-icon-3.png'
			)
		);

		$data['strengths'] = array(
			array('title' => 'Pendekatan Strategis', 'description' => 'Kombinasi pemahaman bisnis dan teknologi untuk menghasilkan nilai maksimal.'),
			array('title' => 'Solusi Kustom', 'description' => 'Aplikasi dibuat sesuai kebutuhan, alur kerja, dan skala bisnis Anda.'),
			array('title' => 'Pengalaman Pengguna', 'description' => 'Fokus pada kenyamanan, performa, keamanan, dan kemudahan penggunaan.')
		);

		$data['solutions'] = array(
			array('title' => 'Sistem ERP Kustom', 'description' => 'Mengintegrasikan proses operasional perusahaan dalam satu platform.'),
			array('title' => 'Sistem POS', 'description' => 'Aplikasi kasir mobile untuk penjualan, stok, dan laporan otomatis.'),
			array('title' => 'Digitalisasi Sekolah', 'description' => 'Sistem informasi sekolah dengan presensi, pembayaran, dan dompet digital.'),
			array('title' => 'Ecommerce dan Website Marketing', 'description' => 'Platform penjualan digital dan company profile yang informatif.')
		);

		$data['portfolio'] = array('SD Kreatif', 'Pos Pabrik', 'Homestay Probolinggo', 'Iraq', 'EL Store', 'Abylal');
		$data['clients'] = array('Orzora', 'Fashion Store', 'Think Plus', 'Ryo Digital Printing', 'SMKN 1 Lumajang', 'SD Kreatif Muhammadiyah');
		$data['technologies'] = array('Mobile Development', 'Web Development', 'Cloud Development', 'Payment Integration');

		$this->load->view('template/header', $data);
		$this->load->view('home', $data);
		$this->load->view('template/footer', $data);
	}
}
