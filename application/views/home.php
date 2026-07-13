<section id="beranda" class="infetech-banner-area infetech-banner-slide">
	<div class="infetech-banner-slide-active item-1">
		<div class="item-1"></div>
		<div class="container">
			<div class="row">
				<div class="col-lg-12">
					<div class="infetech-banner-content">
						<h4 class="title" data-animation="fadeInDown" data-delay=".1s">Solusi transformasi digital</h4>
						<h1 data-animation="fadeInLeft" data-delay=".3s">Digitalisasi <img src="<?= base_url('assets/images/banner-icon.png'); ?>" alt=""> <br> Bisnis</h1>
						<a class="main-btn" data-animation="fadeInUp" data-delay=".6s" href="<?= $whatsapp; ?>">Konsultasi Sekarang</a>
						<img class="banner-arrow" data-animation="fadeInRight" data-delay=".9s" src="<?= base_url('assets/images/banner-arrow.png'); ?>" alt="">
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="infetech-banner-slide-active item-2">
		<div class="container">
			<div class="row">
				<div class="col-lg-12">
					<div class="infetech-banner-content">
						<h4 class="title" data-animation="fadeInDown" data-delay=".1s">Pengembangan aplikasi web dan mobile</h4>
						<h1 data-animation="fadeInLeft" data-delay=".3s">Solusi <img src="<?= base_url('assets/images/banner-icon.png'); ?>" alt=""> <br> Kustom</h1>
						<a class="main-btn" data-animation="fadeInUp" data-delay=".6s" href="#layanan">Lihat Layanan</a>
						<img class="banner-arrow" data-animation="fadeInRight" data-delay=".9s" src="<?= base_url('assets/images/banner-arrow.png'); ?>" alt="">
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="infetech-banner-slide-active item-3">
		<div class="container">
			<div class="row">
				<div class="col-lg-12">
					<div class="infetech-banner-content">
						<h4 class="title" data-animation="fadeInDown" data-delay=".1s">Integrasi sistem dan cloud-ready</h4>
						<h1 data-animation="fadeInLeft" data-delay=".3s">Teknologi <img src="<?= base_url('assets/images/banner-icon.png'); ?>" alt=""> <br> Terkini</h1>
						<a class="main-btn" data-animation="fadeInUp" data-delay=".6s" href="#kontak">Hubungi Kami</a>
						<img class="banner-arrow" data-animation="fadeInRight" data-delay=".9s" src="<?= base_url('assets/images/banner-arrow.png'); ?>" alt="">
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<section id="tentang" class="infetech-about-area">
	<div class="container">
		<div class="row">
			<div class="col-lg-6">
				<div class="infetech-about-thumb animated wow fadeInLeft" data-wow-duration="1000ms" data-wow-delay="0ms">
					<img src="<?= base_url('assets/images/about-thumb-1.jpg'); ?>" alt="">
					<img class="thumb" src="<?= base_url('assets/images/about-thumb-2.jpg'); ?>" alt="">
					<div class="about-box">
						<h4 class="title">20 <sup>+</sup></h4>
						<span>Industri dan Bisnis</span>
					</div>
					<img class="about-logo" src="<?= base_url('assets/images/about-logo.png'); ?>" alt="">
				</div>
			</div>
			<div class="col-lg-6">
				<div class="infetech-about-content">
					<span>Tentang Perusahaan</span>
					<h3 class="title">Partner inovasi digital untuk pertumbuhan bisnis Anda.</h3>
					<p>PT Pyramidsoft Indonesia Group bergerak di bidang pengembangan aplikasi web, mobile, dan desain website. Kami membantu bisnis berkembang melalui solusi digital yang strategis, fleksibel, dan mudah digunakan.</p>
					<div class="row">
						<div class="col-md-6">
							<div class="about-card">
								<div class="icon">
									<img src="<?= base_url('assets/images/icon/icon-1.png'); ?>" alt="">
								</div>
								<div class="content">
									<h4 class="title">Web Development</h4>
								</div>
							</div>
						</div>
						<div class="col-md-6">
							<div class="about-card">
								<div class="icon">
									<img src="<?= base_url('assets/images/icon/icon-2.png'); ?>" alt="">
								</div>
								<div class="content">
									<h4 class="title">Mobile Development</h4>
								</div>
							</div>
						</div>
					</div>
					<ul>
						<li><i class="fas fa-check-circle"></i> Pendekatan strategis untuk kebutuhan bisnis.</li>
						<li><i class="fas fa-check-circle"></i> Solusi kustom sesuai alur kerja perusahaan.</li>
						<li><i class="fas fa-check-circle"></i> Fokus pada pengalaman pengguna dan performa.</li>
					</ul>
					<a href="#solusi" class="main-btn">Pelajari Solusi</a>
				</div>
			</div>
		</div>
	</div>
