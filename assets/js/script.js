document.addEventListener('DOMContentLoaded', function() {
    const advantageItems = document.querySelectorAll('.advantage-item');

    advantageItems.forEach(item => {
        const header = item.querySelector('h4');
        const content = item.querySelector('p');
        const icon = item.querySelector('.toggle-icon');

        // Set initial state for non-active items
        if (!item.classList.contains('active')) {
            content.style.display = 'none';
            content.style.opacity = '0';
            content.style.height = '0';
        }

        header.addEventListener('click', () => {
            const isActive = item.classList.contains('active');

            // Close all items
            advantageItems.forEach(i => {
                const otherContent = i.querySelector('p');
                const otherIcon = i.querySelector('.toggle-icon');

                if (i !== item) {
                    i.classList.remove('active');
                    otherContent.style.display = 'none';
                    otherContent.style.opacity = '0';
                    otherContent.style.height = '0';
                    otherIcon.textContent = '+';
                    otherIcon.style.transform = 'rotate(0deg)';
                }
            });

            // Toggle clicked item
            if (!isActive) {
                item.classList.add('active');
                content.style.display = 'block';
                // Trigger reflow for transition
                void content.offsetHeight;
                content.style.opacity = '1';
                content.style.height = 'auto';
                icon.textContent = '−';
                icon.style.transform = 'rotate(0deg)';
            } else {
                item.classList.remove('active');
                content.style.opacity = '0';
                content.style.height = '0';
                setTimeout(() => {
                    content.style.display = 'none';
                }, 300); // Match this with CSS transition duration
                icon.textContent = '+';
                icon.style.transform = 'rotate(0deg)';
            }
        });
    });
});

// Function to animate counting numbers Home pag stats
function animateCounting() {
    const statNumbers = document.querySelectorAll('.stat-number');

    statNumbers.forEach(statNumber => {
        const target = parseInt(statNumber.getAttribute('data-target'));
        let count = 0;
        const increment = target / 50; // Adjust speed by changing the divisor
        const timer = setInterval(() => {
            count += increment;
            if (count >= target) {
                count = target;
                clearInterval(timer);
            }
            statNumber.textContent = Math.floor(count) + "+";
        }, 30); // Adjust the interval for smoother/faster animation
    });
}

// Function to check if an element is in the viewport
function isElementInViewport(el) {
    const rect = el.getBoundingClientRect();
    return (
        rect.top <= (window.innerHeight || document.documentElement.clientHeight) &&
        rect.bottom >= 0
    );
}

// Function to handle scroll event
function handleScroll() {
    const statsSection = document.querySelector('.stats-section');
    if (isElementInViewport(statsSection)) {
        animateCounting();
        window.removeEventListener('scroll', handleScroll); // Remove listener after animation
    }
}

// Add scroll event listener (other services )
window.addEventListener('scroll', handleScroll);


document.addEventListener('DOMContentLoaded', function() {
    const teamMembers = document.querySelectorAll('.team-member');
    const popup = document.querySelector('.member-popup');
    const closePopup = document.querySelector('.close-popup');
    const popupMembers = document.querySelectorAll('.popup-member');

    teamMembers.forEach(member => {
        member.addEventListener('click', () => {
            const memberId = member.getAttribute('data-member');
            popupMembers.forEach(popupMember => {
                popupMember.style.display = 'none';
            });
            document.getElementById(memberId).style.display = 'flex';
            popup.style.display = 'flex'; /* Use flex to center popup */
        });
    });

    closePopup.addEventListener('click', () => {
        popup.style.display = 'none';
    });

    popup.addEventListener('click', (e) => {
        if (e.target === popup) {
            popup.style.display = 'none';
        }
    });
});

