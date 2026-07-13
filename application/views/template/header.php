<!doctype html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta http-equiv="x-ua-compatible" content="ie=edge">
	<meta name="description" content="PT Pyramidsoft Indonesia Group menyediakan solusi transformasi dan digitalisasi bisnis melalui pengembangan aplikasi web dan mobile.">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

	<title><?= $title; ?></title>

	<link rel="shortcut icon" href="<?= base_url('assets/images/favicon.png'); ?>" type="image/png">
	<link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.min.css'); ?>">
	<link rel="stylesheet" href="<?= base_url('assets/css/font-awesome.min.css'); ?>">
	<link rel="stylesheet" href="<?= base_url('assets/css/animate.min.css'); ?>">
	<link rel="stylesheet" href="<?= base_url('assets/css/magnific-popup.css'); ?>">
	<link rel="stylesheet" href="<?= base_url('assets/css/slick.css'); ?>">
	<link rel="stylesheet" href="<?= base_url('assets/css/default.css'); ?>">
	<link rel="stylesheet" href="<?= base_url('assets/css/style.css'); ?>?v=20260713-5">
</head>

<body>
	<div class="preloader">
		<div class="lds-ellipsis">
			<span></span>
			<span></span>
			<span></span>
		</div>
	</div>

	<div class="search-popup">
		<button class="close-search style-two"><span class="fal fa-times"></span></button>
		<button class="close-search"><span class="fal fa-long-arrow-up"></span></button>
		<form method="post" action="#">
			<div class="form-group">
				<input type="search" name="search-field" value="" placeholder="Cari Solusi" required="">
				<button type="submit"><i class="fal fa-search"></i></button>
			</div>
		</form>
	</div>

	<div class="off_canvars_overlay"></div>
	<div class="offcanvas_menu">
		<div class="container-fluid">
			<div class="row">
				<div class="col-12">
					<div class="offcanvas_menu_wrapper">
						<div class="canvas_close">
							<a href="javascript:void(0)"><i class="fa fa-times"></i></a>
						</div>
						<div class="offcanvas-social">
							<ul class="text-center">
								<li><a href="#"><i class="fab fa-instagram"></i></a></li>
								<li><a href="#"><i class="fab fa-tiktok"></i></a></li>
								<li><a href="<?= $whatsapp; ?>"><i class="fab fa-whatsapp"></i></a></li>
							</ul>
						</div>
						<div id="menu" class="text-left">
							<ul class="offcanvas_main_menu">
								<li><a href="#beranda">Beranda</a></li>
								<li><a href="#tentang">Tentang</a></li>
								<li><a href="#layanan">Layanan</a></li>
								<li><a href="#solusi">Solusi</a></li>
								<li><a href="#portofolio">Portofolio</a></li>
								<li><a href="#kontak">Kontak</a></li>
							</ul>
						</div>
						<div class="offcanvas_footer">
							<span><a href="mailto:<?= $email; ?>"><i class="fa fa-envelope-o"></i> <?= $email; ?></a></span>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<section class="infetech-header-area header-sticky">
		<div class="header-wrapper">
			<div class="templates-logo">
				<a href="<?= base_url(); ?>" class="psig-logo-text">PTPSIG<span>Pyramidsoft Indonesia Group</span></a>
			</div>
			<div class="header-box">
				<div class="header-topbar">
					<div class="row g-0 align-items-center">
						<div class="col-lg-6">
							<div class="header-topbar-text">
								<p>Solusi transformasi dan digitalisasi bisnis</p>
							</div>
						</div>
						<div class="col-lg-6">
							<div class="header-topbar-info-wrapper">
								<div class="header-topbar-info">
									<ul>
										<li><i class="fas fa-envelope"></i> <?= $email; ?></li>
										<li><i class="fas fa-clock"></i> Konsultasi dan pengembangan sistem</li>
									</ul>
								</div>
								<div class="header-topbar-social">
									<ul>
										<li><i class="fab fa-instagram"></i></li>
										<li><i class="fab fa-tiktok"></i></li>
										<li><i class="fab fa-whatsapp"></i></li>
									</ul>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="header-main-nav">
					<div class="header-main-nav-box">
						<ul>
							<li><a href="#beranda">Beranda</a></li>
							<li><a href="#tentang">Tentang</a></li>
							<li><a href="#layanan">Layanan</a></li>
							<li><a href="#solusi">Solusi</a></li>
							<li><a href="#portofolio">Portofolio</a></li>
							<li><a href="#kontak">Kontak</a></li>
						</ul>
					</div>
					<div class="header-main-info">
						<div class="header-mini-btn">
							<ul>
								<li><a class="search-box-btn" href="#"><i class="fal fa-search"></i></a></li>
								<li><a class="toggle-bar canvas_open" href="#"><i class="fal fa-bars"></i></a></li>
							</ul>
						</div>
						<div class="header-main-info-contact">
							<div class="icon">
								<img src="<?= base_url('assets/images/icon/phone.svg'); ?>" alt="">
							</div>
							<div class="content">
								<span>Hubungi Kami</span>
								<a href="<?= $whatsapp; ?>"><?= $phone; ?></a>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