</section>

<section id="layanan" class="infetech-service-area">
	<div class="container">
		<div class="row">
			<?php foreach ($services as $key => $service): ?>
				<div class="col-lg-4 col-md-6">
					<div class="single-infetech-serice-item animated wow fadeInUp" data-wow-duration="1000ms" data-wow-delay="<?= $key * 300; ?>ms">
						<div class="thumb">
							<img src="<?= base_url('assets/images/' . $service['image']); ?>" alt="<?= $service['title']; ?>">
						</div>
						<div class="content">
							<div class="icon">
								<img src="<?= base_url('assets/images/icon/' . $service['icon']); ?>" alt="">
							</div>
							<h3 class="title"><a href="#kontak"><?= $service['title']; ?></a></h3>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section id="solusi" class="infetech-feature-area">
	<div class="container">
		<div class="row align-items-center">
			<div class="col-lg-6">
				<div class="section-title section-title-2">
					<span>Yang Kami Tawarkan</span>
					<h4 class="title">Solusi profesional untuk kebutuhan digital bisnis.</h4>
				</div>
			</div>
			<div class="col-lg-6">
				<div class="section-title pl-100">
					<p>Pyramid menghadirkan solusi perangkat lunak yang fleksibel dan inovatif untuk berbagai industri.</p>
				</div>
			</div>
		</div>
		<div class="row infetech-feature-slide">
			<?php foreach ($solutions as $solution): ?>
				<div class="col-lg-2">
					<div class="single-infetech-feature-item">
						<div class="icon">
							<i class="fal fa-laptop-code"></i>
						</div>
						<div class="content">
							<h4 class="title"><a href="#kontak"><?= $solution['title']; ?></a></h4>
							<p><?= $solution['description']; ?></p>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
			<div class="col-lg-2">
				<div class="single-infetech-feature-item">
					<div class="icon">
						<i class="fal fa-cloud"></i>
					</div>
					<div class="content">
						<h4 class="title"><a href="#kontak">Cloud Development</a></h4>
						<p>Solusi siap berkembang dengan infrastruktur cloud yang handal.</p>
					</div>
				</div>
			</div>
			<div class="col-lg-2">
				<div class="single-infetech-feature-item">
					<div class="icon">
						<i class="fal fa-credit-card"></i>
					</div>
					<div class="content">
						<h4 class="title"><a href="#kontak">Payment Integration</a></h4>
						<p>Integrasi pembayaran untuk transaksi digital yang efisien.</p>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="infetech-cta-area">
	<div class="container">
		<div class="infetech-cta-box animated wow fadeInUp" data-wow-duration="1000ms" data-wow-delay="0ms">
			<div class="row align-items-center">
				<div class="col-lg-9">
					<div class="cta-content">
						<p>Bangun sistem digital yang tepat untuk bisnis Anda.</p>
						<h3 class="title">Mulai dari konsultasi, desain solusi, pengembangan, hingga pemeliharaan.</h3>
					</div>
				</div>
				<div class="col-lg-3">
					<div class="cta-content item-2 text-right">
						<a class="main-btn" href="<?= $whatsapp; ?>">Konsultasi</a>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<section id="portofolio" class="infetech-project-area pt-115">
	<div class="container">
		<div class="row align-items-center mb-55">
			<div class="col-lg-6">
				<div class="section-title">
					<span>Portofolio</span>
					<h4 class="title">Hasil karya terbaik dalam berbagai industri.</h4>
				</div>
			</div>
			<div class="col-lg-6">
				<div class="section-title pl-100">
					<p>Beberapa sistem dan website yang menjadi bagian dari perjalanan transformasi digital klien kami.</p>
				</div>
			</div>
		</div>
	</div>
	<div class="container-fluid pl-160 pr-160">
		<div class="row infetech-project-slide">
			<?php foreach ($portfolio as $key => $project): ?>
				<div class="col-lg-3">
					<div class="single-project-item">
						<img src="<?= base_url('assets/images/project-' . (($key % 4) + 1) . '.jpg'); ?>" alt="<?= $project; ?>">
						<div class="single-project-overlay">
							<h4 class="title"><?= $project; ?></h4>
							<span>Digital Solution</span>
							<a href="#kontak"><i class="fal fa-long-arrow-right"></i></a>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<div class="infetech-sponser-area">
	<div class="container">
		<div class="row infetech-sponser-slide">
			<?php foreach ($clients as $client): ?>
				<div class="col-lg-3">
					<div class="infetech-sponser-item psig-sponser-item">
						<span><?= $client; ?></span>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</div>