// Tabs hover/click activation for Other Services
document.addEventListener('DOMContentLoaded', function() {
	const otherServicesSection = document.querySelector('.other-services');
	if (!otherServicesSection) return;

	const tabButtons = document.querySelectorAll('.tab-button');
	const tabContents = document.querySelectorAll('.tab-content');

	function activateTabById(tabId) {
		tabButtons.forEach(btn => {
			btn.classList.toggle('active', btn.getAttribute('data-tab') === tabId);
		});
		tabContents.forEach(content => {
			content.classList.toggle('active', content.id === tabId);
		});
	}

	tabButtons.forEach(button => {
		const tabId = button.getAttribute('data-tab');
		// Activate on hover for desktop
		button.addEventListener('mouseenter', () => activateTabById(tabId));
		// Also support click/tap
		button.addEventListener('click', (e) => {
			e.preventDefault();
			activateTabById(tabId);
		});
	});
});

// Timeline functionality
document.addEventListener('DOMContentLoaded', function() {
    const timelineSection = document.querySelector('.timeline-section');
    if (!timelineSection) return;

    const timelineMarkers = Array.from(document.querySelectorAll('.timeline-marker'));
    const timelineCards = Array.from(document.querySelectorAll('.timeline-card'));
    const prevArrow = document.querySelector('.prev-arrow');
    const nextArrow = document.querySelector('.next-arrow');

    let currentIndex = Math.max(0, timelineCards.findIndex(c => c.classList.contains('active')));
    if (currentIndex === -1) currentIndex = 0;

    // Ensure only current is visible
    timelineCards.forEach((card, i) => {
        if (i !== currentIndex) {
            card.style.display = 'none';
            card.style.opacity = '0';
            card.style.transform = 'translateY(12px)';
        }
    });

    function setActiveMarker(index) {
        timelineMarkers.forEach((m, i) => {
            m.classList.toggle('active', i === index);
            m.style.transform = i === index ? 'translateX(-50%) scale(1.08)' : 'translateX(-50%) scale(1)';
        });
    }

    setActiveMarker(currentIndex);

    let isAnimating = false;
    const ENTER_MS = 380;

    function animateTo(index) {
        if (isAnimating || index === currentIndex || index < 0 || index >= timelineCards.length) return;
        isAnimating = true;

        const outgoing = timelineCards[currentIndex];
        const incoming = timelineCards[index];

        // Prepare incoming
        incoming.style.display = 'block';
        incoming.style.opacity = '0';
        incoming.style.transform = 'translateY(16px)';
        incoming.style.transition = 'none';

        // Animate
        requestAnimationFrame(() => {
            incoming.style.transition = 'opacity 360ms ease, transform 360ms ease';
            outgoing.style.transition = 'opacity 320ms ease, transform 320ms ease';

            incoming.style.opacity = '1';
            incoming.style.transform = 'translateY(0)';

            outgoing.style.opacity = '0';
            outgoing.style.transform = 'translateY(-16px)';

            setTimeout(() => {
                // Cleanup
                outgoing.style.display = 'none';
                outgoing.style.opacity = '';
                outgoing.style.transform = '';
                outgoing.style.transition = '';

                incoming.style.opacity = '';
                incoming.style.transform = '';
                incoming.style.transition = '';

                timelineCards.forEach(c => c.classList.remove('active'));
                incoming.classList.add('active');

                currentIndex = index;
                setActiveMarker(currentIndex);
                isAnimating = false;
            }, ENTER_MS);
        });
    }

    // Marker click
    timelineMarkers.forEach((marker, index) => {
        marker.addEventListener('click', () => animateTo(index));
    });

    // Arrows
    if (prevArrow) {
        prevArrow.addEventListener('click', () => {
            const newIndex = currentIndex > 0 ? currentIndex - 1 : timelineCards.length - 1;
            animateTo(newIndex);
        });
    }

    if (nextArrow) {
        nextArrow.addEventListener('click', () => {
            const newIndex = currentIndex < timelineCards.length - 1 ? currentIndex + 1 : 0;
            animateTo(newIndex);
        });
    }

    // Keyboard navigation (only when section focused/hovered)
    document.addEventListener('keydown', (e) => {
        if (!(timelineSection.contains(document.activeElement) || timelineSection.matches(':hover'))) return;
        if (e.key === 'ArrowLeft') {
            const newIndex = currentIndex > 0 ? currentIndex - 1 : timelineCards.length - 1;
            animateTo(newIndex);
        } else if (e.key === 'ArrowRight') {
            const newIndex = currentIndex < timelineCards.length - 1 ? currentIndex + 1 : 0;
            animateTo(newIndex);
        }
    });
});

