// Global variables
let isLoading = false;

// Document ready
document.addEventListener('DOMContentLoaded', function() {
    initializeApp();
});

// Initialize application
function initializeApp() {
    // Add smooth scrolling
    addSmoothScrolling();
    
    // Initialize tooltips
    initializeTooltips();
    
    // Add loading states to buttons
    addLoadingStates();
    
    // Initialize cart counter
    updateCartCounter();
    
    // Add product hover effects
    addProductHoverEffects();
}

// Smooth scrolling for anchor links
function addSmoothScrolling() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
}

// Initialize Bootstrap tooltips
function initializeTooltips() {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
}

// Add loading states to buttons
function addLoadingStates() {
    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', function() {
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn && !isLoading) {
                showLoading(submitBtn);
            }
        });
    });
}

// Show loading state
function showLoading(button) {
    isLoading = true;
    const originalText = button.innerHTML;
    button.innerHTML = '<span class="loading"></span> Đang xử lý...';
    button.disabled = true;
    
    // Reset after 3 seconds (fallback)
    setTimeout(() => {
        hideLoading(button, originalText);
    }, 3000);
}

// Hide loading state
function hideLoading(button, originalText) {
    isLoading = false;
    button.innerHTML = originalText;
    button.disabled = false;
}

// Add to cart function
function addToCart(productId, quantity = 1) {
    if (isLoading) return;
    
    fetch('add_to_cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `product_id=${productId}&quantity=${quantity}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert('Added to cart!', data.message);
            updateCartCounter();
            // Chuyển hướng sang giỏ hàng sau khi thêm thành công
            window.location.href = 'cart.php';
        } else {
            showAlert('danger', data.message);
        }
    })
    
    .catch(error => {

        console.error('Error:', error);
        showAlert('danger', 'Có lỗi xảy ra, vui lòng thử lại!');
    });
}

// Update cart quantity
function updateQuantity(cartId, change) {
    if (isLoading) return;
    
    fetch('update_cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `cart_id=${cartId}&change=${change}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Cập nhật số lượng ngay trên giao diện
            const qtyInput = document.querySelector(`input[data-cart-id="${cartId}"]`);
            if (qtyInput) {
                let newQty = parseInt(qtyInput.value) + change;
                if (newQty > 0) {
                    qtyInput.value = newQty;
                    // Cập nhật lại tổng tiền từng sản phẩm
                    const price = parseInt(qtyInput.closest('.cart-item').querySelector('.item-price').dataset.price);
                    qtyInput.closest('.cart-item').querySelector('.item-total').innerText = (price * newQty).toLocaleString() + 'đ';
                } else {
                    // Nếu số lượng về 0 thì ẩn sản phẩm
                    qtyInput.closest('.cart-item').remove();
                }
            }
            // Có thể cập nhật lại tổng tiền toàn bộ nếu muốn (tự viết thêm)
        } else {
            showAlert('danger', data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('danger', 'Có lỗi xảy ra, vui lòng thử lại!');
    });
}

// Remove from cart
function removeFromCart(cartId) {
    if (!confirm('Bạn có chắc muốn xóa sản phẩm này khỏi giỏ hàng?')) {
        return;
    }
    
    if (isLoading) return;
    
    fetch('remove_from_cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `cart_id=${cartId}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert('success', 'Đã xóa sản phẩm khỏi giỏ hàng!');
            location.reload();
        } else {
            showAlert('danger', data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('danger', 'Có lỗi xảy ra, vui lòng thử lại!');
    });
}

// Checkout function
function checkout() {
    if (isLoading) return;

    if (!confirm('Are you sure you want to order?')) return;

    fetch('checkout.php', {
        method: 'POST'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert('success', data.message);
           
        } else {
            showAlert('danger', data.message);
        }
    })
    .catch(error => {
        console.error('Error in payment:', error);
        showAlert('danger', 'An error occurred while checking out! Please try again later.');
    });
}

// Show alert message
function showAlert(type, message) {
    const alertContainer = document.createElement('div');
    alertContainer.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
    alertContainer.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    alertContainer.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    document.body.appendChild(alertContainer);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        if (alertContainer.parentNode) {
            alertContainer.parentNode.removeChild(alertContainer);
        }
    }, 5000);
}