<section class="infetech-testimonial-area">
	<div class="container">
		<div class="row">
			<div class="col-lg-12">
				<div class="section-title text-center mb-55">
					<span>Mengapa Pilih Pyramid?</span>
					<h3 class="title">Lebih dari sekadar teknologi.</h3>
				</div>
			</div>
		</div>
		<div class="row infetech-testimonial-slide">
			<?php foreach ($strengths as $strength): ?>
				<div class="col-lg-6">
					<div class="single-testimonial-box">
						<div class="single-testimonial-user">
							<div class="thumb">
								<img src="<?= base_url('assets/images/testimonial-thumb-1.png'); ?>" alt="">
							</div>
							<div class="user-content">
								<h5 class="title"><?= $strength['title']; ?></h5>
								<span>PTPSIG</span>
								<img src="<?= base_url('assets/images/testimonial-shape.png'); ?>" alt="">
							</div>
						</div>
						<div class="single-testimonial-item">
							<ul>
								<li><i class="fas fa-star"></i></li>
								<li><i class="fas fa-star"></i></li>
								<li><i class="fas fa-star"></i></li>
								<li><i class="fas fa-star"></i></li>
								<li><i class="fas fa-star"></i></li>
							</ul>
							<p><?= $strength['description']; ?></p>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="infetech-team-area">
	<div class="container">
		<div class="row align-items-center mb-50">
			<div class="col-lg-6">
				<div class="section-title">
					<span>Teknologi Kami</span>
					<h4 class="title">Teknologi terkini untuk solusi yang handal.</h4>
				</div>
			</div>
			<div class="col-lg-6">
				<div class="section-title pl-100">
					<p>Kami menggunakan teknologi web, mobile, cloud, dan integrasi pembayaran untuk memastikan sistem memiliki performa tinggi dan siap dikembangkan.</p>
				</div>
			</div>
		</div>
		<div class="row">
			<?php foreach ($technologies as $key => $technology): ?>
				<div class="col-lg-3 col-md-6">
					<div class="single-tema-item animated wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="<?= $key * 200; ?>ms">
						<div class="top-line"></div>
						<div class="thumb">
							<img src="<?= base_url('assets/images/team-' . (($key % 4) + 1) . '.jpg'); ?>" alt="<?= $technology; ?>">
						</div>
						<div class="content">
							<h4 class="title"><?= $technology; ?></h4>
							<span>Technology Stack</span>
							<div class="share-icon">
								<i class="fas fa-code"></i>
							</div>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="infetech-video-area">
	<div class="container">
		<div class="row align-items-center">
			<div class="col-lg-7">
				<div class="video-content animated wow fadeInLeft" data-wow-duration="1500ms" data-wow-delay="0ms">
					<div class="play-btn">
						<a class="video-popup" href="#"><i class="fas fa-play"></i></a>
					</div>
					<span>Butuh diskusi kebutuhan sistem?</span>
					<h2 class="title">Hemat waktu dan biaya dengan solusi digital yang tepat sasaran.</h2>
				</div>
			</div>
			<div class="col-lg-5">
				<div class="video-content-wrapper animated wow fadeIn" data-wow-duration="1500ms" data-wow-delay="300ms">
					<div class="video-content-box">
						<div class="item">
							<h4 class="title">20+</h4>
							<span>Industri dan bisnis <br> mempercayai kami</span>
						</div>
					</div>
					<div class="video-content-box item-2 animated wow fadeIn" data-wow-duration="1000ms" data-wow-delay="600ms">
						<div class="item">
							<h4 class="title">4</h4>
							<span>Area solusi <br> digital utama</span>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="video-shape">
		<img src="<?= base_url('assets/images/video-shape.png'); ?>" alt="">
	</div>
