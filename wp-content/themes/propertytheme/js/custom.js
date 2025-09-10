/* global wp, jQuery */
/**
 * File custom.js.
 *
 * Combined JavaScript functionality for Property Theme including:
 * - Theme Customizer enhancements
 * - Navigation functionality
 * - Language switching
 * - Mobile menu handling
 * - Sticky header functionality
 */

/**
 * Theme Customizer enhancements for a better user experience.
 * Contains handlers to make Theme Customizer preview reload changes asynchronously.
 */
( function( $ ) {
	// Check if wp and wp.customize exist
	if (typeof wp === 'undefined' || typeof wp.customize === 'undefined') {
		return;
	}
	// Site title and description.
	wp.customize( 'blogname', function( value ) {
		value.bind( function( to ) {
			$( '.site-title a' ).text( to );
		} );
	} );
	wp.customize( 'blogdescription', function( value ) {
		value.bind( function( to ) {
			$( '.site-description' ).text( to );
		} );
	} );

	// Header text color.
	wp.customize( 'header_textcolor', function( value ) {
		value.bind( function( to ) {
			if ( 'blank' === to ) {
				$( '.site-title, .site-description' ).css( {
					clip: 'rect(1px, 1px, 1px, 1px)',
					position: 'absolute',
				} );
			} else {
				$( '.site-title, .site-description' ).css( {
					clip: 'auto',
					position: 'relative',
				} );
				$( '.site-title a, .site-description' ).css( {
					color: to,
				} );
			}
		} );
	} );
}( jQuery ) );

/**
 * Navigation functionality
 * Handles toggling the navigation menu for small screens and enables TAB key
 * navigation support for dropdown menus.
 */
( function() {
	const siteNavigation = document.getElementById( 'site-navigation' );

	// Return early if the navigation doesn't exist.
	if ( ! siteNavigation ) {
		return;
	}

	const button = siteNavigation.getElementsByTagName( 'button' )[ 0 ];

	// Return early if the button doesn't exist.
	if ( 'undefined' === typeof button ) {
		return;
	}

	const menu = siteNavigation.getElementsByTagName( 'ul' )[ 0 ];

	// Hide menu toggle button if menu is empty and return early.
	if ( 'undefined' === typeof menu ) {
		button.style.display = 'none';
		return;
	}

	if ( ! menu.classList.contains( 'nav-menu' ) ) {
		menu.classList.add( 'nav-menu' );
	}

	// Toggle the .toggled class and the aria-expanded value each time the button is clicked.
	button.addEventListener( 'click', function() {
		siteNavigation.classList.toggle( 'toggled' );

		if ( button.getAttribute( 'aria-expanded' ) === 'true' ) {
			button.setAttribute( 'aria-expanded', 'false' );
		} else {
			button.setAttribute( 'aria-expanded', 'true' );
		}
	} );

	// Remove the .toggled class and set aria-expanded to false when the user clicks outside the navigation.
	document.addEventListener( 'click', function( event ) {
		const isClickInside = siteNavigation.contains( event.target );

		if ( ! isClickInside ) {
			siteNavigation.classList.remove( 'toggled' );
			button.setAttribute( 'aria-expanded', 'false' );
		}
	} );

	// Get all the link elements within the menu.
	const links = menu.getElementsByTagName( 'a' );

	// Get all the link elements with children within the menu.
	const linksWithChildren = menu.querySelectorAll( '.menu-item-has-children > a, .page_item_has_children > a' );

	// Toggle focus each time a menu link is focused or blurred.
	for ( const link of links ) {
		link.addEventListener( 'focus', toggleFocus, true );
		link.addEventListener( 'blur', toggleFocus, true );
	}

	// Toggle focus each time a menu link with children receive a touch event.
	for ( const link of linksWithChildren ) {
		link.addEventListener( 'touchstart', toggleFocus, false );
	}

	/**
	 * Sets or removes .focus class on an element.
	 */
	function toggleFocus() {
		if ( event.type === 'focus' || event.type === 'blur' ) {
			let self = this;
			// Move up through the ancestors of the current link until we hit .nav-menu.
			while ( ! self.classList.contains( 'nav-menu' ) ) {
				// On li elements toggle the class .focus.
				if ( 'li' === self.tagName.toLowerCase() ) {
					self.classList.toggle( 'focus' );
				}
				self = self.parentNode;
			}
		}

		if ( event.type === 'touchstart' ) {
			const menuItem = this.parentNode;
			event.preventDefault();
			for ( const link of menuItem.parentNode.children ) {
				if ( menuItem !== link ) {
					link.classList.remove( 'focus' );
				}
			}
			menuItem.classList.toggle( 'focus' );
		}
	}
}() );

/**
 * Language Toggle Functionality
 */
( function() {
	const langButtons = document.querySelectorAll('.lang-btn');
	
	if (langButtons.length === 0) {
		return;
	}
	
	langButtons.forEach(button => {
		button.addEventListener('click', function() {
			// Remove active class from all buttons
			langButtons.forEach(btn => btn.classList.remove('active'));
			
			// Add active class to clicked button
			this.classList.add('active');
			
			// Here you can add logic for actual language switching
			const selectedLang = this.getAttribute('data-lang');
			console.log('Language switched to:', selectedLang);
		});
	});
}() );

/**
 * Mobile Menu Toggle Functionality
 */