// Contact Page Functionality
document.addEventListener('DOMContentLoaded', function() {
    // Contact form validation (client-side for better UX)
    const contactForm = document.querySelector('.contact-form');
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            // Basic form validation before submission
            const firstName = document.getElementById('first-name');
            const lastName = document.getElementById('last-name');
            const email = document.getElementById('email');
            const message = document.getElementById('message');
            const termsCheckbox = document.getElementById('terms-checkbox');
            
            let isValid = true;
            
            // Clear previous error states
            clearErrors();
            
            // Validate first name
            if (!firstName.value.trim()) {
                showError(firstName, 'First name is required');
                isValid = false;
            }
            
            // Validate last name
            if (!lastName.value.trim()) {
                showError(lastName, 'Last name is required');
                isValid = false;
            }
            
            // Validate email
            if (!email.value.trim()) {
                showError(email, 'Email is required');
                isValid = false;
            } else if (!isValidEmail(email.value)) {
                showError(email, 'Please enter a valid email address');
                isValid = false;
            }
            
            // Validate message
            if (!message.value.trim()) {
                showError(message, 'Message is required');
                isValid = false;
            }
            
            // Validate terms checkbox
            if (!termsCheckbox.checked) {
                showError(termsCheckbox, 'You must accept the terms and conditions');
                isValid = false;
            }
            
            // If validation fails, prevent form submission
            if (!isValid) {
                e.preventDefault();
            }
            // If validation passes, let the form submit to process-contact.php
        });
    }
    
    // Floating icons functionality
    const chatIcon = document.querySelector('.chat-icon');
    const privacyIcon = document.querySelector('.privacy-icon');
    
    if (chatIcon) {
        chatIcon.addEventListener('click', function() {
            alert('Chat support will be available soon!');
        });
    }
    
    if (privacyIcon) {
        privacyIcon.addEventListener('click', function() {
            // Scroll to terms section
            const termsSection = document.querySelector('.terms-container');
            if (termsSection) {
                termsSection.scrollIntoView({ behavior: 'smooth' });
            }
        });
    }
});

// Helper functions for form validation
function showError(element, message) {
    const errorDiv = document.createElement('div');
    errorDiv.className = 'error-message';
    errorDiv.textContent = message;
    errorDiv.style.color = '#d32f2f';
    errorDiv.style.fontSize = '0.8rem';
    errorDiv.style.marginTop = '0.25rem';
    
    element.parentNode.appendChild(errorDiv);
    element.style.borderColor = '#d32f2f';
}

function clearErrors() {
    const errorMessages = document.querySelectorAll('.error-message');
    errorMessages.forEach(error => error.remove());
    
    const inputs = document.querySelectorAll('.contact-form input, .contact-form textarea');
    inputs.forEach(input => {
        input.style.borderColor = '#ddd';
    });
}

function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

function showSuccessMessage() {
    const successDiv = document.createElement('div');
    successDiv.className = 'success-message';
    successDiv.textContent = 'Thank you! Your message has been sent successfully.';
    successDiv.style.backgroundColor = '#4caf50';
    successDiv.style.color = 'white';
    successDiv.style.padding = '1rem';
    successDiv.style.borderRadius = '6px';
    successDiv.style.marginTop = '1rem';
    successDiv.style.textAlign = 'center';
    
    const form = document.querySelector('.contact-form');
    form.appendChild(successDiv);
    
    // Remove success message after 5 seconds
    setTimeout(() => {
        successDiv.remove();
    }, 5000);
}