</section>

<section class="infetech-blog-area pt-115 pb-120">
	<div class="container">
		<div class="row align-items-center mb-50">
			<div class="col-lg-12">
				<div class="section-title text-center">
					<span>Fokus Solusi</span>
					<h4 class="title">Transformasi digital yang siap diterapkan.</h4>
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-lg-4 col-md-6">
				<div class="single-blog-item animated wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="0ms">
					<div class="thumb">
						<a href="#kontak"><img src="<?= base_url('assets/images/blog-1.jpg'); ?>" alt=""></a>
						<span>ERP</span>
					</div>
					<div class="content">
						<div class="blog-meta">
							<ul>
								<li><i class="fal fa-layer-group"></i> Operasional</li>
								<li><i class="fal fa-shield-check"></i> Aman</li>
							</ul>
							<h4 class="title"><a href="#kontak">Sistem ERP kustom untuk manajemen operasional.</a></h4>
							<a href="#kontak">Konsultasi</a>
						</div>
					</div>
				</div>
			</div>
			<div class="col-lg-4 col-md-6">
				<div class="single-blog-item animated wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="300ms">
					<div class="thumb">
						<a href="#kontak"><img src="<?= base_url('assets/images/blog-2.jpg'); ?>" alt=""></a>
						<span>POS</span>
					</div>
					<div class="content">
						<div class="blog-meta">
							<ul>
								<li><i class="fal fa-cash-register"></i> Penjualan</li>
								<li><i class="fal fa-chart-line"></i> Laporan</li>
							</ul>
							<h4 class="title"><a href="#kontak">Sistem POS untuk penjualan, stok, dan laporan otomatis.</a></h4>
							<a href="#kontak">Konsultasi</a>
						</div>
					</div>
				</div>
			</div>
			<div class="col-lg-4 col-md-6">
				<div class="single-blog-item animated wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="600ms">
					<div class="thumb">
						<a href="#kontak"><img src="<?= base_url('assets/images/blog-3.jpg'); ?>" alt=""></a>
						<span>WEB</span>
					</div>
					<div class="content">
						<div class="blog-meta">
							<ul>
								<li><i class="fal fa-globe"></i> Marketing</li>
								<li><i class="fal fa-shopping-cart"></i> Ecommerce</li>
							</ul>
							<h4 class="title"><a href="#kontak">Ecommerce dan website marketing untuk profil bisnis.</a></h4>
							<a href="#kontak">Konsultasi</a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<section id="kontak" class="infetech-cta-2-area pt-100 pb-100">
	<div class="container">
		<div class="row align-items-center">
			<div class="col-lg-9">
				<div class="cta-content">
					<p>Kami siap membantu pertumbuhan bisnis Anda.</p>
					<h2 class="title">Butuh solusi IT dan digitalisasi bisnis?</h2>
				</div>
			</div>
			<div class="col-lg-3">
				<div class="cta-btn text-right">
					<a class="main-btn" href="<?= $whatsapp; ?>">Hubungi Kami</a>
				</div>
			</div>
		</div>
	</div>
</section>
