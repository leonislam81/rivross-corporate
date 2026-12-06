(function () {
	'use strict';

	var configs = [
		{
			forms: ['.property-filters__form'],
			targets: ['.property-filters', '.property-content'],
			externalSelects: ['.property-list-heading select'],
			links: ['.property-sidebar__panel a']
		},
		{
			forms: ['.projects-selects'],
			targets: ['.projects-filters', '.projects-sections'],
			links: ['.projects-status a', '.projects-group__heading a']
		},
		{
			forms: [],
			targets: ['.services-hero--catalogue', '.services-page--catalogue'],
			links: ['.services-category-nav a']
		},
		{
			forms: ['.news-search'],
			targets: ['.news-archive'],
			links: ['.news-category', '.news-card__category', '.news-pagination a']
		},
		{
			forms: ['.events-search'],
			targets: ['.events-filters', '.events-content'],
			links: ['.events-category', '.events-pagination a', '.event-calendar__nav a']
		}
	];

	var activeController = null;
	var requestSequence = 0;
	var inputTimers = new WeakMap();
	var liveRegion = null;

	function matchesClosest(element, selectors) {
		if (!element || !selectors) {
			return null;
		}

		for (var index = 0; index < selectors.length; index += 1) {
			var match = element.closest(selectors[index]);
			if (match) {
				return match;
			}
		}

		return null;
	}

	function configForForm(form) {
		return configs.find(function (config) {
			return matchesClosest(form, config.forms) === form;
		}) || null;
	}

	function configForControl(control) {
		return configs.find(function (config) {
			return matchesClosest(control, config.forms) || matchesClosest(control, config.externalSelects);
		}) || null;
	}

	function configForLink(link) {
		return configs.find(function (config) {
			return matchesClosest(link, config.links);
		}) || null;
	}

	function getLiveRegion() {
		if (!liveRegion) {
			liveRegion = document.createElement('div');
			liveRegion.className = 'screen-reader-text';
			liveRegion.id = 'rivross-live-search-status';
			liveRegion.setAttribute('role', 'status');
			liveRegion.setAttribute('aria-live', 'polite');
			liveRegion.setAttribute('aria-atomic', 'true');
			document.body.appendChild(liveRegion);
		}

		return liveRegion;
	}

	function getTargets(config) {
		return config.targets.map(function (selector) {
			return document.querySelector(selector);
		});
	}

	function clearPaging(url) {
		['paged', 'page', 'news_page', 'event_page'].forEach(function (key) {
			url.searchParams.delete(key);
		});
	}

	function urlFromForm(form) {
		var url = new URL(form.action || window.location.href, window.location.href);
		var data = new FormData(form);
		var keys = new Set();

		data.forEach(function (value, key) {
			keys.add(key);
		});
		keys.forEach(function (key) {
			url.searchParams.delete(key);
		});

		data.forEach(function (value, key) {
			if (typeof value === 'string' && value !== '') {
				url.searchParams.append(key, value);
			}
		});

		clearPaging(url);
		url.hash = '';
		return url;
	}

	function getFocusState(config) {
		var active = document.activeElement;
		var targets = getTargets(config).filter(Boolean);
		var inside = targets.some(function (target) {
			return target.contains(active);
		});

		if (!inside) {
			return null;
		}

		return {
			tagName: active.tagName,
			type: active.type || '',
			id: active.id,
			name: active.getAttribute('name'),
			href: active.tagName === 'A' ? active.href : '',
			value: typeof active.value === 'string' ? active.value : null,
			start: typeof active.selectionStart === 'number' ? active.selectionStart : null,
			end: typeof active.selectionEnd === 'number' ? active.selectionEnd : null
		};
	}

	function hasUnsentSearchChanges(config, url) {
		var active = document.activeElement;
		if (!active || active.type !== 'search' || !active.name) {
			return false;
		}

		var insideTargets = getTargets(config).some(function (target) {
			return target && target.contains(active);
		});
		return insideTargets && (url.searchParams.get(active.name) || '') !== active.value;
	}

	function restoreFocus(state, config) {
		if (!state) {
			return;
		}

		var candidate = state.id ? document.getElementById(state.id) : null;
		if (!candidate && state.name) {
			config.targets.some(function (selector) {
				var target = document.querySelector(selector);
				candidate = target ? target.querySelector('[name="' + CSS.escape(state.name) + '"]') : null;
				return Boolean(candidate);
			});
		}
		if (!candidate && state.href) {
			config.targets.some(function (selector) {
				var target = document.querySelector(selector);
				var links = target ? Array.from(target.querySelectorAll('a')) : [];
				candidate = links.find(function (link) {
					return link.href === state.href;
				}) || null;
				return Boolean(candidate);
			});
		}

		if (!candidate) {
			return;
		}

		if (state.value !== null && 'value' in candidate) {
			candidate.value = state.value;
		}
		candidate.focus({ preventScroll: true });
		if (state.start !== null && typeof candidate.setSelectionRange === 'function') {
			candidate.setSelectionRange(state.start, state.end);
		}
	}

	function navigate(url, config, addHistory) {
		var requestedUrl = new URL(url.href || url, window.location.href);
		var currentTargets = getTargets(config);
		if (currentTargets.some(function (target) { return !target; })) {
			window.location.assign(requestedUrl.href);
			return;
		}

		var focusState = getFocusState(config);
		var sequence = ++requestSequence;
		if (activeController) {
			activeController.abort();
		}
		activeController = new AbortController();
		var controller = activeController;

		currentTargets.forEach(function (target) {
			target.classList.add('is-ajax-searching');
			target.setAttribute('aria-busy', 'true');
		});
		getLiveRegion().textContent = 'Updating results…';

		window.fetch(requestedUrl.href, {
			method: 'GET',
			credentials: 'same-origin',
			cache: 'no-store',
			headers: {
				'Accept': 'text/html',
				'X-Requested-With': 'XMLHttpRequest'
			},
			signal: controller.signal
		})
			.then(function (response) {
				if (!response.ok) {
					throw new Error('Search request failed.');
				}
				return response.text();
			})
			.then(function (html) {
				if (sequence !== requestSequence) {
					return;
				}
				if (hasUnsentSearchChanges(config, requestedUrl)) {
					return;
				}

				var parsed = new DOMParser().parseFromString(html, 'text/html');
				var replacements = config.targets.map(function (selector) {
					return parsed.querySelector(selector);
				});
				if (replacements.some(function (target) { return !target; })) {
					throw new Error('Search results could not be read.');
				}

				var latestFocusState = getFocusState(config) || focusState;
				currentTargets.forEach(function (target, index) {
					target.replaceWith(replacements[index]);
				});
				if (addHistory && requestedUrl.href !== window.location.href) {
					window.history.pushState({ rivrossLiveSearch: true }, '', requestedUrl.href);
				}
				restoreFocus(latestFocusState, config);
				getLiveRegion().textContent = 'Results updated.';
			})
			.catch(function (error) {
				if (error.name === 'AbortError' || sequence !== requestSequence) {
					return;
				}
				window.location.assign(requestedUrl.href);
			})
			.finally(function () {
				if (sequence !== requestSequence) {
					return;
				}
				getTargets(config).filter(Boolean).forEach(function (target) {
					target.classList.remove('is-ajax-searching');
					target.removeAttribute('aria-busy');
				});
				activeController = null;
			});
	}

	function submitForm(form, config) {
		var currentForm = form && form.isConnected ? form : document.querySelector(config.forms.join(', '));
		if (!currentForm) {
			return;
		}
		Array.from(currentForm.querySelectorAll('input[type="search"]')).forEach(function (field) {
			window.clearTimeout(inputTimers.get(field));
		});
		navigate(urlFromForm(currentForm), config, true);
	}

	document.addEventListener('submit', function (event) {
		var form = event.target;
		var config = configForForm(form);
		if (!config) {
			return;
		}
		event.preventDefault();
		submitForm(form, config);
	});

	document.addEventListener('change', function (event) {
		var control = event.target;
		var config = configForControl(control);
		if (!config || control.tagName !== 'SELECT') {
			return;
		}

		var form = matchesClosest(control, config.forms);
		if (form) {
			submitForm(form, config);
			return;
		}

		if (control.value) {
			navigate(new URL(control.value, window.location.href), config, true);
		}
	});

	document.addEventListener('input', function (event) {
		var field = event.target;
		if (field.type !== 'search') {
			return;
		}
		var form = field.closest('form');
		var config = form && configForForm(form);
		if (!config) {
			return;
		}

		window.clearTimeout(inputTimers.get(field));
		inputTimers.set(field, window.setTimeout(function () {
			inputTimers.delete(field);
			submitForm(form, config);
		}, 350));
	});

	document.addEventListener('click', function (event) {
		if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
			return;
		}
		var clickTarget = event.target && event.target.closest ? event.target : event.target.parentElement;
		var link = clickTarget && clickTarget.closest ? clickTarget.closest('a[href]') : null;
		var config = configForLink(link);
		if (!link || !config || link.target === '_blank') {
			return;
		}
		var url = new URL(link.href, window.location.href);
		if (url.origin !== window.location.origin) {
			return;
		}
		var activeSearch = document.activeElement;
		var activeSearchIsInConfig = activeSearch && activeSearch.type === 'search' && activeSearch.name && getTargets(config).some(function (target) {
			return target && target.contains(activeSearch);
		});
		if (activeSearchIsInConfig) {
			if (activeSearch.value) {
				url.searchParams.set(activeSearch.name, activeSearch.value);
			} else {
				url.searchParams.delete(activeSearch.name);
			}
		}
		event.preventDefault();
		navigate(url, config, true);
	});

	window.addEventListener('popstate', function () {
		var config = configs.find(function (item) {
			return item.targets.every(function (selector) {
				return document.querySelector(selector);
			});
		});
		if (config) {
			navigate(window.location.href, config, false);
		}
	});
})();
