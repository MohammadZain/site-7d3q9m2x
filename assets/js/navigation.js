(function () {
	'use strict';

	var button = document.querySelector('.menu-toggle');
	var navigation = document.querySelector('#primary-navigation');

	if (!button || !navigation) {
		return;
	}

	button.addEventListener('click', function () {
		var isOpen = button.getAttribute('aria-expanded') === 'true';
		button.setAttribute('aria-expanded', String(!isOpen));
		navigation.classList.toggle('is-open', !isOpen);
	});

	navigation.addEventListener('click', function (event) {
		if (event.target.closest('a')) {
			button.setAttribute('aria-expanded', 'false');
			navigation.classList.remove('is-open');
		}
	});
}());