( function() {
	const mobileMenuToggle = document.querySelector('.mobile-menu-toggle');
	const mobileMenu = document.querySelector('.mobile-menu');
	const mobileMenuClose = document.querySelector('.mobile-menu-close');
	
	if (!mobileMenuToggle || !mobileMenu) {
		return;
	}
	
	// Toggle mobile menu on button click
	mobileMenuToggle.addEventListener('click', function() {
		mobileMenu.classList.toggle('open');
		
		// Toggle aria-expanded attribute
		const isExpanded = this.getAttribute('aria-expanded') === 'true';
		this.setAttribute('aria-expanded', !isExpanded);
		
		// Animate hamburger lines
		const spans = this.querySelectorAll('span');
		if (mobileMenu.classList.contains('open')) {
			spans[0].style.transform = 'rotate(45deg) translate(5px, 5px)';
			spans[1].style.opacity = '0';
			spans[2].style.transform = 'rotate(-45deg) translate(7px, -6px)';
		} else {
			spans[0].style.transform = 'none';
			spans[1].style.opacity = '1';
			spans[2].style.transform = 'none';
		}
	});
	
	// Function to close mobile menu
	function closeMobileMenu() {
		mobileMenu.classList.remove('open');
		mobileMenuToggle.setAttribute('aria-expanded', 'false');
		
		// Reset hamburger animation
		const spans = mobileMenuToggle.querySelectorAll('span');
		spans[0].style.transform = 'none';
		spans[1].style.opacity = '1';
		spans[2].style.transform = 'none';
	}
	
	// Close mobile menu when clicking close button
	if (mobileMenuClose) {
		mobileMenuClose.addEventListener('click', closeMobileMenu);
	}
	
	// Close mobile menu when clicking on menu links
	const mobileMenuLinks = mobileMenu.querySelectorAll('a');
	mobileMenuLinks.forEach(link => {
		link.addEventListener('click', closeMobileMenu);
	});
	
	// Close mobile menu when clicking outside
	document.addEventListener('click', function(event) {
		if (!mobileMenu.contains(event.target) && !mobileMenuToggle.contains(event.target)) {
			if (mobileMenu.classList.contains('open')) {
				closeMobileMenu();
			}
		}
	});
	
	// Handle mobile language buttons
	const mobileLangButtons = document.querySelectorAll('.mobile-lang-btn');
	
	mobileLangButtons.forEach(button => {
		button.addEventListener('click', function() {
			// Remove active class from all mobile language buttons
			mobileLangButtons.forEach(btn => btn.classList.remove('active'));
			
			// Add active class to clicked button
			this.classList.add('active');
			
			// Sync with desktop language buttons
			const selectedLang = this.getAttribute('data-lang');
			const desktopLangButtons = document.querySelectorAll('.lang-btn');
			desktopLangButtons.forEach(btn => {
				if (btn.getAttribute('data-lang') === selectedLang) {
					btn.classList.add('active');
				} else {
					btn.classList.remove('active');
				}
			});
		});
	});
}() );

/**
 * Sticky Header Functionality
 * Makes the header sticky with smooth animations and scroll behavior
 */
(function() {
    'use strict';
    
    function initStickyHeader() {
        const header = document.querySelector('.homelite-header');
        
        if (!header) {
            console.log('Header not found');
            return;
        }
        
        console.log('Header found, initializing sticky functionality');
        
        let lastScrollTop = 0;
        let isSticky = false;
        let headerHeight = header.offsetHeight;
        let placeholderDiv = null;

        // Create a placeholder div to maintain space when header becomes fixed
        function createPlaceholder() {
            if (!placeholderDiv) {
                placeholderDiv = document.createElement('div');
                placeholderDiv.className = 'header-placeholder';
                placeholderDiv.style.height = (headerHeight + 20) + 'px';
                placeholderDiv.style.display = 'none';
                header.parentNode.insertBefore(placeholderDiv, header.nextSibling);
            }
        }

        // Create CSS styles for sticky header
        const stickyStyles = document.createElement('style');
        stickyStyles.type = 'text/css';
        stickyStyles.innerHTML = `
            .homelite-header.sticky {
                position: fixed !important;
                top: 0;
                left: 0;
                width: 100%;
                background-color: rgba(243, 236, 227, 0.95) !important;
                backdrop-filter: blur(10px);
                margin-top: 0 !important;
                z-index: 1001;
                box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            }
            
            .homelite-header.sticky .header-content {
                padding: 0 2rem;
            }
            
            .header-placeholder {
                width: 100%;
            }
        `;

        // Inject styles into the page
        document.head.appendChild(stickyStyles);

        // Initialize placeholder
        createPlaceholder();

        // Handle scroll events
        function handleScroll() {
            const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
            
            console.log('Scroll position:', scrollTop);
            
            // Make header sticky after scrolling past 100px
            if (scrollTop > 100) {
                if (!isSticky) {
                    console.log('Making header sticky');
                    header.classList.add('sticky');
                    placeholderDiv.style.display = 'block';
                    isSticky = true;
                    header.classList.remove('hidden');
                }
            } else {
                // Return header to normal position when at top
                if (isSticky) {
                    console.log('Returning header to normal position');
                    header.classList.remove('sticky', 'hidden');
                    placeholderDiv.style.display = 'none';
                    isSticky = false;
                }
            }
        }

        // Throttle scroll events for better performance
        let ticking = false;
        function onScroll() {
            if (!ticking) {
                requestAnimationFrame(function() {
                    handleScroll();
                    ticking = false;
                });
                ticking = true;
            }
        }

        // Add scroll listener
        window.addEventListener('scroll', onScroll, { passive: true });

        // Handle resize events
        window.addEventListener('resize', function() {
            headerHeight = header.offsetHeight;
            if (placeholderDiv) {
                placeholderDiv.style.height = (headerHeight + 20) + 'px';
            }
        });
    }

    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initStickyHeader);
    } else {
        initStickyHeader();
    }
})();