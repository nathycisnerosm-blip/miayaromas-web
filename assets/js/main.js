(function () {
	'use strict';
	/* Menú móvil */
	var toggle = document.querySelector('.nav-toggle');
	var nav = document.getElementById('menu-principal');
	if (toggle && nav) {
		toggle.addEventListener('click', function () {
			var open = document.body.classList.toggle('nav-open');
			toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		});
		nav.querySelectorAll('.has-sub > a').forEach(function (a) {
			a.addEventListener('click', function (e) {
				if (window.innerWidth <= 900 && !a.parentNode.classList.contains('is-open')) {
					e.preventDefault();
					a.parentNode.classList.add('is-open');
				}
			});
		});
	}
	/* Carrusel de portada */
	var slides = document.querySelectorAll('.hero__slide');
	var dots = document.querySelectorAll('.hero__dots button');
	if (slides.length > 1) {
		var cur = 0, timer;
		var go = function (n) {
			slides[cur].classList.remove('is-active');
			dots[cur].classList.remove('is-active');
			cur = (n + slides.length) % slides.length;
			slides[cur].classList.add('is-active');
			dots[cur].classList.add('is-active');
		};
		var start = function () { timer = setInterval(function () { go(cur + 1); }, 7000); };
		dots.forEach(function (d, i) {
			d.addEventListener('click', function () { clearInterval(timer); go(i); start(); });
		});
		if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) { start(); }
	}
	/* Galería de la ficha */
	var main = document.getElementById('mia-main-img');
	document.querySelectorAll('.product__thumbs button').forEach(function (b) {
		b.addEventListener('click', function () {
			if (!main) { return; }
			main.removeAttribute('srcset');
			main.removeAttribute('sizes');
			main.src = b.getAttribute('data-full');
			document.querySelectorAll('.product__thumbs button').forEach(function (x) { x.classList.remove('is-active'); });
			b.classList.add('is-active');
		});
	});
})();
