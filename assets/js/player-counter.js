(function () {
	'use strict';

	var counters = document.querySelectorAll('[data-player-counter]');

	if (!counters.length) {
		return;
	}

	function formatNumber(value) {
		return value.toLocaleString();
	}

	counters.forEach(function (counter) {
		var target = parseInt(counter.getAttribute('data-target'), 10);
		var start = parseInt(counter.getAttribute('data-start'), 10);

		if (!Number.isFinite(target) || target < 0) {
			return;
		}
		if (!Number.isFinite(start) || start < 0 || target < start) {
			start = Math.min(10, target);
		}

		if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
			counter.textContent = formatNumber(target);
			return;
		}

		var duration = 850;
		var animationStart = null;
		counter.textContent = formatNumber(start);

		function animate(timestamp) {
			if (animationStart === null) {
				animationStart = timestamp;
			}

			var progress = Math.min((timestamp - animationStart) / duration, 1);
			var easedProgress = 1 - Math.pow(1 - progress, 3);
			var current = Math.round(start + (target - start) * easedProgress);

			counter.textContent = formatNumber(current);

			if (progress < 1) {
				window.requestAnimationFrame(animate);
			}
		}

		window.requestAnimationFrame(animate);
	});
}());
