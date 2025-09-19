<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">

	<title>@yield('title') | Khodiyar Jewellers</title>
	<meta name="description" content="Khodiyar Jewellers offers hallmarked gold, diamond, and bridal jewellery in Rajkot. Explore our exclusive collection crafted with love and tradition.">
	<meta name="keywords" content="Khodiyar Jewellers, Gold Jewellery, Diamond Jewellery, Bridal Jewellery, Rajkot Jewellers, Hallmarked Gold, Custom Jewellery">
	<meta name="robots" content="index, follow">
	<meta name="author" content="Khodiyar Jewellers">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">


	<meta property="og:title" content="Khodiyar Jewellers - Gold, Diamond & Bridal Jewellery">
	<meta property="og:description" content="Discover timeless elegance at Khodiyar Jewellers. Hallmarked gold, diamond & bridal jewellery crafted with precision in Rajkot.">
	<meta property="og:image" content="{{ asset('images/og-image.jpg') }}">
	<meta property="og:url" content="{{ url()->current() }}">
	<meta property="og:type" content="website">

	{{-- Favicon --}}
    <link rel="icon" href="{{ asset('images/favicon.ico') }}" type="image/x-icon">

	<!-- Fonts & Icons -->
	<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins&display=swap" rel="stylesheet">
	<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

	<!-- Bootstrap & Custom CSS -->
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<link href="{{ asset('css/style.css') }}" rel="stylesheet">

	{{-- Structured Data --}}
	@verbatim
	<script type="application/ld+json">
	{
		"@context": "https://schema.org",
		"@type": "JewelryStore",
		"name": "Khodiyar Jewellers",
		"image": "{{ asset('images/logo.png') }}",
		"url": "{{ url('/') }}",
		"telephone": "+91 96871 31884",
		"address": {
			"@type": "PostalAddress",
			"streetAddress": "Opposite Pani no Ghoda, near Balak Hanuman Chowk, Pedak Road",
			"addressLocality": "Rajkot",
			"addressRegion": "Gujarat",
			"postalCode": "360003",
			"addressCountry": "IN"
		},
		"sameAs": [
			"https://www.instagram.com/khodiyar.jewellers/",
			"https://www.facebook.com/khodiyarjewellersrajkot/"
		]
	}
	</script>
	@endverbatim
</head>

<body>
  	@include('layouts.header')

	<main class="pt-5">
		@yield('content')
	</main>

  	@include('layouts.footer')

	<!-- JS Scripts -->
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
	<script src="{{ asset('js/app.js') }}"></script>
	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

	<script>
	$(document).ready(function () {
		/* ======================
		Hide Success Alert
		====================== */
		setTimeout(function () {
			$('.alert-success').fadeOut();
		}, 5000);

		/* ======================
		Contact Form Submit (AJAX)
		====================== */
		$('#contactForm').on('submit', function (e) {
			e.preventDefault();

			let form = $(this);
			let formData = new FormData(this);
			let msgBox = $('#contact-msg');

			msgBox.removeClass().text('Sending...');

			$.ajax({
				url: "{{ route('contact.submit') }}",
				type: "POST",
				data: formData,
				contentType: false,
				processData: false,
				headers: {
					'X-CSRF-TOKEN': '{{ csrf_token() }}'
				},
				success: function (response) {
					msgBox.removeClass().addClass('alert-success').text(response.message);
					form[0].reset();
				},
				error: function (xhr) {
					let errorMessage = 'Something went wrong. Please try again.';
					if (xhr.responseJSON && xhr.responseJSON.message) {
						errorMessage = xhr.responseJSON.message;
					}
					msgBox.removeClass().addClass('alert-error').text(errorMessage);
				},
				complete: function () {
					setTimeout(() => msgBox.addClass('hidden'), 5000);
				}
			});
		});

		/* ======================
		Smooth Scroll
		====================== */
		$('a[href^="#"]').on('click', function (e) {
			const target = $(this).attr('href');
			const $el = $(target);
			if ($el.length) {
				e.preventDefault();
				$('html, body').animate({
					scrollTop: $el.offset().top - 80 // adjust if header is fixed
				}, 600);
			}
		});

		/* ======================
		Hero Slider (jQuery Version)
		====================== */
		const $slides = $(".slide");
		const $dotsContainer = $(".slider-dots");
		let currentIndex = 0;
		let slideInterval;

		// Create dots dynamically
		$slides.each(function (index) {
			$("<button>")
				.toggleClass("active", index === 0)
				.on("click", function () {
					goToSlide(index);
				})
				.appendTo($dotsContainer);
		});

		const $dots = $dotsContainer.find("button");

		function goToSlide(index) {
			$slides.removeClass("active").eq(index).addClass("active");
			$dots.removeClass("active").eq(index).addClass("active");
			currentIndex = index;
			resetInterval();
		}

		function nextSlide() {
			goToSlide((currentIndex + 1) % $slides.length);
		}

		function resetInterval() {
			clearInterval(slideInterval);
			slideInterval = setInterval(nextSlide, 5000);
		}

		// Initialize
		$slides.eq(0).addClass("active");
		slideInterval = setInterval(nextSlide, 5000);
	});
	</script>


</body>
</html>