// Update cart counter
function updateCartCounter() {
    fetch('get_cart_count.php')
    .then(response => response.json())
    .then(data => {
        const cartLink = document.querySelector('a[href="cart.php"]');
        if (cartLink && data.count > 0) {
            cartLink.innerHTML = `<i class="bi bi-cart"></i> Giỏ hàng (${data.count})`;
        }
    })
    .catch(error => {
        console.error('Error updating cart counter:', error);
    });
}

// Animate add to cart effect
function animateAddToCart() {
    const cartIcon = document.querySelector('.navbar .bi-cart');
    if (cartIcon) {
        cartIcon.style.transform = 'scale(1.3)';
        cartIcon.style.color = '#28a745';
        
        setTimeout(() => {
            cartIcon.style.transform = 'scale(1)';
            cartIcon.style.color = '';
        }, 300);
    }
}

// Add product hover effects
function addProductHoverEffects() {
    document.querySelectorAll('.product-card').forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-10px)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
}

// Form validation
function validateForm(formId) {
    const form = document.getElementById(formId);
    if (!form) return false;
    
    let isValid = true;
    const requiredFields = form.querySelectorAll('[required]');
    
    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            field.classList.add('is-invalid');
            isValid = false;
        } else {
            field.classList.remove('is-invalid');
            field.classList.add('is-valid');
        }
    });
    
    return isValid;
}

// Real-time form validation
document.querySelectorAll('input, textarea, select').forEach(field => {
    field.addEventListener('blur', function() {
        if (this.hasAttribute('required')) {
            if (!this.value.trim()) {
                this.classList.add('is-invalid');
            } else {
                this.classList.remove('is-invalid');
                this.classList.add('is-valid');
            }
        }
    });
});

// Password confirmation validation
const passwordField = document.getElementById('password');
const confirmPasswordField = document.getElementById('confirm_password');

if (passwordField && confirmPasswordField) {
    confirmPasswordField.addEventListener('input', function() {
        if (this.value !== passwordField.value) {
            this.classList.add('is-invalid');
            this.setCustomValidity('Passwords do not match');
        } else {
            this.classList.remove('is-invalid');
            this.classList.add('is-valid');
            this.setCustomValidity('');
        }
    });
}

// Auto hide alerts
setTimeout(() => {
    document.querySelectorAll('.alert').forEach(alert => {
        if (alert.classList.contains('alert-success')) {
            alert.style.opacity = '0';
            setTimeout(() => {
                if (alert.parentNode) {
                    alert.parentNode.removeChild(alert);
                }
            }, 300);
        }
    });
}, 5000);

// Back to top button
const backToTopBtn = document.createElement('button');
backToTopBtn.innerHTML = '<i class="bi bi-arrow-up"></i>';
backToTopBtn.className = 'btn btn-primary position-fixed';
backToTopBtn.style.cssText = 'bottom: 20px; right: 20px; z-index: 999; border-radius: 50%; width: 50px; height: 50px; display: none;';
document.body.appendChild(backToTopBtn);

// Show/hide back to top button
window.addEventListener('scroll', () => {
    if (window.pageYOffset > 300) {
        backToTopBtn.style.display = 'block';
    } else {
        backToTopBtn.style.display = 'none';
    }
});

// Back to top functionality
backToTopBtn.addEventListener('click', () => {
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
});

// Search functionality (placeholder)
function searchProducts(query) {
    if (query.length < 2) return;
    
    // This would typically make an AJAX call to search products
    console.log('Searching for:', query);
    showAlert('info', 'Search function is under development!');
}

// Newsletter subscription (placeholder)
function subscribeNewsletter(email) {
    if (!email || !email.includes('@')) {
        showAlert('danger', 'Please enter a valid email!');
        return;
    }
    
    showAlert('success', 'Thank you for subscribing!');
}

// Image lazy loading
function lazyLoadImages() {
    const images = document.querySelectorAll('img[data-src]');
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.classList.remove('lazy');
                imageObserver.unobserve(img);
            }
        });
    });
    
    images.forEach(img => imageObserver.observe(img));
}

// Initialize lazy loading if supported
if ('IntersectionObserver' in window) {
    lazyLoadImages();
}