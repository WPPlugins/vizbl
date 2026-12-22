/* WooCommerce → Vizbl: the frame follows the window's height, so the admin scrolls in one place, inside the frame (VZ-2622). */
(function () {
	var f = document.getElementById('vizbl-button-frame');
	if (!f) {
		return;
	}
	function fit() {
		var top = f.getBoundingClientRect().top + window.scrollY;
		f.style.height = Math.max(320, Math.floor(window.innerHeight - top)) + 'px';
	}
	fit();
	window.addEventListener('resize', fit);
})();
